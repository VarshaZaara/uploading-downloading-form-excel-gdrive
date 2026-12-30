deployment id:

AKfycbxn7IU7i5QF1q0-7BkNmftqMYj5HwQtf37zhc88x0zd9bYu30TpRSh00iEuG1CovJJu

web app url:

https://script.google.com/macros/s/AKfycbxn7IU7i5QF1q0-7BkNmftqMYj5HwQtf37zhc88x0zd9bYu30TpRSh00iEuG1CovJJu/exec



code.gs

// Exact Folder ID for your "Consent Forms Details" folder
// Exact Folder ID for your "Consent Forms Details" folder
const DRIVE_FOLDER_ID = "1G8sZQhVbkZ_N89WVVxSq1OW03SjPdjXe";

function getConsentFolder() {
  return DriveApp.getFolderById(DRIVE_FOLDER_ID);
}

// 1. Saves any manually uploaded file (PDF/JPG/PNG) into "Consent Forms Details"
function saveBase64ToDrive(base64Data, fileName, mimeType) {
  if (!base64Data || !fileName) return "";
  const folder = getConsentFolder();
  const bytes = Utilities.base64Decode(base64Data);
  const blob = Utilities.newBlob(bytes, mimeType || "application/octet-stream", fileName);
  const file = folder.createFile(blob);
  file.setSharing(DriveApp.Access.ANYONE_WITH_LINK, DriveApp.Permission.VIEW);
  return file.getUrl();
}

// 2. Auto-generates a Patient Consent PDF inside "Consent Forms Details"
function createConsentPdfInDrive(data) {
  const folder = getConsentFolder();
  const safePatient = (data['Patient Name'] || 'Patient').replace(/[^a-zA-Z0-9]/g, '_');
  const safeDate = (data['Consent Date'] || '').replace(/[^0-9-]/g, '');
  const pdfFileName = `Consent_${safePatient}_${safeDate}_${Date.now()}.pdf`;

  const html = `
    <html>
    <body style="font-family: Arial, sans-serif; color: #1f2937; padding: 24px; line-height: 1.5;">
      <div style="text-align: center; border-bottom: 2px solid #0f4c81; padding-bottom: 10px; margin-bottom: 18px;">
        <h1 style="color: #0f4c81; margin: 0; font-size: 22px;">PREM'S DENTAL CARE</h1>
        <p style="margin: 4px 0 0; color: #555; font-size: 12px;">Patient Care &amp; Dental Surgery Documentation</p>
      </div>

      <div style="background: #eef3f8; border: 1px solid #cbd5e1; text-align: center; padding: 8px; font-weight: bold; font-size: 14px; margin-bottom: 18px;">
        CONSENT FORM FOR DENTAL SURGERY
      </div>

      <table width="100%" cellpadding="6" cellspacing="0" style="border-collapse: collapse; margin-bottom: 16px; font-size: 13px;">
        <tr>
          <td width="50%"><strong>Date:</strong> ${data['Consent Date'] || ''}</td>
          <td width="50%"><strong>Patient ID / No.:</strong> ${data['Patient ID'] || 'N/A'}</td>
        </tr>
        <tr>
          <td><strong>Patient Name:</strong> ${data['Patient Name'] || ''}</td>
          <td><strong>Age:</strong> ${data['Age'] || ''} Years</td>
        </tr>
        <tr>
          <td colspan="2"><strong>Consulting Doctor:</strong> Dr. ${data['Doctor Name'] || ''}</td>
        </tr>
      </table>

      <div style="background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px; padding: 14px; margin-bottom: 18px; font-size: 13px;">
        <p style="margin: 0 0 8px;"><strong>Procedure:</strong> ${data['Procedure'] || ''}</p>
        <p style="margin: 0 0 8px;"><strong>Tooth / Area:</strong> ${data['Tooth / Area'] || ''}</p>
        <p style="margin: 0;"><strong>Medical History, Allergies, or Current Medications:</strong><br>${data['Medical History'] || 'None'}</p>
      </div>

      <div style="font-size: 12.5px; margin-bottom: 18px;">
        <p><strong>Explanation of Procedure &amp; Risks:</strong> The doctor has explained to me the nature and purpose of the procedure, its expected benefits, available alternatives, and possible risks or complications such as pain, swelling, bleeding, infection, delayed healing, and potential injury to nearby teeth, gums, or nerves.</p>
        <p><strong>Anesthesia &amp; Additional Treatment:</strong> I also give my consent for the administration of local anesthesia and for any additional or modified treatment deemed clinically necessary by the doctor during the course of the procedure.</p>
        <p><strong>Medical History Disclosure:</strong> I confirm that I have accurately informed the doctor about my complete medical history, known allergies, and all current medications or supplements I am taking.</p>
      </div>

      <table width="100%" cellpadding="6" cellspacing="0" style="border-top: 1px solid #cbd5e1; padding-top: 12px; font-size: 13px;">
        <tr>
          <td><strong>Consent Agreed By:</strong> ${data['Patient Full Name'] || ''}</td>
          <td align="right"><strong>Submitted At:</strong> ${data['Timestamp'] || ''}</td>
        </tr>
        <tr>
          <td colspan="2" style="color: #166534; font-weight: bold;">Status: Patient agreed to dental surgery consent terms online.</td>
        </tr>
      </table>
    </body>
    </html>
  `;

  const blob = Utilities.newBlob(html, 'text/html', 'temp.html').getAs('application/pdf').setName(pdfFileName);
  const pdfFile = folder.createFile(blob);
  pdfFile.setSharing(DriveApp.Access.ANYONE_WITH_LINK, DriveApp.Permission.VIEW);
  return pdfFile.getUrl();
}

function doPost(e) {
  try {
    const ss = SpreadsheetApp.getActiveSpreadsheet();
    const data = JSON.parse(e.postData.contents);

    // 1. Dental Consent Form -> Saves PDF to Google Drive + logs row in "CONSENT FORMS"
    if (data.form_type === 'consent_form') {
      const consentSheet = ss.getSheetByName('CONSENT FORMS') || ss.insertSheet('CONSENT FORMS');

      if (consentSheet.getLastRow() === 0) {
        consentSheet.appendRow([
          'Timestamp', 'Consent Date', 'Patient ID', 'Patient Name', 'Age',
          'Doctor Name', 'Procedure', 'Tooth / Area', 'Medical History',
          'Patient Full Name', 'Drive PDF Link', 'Uploaded File'
        ]);
      }

      const generatedPdfUrl = createConsentPdfInDrive(data);

      let uploadedFileUrl = data['Uploaded File'] || '';
      if (data['file_base64'] && data['file_name']) {
        const driveUrl = saveBase64ToDrive(data['file_base64'], data['file_name'], data['file_mime']);
        if (driveUrl) uploadedFileUrl = driveUrl;
      }

      consentSheet.appendRow([
        data['Timestamp'] || new Date().toLocaleString('en-IN', { timeZone: 'Asia/Kolkata' }),
        data['Consent Date'] || '',
        data['Patient ID'] || '',
        data['Patient Name'] || '',
        data['Age'] || '',
        data['Doctor Name'] || '',
        data['Procedure'] || '',
        data['Tooth / Area'] || '',
        data['Medical History'] || '',
        data['Patient Full Name'] || '',
        generatedPdfUrl,
        uploadedFileUrl
      ]);

      return ContentService
        .createTextOutput(JSON.stringify({
          status: 'success',
          form: 'consent',
          drive_pdf: generatedPdfUrl
        }))
        .setMimeType(ContentService.MimeType.JSON);
    }

    // 2. Existing Appointment Booking Form -> "APPOINTMENTS" tab
    const apptSheet = ss.getSheetByName('APPOINTMENTS') || ss.getActiveSheet();
    apptSheet.appendRow([
      new Date().toLocaleString('en-IN', { timeZone: 'Asia/Kolkata' }),
      data.source_page || 'Website',
      data.patient_name || '',
      "'" + (data.patient_phone || ''),
      data.message || '',
      data.treatment || 'General Dentistry',
      data.specialist || 'Any Available Specialist',
      data.preferred_date || new Date().toISOString().split('T')[0],
      data.time_slot || '',
      data.price || '',
      data.patient_email || '',
      data.status || 'Pending'
    ]);

    return ContentService
      .createTextOutput(JSON.stringify({ status: 'success', form: 'appointment' }))
      .setMimeType(ContentService.MimeType.JSON);

  } catch (err) {
    return ContentService
      .createTextOutput(JSON.stringify({ status: 'error', message: err.toString() }))
      .setMimeType(ContentService.MimeType.JSON);
  }
}



Great news—your PHP-to-Google connection is now 100% working (HTTP 200), and the only remaining step is clicking "Allow" on Google Drive permissions inside Apps Script.
The exact message in your yellow banner (Exception: You do not have permission to call DriveApp.getFolderById) means your script was originally authorized only for Google Sheets, not Google Drive yet.

How to Grant Drive Permission (Takes 30 Seconds)

1. Open your Google Sheet → click Extensions → Apps Script.
2. In the top toolbar next to Debug, click the function dropdown (it probably says doPost) and select getConsentFolder.
3. Click Run (▶).
4. A popup saying Authorization required will appear:
	• Click Review Permissions.
	• Select your Google account (premkumarnov2026@gmail.com).
	• If you see "Google hasn't verified this app", click Advanced (bottom left) → click Go to ... (unsafe).
	• Check the box for See, edit, create, and delete all of your Google Drive files and click Allow.
5. Once the execution finishes without errors, click Deploy → Manage deployments → Edit (pencil icon) → Version: New version → Deploy so the live Web App uses the newly authorized Drive permission.



***********************************************************************

Look how close that is—it moved past getFolderById and now only needs permission to create/write files (DriveApp.Folder.createFile) because getConsentFolder() only requested read-only Drive scope.

How to Authorize File Creation in 20 Seconds

1. In the Apps Script editor, select createConsentPdfInDrive from the function dropdown at the top (instead of getConsentFolder) and click Run (▶).
2. When Authorization required pops up, click Review permissions → choose your account → Advanced → Go to Prem's Dental Appointments (unsafe) → check the Google Drive box → click Allow.
(Running createConsentPdfInDrive will also create one sample test PDF inside your Consent Forms Details folder to confirm write access works.)
3. Click Deploy → Manage deployments → Edit (pencil icon) → Version: New version → Deploy.
Once you deploy that new version, submit your consent form on localhost:8000—it will save the PDF to Consent Forms Details on Google Drive and log the row in CONSENT FORMS on Google Sheets.
After running createConsentPdfInDrive, clicking Allow, and deploying the New version, let me know if your test submission turns green!


*********************************************************


How to Grant It Permanently (3 Exact Steps)

1. Click Review permissions → select premkumarnov2026@gmail.com → click Go to Prem's Dental Appointments (unsafe).
2. On the permissions list screen, look for the unchecked square box next to "See, edit, create, and delete all of your Google Drive files" (or click "Select all" at the top) so a blue checkmark appears in every box, then click Allow.
3. Click Deploy → Manage deployments → Edit (pencil icon) → Version: New version → Deploy.

![alt text](image.png)

![alt text](image-1.png)


new deployment