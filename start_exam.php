<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$gender = trim($_POST['gender'] ?? '');
$examPassword = (string)($_POST['exam_password'] ?? '');

// Change this password in config.php before sharing the exam link.

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $gender === '') {
    die("Please enter valid registration information. <a href='index.php'>Go back</a>");
}

require_once __DIR__ . '/config.php';
if (!defined('EXAM_PASSWORD') || !hash_equals(EXAM_PASSWORD, $examPassword)) {
    http_response_code(403);
    die("Incorrect exam password. Please contact your teacher. <a href='index.php'>Try again</a>");
}

// Start a fresh exam session for this student.
unset($_SESSION['exam_answers'], $_SESSION['current_question'], $_SESSION['exam_submitted'],
      $_SESSION['submitted'], $_SESSION['result_id'], $_SESSION['score']);
$_SESSION['student'] = [
    'name' => $name,
    'email' => $email,
    'gender' => $gender
];

$_SESSION['exam_start'] = time();

header("Location: exam.php");
exit;
?>
