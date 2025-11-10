<?php
require_once 'db.php';
// Fetch all registered students and their details
$stmt = $pdo->query('SELECT s.umid, s.first_name, s.last_name, s.project_title, s.email, s.phone, t.slot_datetime FROM students s LEFT JOIN time_slots t ON s.time_slot_id = t.id WHERE s.project_title IS NOT NULL AND s.time_slot_id IS NOT NULL ORDER BY t.slot_datetime, s.last_name, s.first_name');
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Students</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1>Registered Students</h1>
    <table style="width:98%;max-width:900px;margin:30px auto;border-collapse:collapse;background:#fff;border-radius:10px;box-shadow:0 2px 12px rgba(44,62,80,0.08);">
        <thead style="background:#3f72af;color:#fff;">
            <tr>
                <th style="padding:12px 8px;text-align:left;">UMID</th>
                <th style="padding:12px 8px;text-align:left;">Name</th>
                <th style="padding:12px 8px;text-align:left;">Project Title</th>
                <th style="padding:12px 8px;text-align:left;">Email</th>
                <th style="padding:12px 8px;text-align:left;">Phone</th>
                <th style="padding:12px 8px;text-align:left;">Time Slot</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $student): ?>
            <tr>
                <td style="padding:10px 8px;border-top:1px solid #eee;vertical-align:top;"><?= htmlspecialchars($student['umid']) ?></td>
                <td style="padding:10px 8px;border-top:1px solid #eee;vertical-align:top;"><?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></td>
                <td style="padding:10px 8px;border-top:1px solid #eee;vertical-align:top;"><?= htmlspecialchars($student['project_title']) ?></td>
                <td style="padding:10px 8px;border-top:1px solid #eee;vertical-align:top;"><?= htmlspecialchars($student['email']) ?></td>
                <td style="padding:10px 8px;border-top:1px solid #eee;vertical-align:top;"><?= htmlspecialchars($student['phone']) ?></td>
                <td style="padding:10px 8px;border-top:1px solid #eee;vertical-align:top;"><?= $student['slot_datetime'] ? date('n/j/y, g:i A', strtotime($student['slot_datetime'])) : '' ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div style="text-align:center;margin-top:30px;">
        <a href="login.php" style="margin-right:18px;">Login</a>
        <a href="register.php">Register</a>
    </div>
</body>
</html>
