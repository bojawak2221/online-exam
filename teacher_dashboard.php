 <?php
session_start();

require_once "config.php";

/* ==============================
   TEACHER LOGIN CHECK
   ============================== */

if (
    !isset($_SESSION['teacher_logged_in']) ||
    $_SESSION['teacher_logged_in'] !== true
) {
    header("Location: teacher_login.php");
    exit;
}


/* ==============================
   GET ALL STUDENT RESULTS
   ============================== */

try {
    $stmt = $pdo->query("SELECT id, full_name, email, gender, score, total, submitted_at FROM results ORDER BY submitted_at DESC");
    $results = $stmt->fetchAll();
} catch (PDOException $e) {
    http_response_code(500);
    exit('Could not load student results. Check the results table in database edgetchora_exam. Technical message: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}


/* ==============================
   TOTAL STUDENTS
   ============================== */

$totalStudents = count($results);


/* ==============================
   TOTAL SCORE
   ============================== */

$totalScore = 0;
$totalQuestions = 0;

foreach ($results as $row) {
    $totalScore += (int)$row['score'];
    $totalQuestions += (int)$row['total'];
}


/* ==============================
   CLASS AVERAGE
   ============================== */

if ($totalQuestions > 0) {
    $classAverage = ($totalScore / $totalQuestions) * 100;
} else {
    $classAverage = 0;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Teacher Dashboard - Edgetchora</title>


    <style>

        * {
            box-sizing: border-box;
        }


        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6f9;
            color: #333;
        }


        /* =========================
           HEADER
           ========================= */

        .header {
            background: #0d6efd;
            color: white;
            padding: 18px 30px;

            display: flex;
            justify-content: space-between;
            align-items: center;

            box-shadow: 0 3px 10px rgba(0,0,0,0.15);
        }


        .header h1 {
            margin: 0;
            font-size: 24px;
        }


        .header p {
            margin: 5px 0 0;
            font-size: 14px;
        }


        .logout {
            background: #dc3545;
            color: white;

            text-decoration: none;

            padding: 10px 18px;

            border-radius: 6px;

            font-weight: bold;
        }


        .logout:hover {
            background: #bb2d3b;
        }


        /* =========================
           MAIN CONTAINER
           ========================= */

        .container {
            width: 95%;
            max-width: 1400px;

            margin: 30px auto;
        }


        /* =========================
           DASHBOARD CARDS
           ========================= */

        .cards {
            display: grid;

            grid-template-columns:
                repeat(auto-fit, minmax(200px, 1fr));

            gap: 20px;

            margin-bottom: 30px;
        }


        .card {
            background: white;

            padding: 25px;

            border-radius: 12px;

            box-shadow:
                0 3px 12px rgba(0,0,0,0.08);

            text-align: center;
        }


        .card h3 {
            margin: 0 0 10px;

            color: #666;

            font-size: 16px;
        }


        .card .number {
            font-size: 30px;

            font-weight: bold;

            color: #0d6efd;
        }


        /* =========================
           ACTION BUTTONS
           ========================= */

        .actions {
            background: white;

            padding: 20px;

            border-radius: 12px;

            margin-bottom: 25px;

            box-shadow:
                0 3px 12px rgba(0,0,0,0.08);
        }


        .actions h2 {
            margin-top: 0;
        }


        .button {
            display: inline-block;

            padding: 10px 16px;

            margin-right: 8px;

            border-radius: 6px;

            text-decoration: none;

            color: white;

            font-weight: bold;
        }
.refresh {
            background: #198754;
        }


        .refresh:hover {
            background: #157347;
        }


        .excel {
            background: #20c997;
        }


        .excel:hover {
            background: #198754;
        }


        .pdf {
            background: #dc3545;
        }


        .pdf:hover {
            background: #bb2d3b;
        }


        /* =========================
           TABLE SECTION
           ========================= */

        .table-container {
            background: white;

            padding: 20px;

            border-radius: 12px;

            box-shadow:
                0 3px 12px rgba(0,0,0,0.08);

            overflow-x: auto;
        }


        .table-container h2 {
            margin-top: 0;

            margin-bottom: 20px;
        }


        table {
            width: 100%;

            border-collapse: collapse;

            min-width: 1000px;
        }


        th {
            background: #0d6efd;

            color: white;

            padding: 13px 10px;

            text-align: left;

            white-space: nowrap;
        }


        td {
            padding: 12px 10px;

            border-bottom: 1px solid #ddd;

            white-space: nowrap;
        }


        tr:hover {
            background: #f8f9fa;
        }


        /* =========================
           SCORE
           ========================= */

        .score {
            font-weight: bold;

            color: #198754;
        }


        .percentage {
            font-weight: bold;
        }


        /* =========================
           VIEW BUTTON
           ========================= */

        .view-btn {
            background: #0d6efd;

            color: white;

            text-decoration: none;

            padding: 7px 12px;

            border-radius: 5px;

            display: inline-block;
        }


        .view-btn:hover {
            background: #0b5ed7;
        }


        /* =========================
           DELETE BUTTON
           ========================= */

        .delete-btn {
            background: #dc3545;

            color: white;

            text-decoration: none;

            padding: 7px 12px;

            border-radius: 5px;

            display: inline-block;
        }


        .delete-btn:hover {
            background: #bb2d3b;
        }


        /* =========================
           EMPTY MESSAGE
           ========================= */

        .empty {
            text-align: center;

            padding: 40px;

            color: #777;

            font-size: 18px;
        }


        /* =========================
           SUCCESS MESSAGE
           ========================= */

        .success {
            background: #d1e7dd;

            color: #0f5132;

            padding: 14px;

            border-radius: 8px;

            margin-bottom: 20px;

            text-align: center;

            font-weight: bold;
        }


        /* =========================
           FOOTER
           ========================= */

        footer {
            text-align: center;

            padding: 25px;

            margin-top: 40px;

            background: #fff;

            border-top: 1px solid #ddd;

            color: #666;

            font-size: 14px;
        }


        footer strong {
            color: #333;
        }


        /* =========================
           MOBILE
           ========================= */

        @media (max-width: 700px) {

            .header {
                flex-direction: column;

                gap: 15px;

                text-align: center;
            }


            .header h1 {
                font-size: 20px;
            }


            .container {
                width: 94%;
            }


            .button {
                margin-bottom: 8px;
            }

        }

    </style>

</head>


<body>


<!-- ==============================
     HEADER
     ============================== -->

<header class="header">

    <div>
 <h1> Wel Come to Edgetchora Secondary School Online Registration and Exam Form for Grade 12!.</h1>
 <p> Subjectt: Web Design and Development !.</p>

    </div>

    <a href="logout.php"
       class="logout"
       onclick="return confirm('Are you sure you want to logout?');">

        Logout

    </a>

</header>

<!-- ==============================
     MAIN
     ============================== -->

<div class="container">


    <!-- SUCCESS MESSAGE -->

    <?php if (isset($_GET['deleted'])): ?>

        <div class="success">

            ✓ Result deleted successfully!

        </div>

    <?php endif; ?>



    <!-- ==========================
         SUMMARY CARDS
         ========================== -->

    <div class="cards">


        <div class="card">

            <h3>
                Total Students
            </h3>

            <div class="number">

                <?= $totalStudents ?>

            </div>

        </div>



        <div class="card">

            <h3>
                Total Questions
            </h3>

            <div class="number">

                25

            </div>

        </div>



        <div class="card">

            <h3>
                Class Average
            </h3>

            <div class="number">

                <?= number_format($classAverage, 1) ?>%

            </div>

        </div>



        <div class="card">

            <h3>
                Exam Status
            </h3>

            <div class="number"
                 style="color:#198754;">

                Active

            </div>

        </div>


    </div>



    <!-- ==========================
         ACTION BUTTONS
         ========================== -->

    <div class="actions">

        <h2>
            Dashboard Actions
        </h2>


        <a href="teacher_dashboard.php"
           class="button refresh">

            ↻ Refresh

        </a>


        <a href="export_excel.php"
           class="button excel">

            📊 Download Excel

        </a>


        <a href="send_invitation.php"
           class="button refresh">
            ✉ Send Invitation
        </a>

        <a href="export_pdf.php"
           class="button pdf">

            📄 Export PDF

        </a>

    </div>



    <!-- ==========================
         STUDENT RESULTS
         ========================== -->

    <div class="table-container">


        <h2>
            Student Examination Results
        </h2>


        <?php if (count($results) > 0): ?>


        <table>


            <thead>

                <tr>

                    <th>
                        #
                    </th>

                    <th>
                        Student Name
                    </th>

                    <th>
                        Email
                    </th>

                    <th>
                        Gender
                    </th>

                    <th>
                        Score
                    </th>

                    <th>
                        Total
                    </th>

                    <th>
                        Percentage
                    </th>

                    <th>
                        Submitted At
                    </th>

                    <th>
                        View Result
                    </th>

                    <th>
                        Delete
                    </th>

                </tr>

            </thead>


            <tbody>


            <?php
            $number = 1;

            foreach ($results as $row):

                $score = (int)$row['score'];

                $total = (int)$row['total'];

                if ($total > 0) {

                    $percentage =
                        ($score / $total) * 100;

                } else {

                    $percentage = 0;

                }

            ?>


                <tr>


                    <!-- NUMBER -->

                    <td>

                        <?= $number++ ?>

                    </td>



                    <!-- NAME -->

                    <td>

                        <strong>
                             <?= htmlspecialchars(
                                $row['full_name']
                            ) ?>

                        </strong>

                    </td>



                    <!-- EMAIL -->

                    <td>

                        <?= htmlspecialchars(
                            $row['email']
                        ) ?>

                    </td>



                    <!-- GENDER -->

                    <td>

                        <?= htmlspecialchars(
                            $row['gender']
                        ) ?>

                    </td>



                    <!-- SCORE -->

                    <td class="score">

                        <?= $score ?>

                    </td>



                    <!-- TOTAL -->

                    <td>

                        <?= $total ?>

                    </td>



                    <!-- PERCENTAGE -->

                    <td class="percentage">

                        <?= number_format(
                            $percentage,
                            1
                        ) ?>%

                    </td>



                    <!-- SUBMITTED AT -->

                    <td>

                        <?= htmlspecialchars(
                            $row['submitted_at']
                        ) ?>

                    </td>



                    <!-- VIEW RESULT -->

                    <td>
                       <!-- VIEW -->  
                      <a
                            href="result.php?id=<?= $row['id'] ?>"
                            class="view-btn"

                            onclick="
                                return confirm(
                                    'Are you sure you want to view this student result?'
                                );
                            "
                        >

                            View

                        </a>

                        

                    </td>



                    <!-- DELETE -->

                    <td>

                        <a
                            href="delete_result.php?id=<?= $row['id'] ?>"
                            class="delete-btn"

                            onclick="
                                return confirm(
                                    'Are you sure you want to delete this student result?'
                                );
                            "
                        >

                            Delete

                        </a>

                    </td>


                </tr>


            <?php endforeach; ?>


            </tbody>


        </table>


        <?php else: ?>


            <div class="empty">

                No student results have been submitted yet.

            </div>


        <?php endif; ?>


    </div>


</div>



<!-- ==============================
     FOOTER
     ============================== -->

<footer>

    <p>

        &copy; 2026 Edgetchora Secondary School.
        All Rights Reserved.

    </p>

    <p>

        Prepared by
        <strong>Boja Wakgari</strong>

    </p>

</footer>


</body>

</html>