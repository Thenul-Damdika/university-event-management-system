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

        $error = "Please enter email and password.";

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

    <title>Organizer Login</title>

    <link
        rel="stylesheet"
        href="../css/style.css"
    >

</head>

<body>

<div class="login-box">

    <h1>Organizer Login</h1>

    <br>

    <?php if ($error): ?>

        <p style="color:red;">
            <?php
            echo htmlspecialchars($error);
            ?>
        </p>

        <br>

    <?php endif; ?>


    <form
        method="POST"
        class="form"
    >

        <label>Email</label>

        <input
            type="email"
            name="email"
            required
        >


        <label>Password</label>

        <input
            type="password"
            name="password"
            required
        >


        <button
            type="submit"
            class="btn"
        >
            Login
        </button>

    </form>

</div>

</body>

</html>