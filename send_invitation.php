<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['teacher_logged_in']) || $_SESSION['teacher_logged_in'] !== true) {
    header("Location: teacher_login.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $studentName = trim($_POST['student_name']);
    $studentEmail = trim($_POST['student_email']);

    if ($studentName == "" || $studentEmail == "") {

        $message = "Please enter student name and email.";

    } elseif (!filter_var($studentEmail, FILTER_VALIDATE_EMAIL)) {

        $message = "Invalid email address.";

    } else {

        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $examLink = $scheme . '://' . $host . '/edgetchora_online_exam/';

        $subject = "Edgetchora Online Examination Invitation";

        $body = "
Hello $studentName,

You are invited to take the Edgetchora Secondary School Online Examination.

Please click the link below to start your examination:

$examLink

Thank you.

Edgetchora Secondary School
";

        $headers = "From: Edgetchora Secondary School\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        if (mail($studentEmail, $subject, $body, $headers)) {

            $message = "Exam invitation sent successfully to $studentEmail";

        } else {

            $message = "Email could not be sent. Check your email/SMTP configuration.";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Send Exam Invitation</title>

<style>

body {
    font-family: Arial, sans-serif;
    background: #f2f4f7;
    padding: 30px;
}

.container {
    max-width: 600px;
    margin: auto;
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 0 10px #ccc;
}

h1 {
    text-align: center;
}

label {
    display: block;
    margin-top: 15px;
    font-weight: bold;
}

input {
    width: 100%;
    padding: 12px;
    margin-top: 5px;
    box-sizing: border-box;
}

button {
    width: 100%;
    margin-top: 20px;
    padding: 12px;
    background: #1976d2;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
}

button:hover {
    background: #125ca1;
}

.message {
    margin-top: 20px;
    padding: 12px;
    background: #e3f2fd;
}

.back {
    display: block;
    margin-top: 20px;
    text-align: center;
}

</style>

</head>

<body>

<div class="container">

<h1>📧 Send Exam Invitation</h1>

<?php if ($message != ""): ?>

<div class="message">
<?= htmlspecialchars($message) ?>
</div>

<?php endif; ?>

<form method="POST">

<label>Student Name</label>

<input
    type="text"
    name="student_name"
    placeholder="Enter student name"
    required
>


<label>Student Email</label>

<input
    type="email"
    name="student_email"
    placeholder="student@gmail.com"
    required
>


<button type="submit">
📧 Send Exam Invitation
</button>

</form>

<a class="back"
   href="teacher_dashboard.php">

← Back to Teacher Dashboard

</a>

</div>

</body>

</html>