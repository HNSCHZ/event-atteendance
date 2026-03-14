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
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $contact_number = trim($_POST['contact_number'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $attendee_type = trim($_POST['attendee_type'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validation: all fields required
    if ($first_name === '' || $last_name === '' || $gender === '' || $contact_number === '' || $email === '' || $attendee_type === '' || $username === '' || $password === '') {
        echo "All fields are required.";
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO users (first_name, last_name, gender, contact_number, email, attendee_type, username, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
    try {
        $stmt->execute([$first_name, $last_name, $gender, $contact_number, $email, $attendee_type, $username, $hash]);
        echo "Registration successful! <a href=\"index.html\">Go to login</a>";
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            echo "Username or email already taken.";
        } else {
            echo "Error: " . $e->getMessage();
        }
    }
} else {
    // show registration form
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Register</title>
        <link rel="stylesheet" href="../styles.css">
        <style>
            label { display: block; margin: 8px 0; }
        </style>
    </head>
    <body>
        <h1 id="register">Register</h1>
        <div class="form-box">
        <form id="registerForm" action="" method="post">
            <label>First Name: <input type="text" name="first_name" required></label>
            <label>Last Name: <input type="text" name="last_name" required></label>
            <label>Gender:
                <select name="gender" required>
                    <option value="">Select</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </label>
            <label>Contact Number: <input type="text" name="contact_number" required></label>
            <label>Email Address: <input type="email" name="email" required></label>
            <label>Type of Attendee:
                <select name="attendee_type" required>
                    <option value="">Select</option>
                    <option value="Guest">Guest</option>
                    <option value="Visitor">Visitor</option>
                    <option value="Student">Student</option>
                    <option value="Coordinator">Coordinator</option>
                    <option value="Other">Other</option>
                    <option value="Administrator">Administrator</option>
                </select>
            </label>
            <label>Username: <input type="text" name="username" required></label>
            <label>Password: <input type="password" name="password" required></label>
            <button type="submit">Register</button>
        </form>
    </div>
    </body>
    </html>
    <?php
}
