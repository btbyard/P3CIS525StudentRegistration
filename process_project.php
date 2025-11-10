
<?php
// Include database connection and start session for authentication
require_once 'db.php';
session_start();
// Redirect to login if user is not authenticated
if (!isset($_SESSION['student'])) {
    header('Location: login.php');
    exit;
}
$umid = $_SESSION['student']['umid'];

// Collect and validate project registration info
$project_title = trim($_POST['project_title'] ?? '');
$time_slot_id = $_POST['time_slot_id'] ?? '';
$errors = [];

// Validate project title and time slot selection
if ($project_title === '') {
    $errors['project_title'] = 'Project title is required.';
}
if (!$time_slot_id) {
    $errors['time_slot_id'] = 'Please select a time slot.';
}

// Check if selected time slot is available
$stmt = $pdo->prepare('SELECT seats_remaining FROM time_slots WHERE id = ?');
$stmt->execute([$time_slot_id]);
$slot = $stmt->fetch();
if (!$slot || ($slot['seats_remaining'] <= 0 && !is_student_in_slot($umid, $time_slot_id))) {
    $errors['time_slot_id'] = 'Selected time slot is FULL. Please choose another.';
}

// Helper function to check if student is already registered for the slot
function is_student_in_slot($umid, $slot_id) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT time_slot_id FROM students WHERE umid = ?');
    $stmt->execute([$umid]);
    $student = $stmt->fetch();
    return $student && $student['time_slot_id'] == $slot_id;
}

// If there are validation errors, save them to session and redirect back to home page
if ($errors) {
    $_SESSION['project_errors'] = $errors;
    $_SESSION['project_data'] = $_POST;
    header('Location: home.php');
    exit;
}

// Fetch previous time slot for the student
$stmt = $pdo->prepare('SELECT time_slot_id FROM students WHERE umid = ?');
$stmt->execute([$umid]);
$prev = $stmt->fetch();
$prev_slot = $prev['time_slot_id'] ?? null;

// If time slot changed, update seat counts in database
if ($prev_slot && $prev_slot != $time_slot_id) {
    // Free up previous slot
    $stmt = $pdo->prepare('UPDATE time_slots SET seats_remaining = seats_remaining + 1 WHERE id = ?');
    $stmt->execute([$prev_slot]);
    // Take new slot
    $stmt = $pdo->prepare('UPDATE time_slots SET seats_remaining = seats_remaining - 1 WHERE id = ?');
    $stmt->execute([$time_slot_id]);
} elseif (!$prev_slot) {
    // First time registration, just take new slot
    $stmt = $pdo->prepare('UPDATE time_slots SET seats_remaining = seats_remaining - 1 WHERE id = ?');
    $stmt->execute([$time_slot_id]);
}

// Update student record with project title and time slot
$stmt = $pdo->prepare('UPDATE students SET project_title=?, time_slot_id=? WHERE umid=?');
$stmt->execute([$project_title, $time_slot_id, $umid]);

// Redirect to home page with success message
header('Location: home.php?success=1');
exit;
?>
