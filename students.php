
<?php
// Include database connection
require_once 'db.php';
// Fetch all registered students and their time slots from the database
$stmt = $pdo->query('SELECT s.umid, s.first_name, s.last_name, s.project_title, s.email, s.phone, t.slot_datetime FROM students s JOIN time_slots t ON s.time_slot_id = t.id ORDER BY t.slot_datetime, s.last_name');
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registered Students</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Table styling for public student list */
        table { width: 95%; margin: 40px auto; border-collapse: collapse; background: #fff; box-shadow: 0 2px 12px rgba(44,62,80,0.08); }
        th, td { padding: 12px 10px; border-bottom: 1px solid #dbe2ef; text-align: left; }
        th { background: #3f72af; color: #fff; }
        tr:nth-child(even) { background: #f7f9fc; }
        h1 { text-align: center; margin-top: 40px; }
    </style>
</head>
<body>
    <h1>Registered Students</h1>
    <!-- Public table of all registered students and their details -->
    <table>
        <tr>
            <th>UMID</th>
            <th>Name</th>
            <th>Project Title</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Time Slot</th>
        </tr>
        <?php foreach ($students as $student): ?>
        <tr>
            <td><?= htmlspecialchars($student['umid']) ?></td>
            <td><?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></td>
            <td><?= htmlspecialchars($student['project_title']) ?></td>
            <td><?= htmlspecialchars($student['email']) ?></td>
            <td><?= htmlspecialchars($student['phone']) ?></td>
            <td><?= date('n/j/y, g:i A', strtotime($student['slot_datetime'])) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
