<?php

require "config/database.php";

$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');

$sql = "SELECT * FROM events WHERE status = 'Upcoming'";

$params = [];
$types = "";

/* Search by event name */
if ($search !== "") {
    $sql .= " AND event_name LIKE ?";
    $params[] = "%" . $search . "%";
    $types .= "s";
}

/* Filter by category */
if ($category !== "") {
    $sql .= " AND category = ?";
    $params[] = $category;
    $types .= "s";
}

$sql .= " ORDER BY event_date ASC, event_time ASC";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("SQL Error: " . $conn->error);
}

/* Bind parameters only if needed */
if (!empty($params)) {

    $stmt->bind_param(
        $types,
        ...$params
    );
}

$stmt->execute();

$result = $stmt->get_result();

include "includes/header.php";

?>

<h1>Event Catalog</h1>

<form method="GET" class="filters">

    <input
        type="text"
        name="search"
        placeholder="Search event name..."
        value="<?php echo htmlspecialchars($search); ?>"
    >

    <select name="category">

        <option value="">
            All Categories
        </option>

        <option
            value="Academic"
            <?php echo ($category === "Academic") ? "selected" : ""; ?>
        >
            Academic
        </option>

        <option
            value="Sports"
            <?php echo ($category === "Sports") ? "selected" : ""; ?>
        >
            Sports
        </option>

        <option
            value="Entertainment"
            <?php echo ($category === "Entertainment") ? "selected" : ""; ?>
        >
            Entertainment
        </option>

    </select>

    <button type="submit" class="btn">
        Search / Filter
    </button>

    <a href="events.php" class="btn">
        Clear
    </a>

</form>


<div class="grid">

<?php if ($result->num_rows > 0): ?>

    <?php while ($event = $result->fetch_assoc()): ?>

        <div class="card">

            <h3>
                <?php
                echo htmlspecialchars($event['event_name']);
                ?>
            </h3>

            <p>
                <strong>Category:</strong>
                <?php
                echo htmlspecialchars($event['category']);
                ?>
            </p>

            <p>
                <strong>Organizer:</strong>
                <?php
                echo htmlspecialchars($event['organizer']);
                ?>
            </p>

            <p>
                <strong>Date:</strong>
                <?php
                echo htmlspecialchars($event['event_date']);
                ?>
            </p>

            <p>
                <strong>Time:</strong>
                <?php
                echo htmlspecialchars($event['event_time']);
                ?>
            </p>

            <p>
                <strong>Venue:</strong>
                <?php
                echo htmlspecialchars($event['venue']);
                ?>
            </p>

            <p>
                <strong>Ticket Fee:</strong>
                Rs.
                <?php
                echo number_format(
                    $event['ticket_fee'],
                    2
                );
                ?>
            </p>

            <a
                href="event-details.php?id=<?php echo $event['id']; ?>"
                class="btn"
            >
                View Details
            </a>

        </div>

    <?php endwhile; ?>

<?php else: ?>

    <div class="card">

        <h3>No Events Found</h3>

        <p>
            No events match your search or selected category.
        </p>

    </div>

<?php endif; ?>

</div>


<?php

include "includes/footer.php";

?>