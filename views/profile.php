<?php
session_start(); // Start the session.

error_reporting(E_ALL); // Enable error reporting.
ini_set('display_errors', 1); // Display errors on the screen.

include('../config/db.php'); // Include database configuration.
include('../includes/header.php'); // Include page header.

// Redirect unauthenticated users to login page.
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id']; // Get current logged-in user ID.

// Fetch member information.
$stmt = $conn->prepare("SELECT * FROM Member WHERE member_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Fetch favorite pets for the user.
$fav_stmt = $conn->prepare("SELECT Pet.* FROM Favorites JOIN Pet ON Favorites.pet_id = Pet.pet_id WHERE Favorites.member_id = ?");
$fav_stmt->bind_param("i", $user_id);
$fav_stmt->execute();
$fav_result = $fav_stmt->get_result();

// Fetch adoption requests for the user.
$adopt_stmt = $conn->prepare("SELECT Pet.*, Adopts.adoption_date FROM Adopts JOIN Pet ON Adopts.pet_id = Pet.pet_id WHERE Adopts.member_id = ?");
$adopt_stmt->bind_param("i", $user_id);
$adopt_stmt->execute();
$adopt_result = $adopt_stmt->get_result();

// Fetch all saved filters grouped by filter_name.
$filter_stmt = $conn->prepare("SELECT filter_name, filter_label, filter_value FROM SavedFilterList WHERE member_id = ? ORDER BY filter_name, filter_label");
$filter_stmt->bind_param("i", $user_id);
$filter_stmt->execute();
$filter_result = $filter_stmt->get_result();

$saved_filters = []; // Initialize array to group filters by name.
while ($row = $filter_result->fetch_assoc()) {
    $saved_filters[$row['filter_name']][] = $row;
}
?>

<h2>Welcome, <?php echo htmlspecialchars($user['username']); ?>!</h2>

<div class="profile-container">

  <!-- Favorite Pets Section -->
  <h3>Favorite Pets</h3>
  <?php if ($fav_result->num_rows > 0): ?>
    <div class="pet-grid">
      <?php while ($pet = $fav_result->fetch_assoc()): ?>
        <div class="pet-card" id="favorite-pet-<?php echo $pet['pet_id']; ?>">
          <img src="../<?php echo $pet['image_url']; ?>" alt="<?php echo $pet['name']; ?>" class="pet-image">
          <div class="pet-info">
            <h3><?php echo $pet['name']; ?></h3>
            <a href="pet.php?id=<?php echo $pet['pet_id']; ?>" class="view-details">🔍 View Details</a>
            <button class="toggle-favorite-btn action-button" data-pet-id="<?php echo $pet['pet_id']; ?>">💔 Unfavorite</button>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <p>You have no favorite pets yet.</p>
  <?php endif; ?>

  <!-- Adoption Requests Section -->
  <h3>Adoption Requests</h3>
  <?php if ($adopt_result->num_rows > 0): ?>
    <div class="pet-grid">
      <?php while ($pet = $adopt_result->fetch_assoc()): ?>
        <div class="pet-card" id="adopt-pet-<?php echo $pet['pet_id']; ?>">
          <img src="../<?php echo $pet['image_url']; ?>" alt="<?php echo $pet['name']; ?>" class="pet-image">
          <div class="pet-info">
            <h3><?php echo $pet['name']; ?></h3>
            <p><strong>Requested on:</strong> <?php echo $pet['adoption_date']; ?></p>
            <a href="pet.php?id=<?php echo $pet['pet_id']; ?>" class="view-details">🔍 View Details</a>
            <button class="toggle-adoption-btn action-button" data-pet-id="<?php echo $pet['pet_id']; ?>">❌ Cancel Request</button>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <p>You have no adoption requests yet.</p>
  <?php endif; ?>

  <!-- Saved Filters Section -->
  <h3>Saved Filters</h3>
  <?php if (!empty($saved_filters)): ?>
    <div class="filter-list">
      <?php foreach ($saved_filters as $name => $filters): ?>
        <?php $filter_slug = preg_replace('/[^a-zA-Z0-9_-]/', '-', strtolower($name)); ?>
        <div class="saved-filter-group" id="saved-filter-<?php echo $filter_slug; ?>" style="background-color: #FFF; padding: 20px; margin: 20px 0; border-radius: 10px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); text-align: left;">
          <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
            <div style="flex: 1;">
              <h3 style="margin: 0;"><?php echo htmlspecialchars($name); ?></h3>
            </div>
            <div style="display: flex; gap: 10px; align-items: center;">
              <a href="saved_filter_results.php?filter_name=<?php echo urlencode($name); ?>" class="view-details">🔍 View Results</a>
              <button class="delete-filter-btn logout-button" data-filter-name="<?php echo htmlspecialchars($name); ?>">🗑️ Delete</button>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <p>You haven't saved any filters yet.</p>
  <?php endif; ?>

  <!-- Navigation buttons -->
  <a href="../views/setting_view.php" class="logout-button">Edit Your Information</a>
  <a href="../scripts/logout.php" class="logout-button">Sign Out</a>

</div>

<script>
$(document).ready(function () {

  // Handle filter deletion with AJAX.
  $('.delete-filter-btn').click(function () {
    const filterName = $(this).data('filter-name');
    const slug = filterName.toLowerCase().replace(/[^a-z0-9_-]/g, '-');
    const container = $('#saved-filter-' + slug);

    $.post('../scripts/save_filter.php', {
      filter_name: filterName,
      action: 'delete'
    }, function (data) {
      if (data.status === 'deleted') {
        container.fadeOut(300, function () {
          container.remove();
        });
      } else {
        alert(data.message || '❌ Failed to delete filter.');
      }
    }, 'json');
  });

  // Handle unfavorite pet with AJAX.
  $('.toggle-favorite-btn').click(function () {
    const petId = $(this).data('pet-id');
    const card = $('#favorite-pet-' + petId);
    const btn = $(this);

    $.post('../scripts/favorite_pet.php', { pet_id: petId }, function (data) {
      if (data.status === 'unfavorited') {
        card.fadeOut(300, function () { card.remove(); });
      } else {
        btn.text('💔 Unfavorite');
      }
    }, 'json');
  });

  // Handle canceling adoption request with AJAX.
  $('.toggle-adoption-btn').click(function () {
    const petId = $(this).data('pet-id');
    const card = $('#adopt-pet-' + petId);
    const btn = $(this);

    $.post('../scripts/request_adoption.php', { pet_id: petId }, function (data) {
      if (data.status === 'cancelled') {
        card.fadeOut(300, function () { card.remove(); });
      } else {
        btn.text('❌ Cancel Request');
      }
    }, 'json');
  });

});
</script>

<?php include('../includes/footer.php'); ?>
