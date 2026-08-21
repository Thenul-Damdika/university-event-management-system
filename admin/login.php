<?php

session_start();

require "../config/database.php";


$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email =
        trim($_POST['email'] ?? '');

    $password =
        $_POST['password'] ?? '';


    if (
        $email === "" ||
        $password === ""
    ) {

        $error =
            "Please enter email and password.";

    } else {

        $stmt = $conn->prepare(
            "SELECT *
             FROM admins
             WHERE email = ?"
        );

        $stmt->bind_param(
            "s",
            $email
        );

        $stmt->execute();

        $result =
            $stmt->get_result();

        $admin =
            $result->fetch_assoc();


        if (
            $admin &&
            password_verify(
                $password,
                $admin['password']
            )
        ) {

            $_SESSION['admin_id'] =
                $admin['id'];

            $_SESSION['admin_name'] =
                $admin['name'];

            header(
                "Location: dashboard.php"
            );

            exit;

        } else {

            $error =
                "Invalid email or password.";
        }

        $stmt->close();
    }
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Organizer Login | University Events</title>

    <link
        rel="stylesheet"
        href="../css/style.css"
    >

</head>

<body>


<div class="login-page">


    <div class="login-box">


        <h1>
            Organizer Login
        </h1>


        <?php if ($error): ?>

            <div class="error-message">

                <?php
                echo htmlspecialchars($error);
                ?>

            </div>

        <?php endif; ?>


        <form
            method="POST"
            class="form"
        >


            <label for="email">
                Email Address
            </label>


            <input
                type="email"
                id="email"
                name="email"
                placeholder="Enter your email"
                required
            >


            <label for="password">
                Password
            </label>


            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter your password"
                required
            >


            <button
                type="submit"
                class="btn"
            >
                Login
            </button>


        </form>

        <div class="auth-footer">

<p>
    Don't have an admin account?
</p>

<a href="signup.php">
    Create Admin Account
</a>

<div class="back-home">
    <a href="../index.php">
        ← Back to Home
    </a>
</div>

</div>


    </div>

</div>


</body>

</html>