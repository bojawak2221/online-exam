<?php
session_start();
// The current exam.php saves the score and database result on submission.
if (empty($_SESSION['student'])) {
    header("Location: index.php");
} elseif (!empty($_SESSION['result_id'])) {
    header("Location: result.php");
} else {
    header("Location: exam.php");
}
exit;
