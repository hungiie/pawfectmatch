<?php
session_start(); // Start the session to access user login state.

include('../config/db.php'); // Include the database connection.
include('../includes/header.php'); // Include the page header.

// Get the pet_id from the query string and sanitize it.
$pet_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Query to fetch pet details along with the shelter name.
$query = "SELECT Pet.*, Shelter.name AS shelter_name
FROM Pet
LEFT JOIN Shelter ON Pet.shelter_id = Shelter.shelter_id
WHERE Pet.pet_id = ?";

$stmt = $conn->prepare($query); // Prepare the query.
$stmt->bind_param("i", $pet_id); // Bind pet_id to the query.
$stmt->execute(); // Execute the query.
$result = $stmt->get_result(); // Fetch the result.

// If no matching pet is found, display an error and exit.
if ($result->num_rows === 0) {
  echo "<p>Pet not found.</p>";
  include('../includes/footer.php');
  exit();
}

// Fetch the pet details.
$pet = $result->fetch_assoc();
?>

<h2>View Pet</h2>
<div class="pet-details">
  <div class="pet-details-container">

    <!-- Left column: Image + Pet name -->
    <div class="pet-image-column">
      <h3><?php echo htmlspecialchars($pet['name']); ?></h3>
      <div class="pet-image-wrapper">
        <img src="../<?php echo htmlspecialchars($pet['image_url']); ?>" alt="<?php echo htmlspecialchars($pet['name']); ?>" class="pet-detail-image" />
      </div>
    </div>

    <!-- Right column: Pet details and actions -->
    <div class="pet-detail-info">
      <p><strong>Species:</strong> <?php echo htmlspecialchars($pet['species']); ?></p>
      <p><strong>Breed:</strong> <?php echo htmlspecialchars($pet['breed']); ?></p>
      <p><strong>Age:</strong> <?php echo htmlspecialchars($pet['age']); ?></p>
      <p><strong>Gender:</strong> <?php echo htmlspecialchars($pet['gender']); ?></p>
      <p><strong>Size:</strong> <?php echo htmlspecialchars($pet['size']); ?></p>
      <p><strong>Health Status:</strong> <?php echo htmlspecialchars($pet['health_status']); ?></p>
      <p><strong>Adoption Status:</strong> <?php echo htmlspecialchars($pet['adoption_status']); ?></p>
      <p><strong>Location:</strong> <?php echo htmlspecialchars($pet['location']); ?></p>
      <p><strong>Shelter Name:</strong> <?php echo htmlspecialchars($pet['shelter_name']); ?></p>
      <p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($pet['description'])); ?></p>
      <br>

      <!-- Action buttons for logged-in users -->
      <?php if (isset($_SESSION['user_id'])): ?>
        <button id="favorite-btn" class="action-button" data-pet-id="<?php echo $pet_id; ?>">Loading...</button>
        <button id="adoption-btn" class="action-button" data-pet-id="<?php echo $pet_id; ?>">Loading...</button>
      <?php else: ?>
        <p><em><a href="../views/login.php">Sign in</a> to favorite or request adoption.</em></p>
      <?php endif; ?>
    </div>
  </div>
</div>

<script>
$(document).ready(function () {
  const petId = <?php echo $pet_id; ?>; // Store pet ID from PHP.

  // Load current favorite and adoption state when page loads.
  $.post('../scripts/check_pet_status.php', { pet_id: petId }, function (data) {
    $('#favorite-btn').text(data.favorited ? '💔 Unfavorite' : '❤️ Favorite');
    $('#adoption-btn').text(data.requested ? '❌ Cancel Request' : '📩 Request Adoption');
  }, 'json');

  // Toggle favorite status when button is clicked.
  $('#favorite-btn').click(function () {
    $.post('../scripts/favorite_pet.php', { pet_id: petId }, function (data) {
      $('#favorite-btn').text(data.status === 'favorited' ? '💔 Unfavorite' : '❤️ Favorite');
    }, 'json');
  });

  // Toggle adoption request status when button is clicked.
  $('#adoption-btn').click(function () {
    $.post('../scripts/request_adoption.php', { pet_id: petId }, function (data) {
      $('#adoption-btn').text(data.status === 'requested' ? '❌ Cancel Request' : '📩 Request Adoption');
    }, 'json');
  });
});
</script>

<?php include('../includes/footer.php'); ?>
