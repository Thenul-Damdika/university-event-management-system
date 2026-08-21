<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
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

    <title>UniEvents</title>

    <link
        rel="stylesheet"
        href="css/style.css"
    >

</head>

<body>

<nav class="navbar">

    <a href="index.php" class="logo">
        Uni<span>Events</span>
    </a>

    <div class="nav-links">

        <a href="index.php">Home</a>

        <a href="events.php">Events</a>

        <a href="admin/login.php">
            Organizer Login
        </a>

    </div>

</nav>

<div class="container"></div>