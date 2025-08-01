<?php
session_start();

include('../includes/header.php');
include('../config/db.php');

$message = "";

if (isset($_GET['registered']) && $_GET['registered'] == 1) {
    $message = "You have successfully registered! Please log in below.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM Member WHERE username = ?");
    if (!$stmt) {
        die("Database query failed: " . $conn->error);
    }

    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['member_id'];
            $_SESSION['username'] = $user['username'];

            header("Location: ../index.php");
            exit();
        } else {
            $message = "Invalid username or password.";
        }
    } else {
        $message = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - PawfectMatch</title>
    <link rel="stylesheet" href="http://localhost/pawfect_match/assets/css/style.css">
</head>
<body>
    <div class="login-container">
        <h2>Sign In to PawfectMatch</h2>

        <?php if (!empty($message)): ?>
            <p class="error"><?php echo $message; ?></p>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit" class="login-button">Sign In</button>
            <br><br>
            <p>Don't Have An Account? <a href="register.php">Sign Up</a></p>
        </form>
    </div>
</body>
</html>

<?php include('../includes/footer.php'); ?>
