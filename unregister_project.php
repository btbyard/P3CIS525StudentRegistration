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

// Remove project registration for this user
$stmt = $pdo->prepare('SELECT time_slot_id FROM students WHERE umid = ?');
$stmt->execute([$umid]);
$prev = $stmt->fetch();
$prev_slot = $prev['time_slot_id'] ?? null;

if ($prev_slot) {
    // Free up previous slot
    $stmt = $pdo->prepare('UPDATE time_slots SET seats_remaining = seats_remaining + 1 WHERE id = ?');
    $stmt->execute([$prev_slot]);
}

// Remove project title and time slot from student record
$stmt = $pdo->prepare('UPDATE students SET project_title=NULL, time_slot_id=NULL WHERE umid=?');
$stmt->execute([$umid]);

// Redirect to home page with success message
header('Location: home.php?unregistered=1');
exit;
?>
