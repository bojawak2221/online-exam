<?php
session_start();
// Preserve the saved database result, but clear this student's active exam session.
unset(
    $_SESSION['student'],
    $_SESSION['exam_start'],
    $_SESSION['exam_answers'],
    $_SESSION['current_question'],
    $_SESSION['exam_submitted'],
    $_SESSION['submitted'],
    $_SESSION['result_id'],
    $_SESSION['score']
);
header("Location: index.php");
exit;
