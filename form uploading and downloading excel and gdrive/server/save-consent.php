<?php
ob_start();
session_start();
date_default_timezone_set('Asia/Kolkata');

// PASTE YOUR ACTIVE DEPLOYMENT WEB APP URL HERE (from Manage Deployments -> Copy)
$GOOGLE_SCRIPT_URL = "https://script.google.com/macros/s/AKfycbxn7IU7i5QF1q0-7BkNmftqMYj5HwQtf37zhc88x0zd9bYu30TpRSh00iEuG1CovJJu/exec";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $consent_date      = $_POST['consent_date'] ?? date('Y-m-d');
    $patient_id        = trim($_POST['patient_id'] ?? '');
    $patient_name      = trim($_POST['patient_name'] ?? '');
    $patient_age       = intval($_POST['patient_age'] ?? 0);
    $doctor_name       = trim($_POST['doctor_name'] ?? '');
    $dental_procedure  = trim($_POST['dental_procedure'] ?? '');
    $tooth_area        = trim($_POST['tooth_area'] ?? '');
    $medical_history   = trim($_POST['medical_history'] ?? 'None');
    $patient_full_name = trim($_POST['patient_full_name'] ?? '');
    $timestamp         = date('Y-m-d H:i:s');

    // 1. Handle Optional File Upload (Signed PDF/Image - Max 3MB)
    $uploaded_file_path = "";
    $uploaded_file_url  = "";
    $file_base64        = "";
    $file_name          = "";
    $file_mime          = "";
    $max_file_size      = 3 * 1024 * 1024; // 3 MB

    if (!empty($_FILES['signed_file']['name'])) {
        if ($_FILES['signed_file']['error'] === UPLOAD_ERR_INI_SIZE || $_FILES['signed_file']['size'] > $max_file_size) {
            die("Error: File is too large. Maximum allowed size is 3 MB.");
        }

        $ext = strtolower(pathinfo($_FILES['signed_file']['name'], PATHINFO_EXTENSION));
        $allowed_exts = ['pdf', 'jpg', 'jpeg', 'png'];
        if (!in_array($ext, $allowed_exts)) {
            die("Error: Only PDF, JPG, and PNG files are allowed.");
        }

        $upload_dir = "uploads/consent_forms/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        $safe_name = "consent_" . preg_replace('/[^a-zA-Z0-9]/', '_', $patient_name) . "_" . time() . "." . $ext;
        $target_path = $upload_dir . $safe_name;

        if (move_uploaded_file($_FILES['signed_file']['tmp_name'], $target_path)) {
            $uploaded_file_path = $target_path;
            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
            $base_dir = rtrim(dirname($_SERVER['REQUEST_URI']), '/\\');
            $uploaded_file_url = $protocol . $_SERVER['HTTP_HOST'] . $base_dir . "/" . $target_path;

            $mime_map = [
                'pdf'  => 'application/pdf',
                'jpg'  => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'png'  => 'image/png'
            ];
            $file_base64 = base64_encode(file_get_contents($target_path));
            $file_name   = $safe_name;
            $file_mime   = $mime_map[$ext] ?? 'application/octet-stream';
        }
    }

    // 2. Sync Patient Details to Google Drive & Google Sheets (HTTP/1.1 avoids HTTP/2 reset)
    $sync_status = "failed";
    $sync_err    = "";

    if (!empty($GOOGLE_SCRIPT_URL) && strpos($GOOGLE_SCRIPT_URL, '/exec') !== false && function_exists('curl_init')) {
        $payload = [
            "form_type"         => "consent_form",
            "Timestamp"         => $timestamp,
            "Consent Date"      => $consent_date,
            "Patient ID"        => $patient_id,
            "Patient Name"      => $patient_name,
            "Age"               => $patient_age,
            "Doctor Name"       => $doctor_name,
            "Procedure"         => $dental_procedure,
            "Tooth / Area"      => $tooth_area,
            "Medical History"   => $medical_history,
            "Patient Full Name" => $patient_full_name,
            "Uploaded File"     => $uploaded_file_url ?: $uploaded_file_path,
            "file_base64"       => $file_base64,
            "file_name"         => $file_name,
            "file_mime"         => $file_mime
        ];

        $json_payload = json_encode($payload);

        $ch = curl_init($GOOGLE_SCRIPT_URL);
        curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $json_payload);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_MAXREDIRS, 5);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);

        $response  = curl_exec($ch);
        $curl_err  = curl_error($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $res_data = json_decode($response, true);
        if (isset($res_data['status']) && $res_data['status'] === 'success') {
            $sync_status = "saved";
        } else {
            $sync_err = $curl_err ?: ("HTTP " . $http_code . " - " . substr(strip_tags($response), 0, 120));
            error_log("Google Sync Error: " . $sync_err);
        }
    } else {
        $sync_err = "Invalid Google Script URL or cURL disabled.";
    }

    if (ob_get_length()) {
        ob_end_clean();
    }
    $redirect_url = "consent-form.php?status=" . $sync_status;
    if (!empty($sync_err)) {
        $redirect_url .= "&err=" . urlencode($sync_err);
    }
    header("Location: " . $redirect_url);
    exit();
} else {
    if (ob_get_length()) {
        ob_end_clean();
    }
    header("Location: consent-form.php");
    exit();
}
?>
