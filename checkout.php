<?php

session_start();

require "config/database.php";


/*
 * Check whether registration information
 * exists in the session.
 */

if (!isset($_SESSION['registration'])) {

    header("Location: index.php");
    exit;
}


$data = $_SESSION['registration'];

$event_id = intval($data['event_id']);


/* Get event */

$stmt = $conn->prepare(
    "SELECT * FROM events WHERE id = ? AND status = 'Upcoming'"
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


include "includes/header.php";

?>

<h1>Checkout</h1>


<div class="card">

    <h2>
        <?php
        echo htmlspecialchars(
            $event['event_name']
        );
        ?>
    </h2>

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
        <strong>Email:</strong>

        <?php
        echo htmlspecialchars(
            $data['email']
        );
        ?>
    </p>

    <p>
        <strong>Date:</strong>

        <?php
        echo htmlspecialchars(
            $event['event_date']
        );
        ?>
    </p>

    <p>
        <strong>Venue:</strong>

        <?php
        echo htmlspecialchars(
            $event['venue']
        );
        ?>
    </p>

    <hr>

    <h2>
        Total:
        Rs.
        <?php
        echo number_format(
            $event['ticket_fee'],
            2
        );
        ?>
    </h2>

</div>

<br>


<form
    method="POST"
    action="payment-success.php"
    class="form"
>

    <h2>Payment</h2>

    <label>Card Number</label>

    <input
        type="text"
        name="card_number"
        placeholder="XXXX XXXX XXXX XXXX"
        maxlength="19"
        required
    >


    <label>Expiry Date</label>

    <input
        type="text"
        name="expiry"
        placeholder="MM/YY"
        required
    >


    <label>CVV</label>

    <input
        type="password"
        name="cvv"
        placeholder="XXX"
        maxlength="3"
        required
    >


    <button
        type="submit"
        class="btn"
    >
        Pay Rs.
        <?php
        echo number_format(
            $event['ticket_fee'],
            2
        );
        ?>
    </button>

</form>


<?php

include "includes/footer.php";

?>