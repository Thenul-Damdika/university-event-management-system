<?php

session_start();

require_once "../config/database.php";

$error = "";
$success = "";

$name = "";
$email = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name =
        trim($_POST["name"] ?? "");

    $email =
        trim($_POST["email"] ?? "");

    $password =
        $_POST["password"] ?? "";

    $confirm_password =
        $_POST["confirm_password"] ?? "";


    /* =====================================================
       VALIDATION
       ===================================================== */

    if (
        empty($name) ||
        empty($email) ||
        empty($password) ||
        empty($confirm_password)
    ) {

        $error =
            "Please fill in all fields.";

    }

    elseif (
        !filter_var(
            $email,
            FILTER_VALIDATE_EMAIL
        )
    ) {

        $error =
            "Please enter a valid email address.";

    }

    elseif (
        strlen($password) < 6
    ) {

        $error =
            "Password must contain at least 6 characters.";

    }

    elseif (
        $password !== $confirm_password
    ) {

        $error =
            "Passwords do not match.";

    }

    else {


        /* =================================================
           CHECK EXISTING EMAIL
           ================================================= */

        $check = $conn->prepare(
            "SELECT id
             FROM admins
             WHERE email = ?"
        );

        $check->bind_param(
            "s",
            $email
        );

        $check->execute();

        $check->store_result();


        if ($check->num_rows > 0) {

            $error =
                "An admin account with this email already exists.";

        }

        else {


            /* =============================================
               PASSWORD HASHING
               ============================================= */

            $hashed_password =
                password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );


            /* =============================================
               INSERT ADMIN
               ============================================= */

            $stmt = $conn->prepare(
                "INSERT INTO admins
                (name, email, password)
                VALUES (?, ?, ?)"
            );

            $stmt->bind_param(
                "sss",
                $name,
                $email,
                $hashed_password
            );


            if ($stmt->execute()) {

                $success =
                    "Admin account created successfully!";

                $name = "";
                $email = "";

            }

            else {

                $error =
                    "Something went wrong. Please try again.";
            }


            $stmt->close();
        }


        $check->close();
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

    <title>
        Admin Signup | University Events
    </title>

    <link
        rel="stylesheet"
        href="../css/style.css"
    >

</head>


<body>


<div class="login-page">


    <div class="login-box">


        <h1>
            Create Admin Account
        </h1>


        <p
            style="
                text-align:center;
                color:#6b7280;
                margin-bottom:25px;
                font-size:14px;
            "
        >
            University Event Management System
        </p>


        <?php if (!empty($error)): ?>

            <div class="error-message">

                <?php
                echo htmlspecialchars($error);
                ?>

            </div>

        <?php endif; ?>


        <?php if (!empty($success)): ?>

            <div
                class="success"
                style="
                    background:#dcfce7;
                    color:#166534;
                    border:1px solid #bbf7d0;
                    padding:12px;
                    border-radius:7px;
                    margin-bottom:20px;
                    text-align:center;
                    font-size:14px;
                "
            >

                <?php
                echo htmlspecialchars($success);
                ?>

            </div>

        <?php endif; ?>


        <form
            method="POST"
            class="form"
        >


            <label for="name">
                Full Name
            </label>


            <input
                type="text"
                id="name"
                name="name"
                placeholder="Enter admin name"
                value="<?=
                    htmlspecialchars($name)
                ?>"
                required
            >


            <label for="email">
                Email Address
            </label>


            <input
                type="email"
                id="email"
                name="email"
                placeholder="admin@university.com"
                value="<?=
                    htmlspecialchars($email)
                ?>"
                required
            >


            <label for="password">
                Password
            </label>


            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter password"
                required
            >


            <label for="confirm_password">
                Confirm Password
            </label>


            <input
                type="password"
                id="confirm_password"
                name="confirm_password"
                placeholder="Confirm password"
                required
            >


            <button
                type="submit"
                class="btn"
            >
                Create Admin Account
            </button>


        </form>


        <div class="auth-footer">

            <p>
                Already have an admin account?
            </p>

            <a href="login.php">
                Login Here
            </a>

        </div>


    </div>

</div>


</body>

</html>