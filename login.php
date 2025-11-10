<?php
// Include database connection and start session for login state
require_once 'db.php';
session_start();

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and sanitize user input
    $umid = trim($_POST['umid'] ?? '');
    $password = $_POST['password'] ?? '';
    // Look up student by UMID
    $stmt = $pdo->prepare('SELECT * FROM students WHERE umid = ?');
    $stmt->execute([$umid]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
    // If student exists and password matches, log them in
    if ($student && password_verify($password, $student['password_hash'])) {
        // Store student info in session for later use
        $_SESSION['student'] = [
            'umid' => $student['umid'],
            'first_name' => $student['first_name'],
            'last_name' => $student['last_name'],
            'email' => $student['email'],
            'phone' => $student['phone']
        ];
        // Redirect to home page after successful login
        header('Location: home.php');
        exit;
    } else {
        // If login fails, show error and reload login page
        $_SESSION['login_error'] = 'Invalid UMID or password.';
        header('Location: login.php');
        exit;
    }
}

// Retrieve any previous login error from session
$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <!-- Link to main stylesheet and JS validation -->
    <link rel="stylesheet" href="css/style.css">
    <script src="js/login.js" defer></script>
</head>
<body>
    <h1>Login</h1>
    <!-- Login form for students -->
    <form action="login.php" method="post" autocomplete="off" style="max-width:400px; margin:40px auto;">
        <label for="umid">UMID:</label>
        <input type="text" name="umid" id="umid" maxlength="8" required><br>
        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required><br>
        <?php if ($error): ?><span class="error-msg"><?= htmlspecialchars($error) ?></span><br><?php endif; ?>
        <button type="submit">Login</button>
    </form>
    <p style="text-align:center;">Don't have an account? <a href="register.php">Register here</a> | <a href="students_public.php" style="margin-left:18px;">View All Public Registrations</a></p>
</body>
</html>
