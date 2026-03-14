<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>
    <div class="form-box">
        <h1>Administrator Dashboard</h1>
        <ul>
            <li><a href="#attendance">View Attendance</a></li>
            
        </ul>
        <hr>
        <h2 id="attendance">Attendance Records</h2>
        <?php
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
        $stmt = $pdo->query('SELECT attendance.id, users.first_name, users.last_name, attendance.event_name, attendance.attendance_date FROM attendance JOIN users ON attendance.user_id = users.id ORDER BY attendance.attendance_date DESC');
        $stmt = $pdo->query('SELECT attendance.id, users.first_name, users.last_name, attendance.attendance_date FROM attendance JOIN users ON attendance.user_id = users.id ORDER BY attendance.attendance_date DESC');
        echo '<table border="1" cellpadding="6" style="margin-top:20px;">';
        echo '<table border="1" cellpadding="6" style="margin-top:20px; margin-left:auto; margin-right:auto; text-align:center;">';
        echo '<tr><th>ID</th><th>Name</th><th>Date</th></tr>';
        foreach ($stmt as $row) {
            echo '<tr style="text-align:center">';
            echo '<td>' . htmlspecialchars($row['id']) . '</td>';
            echo '<td>' . htmlspecialchars($row['first_name']) . ' ' . htmlspecialchars($row['last_name']) . '</td>';
            echo '<td>' . htmlspecialchars($row['attendance_date']) . '</td>';
            echo '</tr>';
        }
        echo '</table>'; 
        ?>
    </div>
</body>
</html>
