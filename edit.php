
<?php
// Include database connection and start session for authentication
require_once 'db.php';
session_start();

// Step 1: Show login form for edit/delete if not authenticated yet
if (!isset($_POST['umid']) || !isset($_POST['password'])) {
    $error = $_SESSION['edit_error'] ?? '';
    unset($_SESSION['edit_error']);
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Edit/Delete Registration</title>
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body>
        <h1>Edit/Delete Registration</h1>
        <!-- Login form for edit/delete access -->
        <form action="edit.php" method="post" autocomplete="off" style="max-width:400px; margin:40px auto;">
            <label for="umid">UMID:</label>
            <input type="text" name="umid" id="umid" maxlength="8" required><br>
            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required><br>
            <?php if ($error): ?><span class="error-msg"><?= htmlspecialchars($error) ?></span><br><?php endif; ?>
            <button type="submit">Login</button>
        </form>
    </body>
    </html>
    <?php
    exit;
}

// Step 2: Authenticate user for edit/delete
$umid = trim($_POST['umid']);
$password = $_POST['password'];
$stmt = $pdo->prepare('SELECT * FROM students WHERE umid = ?');
$stmt->execute([$umid]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

// If authentication fails, show error and reload login form
if (!$student || !password_verify($password, $student['password_hash'])) {
    $_SESSION['edit_error'] = 'Invalid UMID or password.';
    header('Location: edit.php');
    exit;
}

// Step 3: Show edit/delete form with current registration info
// Fetch all time slots for selection
$stmt = $pdo->query("SELECT id, slot_datetime, seats_remaining, max_seats FROM time_slots ORDER BY slot_datetime ASC");
$slots = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit/Delete Registration</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1>Edit/Delete Registration</h1>
    <!-- Edit/delete form for authenticated student -->
    <form action="process_edit.php" method="post" autocomplete="off" style="max-width:500px; margin:40px auto;">
        <input type="hidden" name="umid" value="<?= htmlspecialchars($student['umid']) ?>">
        <label for="first_name">First Name:</label>
        <input type="text" name="first_name" id="first_name" required value="<?= htmlspecialchars($student['first_name']) ?>"><br>
        <label for="last_name">Last Name:</label>
        <input type="text" name="last_name" id="last_name" required value="<?= htmlspecialchars($student['last_name']) ?>"><br>
        <label for="project_title">Project Title:</label>
        <input type="text" name="project_title" id="project_title" required value="<?= htmlspecialchars($student['project_title']) ?>"><br>
        <label for="email">Email Address:</label>
        <input type="email" name="email" id="email" required value="<?= htmlspecialchars($student['email']) ?>"><br>
        <label for="phone">Phone Number (999-999-9999):</label>
        <input type="text" name="phone" id="phone" pattern="\d{3}-\d{3}-\d{4}" required value="<?= htmlspecialchars($student['phone']) ?>"><br>
        <label for="time_slot">Choose a Time Slot:</label><br>
        <?php foreach ($slots as $slot): ?>
            <?php
                // Format slot info and disable if full (unless already selected)
                $date = date('n/j/y, g:i A', strtotime($slot['slot_datetime']));
                $seats = $slot['seats_remaining'];
                $full = $seats <= 0 && $student['time_slot_id'] != $slot['id'];
                $checked = $student['time_slot_id'] == $slot['id'];
            ?>
            <input type="radio" name="time_slot_id" value="<?= $slot['id'] ?>" id="slot<?= $slot['id'] ?>" <?= $full ? 'disabled' : '' ?> <?= $checked ? 'checked' : '' ?> required>
            <label for="slot<?= $slot['id'] ?>">
                <?= $date ?>, <?= $full ? 'FULL' : "$seats seats remaining" ?>
            </label><br>
        <?php endforeach; ?>
        <label for="edit_password">Password (required to save changes):</label>
        <input type="password" name="edit_password" id="edit_password" required><br>
        <button type="submit" name="action" value="edit">Save Changes</button>
        <button type="submit" name="action" value="delete" style="background:#e74c3c; margin-left:10px;">Delete Registration</button>
    </form>
</body>
</html>
