<?php
session_start(); // Start the session to access user authentication.
include('../config/db.php'); // Include the database connection.

// Redirect to login page if user is not logged in.
if (!isset($_SESSION['user_id'])) {
    header("Location: ../views/login.php");
    exit();
}

$user_id      = $_SESSION['user_id']; // Get the currently logged-in user's ID.
$first_name   = trim($_POST['first_name']); // Sanitize and get first name.
$last_name    = trim($_POST['last_name']); // Sanitize and get last name.
$username     = trim($_POST['username']); // Sanitize and get username.
$phone_number = trim($_POST['phone_number']); // Sanitize and get phone number.

// Prepare the update query to modify the Member table.
$stmt = $conn->prepare("UPDATE Member SET first_name = ?, last_name = ?, username = ?, phone_number = ? WHERE member_id = ?");
$stmt->bind_param("ssssi", $first_name, $last_name, $username, $phone_number, $user_id);

// Execute the statement and handle the result.
if ($stmt->execute()) {
    header("Location: ../views/profile.php?updated=1"); // Redirect to profile page on success.
    $_SESSION['username'] = $username; // Update new username in $_SESSION 
    exit();
} else {
    echo "Error updating info: " . $stmt->error; // Show error if update fails.
}
?>
