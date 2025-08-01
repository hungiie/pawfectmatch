<?php
session_start(); // Start the session to access user session data.
include('../config/db.php'); // Include database connection.
include('../includes/header.php'); // Include the site header.

// Redirect to login if user is not authenticated.
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id']; // Get the logged-in user's ID.

// Fetch user data from the database.
$stmt = $conn->prepare("SELECT username, first_name, last_name, phone_number, email FROM Member WHERE member_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc(); // Store user info as associative array.
?>

<!-- User Info Update Form -->
<div class="login-container">
    <h2>Edit Your Information</h2>
    <form action="../scripts/update_settings.php" method="POST">
        <label for="first_name">First Name:</label>
        <input type="text" name="first_name" id="first_name" value="<?php echo htmlspecialchars($user['first_name']); ?>" required>

        <label for="last_name">Last Name:</label>
        <input type="text" name="last_name" id="last_name" value="<?php echo htmlspecialchars($user['last_name']); ?>" required>

        <label for="username">Username:</label>
        <input type="text" name="username" id="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>

        <label for="phone_number">Phone Number:</label>
        <input type="text" name="phone_number" id="phone_number" value="<?php echo htmlspecialchars($user['phone_number']); ?>">

        <label for="email">Email (Cannot Be Changed):</label>
        <input type="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>

        <button type="submit" class="login-button">Save Changes</button>
        <br><br>
        <p><a href="profile.php">Back to Profile</a></p>
    </form>
</div>

<?php include('../includes/footer.php'); // Include the site footer. ?>
