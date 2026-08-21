<?php

require "config/database.php";

$event_id = intval($_GET['event_id'] ?? $_POST['event_id'] ?? 0);

if ($event_id <= 0) {
    die("Invalid event.");
}

/* Get event */
$stmt = $conn->prepare(
    "SELECT * FROM events WHERE id = ? AND status = 'Upcoming'"
);

$stmt->bind_param("i", $event_id);
$stmt->execute();

$result = $stmt->get_result();
$event = $result->fetch_assoc();

if (!$event) {
    die("Event not found.");
}

/* Check seats */
if ($event['available_seats'] <= 0) {
    die("Registration is closed. No seats available.");
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST['full_name'] ?? '');
    $student_id = trim($_POST['student_id'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $faculty = trim($_POST['faculty'] ?? '');
    $department = trim($_POST['department'] ?? '');

    /* Validation */

    if (
        $full_name === "" ||
        $student_id === "" ||
        $email === "" ||
        $phone === "" ||
        $faculty === "" ||
        $department === ""
    ) {

        $error = "Please fill in all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } else {

        /*
         * Check whether this student already registered
         * for this event.
         */

        $check = $conn->prepare(
            "SELECT s.id
             FROM students s
             INNER JOIN registrations r
             ON s.id = r.student_id
             WHERE s.student_id = ?
             AND r.event_id = ?"
        );

        $check->bind_param(
            "si",
            $student_id,
            $event_id
        );

        $check->execute();

        $existing = $check->get_result();

        if ($existing->num_rows > 0) {

            $error = "You are already registered for this event.";

        } else {

            /*
             * Store student information temporarily in session.
             * We will insert it into database after checkout/payment.
             */

            session_start();

            $_SESSION['registration'] = [
                'event_id' => $event_id,
                'full_name' => $full_name,
                'student_id' => $student_id,
                'email' => $email,
                'phone' => $phone,
                'faculty' => $faculty,
                'department' => $department
            ];

            header("Location: checkout.php");
            exit;
        }
    }
}

include "includes/header.php";

?>

<h1>Event Registration</h1>

<div class="card">

    <h2>
        <?php echo htmlspecialchars($event['event_name']); ?>
    </h2>

    <p>
        <strong>Date:</strong>
        <?php echo htmlspecialchars($event['event_date']); ?>
    </p>

    <p>
        <strong>Venue:</strong>
        <?php echo htmlspecialchars($event['venue']); ?>
    </p>

    <p>
        <strong>Ticket Fee:</strong>
        Rs. <?php echo number_format($event['ticket_fee'], 2); ?>
    </p>

</div>

<br>

<?php if ($error): ?>

    <div class="card">
        <p style="color:red;">
            <?php echo htmlspecialchars($error); ?>
        </p>
    </div>

<?php endif; ?>


<form method="POST" class="form">

    <input
        type="hidden"
        name="event_id"
        value="<?php echo $event_id; ?>"
    >

    <label>Full Name</label>

    <input
        type="text"
        name="full_name"
        placeholder="Enter your full name"
        required
    >


    <label>Student ID</label>

    <input
        type="text"
        name="student_id"
        placeholder="Example: SE/2024/001"
        required
    >


    <label>Email</label>

    <input
        type="email"
        name="email"
        placeholder="student@example.com"
        required
    >


    <label>Phone Number</label>

    <input
        type="text"
        name="phone"
        placeholder="0771234567"
        required
    >


    <label>Faculty</label>

    <input
        type="text"
        name="faculty"
        placeholder="Faculty of Science"
        required
    >


    <label>Department</label>

    <input
        type="text"
        name="department"
        placeholder="Department of Software Engineering"
        required
    >


    <button
        type="submit"
        class="btn"
    >
        Continue to Checkout
    </button>

</form>


<?php

include "includes/footer.php";

?>