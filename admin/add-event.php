<?php

require "auth.php";

require "../config/database.php";


$error = "";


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


    if (
        $event_name === "" ||
        $organizer === "" ||
        $department === "" ||
        $venue === "" ||
        $event_date === "" ||
        $event_time === ""
    ) {

        $error = "Please fill in all required fields.";

    } else {

        $stmt = $conn->prepare(
            "INSERT INTO events
            (
                event_name,
                category,
                description,
                organizer,
                department,
                event_date,
                event_time,
                venue,
                ticket_fee,
                available_seats
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssssssssdi",
            $event_name,
            $category,
            $description,
            $organizer,
            $department,
            $event_date,
            $event_time,
            $venue,
            $ticket_fee,
            $available_seats
        );

        if ($stmt->execute()) {

            header("Location: events.php");
            exit;

        } else {

            $error = $stmt->error;

        }
    }
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Add Event</title>

    <link
        rel="stylesheet"
        href="../css/style.css"
    >

</head>

<body>


<div class="container">

    <h1>Add New Event</h1>

    <br>


    <?php if ($error): ?>

        <p style="color:red;">
            <?php echo htmlspecialchars($error); ?>
        </p>

    <?php endif; ?>


    <form
        method="POST"
        class="form"
    >

        <label>Event Name</label>

        <input
            type="text"
            name="event_name"
            required
        >


        <label>Category</label>

        <select name="category" required>

            <option value="Academic">
                Academic
            </option>

            <option value="Sports">
                Sports
            </option>

            <option value="Entertainment">
                Entertainment
            </option>

        </select>


        <label>Description</label>

        <textarea
            name="description"
        ></textarea>


        <label>Organizing Club</label>

        <input
            type="text"
            name="organizer"
            required
        >


        <label>Department</label>

        <input
            type="text"
            name="department"
            required
        >


        <label>Date</label>

        <input
            type="date"
            name="event_date"
            required
        >


        <label>Time</label>

        <input
            type="time"
            name="event_time"
            required
        >


        <label>Venue</label>

        <input
            type="text"
            name="venue"
            required
        >


        <label>Ticket Fee</label>

        <input
            type="number"
            name="ticket_fee"
            min="0"
            step="0.01"
            required
        >


        <label>Available Seats</label>

        <input
            type="number"
            name="available_seats"
            min="1"
            required
        >


        <button
            type="submit"
            class="btn"
        >
            Create Event
        </button>

    </form>

</div>


</body>

</html>