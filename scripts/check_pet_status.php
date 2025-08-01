<?php
session_start();
header('Content-Type: application/json');
include('../config/db.php');

$response = ['favorited' => false, 'requested' => false];

if (!isset($_SESSION['user_id']) || !isset($_POST['pet_id'])) {
  echo json_encode($response);
  exit();
}

$user_id = $_SESSION['user_id'];
$pet_id = intval($_POST['pet_id']);

// Check Favorites
$fav = $conn->prepare("SELECT 1 FROM Favorites WHERE member_id = ? AND pet_id = ?");
$fav->bind_param("ii", $user_id, $pet_id);
$fav->execute();
$fav_result = $fav->get_result();
$response['favorited'] = $fav_result->num_rows > 0;

// Check Adoption Requests
$adopt = $conn->prepare("SELECT 1 FROM Adopts WHERE member_id = ? AND pet_id = ?");
$adopt->bind_param("ii", $user_id, $pet_id);
$adopt->execute();
$adopt_result = $adopt->get_result();
$response['requested'] = $adopt_result->num_rows > 0;

echo json_encode($response);
?>
