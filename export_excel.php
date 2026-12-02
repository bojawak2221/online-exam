<?php

session_start();

require_once "config.php";

if (!isset($_SESSION['teacher_logged_in']) || $_SESSION['teacher_logged_in'] !== true) {
    header("Location: teacher_login.php");
    exit;
}

$stmt = $pdo->query("
    SELECT
        full_name,
        email,
        gender,
        score,
        total,
        submitted_at
    FROM results
    ORDER BY submitted_at DESC
");

$results = $stmt->fetchAll();

$filename =
    "Edgetchora_Exam_Results_" .
    date("Y-m-d_H-i-s") .
    ".csv";


header("Content-Type: text/csv; charset=UTF-8");

header(
    "Content-Disposition: attachment; filename=\"$filename\""
);

header("Pragma: no-cache");
header("Expires: 0");


$output = fopen("php://output", "w");


// UTF-8 BOM
fwrite($output, "\xEF\xBB\xBF");


/* COLUMN HEADERS */

fputcsv($output, [

    "No",
    "Student Name",
    "Email",
    "Gender",
    "Score",
    "Total",
    "Percent",
    "Submitted At"

]);


/* STUDENT DATA */

foreach ($results as $index => $student) {

    $score = (int)$student['score'];

    $total = (int)$student['total'];

    $percent = $total > 0
        ? round(($score / $total) * 100, 1)
        : 0;


    fputcsv($output, [

        $index + 1,

        $student['full_name'],

        $student['email'],

        $student['gender'],

        $score,

        $total,

        $percent . "%",

        $student['submitted_at']

    ]);

}


fclose($output);

exit;

?>