<?php
session_start(); // Start the session to access user authentication data.
header('Content-Type: application/json'); // Set the content type to JSON for API response.
include('../config/db.php'); // Include database configuration.

// Check if user is logged in and pet_id is provided.
if (!isset($_SESSION['user_id']) || !isset($_POST['pet_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized or missing pet ID.']); // Return error if conditions not met.
    exit();
}

$user_id = $_SESSION['user_id']; // Get the current user's ID.
$pet_id = intval($_POST['pet_id']); // Get and sanitize the pet ID from POST request.

// Check if the user has already made an adoption request for this pet.
$check = $conn->prepare("SELECT * FROM Adopts WHERE member_id = ? AND pet_id = ?");
$check->bind_param("ii", $user_id, $pet_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    // If a request already exists, delete it (cancel the request).
    $remove = $conn->prepare("DELETE FROM Adopts WHERE member_id = ? AND pet_id = ?");
    $remove->bind_param("ii", $user_id, $pet_id);
    $remove->execute();
    echo json_encode(['status' => 'cancelled']); // Respond with cancellation status.
} else {
    // If no request exists, insert a new adoption request with the current date.
    $add = $conn->prepare("INSERT INTO Adopts (member_id, pet_id, adoption_date) VALUES (?, ?, NOW())");
    $add->bind_param("ii", $user_id, $pet_id);
    $add->execute();
    echo json_encode(['status' => 'requested']); // Respond with request confirmation.
}
?>
