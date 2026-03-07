<?php
// register.php - processes registration form data and adds a new user

$host = 'localhost';
$db   = 'eventattendance';
$user = 'root';
$pass = ''; // adjust if you have a password for root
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        echo "Username and password are required.";
        exit;
    }

    // hash the password before storing
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
    try {
        $stmt->execute([$username, $hash]);
        echo "Registration successful! <a href=\"index.html\">Go to login</a>";
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            echo "Username already taken.";
        } else {
            echo "Error: " . $e->getMessage();
        }
    }
} else {
    // show simple HTML form if accessed directly
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Register</title>
    </head>
    <body>
        <h1>Register</h1>
        <form action="" method="post">
            <label>Username: <input type="text" name="username" required></label><br>
            <label>Password: <input type="password" name="password" required></label><br>
            <button type="submit">Register</button>
        </form>
    </body>
    </html>
    <?php
}
