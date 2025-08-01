<?php
session_start(); // Start session to access user data.
header('Content-Type: application/json'); // Set response content type to JSON.
include('../config/db.php'); // Include database connection.

// Check if user is logged in and pet_id is provided.
if (!isset($_SESSION['user_id']) || !isset($_POST['pet_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized or missing pet ID.']); // Return error if not authorized or missing input.
    exit();
}

$user_id = $_SESSION['user_id']; // Get user ID from session.
$pet_id = intval($_POST['pet_id']); // Sanitize pet ID from POST data.

// Check if the pet is already favorited by the user.
$check = $conn->prepare("SELECT * FROM Favorites WHERE member_id = ? AND pet_id = ?");
$check->bind_param("ii", $user_id, $pet_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    // If already favorited, remove it from the Favorites table.
    $remove = $conn->prepare("DELETE FROM Favorites WHERE member_id = ? AND pet_id = ?");
    $remove->bind_param("ii", $user_id, $pet_id);
    $remove->execute();
    echo json_encode(['status' => 'unfavorited']); // Respond with unfavorited status.
} else {
    // If not yet favorited, add it to the Favorites table.
    $add = $conn->prepare("INSERT INTO Favorites (member_id, pet_id) VALUES (?, ?)");
    $add->bind_param("ii", $user_id, $pet_id);
    $add->execute();
    echo json_encode(['status' => 'favorited']); // Respond with favorited status.
}
?>
