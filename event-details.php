<?php

require "config/database.php";


$id =
    intval($_GET['id'] ?? 0);


$stmt = $conn->prepare(
    "SELECT * FROM events WHERE id = ?"
);

$stmt->bind_param(
    "i",
    $id
);

$stmt->execute();


$result =
    $stmt->get_result();


$event =
    $result->fetch_assoc();


if (!$event) {

    die("Event not found.");

}


include "includes/header.php";

?>


<div class="card">

    <h1>

        <?php
        echo htmlspecialchars(
            $event['event_name']
        );
        ?>

    </h1>


    <p>

        <b>Category:</b>

        <?php
        echo htmlspecialchars(
            $event['category']
        );
        ?>

    </p>


    <p>

        <b>Organizer:</b>

        <?php
        echo htmlspecialchars(
            $event['organizer']
        );
        ?>

    </p>


    <p>

        <b>Department:</b>

        <?php
        echo htmlspecialchars(
            $event['department']
        );
        ?>

    </p>


    <p>

        <b>Date:</b>

        <?php
        echo htmlspecialchars(
            $event['event_date']
        );
        ?>

    </p>


    <p>

        <b>Time:</b>

        <?php
        echo htmlspecialchars(
            $event['event_time']
        );
        ?>

    </p>


    <p>

        <b>Venue:</b>

        <?php
        echo htmlspecialchars(
            $event['venue']
        );
        ?>

    </p>


    <p>

        <b>Ticket Fee:</b>

        Rs.
        <?php
        echo number_format(
            $event['ticket_fee'],
            2
        );
        ?>

    </p>


    <p>

        <b>Available Seats:</b>

        <?php
        echo $event['available_seats'];
        ?>

    </p>


    <p>

        <b>Description:</b>

        <?php
        echo nl2br(
            htmlspecialchars(
                $event['description']
            )
        );
        ?>

    </p>


    <?php

    if ($event['available_seats'] > 0):

    ?>

        <a
            class="btn"
            href="register.php?event_id=<?php echo $event['id']; ?>"
        >
            Register Now
        </a>

    <?php else: ?>

        <p>
            <b>Registration Closed</b>
        </p>

    <?php endif; ?>

</div>


<?php

include "includes/footer.php";

?>