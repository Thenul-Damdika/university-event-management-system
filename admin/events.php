<?php

require "auth.php";

require "../config/database.php";


$result = $conn->query(
    "SELECT *
     FROM events
     ORDER BY event_date ASC, event_time ASC"
);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Manage Events</title>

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

    <h1>Manage Events</h1>

    <br>

    <a
        href="add-event.php"
        class="btn"
    >
        + Add New Event
    </a>


    <table>

        <tr>

            <th>ID</th>

            <th>Event</th>

            <th>Category</th>

            <th>Date</th>

            <th>Venue</th>

            <th>Fee</th>

            <th>Seats</th>

            <th>Status</th>

            <th>Actions</th>

        </tr>


        <?php while ($event = $result->fetch_assoc()): ?>

        <tr>

            <td>
                <?php echo $event['id']; ?>
            </td>

            <td>
                <?php
                echo htmlspecialchars(
                    $event['event_name']
                );
                ?>
            </td>

            <td>
                <?php
                echo htmlspecialchars(
                    $event['category']
                );
                ?>
            </td>

            <td>
                <?php
                echo $event['event_date'];
                ?>
            </td>

            <td>
                <?php
                echo htmlspecialchars(
                    $event['venue']
                );
                ?>
            </td>

            <td>
                Rs.
                <?php
                echo number_format(
                    $event['ticket_fee'],
                    2
                );
                ?>
            </td>

            <td>
                <?php
                echo $event['available_seats'];
                ?>
            </td>

            <td>
                <?php
                echo $event['status'];
                ?>
            </td>

            <td>

                <a
                    href="edit-event.php?id=<?php echo $event['id']; ?>"
                >
                    Edit
                </a>

                |

                <a
                    href="delete-event.php?id=<?php echo $event['id']; ?>"
                    onclick="return confirm('Are you sure you want to delete this event?');"
                >
                    Delete
                </a>

            </td>

        </tr>

        <?php endwhile; ?>

    </table>

</div>

</body>

</html>