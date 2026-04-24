<?php
// Connect to the SQLite database
$db = new SQLite3('bookings.db');

// Get user input
$email = $_POST['email'];
$password = $_POST['password']; // Not used for authentication in this demo

// Fetch bookings for this email
$stmt = $db->prepare("SELECT * FROM bookings WHERE email = :email");
$stmt->bindValue(':email', $email);
$result = $stmt->execute();

// Display the bookings
echo "<h1>Your Bookings</h1>";
$hasResults = false;

while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    $hasResults = true;
    echo "<div style='border:1px solid #ccc; padding:15px; margin:10px 0;'>";
    echo "<strong>Name:</strong> " . htmlspecialchars($row['firstName']) . " " . htmlspecialchars($row['lastName']) . "<br>";
    echo "<strong>Email:</strong> " . htmlspecialchars($row['email']) . "<br>";
    echo "<strong>Phone:</strong> " . htmlspecialchars($row['phone']) . "<br>";
    echo "<strong>Date:</strong> " . htmlspecialchars($row['date']) . "<br>";
    echo "<strong>Time:</strong> " . htmlspecialchars($row['time']) . "<br>";
    echo "<strong>Members:</strong> " . htmlspecialchars($row['members']) . "<br>";
    echo "<strong>Table Preference:</strong> " . htmlspecialchars($row['tablePreference']) . "<br>";
    echo "<strong>Requests:</strong> " . htmlspecialchars($row['requests']) . "<br>";
    echo "</div>";
}

if (!$hasResults) {
    echo "<p>No bookings found for this email.</p>";
}
?>
