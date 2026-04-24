<?php
// Connect to SQLite database (will be created if it doesn't exist)
$db = new SQLite3('bookings.db');

// Create table if not exists
$db->exec("CREATE TABLE IF NOT EXISTS bookings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    firstName TEXT,
    lastName TEXT,
    email TEXT,
    phone TEXT,
    members INTEGER,
    date TEXT,
    time TEXT,
    tablePreference TEXT,
    requests TEXT
)");

// Get form data
$firstName = $_POST['firstName'];
$lastName = $_POST['lastName'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$members = $_POST['members'];
$date = $_POST['date'];
$time = $_POST['time'];
$tablePreference = $_POST['tablePreference'];
$requests = $_POST['requests'];

// Insert into database
$stmt = $db->prepare("INSERT INTO bookings (firstName, lastName, email, phone, members, date, time, tablePreference, requests)
                      VALUES (:firstName, :lastName, :email, :phone, :members, :date, :time, :tablePreference, :requests)");

$stmt->bindValue(':firstName', $firstName);
$stmt->bindValue(':lastName', $lastName);
$stmt->bindValue(':email', $email);
$stmt->bindValue(':phone', $phone);
$stmt->bindValue(':members', $members);
$stmt->bindValue(':date', $date);
$stmt->bindValue(':time', $time);
$stmt->bindValue(':tablePreference', $tablePreference);
$stmt->bindValue(':requests', $requests);

if ($stmt->execute()) {
    header("Location: view.html");
    exit();

} else {
    echo "Failed to book. Please try again.";
}
?>
