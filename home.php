<?php
// Include database connection and start session for user authentication
require_once 'db.php';
session_start();
// Redirect to login if user is not authenticated
if (!isset($_SESSION['student'])) {
    header('Location: login.php');
    exit;
}
$student = $_SESSION['student'];

// Fetch all available time slots from the database
$stmt = $pdo->query("SELECT id, slot_datetime, seats_remaining, max_seats FROM time_slots ORDER BY slot_datetime ASC");
$slots = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch current project registration info for the logged-in student
$stmt = $pdo->prepare('SELECT project_title, time_slot_id FROM students WHERE umid = ?');
$stmt->execute([$student['umid']]);
$reg = $stmt->fetch(PDO::FETCH_ASSOC);

$project_title = $reg['project_title'] ?? '';
$selected_slot = $reg['time_slot_id'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Registration</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1>Project Registration</h1>
    <?php
    // State Card: Show registration status and instructions
    if ($selected_slot) {
        // If registered, show green card with slot info
        foreach ($slots as $slot) {
            if ($slot['id'] == $selected_slot) {
                $slot_info = date('n/j/y, g:i A', strtotime($slot['slot_datetime']));
                break;
            }
        }
        echo '<div class="card-green">';
        echo 'Registered for: ' . htmlspecialchars($slot_info);
        if ($project_title) {
            echo '<br>Registered Project: <span style="color:#3f72af">' . htmlspecialchars($project_title) . '</span>';
        }
        echo '<br><span class="text-muted">To edit registration time select a new time slot below that isn\'t full and submit again.</span>';
        echo '<br><button onclick="document.getElementById(\'unregisterForm\').submit();" class="btn-red">Unregister Project</button>';
        echo '<form id="unregisterForm" action="unregister_project.php" method="post" style="display:none;"><input type="hidden" name="umid" value="' . htmlspecialchars($student['umid']) . '"></form>';
        echo '</div>';
    } else {
        // If not registered, show red card
        echo '<div class="card-red">';
        echo 'Not Registered.';
        echo '</div>';
    }
    ?>
    <!-- Project registration form: pre-filled with student info, only project title and time slot are editable -->
    <div class="card-main">
        <form action="process_project.php" method="post" autocomplete="off">
            <label for="umid">UMID:</label>
            <input type="text" name="umid" id="umid" value="<?= htmlspecialchars($student['umid']) ?>" readonly><br>
            <label for="first_name">First Name:</label>
            <input type="text" name="first_name" id="first_name" value="<?= htmlspecialchars($student['first_name']) ?>" readonly><br>
            <label for="last_name">Last Name:</label>
            <input type="text" name="last_name" id="last_name" value="<?= htmlspecialchars($student['last_name']) ?>" readonly><br>
            <label for="email">Email Address:</label>
            <input type="email" name="email" id="email" value="<?= htmlspecialchars($student['email']) ?>" readonly><br>
            <label for="phone">Phone Number:</label>
            <input type="text" name="phone" id="phone" value="<?= htmlspecialchars($student['phone']) ?>" readonly><br>
            <label for="project_title">Project Title:</label>
            <input type="text" name="project_title" id="project_title" required value="<?= htmlspecialchars($project_title) ?>"><br>
            <label for="time_slot">Choose a Time Slot:</label><br>
            <?php foreach ($slots as $slot): ?>
                <?php
                    // Format slot info and disable if full (unless already selected)
                    $date = date('n/j/y, g:i A', strtotime($slot['slot_datetime']));
                    $seats = $slot['seats_remaining'];
                    $full = $seats <= 0 && $selected_slot != $slot['id'];
                    $checked = $selected_slot == $slot['id'];
                ?>
                <input type="radio" name="time_slot_id" value="<?= $slot['id'] ?>" id="slot<?= $slot['id'] ?>" <?= $full ? 'disabled' : '' ?> <?= $checked ? 'checked' : '' ?> required>
                <label for="slot<?= $slot['id'] ?>">
                    <?= $date ?>, <?= $full ? 'FULL' : "$seats seats remaining" ?>
                </label><br>
            <?php endforeach; ?>
            <button type="submit" class="btn-blue"><?php echo $selected_slot ? 'Update Project Registration' : 'Submit Project Registration'; ?></button>
        </form>
        <hr class="divider">
        <div class="button-group" style="text-align:center;">
            <button onclick="window.location.href='logout.php'" class="btn-blue" style="width:100%;margin:10px 0 0 0;">Logout</button>
            <a href="students_public.php" class="btn-blue" style="width:100%;margin:10px 0 0 0;">View All Public Registrations</a>
        </div>
    </div>
</body>
</html>
