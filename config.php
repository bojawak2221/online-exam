<?php
// Database configuration
$host = "localhost";
$db   = "edgetchora_exam";
$user = "root";
$pass = "";
$charset = "utf8mb4";

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("Database connection failed. Check config.php and MySQL.");
}

// Exam access password - share this only with your students. Change it before use.
define("EXAM_PASSWORD", "Echora@2026");

// Teacher login - CHANGE THESE before using online.
define("TEACHER_USERNAME", "Teacher");
define("TEACHER_PASSWORD", "Nimo2280@!");
?>


