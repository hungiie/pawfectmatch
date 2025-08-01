<?php
// Enable full error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start output buffering and session
ob_start();
session_start();

include('../includes/header.php');
include('../config/db.php');

$message = "";

// Handle form submission on POST request.
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username     = trim($_POST['username']);
    $password     = $_POST['password'];
    $email        = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $first_name   = trim($_POST['first_name']);
    $last_name    = trim($_POST['last_name']);
    $phone_number = trim($_POST['phone_number']);

    // Validate username format.
    if (!preg_match('/^[a-zA-Z0-9_]{4,20}$/', $username)) {
        $message = "Your username must be 4 to 20 characters and can only contain letters, numbers, and underscores.";
    } else {
        // Check if username already exists.
        $check = $conn->prepare("SELECT member_id FROM Member WHERE username = ?");
        $check->bind_param("s", $username);
        $check->execute();
        $check_result = $check->get_result();

        if ($check_result->num_rows > 0) {
            $message = "The username is already taken. Please choose another.";
        } else {
            // Hash password securely.
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert new member.
            $stmt = $conn->prepare("INSERT INTO Member (username, password, first_name, last_name, email, phone_number) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $username, $hashed_password, $first_name, $last_name, $email, $phone_number);

            if ($stmt->execute()) {
                // Ensure no output has been sent
                if (headers_sent($file, $line)) {
                    die("Headers already sent in $file on line $line");
                }

                header("Location: login.php?registered=1");
                exit();
            } else {
                $message = "Database Error: " . $stmt->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sign up - PawfectMatch</title>
    <link rel="stylesheet" href="http://localhost/pawfect_match/assets/css/style.css">
</head>
<body>
    <div class="login-container">
        <h2>Become a PawfectMatch Member!</h2>

        <?php if (!empty($message)): ?>
            <p class="error"><?php echo $message; ?></p>
        <?php endif; ?>

        <form action="register.php" method="POST">
            <label for="first_name">First Name:</label>
            <input type="text" id="first_name" name="first_name" placeholder="Jane" required>

            <label for="last_name">Last Name:</label>
            <input type="text" id="last_name" name="last_name" placeholder="Doe" required>

            <label for="username">Username:</label>
            <input type="text" id="username" name="username" placeholder="janedoe123" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" placeholder="••••••••" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" placeholder="you@example.com" required>

            <label for="phone_number">Phone Number:</label>
            <input type="text" id="phone_number" name="phone_number" placeholder="(123) 456-7890" required>

            <button type="submit" class="login-button">Sign Up</button>
            <br><br>
            <p>Already Have An Account? <a href="login.php">Log In</a></p>
        </form>
    </div>
</body>
</html>

<?php
include('../includes/footer.php');
ob_end_flush(); // Send output if no redirection
?>
