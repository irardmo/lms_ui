<?php
// Initialize the session
session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role_id"] != 3){
    header("location: index.php");
    exit;
}

// Include header
include 'includes/header.php';
?>

<div class="main-content">
    <h1>Student Dashboard</h1>
    <p>Welcome to the student dashboard.</p>
</div>

<?php
// Include footer
include 'includes/footer.php';
?>