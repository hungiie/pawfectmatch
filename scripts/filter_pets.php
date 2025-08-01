<?php
include('../config/db.php');

$species      = $_POST['species'] ?? '';
$size         = $_POST['size'] ?? '';
$location     = $_POST['location'] ?? '';
$status       = $_POST['status'] ?? '';
$health       = $_POST['health'] ?? '';
$shelter_name = $_POST['shelter_name'] ?? '';

// Use alias to avoid conflict between pet.name and shelter.name
$query = "
  SELECT
    Pet.pet_id,
    Pet.name AS pet_name,
    Pet.species,
    Pet.breed,
    Pet.age,
    Pet.size,
    Pet.image_url,
    Pet.health_status,
    Pet.adoption_status,
    Pet.location,
    Shelter.name AS shelter_name
  FROM Pet
  LEFT JOIN Shelter ON Pet.shelter_id = Shelter.shelter_id
  WHERE 1=1
";

if (!empty($species))      $query .= " AND Pet.species = '" . $conn->real_escape_string($species) . "'";
if (!empty($size))         $query .= " AND Pet.size = '" . $conn->real_escape_string($size) . "'";
if (!empty($location))     $query .= " AND Pet.location = '" . $conn->real_escape_string($location) . "'";
if (!empty($status))       $query .= " AND Pet.adoption_status = '" . $conn->real_escape_string($status) . "'";
if (!empty($health))       $query .= " AND Pet.health_status = '" . $conn->real_escape_string($health) . "'";
if (!empty($shelter_name)) $query .= " AND Shelter.name = '" . $conn->real_escape_string($shelter_name) . "'";

$pets = [];
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $pets[] = $row;
  }
}

echo json_encode($pets);
?>
