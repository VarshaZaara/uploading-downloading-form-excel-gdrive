<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Consent Form - Prem's Dental Care</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f4f7fa;
      color: #1f2937;
      margin: 0;
      padding: 20px;
    }
    .container {
      max-width: 820px;
      margin: 0 auto;
      background: #ffffff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
      border-top: 5px solid #0f4c81;
    }
    .top-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
      border-bottom: 2px solid #e5e7eb;
      padding-bottom: 15px;
      margin-bottom: 20px;
    }
    .clinic-title h1 {
      margin: 0;
      color: #0f4c81;
      font-size: 24px;
      text-transform: uppercase;
    }
    .clinic-title p {
      margin: 4px 0 0;
      color: #6b7280;
      font-size: 13px;
    }
    .btn {
      padding: 10px 16px;
      border: none;
      border-radius: 6px;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      display: inline-block;
    }
    .btn-download {
      background-color: #0f4c81;
      color: #ffffff;
    }
    .btn-submit {
      background-color: #0f4c81;
      color: #ffffff;
      width: 100%;
      padding: 14px;
      font-size: 16px;
      margin-top: 15px;
    }
    .btn:hover {
      opacity: 0.92;
    }
    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
      margin-bottom: 16px;
    }
    .form-group {
      display: flex;
      flex-direction: column;
    }
    .form-group.full-width {
      grid-column: span 2;
    }
    label {
      font-weight: 600;
      font-size: 13.5px;
      margin-bottom: 6px;
      color: #111827;
    }
    input, textarea {
      padding: 10px 12px;
      border: 1px solid #cbd5e1;
      border-radius: 6px;
      font-size: 14px;
      font-family: inherit;
    }
    input:focus, textarea:focus {
      outline: none;
      border-color: #0f4c81;
    }
    .form-error {
      color: #dc2626;
      font-size: 12.5px;
      margin-top: 4px;
      font-weight: 500;
    }
    .clauses-box {
      background: #f8fafc;
      border: 1px solid #cbd5e1;
      padding: 16px;
      border-radius: 6px;
      margin: 18px 0;
      font-size: 13.5px;
      line-height: 1.55;
    }
    .clauses-box p {
      margin: 0 0 10px;
    }
    .clauses-box p:last-child {
      margin-bottom: 0;
    }
    .checkbox-agree {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      margin-top: 12px;
      font-weight: 600;
      color: #0f4c81;
      cursor: pointer;
    }
    .alert {
      padding: 12px 16px;
      border-radius: 6px;
      margin-bottom: 18px;
      font-weight: 600;
    }
    .alert-success {
      background: #dcfce7;
      color: #166534;
      border: 1px solid #86efac;
    }
    .alert-warning {
      background: #fef9c3;
      color: #854d0e;
      border: 1px solid #fde047;
    }
    #consentFormMsg {
      margin-top: 12px;
      font-weight: 600;
      font-size: 14px;
      text-align: center;
    }
    @media (max-width: 600px) {
      .form-grid {
        grid-template-columns: 1fr;
      }
      .form-group.full-width {
        grid-column: span 1;
      }
    }
  </style>
</head>
<body>

<div class="container">
  <div class="top-bar">
    <div class="clinic-title">
      <h1>Prem's Dental Care</h1>
      <p>Consent Form for Dental Surgery</p>
    </div>
    <div>
      <a href="prems-dental-care-consent-form.pdf" download="Prems-Dental-Care-Consent-Form.pdf" class="btn btn-download">
        Download Blank PDF
      </a>
    </div>
  </div>

  <?php if (isset($_GET['status'])): ?>
    <?php if ($_GET['status'] === 'saved'): ?>
      <div class="alert alert-success">
        Consent form saved to Google Drive (PDF) and Google Sheets successfully!
      </div>
    <?php else: ?>
      <div class="alert alert-warning">
        Failed to save to Google Drive &amp; Google Sheets.
        <?php if (!empty($_GET['err'])): ?>
          <br><small>Details: <?php echo htmlspecialchars($_GET['err']); ?></small>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  <?php endif; ?>

  <form id="consentForm" action="save-consent.php" method="POST" enctype="multipart/form-data" novalidate>
    <div class="form-grid">
      <div class="form-group">
        <label for="consentDate">Date *</label>
        <input type="date" id="consentDate" name="consent_date" value="<?php echo date('Y-m-d'); ?>">
      </div>
      <div class="form-group">
        <label for="patientId">Patient ID / No.</label>
        <input type="text" id="patientId" name="patient_id" placeholder="e.g., PDC-104">
      </div>
      <div class="form-group">
        <label for="patientName">Patient Name *</label>
        <input type="text" id="patientName" name="patient_name" placeholder="Enter patient name">
      </div>
      <div class="form-group">
        <label for="patientAge">Age (Years) *</label>
        <input type="number" id="patientAge" name="patient_age" min="1" max="120" placeholder="e.g., 32">
      </div>
      <div class="form-group full-width">
        <label for="doctorName">Doctor Name (Dr.) *</label>
        <input type="text" id="doctorName" name="doctor_name" placeholder="Enter doctor's name">
      </div>
      <div class="form-group">
        <label for="dentalProcedure">Procedure *</label>
        <input type="text" id="dentalProcedure" name="dental_procedure" placeholder="e.g., Root Canal / Extraction">
      </div>
      <div class="form-group">
        <label for="toothArea">Tooth / Area *</label>
        <input type="text" id="toothArea" name="tooth_area" placeholder="e.g., Lower Right Molar (46)">
      </div>
      <div class="form-group full-width">
        <label for="medicalHistory">Medical History, Allergies, or Current Medications</label>
        <textarea id="medicalHistory" name="medical_history" rows="3" placeholder="Write any allergies, diabetes, BP, or medicines taken (or write 'None')"></textarea>
      </div>
    </div>

    <div class="clauses-box" id="clausesBox">
      <p><strong>Explanation of Procedure & Risks:</strong> The doctor has explained to me the nature and purpose of the procedure, its expected benefits, available alternatives, and possible risks or complications such as pain, swelling, bleeding, infection, delayed healing, and potential injury to nearby teeth, gums, or nerves.</p>
      <p><strong>Anesthesia & Additional Treatment:</strong> I also give my consent for the administration of local anesthesia and for any additional or modified treatment deemed clinically necessary by the doctor during the course of the procedure.</p>
      <p><strong>Medical History Disclosure:</strong> I confirm that I have accurately informed the doctor about my complete medical history, known allergies, and all current medications or supplements I am taking.</p>

      <label class="checkbox-agree" for="agreeTerms">
        <input type="checkbox" id="agreeTerms">
        <span>I have read and agree to the above dental surgery consent terms.</span>
      </label>
    </div>

    <div class="form-grid">
      <div class="form-group full-width">
        <label for="patientFullName">Patient / Guardian Full Name *</label>
        <input type="text" id="patientFullName" name="patient_full_name" placeholder="Full legal name">
      </div>
      <div class="form-group full-width">
        <label for="signedFile">Upload Signed / Scanned Consent Form (PDF, JPG, PNG - Max 3MB, Optional)</label>
        <input type="file" id="signedFile" name="signed_file" accept=".pdf,.jpg,.jpeg,.png">
      </div>
    </div>

    <p id="consentFormMsg"></p>
    <button type="submit" id="submitBtn" class="btn btn-submit">Save to Google Drive &amp; Sheet</button>
  </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('consentForm');
  const formMsg = document.getElementById('consentFormMsg');
  const submitBtn = document.getElementById('submitBtn');

  const consentDateEl = document.getElementById('consentDate');
  const patientIdEl = document.getElementById('patientId');
  const patientNameEl = document.getElementById('patientName');
  const patientAgeEl = document.getElementById('patientAge');
  const doctorNameEl = document.getElementById('doctorName');
  const dentalProcedureEl = document.getElementById('dentalProcedure');
  const toothAreaEl = document.getElementById('toothArea');
  const agreeTermsEl = document.getElementById('agreeTerms');
  const clausesBoxEl = document.getElementById('clausesBox');
  const patientFullNameEl = document.getElementById('patientFullName');
  const signedFileEl = document.getElementById('signedFile');

  // =========================================================
  // VALIDATION HELPERS (Same style as appointment.js)
  // =========================================================
  const validateDate = (val) => {
    if (!val || val.trim() === '') return 'Please select a consent date.';
    return '';
  };

  const validatePatientId = (val) => {
    const trimmed = val.trim();
    if (!trimmed) return ''; // Optional field
    if (!/^[a-zA-Z0-9\-\/]+$/.test(trimmed)) {
      return 'Patient ID can only contain letters, numbers, hyphens, or slashes.';
    }
    return '';
  };

  const validatePersonName = (val, label) => {
    const trimmed = val.trim();
    if (!trimmed) return `${label} cannot be left blank.`;
    if (trimmed.length < 3) return 'Please enter at least 3 characters.';
    if (!/^[a-zA-Z\s.]+$/.test(trimmed)) {
      return `${label} can only contain letters, spaces, and dots.`;
    }
    return '';
  };

const validateAge = (val) => {
const trimmed = val.trim();
if (!trimmed) return 'Age cannot be left blank.';
const ageNum = Number(trimmed);
if (!Number.isInteger(ageNum) || ageNum < 1 || ageNum > 120) {
return 'Enter a valid age between 1 and 120 years.';
}
return '';
};
const validateRequiredText = (val, label, minLen = 2) => {
const trimmed = val.trim();
if (!trimmed) return ${label} cannot be left blank.;
if (trimmed.length < minLen) return Please enter at least ${minLen} characters.;
return '';
};
const validateCheckbox = (checked) => {
if (!checked) return 'You must agree to the dental surgery consent terms before submitting.';
return '';
};
const validateFile = (fileInput) => {
if (!fileInput || !fileInput.files || fileInput.files.length === 0) return '';
const file = fileInput.files[0];
const allowedExts = ['pdf', 'jpg', 'jpeg', 'png'];
const ext = file.name.split('.').pop().toLowerCase();
if (!allowedExts.includes(ext)) {
return 'Only PDF, JPG, and PNG files are allowed.';
}
if (file.size > 3 * 1024 * 1024) {
return 'File size must be 3 MB or less.';
}
return '';
};
const setFieldError = (inputEl, errorId, message, visualEl = null) => {
if (!inputEl) return;
let errEl = document.getElementById(errorId);
if (!errEl) {
errEl = document.createElement('small');
errEl.id = errorId;
errEl.className = 'form-error';
const anchorEl = visualEl || inputEl;
anchorEl.insertAdjacentElement('afterend', errEl);
}
errEl.innerText = message;
const borderTarget = visualEl || inputEl;
borderTarget.style.borderColor = message ? '#dc2626' : '';
};
// Clear field errors live as the user types or selects
const liveValidations = [
{ el: consentDateEl, id: 'consentDateError', fn: () => validateDate(consentDateEl.value) },
{ el: patientIdEl, id: 'patientIdError', fn: () => validatePatientId(patientIdEl.value) },
{ el: patientNameEl, id: 'patientNameError', fn: () => validatePersonName(patientNameEl.value, 'Patient name') },
{ el: patientAgeEl, id: 'patientAgeError', fn: () => validateAge(patientAgeEl.value) },
{ el: doctorNameEl, id: 'doctorNameError', fn: () => validatePersonName(doctorNameEl.value, 'Doctor name') },
{ el: dentalProcedureEl, id: 'dentalProcedureError', fn: () => validateRequiredText(dentalProcedureEl.value, 'Procedure', 2) },
{ el: toothAreaEl, id: 'toothAreaError', fn: () => validateRequiredText(toothAreaEl.value, 'Tooth / Area', 1) },
{ el: patientFullNameEl, id: 'patientFullNameError', fn: () => validatePersonName(patientFullNameEl.value, 'Patient / Guardian full name') },
{ el: signedFileEl, id: 'signedFileError', fn: () => validateFile(signedFileEl) }
];
liveValidations.forEach(({ el, id, fn }) => {
if (!el) return;
const eventName = el.type === 'file' || el.type === 'date' ? 'change' : 'input';
el.addEventListener(eventName, () => {
setFieldError(el, id, fn());
});
});
if (agreeTermsEl) {
agreeTermsEl.addEventListener('change', () => {
setFieldError(agreeTermsEl, 'agreeTermsError', validateCheckbox(agreeTermsEl.checked), clausesBoxEl);
});
}
// =========================================================
// FORM SUBMISSION VALIDATION
// =========================================================
if (form) {
form.addEventListener('submit', (e) => {
const errors = {
consentDateError: validateDate(consentDateEl.value),
patientIdError: validatePatientId(patientIdEl.value),
patientNameError: validatePersonName(patientNameEl.value, 'Patient name'),
patientAgeError: validateAge(patientAgeEl.value),
doctorNameError: validatePersonName(doctorNameEl.value, 'Doctor name'),
dentalProcedureError: validateRequiredText(dentalProcedureEl.value, 'Procedure', 2),
toothAreaError: validateRequiredText(toothAreaEl.value, 'Tooth / Area', 1),
agreeTermsError: validateCheckbox(agreeTermsEl.checked),
patientFullNameError: validatePersonName(patientFullNameEl.value, 'Patient / Guardian full name'),
signedFileError: validateFile(signedFileEl)
};
setFieldError(consentDateEl, 'consentDateError', errors.consentDateError);
setFieldError(patientIdEl, 'patientIdError', errors.patientIdError);
setFieldError(patientNameEl, 'patientNameError', errors.patientNameError);
setFieldError(patientAgeEl, 'patientAgeError', errors.patientAgeError);
setFieldError(doctorNameEl, 'doctorNameError', errors.doctorNameError);
setFieldError(dentalProcedureEl, 'dentalProcedureError', errors.dentalProcedureError);
setFieldError(toothAreaEl, 'toothAreaError', errors.toothAreaError);
setFieldError(agreeTermsEl, 'agreeTermsError', errors.agreeTermsError, clausesBoxEl);
setFieldError(patientFullNameEl, 'patientFullNameError', errors.patientFullNameError);
setFieldError(signedFileEl, 'signedFileError', errors.signedFileError);
const firstErrorKey = Object.keys(errors).find((key) => errors[key] !== '');
if (firstErrorKey) {
e.preventDefault();
if (formMsg) {
formMsg.style.color = '#dc2626';
formMsg.textContent = '⚠️ Please fix the highlighted fields above before saving.';
}
const firstErrEl = document.getElementById(firstErrorKey);
if (firstErrEl) {
firstErrEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
}
return false;
}
// Valid -> show saving message and allow normal POST to save-consent.php
if (formMsg) {
formMsg.style.color = '#0f766e';
formMsg.textContent = '⏳ Saving consent form to Google Drive & Google Sheets...';
}
if (submitBtn) {
submitBtn.disabled = true;
submitBtn.style.opacity = '0.7';
submitBtn.textContent = 'Saving...';
}
});
}
});
