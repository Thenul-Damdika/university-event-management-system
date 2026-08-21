<?php

require "auth.php";

require "../config/database.php";


$id = intval($_GET['id'] ?? 0);


$stmt = $conn->prepare(
    "SELECT * FROM events WHERE id = ?"
);

$stmt->bind_param(
    "i",
    $id
);

$stmt->execute();

$result = $stmt->get_result();

$event = $result->fetch_assoc();


if (!$event) {

    die("Event not found.");

}


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $event_name = trim($_POST['event_name']);
    $category = $_POST['category'];
    $description = trim($_POST['description']);
    $organizer = trim($_POST['organizer']);
    $department = trim($_POST['department']);
    $event_date = $_POST['event_date'];
    $event_time = $_POST['event_time'];
    $venue = trim($_POST['venue']);
    $ticket_fee = floatval($_POST['ticket_fee']);
    $available_seats = intval($_POST['available_seats']);
    $status = $_POST['status'];


    $update = $conn->prepare(
        "UPDATE events
         SET
            event_name = ?,
            category = ?,
            description = ?,
            organizer = ?,
            department = ?,
            event_date = ?,
            event_time = ?,
            venue = ?,
            ticket_fee = ?,
            available_seats = ?,
            status = ?
         WHERE id = ?"
    );


    $update->bind_param(
        "ssssssssdisi",
        $event_name,
        $category,
        $description,
        $organizer,
        $department,
        $event_date,
        $event_time,
        $venue,
        $ticket_fee,
        $available_seats,
        $status,
        $id
    );


    $update->execute();


    header("Location: events.php");

    exit;
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Edit Event</title>

    <link
        rel="stylesheet"
        href="../css/style.css"
    >

</head>

<body>


<div class="container">

    <h1>Edit Event</h1>

    <br>


    <form
        method="POST"
        class="form"
    >

        <label>Event Name</label>

        <input
            type="text"
            name="event_name"
            value="<?php echo htmlspecialchars($event['event_name']); ?>"
            required
        >


        <label>Category</label>

        <select name="category">

            <option
                value="Academic"
                <?php
                echo $event['category'] === 'Academic'
                    ? 'selected'
                    : '';
                ?>
            >
                Academic
            </option>

            <option
                value="Sports"
                <?php
                echo $event['category'] === 'Sports'
                    ? 'selected'
                    : '';
                ?>
            >
                Sports
            </option>

            <option
                value="Entertainment"
                <?php
                echo $event['category'] === 'Entertainment'
                    ? 'selected'
                    : '';
                ?>
            >
                Entertainment
            </option>

        </select>


        <label>Description</label>

        <textarea name="description"><?php
            echo htmlspecialchars(
                $event['description']
            );
        ?></textarea>


        <label>Organizer</label>

        <input
            type="text"
            name="organizer"
            value="<?php echo htmlspecialchars($event['organizer']); ?>"
            required
        >


        <label>Department</label>

        <input
            type="text"
            name="department"
            value="<?php echo htmlspecialchars($event['department']); ?>"
            required
        >


        <label>Date</label>

        <input
            type="date"
            name="event_date"
            value="<?php echo $event['event_date']; ?>"
            required
        >


        <label>Time</label>

        <input
            type="time"
            name="event_time"
            value="<?php echo $event['event_time']; ?>"
            required
        >


        <label>Venue</label>

        <input
            type="text"
            name="venue"
            value="<?php echo htmlspecialchars($event['venue']); ?>"
            required
        >


        <label>Ticket Fee</label>

        <input
            type="number"
            name="ticket_fee"
            value="<?php echo $event['ticket_fee']; ?>"
            min="0"
            step="0.01"
            required
        >


        <label>Available Seats</label>

        <input
            type="number"
            name="available_seats"
            value="<?php echo $event['available_seats']; ?>"
            min="0"
            required
        >


        <label>Status</label>

        <select name="status">

            <option
                value="Upcoming"
                <?php
                echo $event['status'] === 'Upcoming'
                    ? 'selected'
                    : '';
                ?>
            >
                Upcoming
            </option>

            <option
                value="Cancelled"
                <?php
                echo $event['status'] === 'Cancelled'
                    ? 'selected'
                    : '';
                ?>
            >
                Cancelled
            </option>

            <option
                value="Completed"
                <?php
                echo $event['status'] === 'Completed'
                    ? 'selected'
                    : '';
                ?>
            >
                Completed
            </option>

        </select>


        <button
            type="submit"
            class="btn"
        >
            Update Event
        </button>

    </form>

</div>


</body>

</html>