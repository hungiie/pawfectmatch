<?php
session_start();
include('../config/db.php');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
  echo "Please log in to manage filters.";
  exit();
}

$member_id      = $_SESSION['user_id'];
$filter_name    = $_POST['filter_name'] ?? '';
$species        = $_POST['species'] ?? '';
$size           = $_POST['size'] ?? '';
$location       = $_POST['location'] ?? '';
$status         = $_POST['status'] ?? '';
$health         = $_POST['health'] ?? '';
$shelter_name   = $_POST['shelter_name'] ?? '';
$action         = $_POST['action'] ?? 'save';

// Require a name
if (empty($filter_name)) {
  echo "Filter name is required.";
  exit();
}

// Delete any existing filter set with the same name for this member
$stmt_del = $conn->prepare("DELETE FROM SavedFilterList WHERE member_id = ? AND filter_name = ?");
$stmt_del->bind_param("is", $member_id, $filter_name);
$stmt_del->execute();

// If we're just deleting, stop here
if ($action === 'delete') {
  echo json_encode(['status' => 'deleted']);
  exit();
}

// Prepare to insert new filter values
$stmt = $conn->prepare("INSERT INTO SavedFilterList (filter_label, filter_value, filter_name, member_id) VALUES (?, ?, ?, ?)");

// List all filters (only save if not empty)
$filters = [
  ['species', $species],
  ['size', $size],
  ['location', $location],
  ['adoption_status', $status],
  ['health_status', $health],
  ['shelter_name', $shelter_name]
];

// Save each filter row
foreach ($filters as [$label, $value]) {
  if (!empty($value)) {
    $stmt->bind_param("sssi", $label, $value, $filter_name, $member_id);
    $stmt->execute();
  }
}

echo "✅ Filter set '$filter_name' saved successfully!";
?>
