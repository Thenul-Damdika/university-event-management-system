<?php

require "../config/database.php";

$name = "Event Organizer";
$email = "admin@university.com";
$password = "admin123";

$hashedPassword = password_hash(
    $password,
    PASSWORD_DEFAULT
);

$sql = "INSERT INTO admins
        (name, email, password)
        VALUES (?, ?, ?)";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "sss",
    $name,
    $email,
    $hashedPassword
);

if ($stmt->execute()) {

    echo "Admin account created successfully!";

} else {

    echo "Error: " . $stmt->error;

}

?>