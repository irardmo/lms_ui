<?php
// Initialize the session
session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role_id"] != 1){
    header("location: index.php");
    exit;
}

// Include header
include 'includes/header.php';
?>

<div class="main-content">
    <h1>Admin Dashboard</h1>
    <div class="dashboard-widgets">
        <div class="widget">
            <h2>User Management</h2>
            <p>Manage user accounts, roles, and permissions.</p>
            <a href="#">Go to User Management</a>
        </div>
        <div class="widget">
            <h2>Academic Structure</h2>
            <p>Manage courses, subjects, and curriculum.</p>
            <a href="#">Go to Academic Structure</a>
        </div>
        <div class="widget">
            <h2>Class & Schedule</h2>
            <p>Manage class schedules and room assignments.</p>
            <a href="#">Go to Class & Schedule</a>
        </div>
        <div class="widget">
            <h2>System Settings</h2>
            <p>Configure system-wide settings and preferences.</p>
            <a href="#">Go to System Settings</a>
        </div>
    </div>
</div>

<?php
// Include footer
include 'includes/footer.php';
?>
<style>
.dashboard-widgets {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    grid-gap: 20px;
}
.widget {
    background-color: #fff;
    padding: 20px;
    border-radius: 5px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}
</style>