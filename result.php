<?php
session_start();
require_once "config.php";

$isTeacher = isset($_SESSION["teacher_logged_in"]) && $_SESSION["teacher_logged_in"] === true;
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if ($isTeacher && $id) {
    $stmt = $pdo->prepare("SELECT id, full_name, email, gender, score, total, submitted_at FROM results WHERE id = ?");
    $stmt->execute([$id]);
    $result = $stmt->fetch();
} elseif (!$isTeacher && !empty($_SESSION["result_id"]) && !empty($_SESSION["student"])) {
    $stmt = $pdo->prepare("SELECT id, full_name, email, gender, score, total, submitted_at FROM results WHERE id = ?");
    $stmt->execute([(int)$_SESSION["result_id"]]);
    $result = $stmt->fetch();
} else {
    header("Location: " . ($isTeacher ? "teacher_dashboard.php" : "index.php"));
    exit;
}

if (!$result) {
    http_response_code(404);
    exit("No result found.");
}
$score = (int)$result["score"];
$total = (int)$result["total"];
$percent = $total > 0 ? round(($score / $total) * 100, 1) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Result - Edgetchora</title>
<style>
*{box-sizing:border-box}body{font-family:Arial,sans-serif;background:#f1f5f9;padding:20px;margin:0;color:#1e293b}.card{max-width:650px;margin:40px auto;background:#fff;padding:30px;border-radius:14px;box-shadow:0 8px 28px #0f172a18}.score{font-size:42px;color:#166534;font-weight:bold;text-align:center;margin:18px}.row{padding:12px 4px;border-bottom:1px solid #e2e8f0;overflow-wrap:anywhere}.actions{text-align:center;margin-top:25px}.btn{display:inline-block;padding:11px 16px;background:#1976d2;color:#fff;text-decoration:none;border-radius:7px;margin:5px}.muted{text-align:center;color:#64748b}.result-title{text-align:center;color:#0f766e}
</style>
</head>
<body>
<div class="card">
<h1 class="result-title"><?= $isTeacher ? "Student Result" : "Exam Result" ?></h1>
<p class="muted">Edgetchora Secondary School Online Examination</p>
<div class="row"><b>Name:</b> <?= htmlspecialchars($result["full_name"], ENT_QUOTES, "UTF-8") ?></div>
<div class="row"><b>Email:</b> <?= htmlspecialchars($result["email"], ENT_QUOTES, "UTF-8") ?></div>
<div class="row"><b>Gender:</b> <?= htmlspecialchars($result["gender"], ENT_QUOTES, "UTF-8") ?></div>
<div class="row"><b>Submitted:</b> <?= htmlspecialchars($result["submitted_at"], ENT_QUOTES, "UTF-8") ?></div>
<p style="text-align:center">Your Score</p>
<div class="score"><?= $score ?>/<?= $total ?></div>
<p style="text-align:center;font-weight:bold"><?= $percent ?>%</p>
<div class="actions">
<?php if ($isTeacher): ?>
<a class="btn" href="teacher_dashboard.php">← Teacher Dashboard</a>
<a class="btn" href="logout.php">Logout</a>
<?php else: ?>
<a class="btn" href="finish.php" onclick="return confirm('Return to the registration page? Your result is already saved.');">Finish</a>
<?php endif; ?>
</div>
</div>
</body>
</html>
