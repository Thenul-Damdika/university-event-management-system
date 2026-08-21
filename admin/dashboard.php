<?php

require "auth.php";

require "../config/database.php";


/* Total events */

$result =
    $conn->query(
        "SELECT COUNT(*) AS total
         FROM events"
    );

$totalEvents =
    $result->fetch_assoc()['total'];


/* Total registrations */

$result =
    $conn->query(
        "SELECT COUNT(*) AS total
         FROM registrations"
    );

$totalRegistrations =
    $result->fetch_assoc()['total'];


/* Paid registrations */

$result =
    $conn->query(
        "SELECT COUNT(*) AS total
         FROM registrations
         WHERE payment_status = 'Paid'"
    );

$paidRegistrations =
    $result->fetch_assoc()['total'];


/* Upcoming events */

$result =
    $conn->query(
        "SELECT COUNT(*) AS total
         FROM events
         WHERE status = 'Upcoming'"
    );

$upcomingEvents =
    $result->fetch_assoc()['total'];

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Admin Dashboard</title>

    <link
        rel="stylesheet"
        href="../css/style.css"
    >

</head>

<body>


<nav class="navbar">

    <a
        href="dashboard.php"
        class="logo"
    >
        Uni<span>Events</span>
    </a>

    <div class="nav-links">

        <a href="dashboard.php">
            Dashboard
        </a>

        <a href="events.php">
            Events
        </a>

        <a href="registrations.php">
            Registrations
        </a>

        <a href="logout.php">
            Logout
        </a>

    </div>

</nav>


<div class="container">

    <h1>
        Welcome,
        <?php
        echo htmlspecialchars(
            $_SESSION['admin_name']
        );
        ?>
    </h1>


    <div class="stats">

        <div class="stat">

            <h2>
                <?php echo $totalEvents; ?>
            </h2>

            <p>Total Events</p>

        </div>


        <div class="stat">

            <h2>
                <?php echo $totalRegistrations; ?>
            </h2>

            <p>Total Registrations</p>

        </div>


        <div class="stat">

            <h2>
                <?php echo $paidRegistrations; ?>
            </h2>

            <p>Paid Registrations</p>

        </div>


        <div class="stat">

            <h2>
                <?php echo $upcomingEvents; ?>
            </h2>

            <p>Upcoming Events</p>

        </div>

    </div>


    <a
        href="events.php"
        class="btn"
    >
        Manage Events
    </a>

    <a
        href="registrations.php"
        class="btn"
    >
        View Registrations
    </a>

</div>


</body>

</html>