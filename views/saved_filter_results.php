<?php
session_start();
include('../includes/header.php');
include('../config/db.php');

// Validate request
if (!isset($_GET['filter_name']) || !isset($_SESSION['user_id'])) {
    echo "Invalid access.";
    exit();
}

$filter_name = $_GET['filter_name'];
$member_id = $_SESSION['user_id'];

// Fetch saved filters for the current user
$stmt = $conn->prepare("SELECT filter_label, filter_value FROM SavedFilterList WHERE member_id = ? AND filter_name = ?");
$stmt->bind_param("is", $member_id, $filter_name);
$stmt->execute();
$result = $stmt->get_result();

$conditions = [];
$params = [];
$allowed = ['species', 'size', 'location', 'adoption_status', 'health_status', 'shelter_name'];

// Build WHERE clause based on filters
while ($row = $result->fetch_assoc()) {
    $label = $row['filter_label'];
    $value = $conn->real_escape_string($row['filter_value']);
    if (!empty($value) && in_array($label, $allowed)) {
        if ($label === 'shelter_name') {
            $conditions[] = "Shelter.name = '$value'";
        } else {
            $conditions[] = "Pet.$label = '$value'";
        }
    }
}

// Build query with join if shelter filter is used
$useJoin = in_array("shelter_name", array_column(iterator_to_array($result, false), 'filter_label'));

$query = "SELECT Pet.*, Shelter.name AS shelter_name
          FROM Pet
          LEFT JOIN Shelter ON Pet.shelter_id = Shelter.shelter_id";

if (!empty($conditions)) {
    $query .= " WHERE " . implode(" AND ", $conditions);
}

$query .= " ORDER BY Pet.pet_id DESC";

// Execute query
$pets = $conn->query($query);
?>

<div class="newest-pets">
  <h2>Saved Results For: <?php echo htmlspecialchars($filter_name); ?></h2>
  <div class="pet-grid">
    <?php if ($pets && $pets->num_rows > 0): ?>
      <?php while ($pet = $pets->fetch_assoc()): ?>
        <div class="pet-card">
          <img src="../<?php echo $pet['image_url']; ?>" alt="<?php echo $pet['name']; ?>" class="pet-image">
          <div class="pet-info">
            <h3><?php echo $pet['name']; ?></h3>
            <hr class="divider">
            <p><strong>Species:</strong> <?php echo $pet['species']; ?></p>
            <p><strong>Breed:</strong> <?php echo $pet['breed']; ?></p>
            <p><strong>Age:</strong> <?php echo $pet['age']; ?></p>
            <p><strong>Health:</strong> <?php echo $pet['health_status']; ?></p>
            <p><strong>Shelter:</strong> <?php echo $pet['shelter_name']; ?></p>
            <p><strong>Status:</strong> <?php echo $pet['adoption_status']; ?></p>
            <a href="pet.php?id=<?php echo $pet['pet_id']; ?>" class="view-details">View Details</a>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p>No pets match this filter. Try saving a different one.</p>
    <?php endif; ?>
  </div>
</div>

<?php include('../includes/footer.php'); ?>
