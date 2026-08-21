<?php

require "auth.php";

require "../config/database.php";


$id = intval($_GET['id'] ?? 0);


if ($id <= 0) {

    header("Location: events.php");
    exit;

}


$stmt = $conn->prepare(
    "DELETE FROM events WHERE id = ?"
);

$stmt->bind_param(
    "i",
    $id
);

$stmt->execute();


header("Location: events.php");

exit;

?>