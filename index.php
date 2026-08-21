<?php

require "config/database.php";

$sql = "
    SELECT *
    FROM events
    WHERE status = 'Upcoming'
    ORDER BY event_date, event_time
    LIMIT 6
";

$result = $conn->query($sql);

include "includes/header.php";

?>

<section class="hero">

    <h1>Discover University Events</h1>

    <p>
        Find academic, sports and entertainment
        events and reserve your place.
    </p>

    <a href="events.php" class="btn">
        Explore Events
    </a>

</section>


<section class="upcoming-events">

    <h2>Upcoming Events</h2>

    <div class="grid">

        <?php while ($event = $result->fetch_assoc()): ?>

            <div class="card">

                <img
                    src="images/<?php echo htmlspecialchars($event['poster']); ?>"
                    alt="<?php echo htmlspecialchars($event['event_name']); ?>"
                    onerror="this.style.display='none'"
                >

                <h3>
                    <?php echo htmlspecialchars($event['event_name']); ?>
                </h3>

                <p>
                    <b>Category:</b>
                    <?php echo htmlspecialchars($event['category']); ?>
                </p>

                <p>
                    <b>Organizer:</b>
                    <?php echo htmlspecialchars($event['organizer']); ?>
                </p>

                <p>
                    <b>Date:</b>
                    <?php echo htmlspecialchars($event['event_date']); ?>
                </p>

                <p>
                    <b>Venue:</b>
                    <?php echo htmlspecialchars($event['venue']); ?>
                </p>

                <p>
                    <b>Ticket:</b>
                    Rs.
                    <?php echo number_format($event['ticket_fee'], 2); ?>
                </p>

                <a
                    class="btn"
                    href="event-details.php?id=<?php echo $event['id']; ?>"
                >
                    View Details
                </a>

            </div>

        <?php endwhile; ?>

    </div>

</section>


<?php

include "includes/footer.php";

?>