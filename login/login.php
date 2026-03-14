<?php
// login.php - handles login form submission

$host = 'localhost';
$db   = 'eventattendance';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die('Connection failed: ' . $e->getMessage());
}

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        echo "Username and password are required.";
        exit;
    }

    $stmt = $pdo->prepare('SELECT id, password, attendee_type FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['attendee_type'] = $user['attendee_type'];
        if ($user['attendee_type'] === 'Administrator') {
            header('Location: admin_dashboard.php');
            exit;
        } else {
            header('Location: user_dashboard.php');
            exit;
        }
    } else {
        echo "Invalid username or password.";
    }
} else {
    header('Location: index.html');
    exit;
}
