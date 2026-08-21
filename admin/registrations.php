<?php

require "auth.php";

require "../config/database.php";


$sql = "
    SELECT
        r.id AS registration_id,
        s.student_id,
        s.full_name,
        s.email,
        s.phone,
        e.event_name,
        e.category,
        r.payment_amount,
        r.payment_status,
        r.payment_reference,
        r.registered_at

    FROM registrations r

    INNER JOIN students s
        ON r.student_id = s.id

    INNER JOIN events e
        ON r.event_id = e.id

    ORDER BY r.registered_at DESC
";


$result = $conn->query($sql);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Registrations</title>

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

    <h1>Student Registrations</h1>


    <table>

        <tr>

            <th>Registration ID</th>

            <th>Student ID</th>

            <th>Student Name</th>

            <th>Email</th>

            <th>Event</th>

            <th>Category</th>

            <th>Amount</th>

            <th>Payment</th>

            <th>Reference</th>

            <th>Date</th>

        </tr>


        <?php while ($row = $result->fetch_assoc()): ?>

        <tr>

            <td>
                REG<?php
                echo $row['registration_id'];
                ?>
            </td>

            <td>
                <?php
                echo htmlspecialchars(
                    $row['student_id']
                );
                ?>
            </td>

            <td>
                <?php
                echo htmlspecialchars(
                    $row['full_name']
                );
                ?>
            </td>

            <td>
                <?php
                echo htmlspecialchars(
                    $row['email']
                );
                ?>
            </td>

            <td>
                <?php
                echo htmlspecialchars(
                    $row['event_name']
                );
                ?>
            </td>

            <td>
                <?php
                echo htmlspecialchars(
                    $row['category']
                );
                ?>
            </td>

            <td>
                Rs.
                <?php
                echo number_format(
                    $row['payment_amount'],
                    2
                );
                ?>
            </td>

            <td>
                <strong>
                    <?php
                    echo htmlspecialchars(
                        $row['payment_status']
                    );
                    ?>
                </strong>
            </td>

            <td>
                <?php
                echo htmlspecialchars(
                    $row['payment_reference']
                );
                ?>
            </td>

            <td>
                <?php
                echo $row['registered_at'];
                ?>
            </td>

        </tr>

        <?php endwhile; ?>

    </table>

</div>


</body>

</html>