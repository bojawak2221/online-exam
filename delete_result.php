<?php

session_start();

require_once "config.php";

if (
    !isset($_SESSION['teacher_logged_in']) ||
    $_SESSION['teacher_logged_in'] !== true
) {

    header("Location: teacher_login.php");

    exit;
}


/* Check ID */

if (
    !isset($_GET['id']) ||
    !is_numeric($_GET['id'])
) {

    header("Location: teacher_dashboard.php");

    exit;
}


$id = intval($_GET['id']);


/* Delete result */

$stmt = $pdo->prepare(
    "DELETE FROM results WHERE id = ?"
);

$stmt->execute([$id]);


/* Back to dashboard */

header(
    "Location: teacher_dashboard.php?deleted=1"
);

exit;

?>