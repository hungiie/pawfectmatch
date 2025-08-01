<?php
session_start();
include('../includes/header.php');
include('../config/db.php');

// Fetch shelter names for the dropdown
$shelterOptions = [];
$result = $conn->query("SELECT name FROM Shelter ORDER BY name ASC");
if ($result && $result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $shelterOptions[] = $row['name'];
  }
}
?>

<h2>Browse Pets</h2>

<!-- Filter Section -->
<div class="filter-container">

  <!-- Filter Name Input -->
  <div class="filter-row">
    <div class="filter-col full-width">
      <label for="filter-name">Filter Name:</label>
      <input type="text" id="filter-name" placeholder="Save Filter Set As.." required>
    </div>
  </div>

  <!-- Species and Size Filters -->
  <div class="filter-row">
    <div class="filter-col">
      <label for="species-filter">Species:</label>
      <select id="species-filter">
        <option value="">All</option>
        <option value="Dog">Dog</option>
        <option value="Cat">Cat</option>
      </select>
    </div>
    <div class="filter-col">
      <label for="size-filter">Size:</label>
      <select id="size-filter">
        <option value="">All</option>
        <option value="Small">Small</option>
        <option value="Medium">Medium</option>
        <option value="Large">Large</option>
      </select>
    </div>
  </div>

  <div class="filter-row">
    <div class="filter-col">
      <label for="health-filter">Health Status:</label>
      <select id="health-filter">
        <option value="">All</option>
        <option value="Healthy">Healthy</option>
        <option value="Minor Issues">Minor Issues</option>
        <option value="Special Needs">Special Needs</option>
      </select>
    </div>
    <div class="filter-col">
      <label for="status-filter">Adoption Status:</label>
      <select id="status-filter">
        <option value="">All</option>
        <option value="Available">Available</option>
        <option value="Pending">Pending</option>
        <option value="Adopted">Adopted</option>
      </select>
    </div>
  </div>

  <div class="filter-row">
    <div class="filter-col">
      <label for="location-filter">Location:</label>
      <select id="location-filter">
        <option value="">All</option>
        <option value="Calgary">Calgary</option>
        <option value="Montreal">Montreal</option>
        <option value="Toronto">Toronto</option>
        <option value="Vancouver">Vancouver</option>
      </select>
    </div>
    <div class="filter-col">
      <label for="shelter-filter">Shelter:</label>
      <select id="shelter-filter">
        <option value="">All</option>
        <?php foreach ($shelterOptions as $shelter): ?>
          <option value="<?= htmlspecialchars($shelter) ?>"><?= htmlspecialchars($shelter) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>

  <!-- Save Button or Login Prompt -->
  <?php if (isset($_SESSION['user_id'])): ?>
    <button id="save-filter-button">💾 Save Filter Set</button>
  <?php else: ?>
    <p><em><a href="login.php">Sign in</a> to save your filters.</em></p>
  <?php endif; ?>
</div>

<!-- Grid to Display Filtered Pets -->
<div id="pet-grid" class="pet-grid"></div>

<script>
$(document).ready(function () {
  function fetchPets() {
    const species      = $('#species-filter').val();
    const size         = $('#size-filter').val();
    const location     = $('#location-filter').val();
    const status       = $('#status-filter').val();
    const health       = $('#health-filter').val();
    const shelter_name = $('#shelter-filter').val();

    $.post('../scripts/filter_pets.php', {
      species,
      size,
      location,
      status,
      health,
      shelter_name
    }, function (data) {
      const pets = JSON.parse(data);
      let html = '';

      if (pets.length > 0) {
        pets.forEach(pet => {
          html += `
  <div class="pet-card">
    <div class="pet-image-container">
      <img src="../${pet.image_url}" alt="${pet.pet_name}" class="pet-image" />
    </div>
    <div class="pet-info">
      <h3>${pet.pet_name}</h3>
      <hr class="divider">
      <p><strong>Species:</strong> ${pet.species}</p>
      <p><strong>Breed:</strong> ${pet.breed}</p>
      <p><strong>Age:</strong> ${pet.age}</p>
      <p><strong>Health:</strong> ${pet.health_status}</p>
      <p><strong>Shelter:</strong> ${pet.shelter_name}</p>
      <p><strong>Status:</strong> ${pet.adoption_status}</p>
      <br>
      <a href="pet.php?id=${pet.pet_id}" class="view-details">🔍 View Details</a>
    </div>
  </div>
`;

        });
      } else {
        html = '<p class="no-results-message">😿 No pets match your filter. Try changing the options!</p>';
      }

      $('#pet-grid').html(html);
    });
  }

  // Load pets on page load.
  fetchPets();

  // Re-fetch pets when filters change
  $('#species-filter, #size-filter, #location-filter, #status-filter, #health-filter, #shelter-filter').on('change', fetchPets);

  // Save filter set
  $('#save-filter-button').click(function () {
    const filterName   = $('#filter-name').val().trim();
    const species      = $('#species-filter').val();
    const size         = $('#size-filter').val();
    const location     = $('#location-filter').val();
    const status       = $('#status-filter').val();
    const health       = $('#health-filter').val();
    const shelter_name = $('#shelter-filter').val();

    if (filterName === "") {
      alert("Please enter a filter name.");
      return;
    }

    $.post('../scripts/save_filter.php', {
      action: 'save',
      filter_name: filterName,
      species,
      size,
      location,
      status,
      health,
      shelter_name
    }, function (response) {
      alert(response);
    });
  });
});
</script>

<?php include('../includes/footer.php'); ?>
