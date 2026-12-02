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


$totalStudents = count($results);

$totalScore = 0;

foreach ($results as $student) {

    $totalScore += (int)$student['score'];

}


$average = $totalStudents > 0
    ? round($totalScore / $totalStudents, 2)
    : 0;

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Edgetchora Examination Results</title>

<style>

body {

    font-family: Arial, sans-serif;

    margin: 30px;

    color: #111;

}


h1 {

    text-align: center;

    margin-bottom: 5px;

}


.subtitle {

    text-align: center;

    font-size: 18px;

}


.summary {

    margin: 20px 0;

    padding: 15px;

    border: 1px solid #999;

}


table {

    width: 100%;

    border-collapse: collapse;

}


th {

    background: #ddd;

}


th,
td {

    border: 1px solid #777;

    padding: 8px;

    text-align: left;

}


.buttons {

    text-align: center;

    margin: 20px;

}


button {

    padding: 10px 20px;

    margin: 5px;

    cursor: pointer;

}


@media print {

    .buttons {

        display: none;

    }

    @page {

        size: A4 landscape;

        margin: 10mm;

    }

}

</style>

</head>


<body>


<div class="buttons">

<button onclick="window.print()">

🖨 Print / Save PDF

</button>


<button onclick="window.close()">

❌ Close

</button>

</div>


<h1>Edgetchora Secondary School</h1>


<div class="subtitle">

Online Examination Results

</div>


<div class="summary">

<b>Total Students:</b>

<?= $totalStudents ?>

&nbsp;&nbsp;&nbsp;


<b>Total Marks:</b>

25

&nbsp;&nbsp;&nbsp;


<b>Average Score:</b>

<?= $average ?>/25

</div>


<table>

<tr>

<th>No</th>

<th>Student Name</th>

<th>Email</th>

<th>Gender</th>

<th>Score</th>

<th>Percent</th>

<th>Submitted At</th>

</tr>


<?php foreach ($results as $i => $student): ?>


<?php

$score = (int)$student['score'];

$total = (int)$student['total'];

$percent = $total > 0

    ? round(($score / $total) * 100, 1)

    : 0;

?>


<tr>

<td>
<?= $i + 1 ?>
</td>

<td>
<?= htmlspecialchars($student['full_name']) ?>
</td>

<td>
<?= htmlspecialchars($student['email']) ?>
</td>

<td>
<?= htmlspecialchars($student['gender']) ?>
</td>

<td>
<?= $score ?>/<?= $total ?>
</td>

<td>
<?= $percent ?>%
</td>

<td>
<?= htmlspecialchars($student['submitted_at']) ?>
</td>

</tr>


<?php endforeach; ?>


</table>


<script>

window.onload = function() {

    setTimeout(function() {

        window.print();

    }, 500);

};

</script>


</body>

</html>