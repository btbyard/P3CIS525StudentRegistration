
<?php
// Include database connection and start session for authentication
require_once 'db.php';
session_start();

// Helper function to check password strength (used for validation)
function is_valid_password($password) {
    return strlen($password) >= 8 &&
        preg_match('/[A-Z]/', $password) &&
        preg_match('/[a-z]/', $password) &&
        preg_match('/[0-9]/', $password) &&
        preg_match('/[^A-Za-z0-9]/', $password);
}

// Get UMID and action from POST data
$umid = trim($_POST['umid'] ?? '');
$action = $_POST['action'] ?? '';
$edit_password = $_POST['edit_password'] ?? '';

// Fetch student record from database
$stmt = $pdo->prepare('SELECT * FROM students WHERE umid = ?');
$stmt->execute([$umid]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

// Authenticate user by verifying password
if (!$student || !password_verify($edit_password, $student['password_hash'])) {
    $_SESSION['edit_error'] = 'Invalid password.';
    header('Location: edit.php');
    exit;
}

if ($action === 'edit') {
    // Collect and validate updated registration info
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $project_title = trim($_POST['project_title'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $time_slot_id = $_POST['time_slot_id'] ?? '';
    $errors = [];

    // Validate all fields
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

    // If time slot changed, check if new slot is available
    if ($time_slot_id != $student['time_slot_id']) {
        $stmt = $pdo->prepare('SELECT seats_remaining FROM time_slots WHERE id = ?');
        $stmt->execute([$time_slot_id]);
        $slot = $stmt->fetch();
        if (!$slot || $slot['seats_remaining'] <= 0) {
            $errors['time_slot_id'] = 'Selected time slot is FULL. Please choose another.';
        }
    }

    // If there are validation errors, show error and reload edit form
    if ($errors) {
        $_SESSION['edit_error'] = implode(' ', $errors);
        header('Location: edit.php');
        exit;
    }

    // If time slot changed, update seat counts in database
    if ($time_slot_id != $student['time_slot_id']) {
        // Free up old slot
        $stmt = $pdo->prepare('UPDATE time_slots SET seats_remaining = seats_remaining + 1 WHERE id = ?');
        $stmt->execute([$student['time_slot_id']]);
        // Take new slot
        $stmt = $pdo->prepare('UPDATE time_slots SET seats_remaining = seats_remaining - 1 WHERE id = ?');
        $stmt->execute([$time_slot_id]);
    }

    // Update student record with new info
    $stmt = $pdo->prepare('UPDATE students SET first_name=?, last_name=?, project_title=?, email=?, phone=?, time_slot_id=? WHERE umid=?');
    $stmt->execute([$first_name, $last_name, $project_title, $email, $phone, $time_slot_id, $umid]);

    // Redirect to edit page with success message
    header('Location: edit.php?success=1');
    exit;
}

if ($action === 'delete') {
    // Free up seat in time slot before deleting registration
    $stmt = $pdo->prepare('UPDATE time_slots SET seats_remaining = seats_remaining + 1 WHERE id = ?');
    $stmt->execute([$student['time_slot_id']]);
    // Delete student registration from database
    $stmt = $pdo->prepare('DELETE FROM students WHERE umid = ?');
    $stmt->execute([$umid]);
    // Redirect to edit page with deleted message
    header('Location: edit.php?deleted=1');
    exit;
}

// Default: redirect back to edit page
header('Location: edit.php');
exit;
?>
