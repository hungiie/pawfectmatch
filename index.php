<?php
session_start();
include('includes/header.php');
include('config/db.php');

// Fetch newest pets for the "Newest Paws" section
$newest_query = "SELECT * FROM Pet ORDER BY pet_id DESC LIMIT 6";
$newest_result = $conn->query($newest_query);
?>

<!-- ---------------------- HERO SECTION ---------------------- -->
<div class="hero-section">
  <div class="slideshow-container">
    <div class="slide fade">
      <img src="/pawfect_match/assets/images/hero1.jpg" alt="Welcome to PawfectMatch">
      <div class="text">Welcome to Pawfect Match — Where Paws Meet Hearts</div>
    </div>
    <div class="slide fade">
      <img src="/pawfect_match/assets/images/hero2.jpg" alt="Adopt a Pet">
      <div class="text">Since 2024, We’ve Been Matching Paws with Loving Homes</div>
    </div>
    <div class="slide fade">
      <img src="/pawfect_match/assets/images/hero3.jpg" alt="Join Us Today">
      <div class="text">Find Your Pawfect Match Today!</div>
    </div>
  </div>

  <div class="dot-container">
    <span class="dot" onclick="currentSlide(1)"></span>
    <span class="dot" onclick="currentSlide(2)"></span>
    <span class="dot" onclick="currentSlide(3)"></span>
  </div>
</div>

<!-- ------------------ FILTERED SECTION (BASED ON SAVED FILTERS) ------------------ -->
<?php
if (isset($_SESSION['user_id'])) {
  $user_id = $_SESSION['user_id'];

  // Get latest filter name by this user
  $filter_name_query = "
    SELECT filter_name
    FROM SavedFilterList
    WHERE member_id = ?
    GROUP BY filter_name
    ORDER BY MAX(filter_id) DESC
    LIMIT 1
  ";

  $name_stmt = $conn->prepare($filter_name_query);
  $name_stmt->bind_param("i", $user_id);
  $name_stmt->execute();
  $name_result = $name_stmt->get_result();

  if ($name_result->num_rows > 0) {
    $latest_filter_name = $name_result->fetch_assoc()['filter_name'];

    // Get all filters under that name
    $filters_stmt = $conn->prepare("
      SELECT filter_label, filter_value
      FROM SavedFilterList
      WHERE member_id = ? AND filter_name = ?
    ");
    $filters_stmt->bind_param("is", $user_id, $latest_filter_name);
    $filters_stmt->execute();
    $filters_result = $filters_stmt->get_result();

    $conditions = [];
    $useJoin = false;
    $allowed = ['species', 'size', 'location', 'adoption_status', 'health_status', 'shelter_name'];

    while ($row = $filters_result->fetch_assoc()) {
      $label = $row['filter_label'];
      $value = $conn->real_escape_string($row['filter_value']);

      if (!empty($value) && in_array($label, $allowed)) {
        if ($label === 'shelter_name') {
          $conditions[] = "Shelter.name = '$value'";
          $useJoin = true;
        } else {
          $conditions[] = "Pet.$label = '$value'";
        }
      }
    }

    // Prepare the query
    $filtered_query = "SELECT Pet.*, Shelter.name AS shelter_name FROM Pet";
    if ($useJoin) {
      $filtered_query .= " LEFT JOIN Shelter ON Pet.shelter_id = Shelter.shelter_id";
    } else {
      $filtered_query .= " LEFT JOIN Shelter ON Pet.shelter_id = Shelter.shelter_id"; // still join to get shelter name
    }

    if (!empty($conditions)) {
      $filtered_query .= " WHERE " . implode(" AND ", $conditions);
    }

    $filtered_query .= " ORDER BY Pet.pet_id ASC LIMIT 6";
    $filtered_result = $conn->query($filtered_query);

    echo '<div class="newest-pets">';
    echo '<h2>Your Pawfect Picks: ' . htmlspecialchars($latest_filter_name) . '</h2>';

    if ($filtered_result && $filtered_result->num_rows > 0) {
      echo '<div class="pet-grid">';
      while ($pet = $filtered_result->fetch_assoc()) {
        echo '<div class="pet-card">';
        echo '<img src="' . htmlspecialchars($pet['image_url']) . '" alt="' . htmlspecialchars($pet['name']) . '" class="pet-image" />';
        echo '<div class="pet-info">';
        echo '<h3>' . htmlspecialchars($pet['name']) . '</h3>';
        echo '<hr class="divider">';
        echo '<p><strong>Species:</strong> ' . htmlspecialchars($pet['species']) . '</p>';
        echo '<p><strong>Breed:</strong> ' . htmlspecialchars($pet['breed']) . '</p>';
        echo '<p><strong>Age:</strong> ' . htmlspecialchars($pet['age']) . '</p>';
        echo '<p><strong>Health:</strong> ' . htmlspecialchars($pet['health_status']) . '</p>';
        echo '<p><strong>Shelter:</strong> ' . htmlspecialchars($pet['shelter_name']) . '</p>';
        echo '<p><strong>Status:</strong> ' . htmlspecialchars($pet['adoption_status']) . '</p><br>';
        echo '<a href="views/pet.php?id=' . $pet['pet_id'] . '" class="view-details">🔍 View Details</a>';
        echo '</div>';
        echo '</div>';
      }
      echo '</div>';
    } else {
      echo '<p>No pets match your most recent filter.</p>';
    }

    echo '</div>';
  } else {
    echo '<h2>Your Pawfect Picks</h2>';
    echo '<div class="newest-pets"><h3>You have no saved filters yet.</h3></div>';
  }
}
?>

<!-- ---------------------- NEWEST PETS SECTION ---------------------- -->
<div class="newest-pets">
  <h2>Say Hello to Our Newest Paws</h2>
  <div class="pet-grid">
    <?php if ($newest_result && $newest_result->num_rows > 0): ?>
      <?php while ($row = $newest_result->fetch_assoc()): ?>
        <div class="pet-card">
          <img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" class="pet-image" />
          <div class="pet-info">
            <h3><?php echo htmlspecialchars($row['name']); ?></h3>
            <hr class="divider">
            <p><strong>Species:</strong> <?php echo htmlspecialchars($row['species']); ?></p>
            <p><strong>Breed:</strong> <?php echo htmlspecialchars($row['breed']); ?></p>
            <p><strong>Age:</strong> <?php echo htmlspecialchars($row['age']); ?></p>
            <p><strong>Status:</strong> <?php echo htmlspecialchars($row['adoption_status']); ?></p>
            <br>
            <a href="views/pet.php?id=<?php echo $row['pet_id']; ?>" class="view-details">🔍 View Details</a>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p>No pets available at the moment. Check back later!</p>
    <?php endif; ?>
  </div>
</div>

<?php include('includes/footer.php'); ?>
