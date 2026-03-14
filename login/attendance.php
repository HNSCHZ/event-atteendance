<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../styles.css">
    <title>Attendance</title>
</head>
<body>
    <div class="form-box">
        <?php
        session_start();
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
            echo '<p>Error connecting to database: ' . $e->getMessage() . '</p>';
            exit;
        }
        // Get user id from session
        $user_id = $_SESSION['user_id'] ?? null;
        if (!$user_id) {
            echo '<h1>Error</h1><p>User not logged in.</p>';
            exit;
        }
        
        
        $attendance_date = date('Y-m-d');
        // Insert attendance
        $stmt = $pdo->prepare('INSERT INTO attendance (user_id, attendance_date) VALUES (?, ?)');
        try {
            $stmt->execute([$user_id, $attendance_date]);
            echo '<h1>ATTENDANCE SUCCESS!</h1>';
            echo '<p>Your attendance has been recorded. Thank you for attending!</p>';
        } catch (PDOException $e) {
            echo '<h1>Error</h1><p>Could not record attendance: ' . $e->getMessage() . '</p>';
        }
        ?>
        <br><br>
        <!-- Add user features here -->
    </div>
</body>
</html>