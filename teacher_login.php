<?php
session_start();

require_once "config.php";
if (
    isset($_SESSION['teacher_logged_in']) &&
    $_SESSION['teacher_logged_in'] === true
) {
    header("Location: teacher_dashboard.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST['username'] ?? "");
    $password = $_POST['password'] ?? "";

    if (
        $username === TEACHER_USERNAME &&
        $password === TEACHER_PASSWORD
    ) {

        /* Session sirrii */
        $_SESSION['teacher_logged_in'] = true;
        $_SESSION['teacher_username'] = $username;

        header("Location: teacher_dashboard.php");
        exit;

    } else {

        $error = "Invalid username or password.";

    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Teacher Login</title>

    <style>

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;

            display: flex;
            justify-content: center;
            align-items: center;

            min-height: 100vh;
        }

        .login-box {
            width: 90%;
            max-width: 400px;

            background: white;

            padding: 35px;

            border-radius: 15px;

            box-shadow:
                0 5px 20px rgba(0,0,0,0.15);
        }

        h1 {
            text-align: center;
            color: #0d6efd;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;

            border: 1px solid #ccc;
            border-radius: 7px;

            font-size: 15px;
        }

        button {
            width: 100%;

            margin-top: 25px;

            padding: 12px;

            border: none;

            border-radius: 7px;

            background: #0d6efd;

            color: white;

            font-size: 16px;

            font-weight: bold;

            cursor: pointer;
        }

        button:hover {
            background: #0b5ed7;
        }

        .error {
            background: #f8d7da;
            color: #842029;

            padding: 12px;

            border-radius: 7px;

            text-align: center;

            margin-bottom: 15px;
        }

        .footer {
            text-align: center;

            margin-top: 25px;

            color: #777;

            font-size: 13px;
        }

    </style>

</head>

<body>

<div class="login-box">

    <h1>Teacher Login</h1>

    <?php if ($error !== ""): ?>

        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>

    <?php endif; ?>


    <form method="POST" action="">

        <label for="username">
            Username
        </label>

        <input
            type="text"
            id="username"
            name="username"
            required
            autocomplete="username"
        >


        <label for="password">
            Password
        </label>

        <input
            type="password"
            id="password"
            name="password"
            required
            autocomplete="current-password"
        >


        <button type="submit">
            Login
        </button>

    </form>


    <div class="footer">

        <p>
            &copy; 2026 Edgetchora Secondary School.
        </p>

        <p>
            Prepared by <strong>Boja Wakgari!</strong>
        </p>

    </div>

</div>

</body>

</html>