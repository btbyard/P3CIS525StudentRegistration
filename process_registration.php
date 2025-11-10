
<?php
// Include database connection
require_once 'db.php';

// Helper function to check password strength
function is_valid_password($password) {
    return strlen($password) >= 8 &&
        preg_match('/[A-Z]/', $password) &&
        preg_match('/[a-z]/', $password) &&
        preg_match('/[0-9]/', $password) &&
        preg_match('/[^A-Za-z0-9]/', $password);
}

// Collect POST data from registration form
$umid = trim($_POST['umid'] ?? '');
$password = $_POST['password'] ?? '';
$first_name = trim($_POST['first_name'] ?? '');
$last_name = trim($_POST['last_name'] ?? '');
$project_title = trim($_POST['project_title'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$time_slot_id = $_POST['time_slot_id'] ?? '';

$errors = [];

// Validate all input fields
if (!preg_match('/^\d{8}$/', $umid)) {
    $errors['umid'] = 'UMID must be exactly 8 digits.';
}
if (!is_valid_password($password)) {
    $errors['password'] = 'Password must be at least 8 characters and include uppercase, lowercase, number, and special symbol.';
}
if ($first_name === '') {
    $errors['first_name'] = 'First name is required.';
}
if ($last_name === '') {
    $errors['last_name'] = 'Last name is required.';
}
if ($project_title === '') {
    $errors['project_title'] = 'Project title is required.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Invalid email format.';
}
if (!preg_match('/^\d{3}-\d{3}-\d{4}$/', $phone)) {
    $errors['phone'] = 'Phone must be in format 999-999-9999.';
}
if (!$time_slot_id) {
    $errors['time_slot_id'] = 'Please select a time slot.';
}

// If there are validation errors, save them to session and redirect back to the form
if ($errors) {
    session_start();
    $_SESSION['form_errors'] = $errors;
    $_SESSION['form_data'] = $_POST;
    header('Location: index.php');
    exit;
}

// Check for duplicate UMID in the database
$stmt = $pdo->prepare('SELECT umid FROM students WHERE umid = ?');
$stmt->execute([$umid]);
if ($stmt->fetch()) {
    session_start();
    $_SESSION['form_errors'] = ['umid' => 'UMID already registered. Please log in to edit or delete your registration.'];
    $_SESSION['form_data'] = $_POST;
    header('Location: index.php');
    exit;
}

// Check if selected time slot is available
$stmt = $pdo->prepare('SELECT seats_remaining FROM time_slots WHERE id = ?');
$stmt->execute([$time_slot_id]);
$slot = $stmt->fetch();
if (!$slot || $slot['seats_remaining'] <= 0) {
    session_start();
    $_SESSION['form_errors'] = ['time_slot_id' => 'Selected time slot is FULL. Please choose another.'];
    $_SESSION['form_data'] = $_POST;
    header('Location: index.php');
    exit;
}

// Hash the password securely
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Insert new student registration into the database
$stmt = $pdo->prepare('INSERT INTO students (umid, password_hash, first_name, last_name, project_title, email, phone, time_slot_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
$stmt->execute([$umid, $password_hash, $first_name, $last_name, $project_title, $email, $phone, $time_slot_id]);

// Update seat count for the selected time slot
$stmt = $pdo->prepare('UPDATE time_slots SET seats_remaining = seats_remaining - 1 WHERE id = ?');
$stmt->execute([$time_slot_id]);

// Redirect to registration page with success message
header('Location: index.php?success=1');
exit;
?>
