<?php
session_start();

if (isset($_SESSION['student'])) {
    header("Location: exam.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Edgetchora Secondary School - Online Examination</title>

<style>

/* =========================
   GENERAL PAGE
========================= */

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 0;

    font-family: Arial, Helvetica, sans-serif;

    background: #ffffff;

    color: #172033;
}


/* =========================
   HEADER
========================= */

.header {
    width: 100%;

    padding: 15px 30px 10px;

    text-align: center;

    border-bottom: 5px solid #168c45;

    position: relative;
}


/* LOGO */

.logo {
    position: absolute;

    left: 45px;

    top: 15px;

    width: 125px;

    height: 125px;

    object-fit: contain;
}


/* GOVERNMENT TITLE */

.header h1 {

    margin: 5px 0;

    font-size: 30px;

    font-weight: 800;

    color: #164a8b;

    text-transform: uppercase;
}

.header h2 {

    margin: 4px 0;

    font-size: 25px;

    font-weight: 800;

    color: #168c45;

    text-transform: uppercase;
}

.header h3 {

    margin: 4px 0;

    font-size: 22px;

    color: #168c45;

    font-weight: 700;

    text-transform: uppercase;
}


/* =========================
   WELCOME TITLE
========================= */

.welcome {

    max-width: 1150px;

    margin: 15px auto;

    padding: 18px;

    background: #0757a8;

    color: white;

    border-radius: 10px;

    text-align: center;

    font-size: 24px;

    font-weight: bold;

    box-shadow: 0 3px 8px rgba(0,0,0,0.15);
}


/* =========================
   SUBJECT + TIME
========================= */

.exam-info {

    max-width: 1000px;

    margin: 10px auto;

    display: flex;

    justify-content: center;

    align-items: center;

    gap: 80px;

    font-size: 20px;

    font-weight: bold;

    color: #0757a8;
}

.exam-info span {
    display: inline-block;
}


/* =========================
   TIMER
========================= */

.timer-box {

    width: fit-content;

    margin: 10px auto 20px;

    padding: 12px 28px;

    border: 2px solid #20a45a;

    border-radius: 8px;

    background: #f1fff6;

    color: #168c45;

    font-size: 22px;

    font-weight: bold;
}


/* =========================
   MAIN CONTENT
========================= */

.main {

    max-width: 1150px;

    margin: auto;

    padding: 0 20px 30px;
}


/* =========================
   INSTRUCTION BOX
========================= */

.instructions {

    background: #f4faff;

    border: 2px solid #b9dcff;

    border-radius: 10px;

    padding: 20px 35px;

    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
}

.instructions h2 {

    color: #0757a8;

    margin-top: 0;

    font-size: 25px;
}

.instructions ol {

    margin-top: 10px;

    padding-left: 25px;

    line-height: 1.65;

    font-size: 17px;
}


/* =========================
   REGISTRATION
========================= */

.registration-title {

    margin-top: 25px;

    color: #0757a8;

    font-size: 20px;

    font-weight: bold;
}


.form-row {

    display: flex;

    align-items: center;

    margin-top: 12px;

    gap: 15px;
}

.form-row label {

    width: 180px;

    font-size: 17px;

    font-weight: bold;
}

.form-row input,
.form-row select {

    flex: 1;

    padding: 13px;

    border: 2px solid #c8dff4;

    border-radius: 7px;

    font-size: 16px;

    outline: none;
}

.form-row input:focus,
.form-row select:focus {

    border-color: #0757a8;
}


/* =========================
   START BUTTON
========================= */

.start-button {

    display: block;

    width: 300px;

    margin: 25px auto 5px;

    padding: 14px;

    background: #0757a8;

    color: white;

    border: none;

    border-radius: 7px;

    font-size: 18px;

    font-weight: bold;

    cursor: pointer;

    transition: 0.2s;
}

.start-button:hover {

    background: #063f7b;

    transform: translateY(-1px);
}
/* =========================
   EXAM PASSWORD MODAL
========================= */
.password-modal[hidden] { display: none !important; }
.password-modal {
    position: fixed;
    inset: 0;
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 18px;
    background: rgba(15, 23, 42, 0.68);
}
.password-modal-card {
    width: 100%;
    max-width: 440px;
    padding: 25px;
    border-radius: 14px;
    background: #fff;
    box-shadow: 0 18px 55px rgba(0,0,0,.28);
}
.password-modal-card h2 { margin: 0 0 10px; color: #0757a8; font-size: 23px; }
.password-modal-card p { line-height: 1.5; }
.password-modal-card label { display: block; margin: 16px 0 7px; font-weight: bold; }
.password-modal-card input {
    width: 100%;
    padding: 13px;
    border: 2px solid #c8dff4;
    border-radius: 7px;
    font-size: 16px;
}
.password-modal-actions { display: flex; gap: 10px; margin-top: 20px; }
.password-modal-actions button {
    flex: 1;
    padding: 12px 10px;
    border: 0;
    border-radius: 7px;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
}
.cancel-button { background: #e8edf3; color: #172033; }
.confirm-button { background: #0757a8; color: white; }
.password-error { color: #b42318; font-weight: bold; margin-bottom: 0; }

/* =========================
   TEACHER LOGIN
========================= */

.teacher-login {

    text-align: center;

    margin-top: 15px;
}

.teacher-login a {

    color: #0757a8;

    font-weight: bold;

    text-decoration: none;
}


/* =========================
   FOOTER
========================= */

.footer {

    margin-top: 20px;

    padding: 25px;

    text-align: center;

    color: #0757a8;

    font-size: 20px;

    font-style: italic;

    font-weight: bold;

    border-top: 8px solid #168c45;
}


/* =========================
   MOBILE
========================= */

@media (max-width: 800px) {

    .header {
        padding: 15px;
    }

    .logo {

        position: static;

        display: block;

        margin: auto;

        width: 95px;

        height: 95px;
    }

    .header h1 {
        font-size: 20px;
    }

    .header h2 {
        font-size: 17px;
    }

    .header h3 {
        font-size: 15px;
    }

    .welcome {
        margin: 12px;

        font-size: 18px;
    }

    .exam-info {

        flex-direction: column;

        gap: 10px;

        font-size: 17px;
    }

    .instructions {

        padding: 15px;
    }

    .form-row {

        flex-direction: column;

        align-items: stretch;

        gap: 5px;
    }

    .form-row label {

        width: 100%;
    }

    .start-button {

        width: 100%;
    }

}

</style>

</head>


<body>


<!-- =========================
     HEADER
========================= -->

<header class="header">
<h1>WAAJJIRA BARNOOTA BULCHIINSA KUTAA MAGAALAA LAMMII KURATTI MANA BARUMSAA WALIIGALA SADARKAA 2FFAA IDGAT CORRAA.</h1>
<h2>LEMI KURA SUB-CITY,ADMINISTRATION EDUCATION OFFICE EDGETCHORA COMPREHENSIVE SECONDARY SCHOOL.</h2>
</header>
<!-- =========================
     WELCOME
========================= -->
<div class="welcome">
Welcome To Edgetchora Secondary School
Online Registration and Exam Form for Grade 12!

</div>

<!-- =========================
     EXAM INFORMATION
========================= -->

<div class="exam-info">

<span>
🌐 Web Design and Development
</span>

<span>
⏱ Time Allowed: 40:00 min
</span>

</div>


<!-- =========================
     TIMER
========================= -->

<div class="timer-box">

⏱ Time Left:
<span id="timer">40:00</span>

</div>


<!-- =========================
     MAIN
========================= -->

<main class="main">


<!-- =========================
     INSTRUCTIONS
========================= -->

<section class="instructions">

<h2>📋 Read the Exam Instructions Carefully</h2>
<ol>
<li>Write your full name and email correctly.</li>
<li>Read all questions carefully before answering.</li>
<li>Choose only one answer for each question.</li>
<li>All questions carry equal marks.</li>
<li>Do not refresh or close the browser during the exam.</li>
<li>Click the Submit button after completing the exam.</li>
<li>Use the Save button if you want to save your progress.</li>
<li>Click Exit only if you want to reset and leave the form.</li>
<li>Cheating or copying is strictly prohibited.</li>
<li>Make sure all required fields are completed before submission.</li>
</ol>
<!-- =========================
     REGISTRATION
========================= -->

<div class="registration-title">

ℹ️ Online Registration Information:

</div>


<form
    action="start_exam.php"
    method="POST"
>


<!-- FULL NAME -->

<div class="form-row">

<label for="name">Full Name:</label>
<input
    type="text"
    id="name"
    name="name"
    placeholder="Enter your full name"
    required
>

</div>

<!-- EMAIL -->

<div class="form-row">

<label for="email">
Email Address:
</label>

<input
    type="email"
    id="email"
    name="email"
    placeholder="Enter your email address"
    required
>

</div>


<!-- GENDER -->

<div class="form-row">

<label for="gender">
Gender:
</label>

<select
    id="gender"
    name="gender"
    required
>
<option value="">
-- Select Gender --
</option>

<option value="Male">
Male
</option>

<option value="Female">
Female
</option>

<option value="Other">
Other
</option>

</select>

</div>

<!-- PASSWORD IS REQUESTED ONLY AFTER THE STUDENT CLICKS EXAM -->
<input type="hidden" id="exam_password" name="exam_password" value="">

<button
    type="button"
    id="showPasswordModal"
    class="start-button"
>
🚀 Exam
</button>

<!-- EXAM PASSWORD DIALOG -->
<div id="examPasswordModal" class="password-modal" hidden>
    <div class="password-modal-card" role="dialog" aria-modal="true" aria-labelledby="passwordModalTitle">
        <h2 id="passwordModalTitle">Enter Exam Password</h2>
        <p>Please enter the password provided by your teacher to start the exam.</p>
        <label for="exam_password_prompt">Exam Password:</label>
        <input
            type="password"
            id="exam_password_prompt"
            placeholder="Enter exam password"
            autocomplete="off"
            maxlength="100"
        >
        <p id="passwordPromptError" class="password-error" hidden>Please enter the exam password.</p>
        <div class="password-modal-actions">
            <button type="button" id="cancelPasswordModal" class="cancel-button">Cancel</button>
            <button type="button" id="confirmExamPassword" class="confirm-button">Continue to Exam</button>
        </div>
    </div>
</div>

</form>


<!-- TEACHER LOGIN -->

<div class="teacher-login">

<a href="teacher_login.php">
👨‍🏫 Teacher Login
</a>

</div>


</section>

</main>


<!-- =========================
     FOOTER
========================= -->
</form>

    <footer class="footer">
        <p>&copyRight; 2026 Edgetchora Secondary School. All Rights Reserved.</p>
        <p>Prepared by <strong>Boja Wakgari!</strong></p>
    </footer>

<!-- =========================
     TIMER SCRIPT
========================= -->

<script>
// Ask for the exam password only after the student clicks the Exam button.
const registrationForm = document.querySelector('form[action="start_exam.php"]');
const showPasswordModalButton = document.getElementById('showPasswordModal');
const examPasswordModal = document.getElementById('examPasswordModal');
const examPasswordPrompt = document.getElementById('exam_password_prompt');
const examPasswordHidden = document.getElementById('exam_password');
const passwordPromptError = document.getElementById('passwordPromptError');
const confirmExamPasswordButton = document.getElementById('confirmExamPassword');
const cancelPasswordModalButton = document.getElementById('cancelPasswordModal');

showPasswordModalButton.addEventListener('click', function () {
    // Check name, email, and gender before showing the password dialog.
    if (!registrationForm.reportValidity()) return;
    examPasswordPrompt.value = '';
    passwordPromptError.hidden = true;
    examPasswordModal.hidden = false;
    examPasswordPrompt.focus();
});

cancelPasswordModalButton.addEventListener('click', function () {
    examPasswordModal.hidden = true;
    examPasswordPrompt.value = '';
    showPasswordModalButton.focus();
});

confirmExamPasswordButton.addEventListener('click', function () {
    const enteredPassword = examPasswordPrompt.value;
    if (!enteredPassword.trim()) {
        passwordPromptError.hidden = false;
        examPasswordPrompt.focus();
        return;
    }
    examPasswordHidden.value = enteredPassword;
    confirmExamPasswordButton.disabled = true;
    confirmExamPasswordButton.textContent = 'Checking...';
    registrationForm.requestSubmit();
});

examPasswordPrompt.addEventListener('keydown', function (event) {
    if (event.key === 'Enter') {
        event.preventDefault();
        confirmExamPasswordButton.click();
    }
    if (event.key === 'Escape') {
        cancelPasswordModalButton.click();
    }
});

let time = 40 * 60;

const timer = document.getElementById("timer");


const countdown = setInterval(function () {

    let minutes = Math.floor(time / 60);

    let seconds = time % 60;


    seconds = seconds < 10
        ? "0" + seconds
        : seconds;


    timer.textContent =
        minutes + ":" + seconds;


    if (time <= 0) {

        clearInterval(countdown);

        alert(
            "Registration time has ended."
        );

    }


    time--;

}, 1000);

</script>


</body>

</html>