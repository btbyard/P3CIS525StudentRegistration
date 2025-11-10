<?php
// Include database connection and start session for error handling and data persistence
require_once 'db.php';
session_start();

// Helper function to check password strength
// Returns true if password meets all requirements
function is_valid_password($password) {
    return strlen($password) >= 8 &&
        preg_match('/[A-Z]/', $password) && // At least one uppercase letter
        preg_match('/[a-z]/', $password) && // At least one lowercase letter
        preg_match('/[0-9]/', $password) && // At least one number
        preg_match('/[^A-Za-z0-9]/', $password); // At least one special character
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect and sanitize user input
    $umid = trim($_POST['umid'] ?? '');
    $password = $_POST['password'] ?? '';
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $errors = [];

    // Validate UMID (must be exactly 8 digits)
    if (!preg_match('/^\d{8}$/', $umid)) {
        $errors['umid'] = 'UMID must be exactly 8 digits.';
    }
    // Validate password strength
    if (!is_valid_password($password)) {
        $errors['password'] = 'Password must be at least 8 characters and include uppercase, lowercase, number, and special symbol.';
    }
    // Validate first name
    if ($first_name === '') {
        $errors['first_name'] = 'First name is required.';
    }
    // Validate last name
    if ($last_name === '') {
        $errors['last_name'] = 'Last name is required.';
    }
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Invalid email format.';
    }
    // Validate phone format
    if (!preg_match('/^\d{3}-\d{3}-\d{4}$/', $phone)) {
        $errors['phone'] = 'Phone must be in format 999-999-9999.';
    }

    // Check for duplicate UMID in the database
    $stmt = $pdo->prepare('SELECT umid FROM students WHERE umid = ?');
    $stmt->execute([$umid]);
    if ($stmt->fetch()) {
        $errors['umid'] = 'UMID already registered. Please log in.';
    }

    // If there are validation errors, save them to session and redirect back to the form
    if ($errors) {
        $_SESSION['register_errors'] = $errors;
        $_SESSION['register_data'] = $_POST;
        header('Location: register.php');
        exit;
    }

    // Hash the password securely
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    // Insert new student into the database (project_title and time_slot_id are set later)
    $stmt = $pdo->prepare('INSERT INTO students (umid, password_hash, first_name, last_name, email, phone) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([$umid, $password_hash, $first_name, $last_name, $email, $phone]);
    // Indicate successful registration and redirect to login page
    $_SESSION['register_success'] = true;
    header('Location: login.php');
    exit;
}

// Retrieve any previous errors or form data from session for display
$errors = $_SESSION['register_errors'] ?? [];
$data = $_SESSION['register_data'] ?? [];
unset($_SESSION['register_errors'], $_SESSION['register_data']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <!-- Link to main stylesheet and JS validation -->
    <link rel="stylesheet" href="css/style.css">
    <script src="js/register.js" defer></script>
</head>
<body>
    <h1>Register</h1>
    <!-- Registration form for new students -->
    <form action="register.php" method="post" autocomplete="off" style="max-width:500px; margin:40px auto;">
        <label for="umid">UMID (8 digits):</label>
        <input type="text" name="umid" id="umid" maxlength="8" required value="<?= htmlspecialchars($data['umid'] ?? '') ?>" class="<?= isset($errors['umid']) ? 'error' : '' ?>">
        <?php if (isset($errors['umid'])): ?><span class="error-msg"><?= $errors['umid'] ?></span><?php endif; ?><br>
        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required class="<?= isset($errors['password']) ? 'error' : '' ?>">
        <?php if (isset($errors['password'])): ?><span class="error-msg"><?= $errors['password'] ?></span><?php endif; ?><br>
        <label for="first_name">First Name:</label>
        <input type="text" name="first_name" id="first_name" required value="<?= htmlspecialchars($data['first_name'] ?? '') ?>" class="<?= isset($errors['first_name']) ? 'error' : '' ?>">
        <?php if (isset($errors['first_name'])): ?><span class="error-msg"><?= $errors['first_name'] ?></span><?php endif; ?><br>
        <label for="last_name">Last Name:</label>
        <input type="text" name="last_name" id="last_name" required value="<?= htmlspecialchars($data['last_name'] ?? '') ?>" class="<?= isset($errors['last_name']) ? 'error' : '' ?>">
        <?php if (isset($errors['last_name'])): ?><span class="error-msg"><?= $errors['last_name'] ?></span><?php endif; ?><br>
        <label for="email">Email Address:</label>
        <input type="email" name="email" id="email" required value="<?= htmlspecialchars($data['email'] ?? '') ?>" class="<?= isset($errors['email']) ? 'error' : '' ?>">
        <?php if (isset($errors['email'])): ?><span class="error-msg"><?= $errors['email'] ?></span><?php endif; ?><br>
        <label for="phone">Phone Number (999-999-9999):</label>
        <input type="text" name="phone" id="phone" pattern="\d{3}-\d{3}-\d{4}" required value="<?= htmlspecialchars($data['phone'] ?? '') ?>" class="<?= isset($errors['phone']) ? 'error' : '' ?>">
        <?php if (isset($errors['phone'])): ?><span class="error-msg"><?= $errors['phone'] ?></span><?php endif; ?><br>
        <button type="submit">Register</button>
    </form>
    <p style="text-align:center;">Already have an account? <a href="login.php">Login here</a> | <a href="students_public.php" style="margin-left:18px;">View All Public Registrations</a></p>
</body>
</html>
