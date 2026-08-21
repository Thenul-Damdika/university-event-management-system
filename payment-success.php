<?php

session_start();

require "config/database.php";


/*
 * Make sure the student completed
 * the registration form.
 */

if (!isset($_SESSION['registration'])) {

    header("Location: index.php");
    exit;
}


$data = $_SESSION['registration'];

$event_id = intval($data['event_id']);


/*
 * Get latest event information.
 */

$stmt = $conn->prepare(
    "SELECT *
     FROM events
     WHERE id = ?
     AND status = 'Upcoming'"
);

$stmt->bind_param(
    "i",
    $event_id
);

$stmt->execute();

$result = $stmt->get_result();

$event = $result->fetch_assoc();


if (!$event) {

    die("Event not found.");

}


/*
 * Check available seats again.
 */

if ($event['available_seats'] <= 0) {

    die("Sorry, this event is now full.");

}


/*
 * Check duplicate registration again.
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
    $data['student_id'],
    $event_id
);

$check->execute();

$existing = $check->get_result();


if ($existing->num_rows > 0) {

    die("You are already registered for this event.");

}


/*
 * Start database transaction.
 */

$conn->begin_transaction();

try {

    /*
     * Insert student.
     */

    $studentStmt = $conn->prepare(
        "INSERT INTO students
        (
            student_id,
            full_name,
            email,
            phone,
            faculty,
            department
        )
        VALUES (?, ?, ?, ?, ?, ?)"
    );

    $studentStmt->bind_param(
        "ssssss",
        $data['student_id'],
        $data['full_name'],
        $data['email'],
        $data['phone'],
        $data['faculty'],
        $data['department']
    );

    $studentStmt->execute();


    $studentDatabaseId =
        $conn->insert_id;


    /*
     * Generate payment reference.
     */

    $paymentReference =
        "PAY" . date("YmdHis") . rand(100, 999);


    /*
     * Insert registration.
     */

    $registrationStmt = $conn->prepare(
        "INSERT INTO registrations
        (
            student_id,
            event_id,
            payment_amount,
            payment_status,
            payment_reference
        )
        VALUES (?, ?, ?, 'Paid', ?)"
    );

    $registrationStmt->bind_param(
        "iids",
        $studentDatabaseId,
        $event_id,
        $event['ticket_fee'],
        $paymentReference
    );

    $registrationStmt->execute();


    $registrationId =
        $conn->insert_id;


    /*
     * Reduce available seats.
     */

    $seatStmt = $conn->prepare(
        "UPDATE events
         SET available_seats = available_seats - 1
         WHERE id = ?
         AND available_seats > 0"
    );

    $seatStmt->bind_param(
        "i",
        $event_id
    );

    $seatStmt->execute();


    /*
     * Commit everything.
     */

    $conn->commit();


    /*
     * Remove temporary session data.
     */

    unset($_SESSION['registration']);

} catch (Exception $e) {

    $conn->rollback();

    die(
        "Registration failed: "
        . htmlspecialchars($e->getMessage())
    );
}


include "includes/header.php";

?>


<div class="card success">

    <h1>
        ✓ Registration Successful
    </h1>

    <br>

    <p>
        Your event registration has been completed successfully.
    </p>

    <br>

    <p>
        <strong>Registration ID:</strong>

        REG<?php echo $registrationId; ?>
    </p>

    <p>
        <strong>Payment Reference:</strong>

        <?php
        echo htmlspecialchars(
            $paymentReference
        );
        ?>
    </p>

    <p>
        <strong>Student:</strong>

        <?php
        echo htmlspecialchars(
            $data['full_name']
        );
        ?>
    </p>

    <p>
        <strong>Student ID:</strong>

        <?php
        echo htmlspecialchars(
            $data['student_id']
        );
        ?>
    </p>

    <p>
        <strong>Event:</strong>

        <?php
        echo htmlspecialchars(
            $event['event_name']
        );
        ?>
    </p>

    <p>
        <strong>Payment Status:</strong>

        Paid ✓
    </p>

    <br>

    <a
        href="events.php"
        class="btn"
    >
        Back to Events
    </a>

</div>


<?php

include "includes/footer.php";

?>