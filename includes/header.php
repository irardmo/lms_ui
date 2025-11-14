<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School LMS</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="header">
        <div class="logo">
            <a href="index.php">School LMS</a>
        </div>
        <div class="user-info">
            <span>Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?></span>
            <a href="logout.php">Logout</a>
        </div>
    </div>
    <div class="sidebar">
        <ul>
            <?php
            if($_SESSION['role_id'] == 1) { // Admin
                echo '<li><a href="admin_dashboard.php">Dashboard</a></li>';
                echo '<li><a href="#">User Management</a></li>';
                echo '<li><a href="#">Academic Structure</a></li>';
                echo '<li><a href="#">Class & Schedule</a></li>';
                echo '<li><a href="#">System Settings</a></li>';
            } else if($_SESSION['role_id'] == 2) { // Teacher
                echo '<li><a href="teacher_dashboard.php">Dashboard</a></li>';
                echo '<li><a href="#">My Classes</a></li>';
                echo '<li><a href="#">Grades</a></li>';
                echo '<li><a href="#">Attendance</a></li>';
            } else if($_SESSION['role_id'] == 3) { // Student
                echo '<li><a href="student_dashboard.php">Dashboard</a></li>';
                echo '<li><a href="#">My Grades</a></li>';
                echo '<li><a href="#">Requests</a></li>';
                echo '<li><a href="#">Evaluation</a></li>';
            } else if($_SESSION['role_id'] == 4) { // Registrar
                echo '<li><a href="registrar_dashboard.php">Dashboard</a></li>';
                echo '<li><a href="#">Student Records</a></li>';
                echo '<li><a href="#">Scheduling</a></li>';
                echo '<li><a href="#">Grades Management</a></li>';
            }
            ?>
        </ul>
    </div>
</body>
</html>