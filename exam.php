<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['student'])) {
    header("Location: index.php");
    exit;
}

/*
  Edgetchora Online Exam
  One Question at a Time
*/

$questions = [
    [
        "question" => "1. Which one describes a website?",
        "options" => [
            "A" => "A single picture",
            "B" => "A collection of related webpages",
            "C" => "A computer program only",
            "D" => "  keyboard"
        ],
        "answer" => "A"
    ],
    [
        "question" => "2. Which language is used to style web pages?",
        "options" => [
            "A" => "PHP",
            "B" => "CSS",
            "C" => "SQL",
            "D" => "Python"
        ],
        "answer" => "B"
    ],
    [
        "question" => "3. Which language makes web pages interactive?",
        "options" => [
            "A" => "JavaScript",
            "B" => "HTML",
            "C" => "CSS",
            "D" => "SQL"
        ],
        "answer" => "A"
    ],
    [
        "question" => "4. What does PHP stand for?",
        "options" => [
            "A" => "Personal Home Page",
            "B" => "PHP: Hypertext Preprocessor",
            "C" => "Program Home Page",
            "D" => "Private Hosting Protocol"
        ],
        "answer" => "B"
    ],
    [
        "question" => "5. Which of the following is a web browser?",
        "options" => [
            "A" => "MySQL",
            "B" => "Google Chrome",
            "C" => "PHP",
            "D" => "HTML"
        ],
        "answer" => "B"
    ]
];


// Additional questions to complete the 25-question examination.
$questions = array_merge($questions, [
    ["question" => "6. What is the main purpose of HTML?", "options" => ["A" => "Style a page", "B" => "Structure webpage content", "C" => "Store database records", "D" => "Send email"], "answer" => "B"],
    ["question" => "7. Which HTML tag creates a hyperlink?", "options" => ["A" => "<link>", "B" => "<href>", "C" => "<a>", "D" => "<url>"], "answer" => "C"],
    ["question" => "8. Which CSS property changes text color?", "options" => ["A" => "font-style", "B" => "color", "C" => "background-image", "D" => "text-align"], "answer" => "B"],
    ["question" => "9. Which symbol is commonly used to select an ID in CSS?", "options" => ["A" => ".", "B" => "*", "C" => "#", "D" => "@"], "answer" => "C"],
    ["question" => "10. Which HTML tag displays an image?", "options" => ["A" => "<image>", "B" => "<img>", "C" => "<picturefile>", "D" => "<src>"], "answer" => "B"],
    ["question" => "11. Which attribute provides alternative text for an image?", "options" => ["A" => "alt", "B" => "titleonly", "C" => "href", "D" => "name"], "answer" => "A"],
    ["question" => "12. Which language is commonly used for browser-side scripting?", "options" => ["A" => "SQL", "B" => "JavaScript", "C" => "XML", "D" => "C"], "answer" => "B"],
    ["question" => "13. Which HTML element is used for the largest heading by default?", "options" => ["A" => "<h6>", "B" => "<head>", "C" => "<h1>", "D" => "<heading>"], "answer" => "C"],
    ["question" => "14. What does URL stand for?", "options" => ["A" => "Uniform Resource Locator", "B" => "Universal Record Link", "C" => "User Routing List", "D" => "Unified Reading Language"], "answer" => "A"],
    ["question" => "15. Which SQL command retrieves data from a table?", "options" => ["A" => "GET", "B" => "OPEN", "C" => "SELECT", "D" => "READ"], "answer" => "C"],
    ["question" => "16. Which SQL command adds a new row to a table?", "options" => ["A" => "INSERT", "B" => "UPDATE", "C" => "ALTER", "D" => "SELECT"], "answer" => "A"],
    ["question" => "17. What is the purpose of a primary key?", "options" => ["A" => "Format a page", "B" => "Uniquely identify a row", "C" => "Send a message", "D" => "Change font size"], "answer" => "B"],
    ["question" => "18. Which PHP superglobal contains form data sent using POST?", "options" => ["A" => "$_GET", "B" => "$_SERVER", "C" => "$_POST", "D" => "$_FILES"], "answer" => "C"],
    ["question" => "19. Which PHP statement includes another file once?", "options" => ["A" => "require_once", "B" => "repeat", "C" => "attach", "D" => "open_once"], "answer" => "A"],
    ["question" => "20. What does HTTP mainly define?", "options" => ["A" => "A type of monitor", "B" => "Rules for web communication", "C" => "A database table", "D" => "An image format"], "answer" => "B"],
    ["question" => "21. Which is a valid email input type in HTML?", "options" => ["A" => "type='mailbox'", "B" => "type='email'", "C" => "type='letter'", "D" => "type='message'"], "answer" => "B"],
    ["question" => "22. What is responsive web design?", "options" => ["A" => "A site that adapts to screen sizes", "B" => "A site with no images", "C" => "A site only for desktop", "D" => "A database backup"], "answer" => "A"],
    ["question" => "23. Which CSS layout system is designed for one-dimensional rows or columns?", "options" => ["A" => "SQL", "B" => "Flexbox", "C" => "PHP", "D" => "FTP"], "answer" => "B"],
    ["question" => "24. Why should user input be validated on the server?", "options" => ["A" => "To make the page colorful", "B" => "Client-side checks can be bypassed", "C" => "To increase image size", "D" => "To remove the database"], "answer" => "B"],
    ["question" => "25. Which is a safer way to run SQL queries with user input in PDO?", "options" => ["A" => "Concatenate strings", "B" => "Use prepared statements", "C" => "Disable all checks", "D" => "Print the query to the page"], "answer" => "B"]
]);


$totalQuestions = count($questions);

if (!isset($_SESSION['exam_start'])) {
    $_SESSION['exam_start'] = time();
}

if (!isset($_SESSION['exam_answers'])) {
    $_SESSION['exam_answers'] = [];
}

$duration = 40 * 60;
$remaining = max(
    0,
    $duration - (time() - $_SESSION['exam_start'])
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['reset_exam'])) {
        session_destroy();
        header("Location: exam.php");
        exit;
    }

    if (isset($_POST['answers'])) {
        foreach ($_POST['answers'] as $key => $value) {
            $key = (int)$key;

            if (isset($questions[$key]) &&
                isset($questions[$key]['options'][$value])) {
                $_SESSION['exam_answers'][$key] = $value;
            }
        }
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'next') {
        $_SESSION['current_question'] =
            min($totalQuestions - 1,
                ($_SESSION['current_question'] ?? 0) + 1);
    } elseif ($action === 'previous') {
        $_SESSION['current_question'] =
            max(0, ($_SESSION['current_question'] ?? 0) - 1);
    } elseif ($action === 'submit' || $remaining <= 0) {
        // Save the result exactly once when the exam is submitted.
        if (empty($_SESSION['result_id'])) {
            $scoreToSave = 0;
            foreach ($questions as $index => $question) {
                if (
                    isset($_SESSION['exam_answers'][$index]) &&
                    $_SESSION['exam_answers'][$index] === $question['answer']
                ) {
                    $scoreToSave++;
                }
            }

            $student = $_SESSION['student'];

            // Ensure the expected results table exists in the same database used by config.php.
            $pdo->exec("CREATE TABLE IF NOT EXISTS results (
                id INT AUTO_INCREMENT PRIMARY KEY,
                full_name VARCHAR(150) NOT NULL,
                email VARCHAR(190) NOT NULL,
                gender VARCHAR(20) NOT NULL,
                score INT NOT NULL,
                total INT NOT NULL DEFAULT 25,
                submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

            try {
                $pdo->beginTransaction();
                $stmt = $pdo->prepare(
                    "INSERT INTO results (full_name, email, gender, score, total) VALUES (:name, :email, :gender, :score, :total)"
                );
                $stmt->execute([
                    ':name' => trim((string)($student['name'] ?? '')),
                    ':email' => trim((string)($student['email'] ?? '')),
                    ':gender' => trim((string)($student['gender'] ?? '')),
                    ':score' => $scoreToSave,
                    ':total' => $totalQuestions
                ]);
                $newResultId = (int)$pdo->lastInsertId();
                if ($newResultId < 1) {
                    throw new RuntimeException('The database did not return a result ID.');
                }
                $pdo->commit();
            } catch (Throwable $saveError) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                http_response_code(500);
                echo '<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Result save failed</title><body style="font-family:Arial,sans-serif;max-width:760px;margin:40px auto;padding:24px;background:#f8fafc;color:#172033"><h1>Result was not saved</h1><p>Your answers are still in this browser session. The database rejected the save request.</p><p><b>Technical message:</b> ' . htmlspecialchars($saveError->getMessage(), ENT_QUOTES, 'UTF-8') . '</p><p>Check that config.php uses database <code>edgetchora_exam</code> and that its <code>results</code> table has columns <code>full_name, email, gender, score, total, submitted_at</code>.</p><p><a href="exam.php">Return to the exam</a></p></body></html>';
                exit;
            }

            $_SESSION['score'] = $scoreToSave;
            $_SESSION['result_id'] = $newResultId;
            $_SESSION['submitted'] = true;
        }
        $_SESSION['exam_submitted'] = true;
        header("Location: result.php");
        exit;
    }

    header("Location: exam.php");
    exit;
}

$current = $_SESSION['current_question'] ?? 0;
$current = max(0, min($current, $totalQuestions - 1));

if ($remaining <= 0 && empty($_SESSION['exam_submitted'])) {
    // The timer submits the current form; this branch is a safe fallback.
    $_SESSION['exam_submitted'] = false;
}

$submitted = $_SESSION['exam_submitted'] ?? false;
$score = 0;

if ($submitted) {
    foreach ($questions as $index => $question) {
        if (
            isset($_SESSION['exam_answers'][$index]) &&
            $_SESSION['exam_answers'][$index] === $question['answer']
        ) {
            $score++;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edgetchora Online Exam</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    color: #1e293b;
}

.header {
    background: #123c69;
    color: white;
    padding: 20px;
    text-align: center;
}

.container {
    width: 92%;
    max-width: 850px;
    margin: 30px auto;
}

.exam-card {
    background: white;
    padding: 28px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

.top-info {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}
.badge {
    background: #e0f2fe;
    color: #075985;
    padding: 10px 14px;
    border-radius: 6px;
    font-weight: bold;
}

.timer {
    background: #fee2e2;
    color: #b91c1c;
    padding: 10px 14px;
    border-radius: 6px;
    font-weight: bold;
}

.progress {
    height: 8px;
    background: #e2e8f0;
    border-radius: 8px;
    margin-bottom: 25px;
    overflow: hidden;
}

.progress-bar {
    height: 100%;
    background: #2563eb;
    transition: width 0.3s;
}

.question {
    font-size: 21px;
    font-weight: bold;
    line-height: 1.6;
    margin-bottom: 20px;
}

.option {
    display: block;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    padding: 15px;
    margin: 12px 0;
    cursor: pointer;
}

.option:hover {
    background: #eff6ff;
    border-color: #2563eb;
}

.option input {
    margin-right: 10px;
}

.buttons {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    margin-top: 25px;
    flex-wrap: wrap;
}

button {
    border: none;
    padding: 13px 22px;
    border-radius: 7px;
    cursor: pointer;
    font-size: 15px;
    font-weight: bold;
}

.previous {
    background: #64748b;
    color: white;
}

.next {
    background: #2563eb;
    color: white;
}

.submit {
    background: #15803d;
    color: white;
}

button:disabled {
    opacity: 0.4;
    cursor: not-allowed;
}

.result {
    text-align: center;
    padding: 25px;
}

.result h2 {
    color: #15803d;
}

@media (max-width: 600px) {
    .exam-card {
        padding: 18px;
    }

    .question {
        font-size: 18px;
    }

    .buttons button {
        flex: 1;
    }
}
</style>
</head>

<body>

<div class="header">
    <h1>Wel Come to Edgetchora Secondary School Online Registration and Exam Form for Grade 12!.</h1>
    <p>Subject: Web Design and Development!</p>
</div>

<div class="container">
<div class="exam-card">

<?php if ($submitted): ?>

    <div class="result">
        <h2>Exam Submitted Successfully!</h2>

        <p>Your Examination has been submitted.</p>
<p>Your Result will be announced by Teacher.</p>

        
    </div>

<?php else: ?>

    <div class="top-info">
        <div class="badge">
            Question <?= $current + 1 ?> of <?= $totalQuestions ?>
        </div>

        <div class="timer">
            Time: <span id="timer">40:00</span>
        </div>
    </div>

    <div class="progress">
        <div class="progress-bar"
             style="width: <?= (($current + 1) / $totalQuestions) * 100 ?>%">
        </div>
    </div>

    <form method="post" id="examForm">

        <div class="question">
            <?= htmlspecialchars($questions[$current]['question']) ?>
        </div>

        <?php foreach ($questions[$current]['options'] as $key => $option): ?>

            <label class="option">
                <input
                    type="radio"
                    name="answers[<?= $current ?>]"
                    value="<?= $key ?>"
                    <?= (($_SESSION['exam_answers'][$current] ?? '') === $key)
                        ? 'checked' : '' ?>
                >
                <strong><?= $key ?>.</strong>
                <?= htmlspecialchars($option) ?>
            </label>

        <?php endforeach; ?>

        <div class="buttons">

            <button type="submit"
                    name="action"
                    value="previous"
                    class="previous"
                    <?= $current === 0 ? 'disabled' : '' ?>>
                Previous
            </button>

            <?php if ($current < $totalQuestions - 1): ?>

                <button type="submit"
                        name="action"
                        value="next"
                        class="next">
                    Next
                </button>

            <?php else: ?>
                <button type="submit"
                        name="action"
                        value="submit"
                        class="submit"
                        onclick="return confirm('Are you sure you want to submit the exam?')">
                    Submit Exam
                </button>

            <?php endif; ?>

        </div>
    </form>

<?php endif; ?>

</div>
</div>

<?php if (!$submitted): ?>
<script>
let remaining = <?= $remaining ?>;
let timerElement = document.getElementById("timer");
let examForm = document.getElementById("examForm");

function updateTimer() {
    let minutes = Math.floor(remaining / 60);
    let seconds = remaining % 60;

    timerElement.textContent =
        String(minutes).padStart(2, "0") + ":" +
        String(seconds).padStart(2, "0");

    if (remaining <= 0) {
        alert("Time is over! Your exam will be submitted.");
        let input = document.createElement("input");
        input.type = "hidden";
        input.name = "action";
        input.value = "submit";
        examForm.appendChild(input);
        examForm.submit();
        return;
    }

    remaining--;
}

updateTimer();
setInterval(updateTimer, 1000);
</script>
<?php endif; ?>

</body>
</html>
