<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-box active">
    <h2>Welcome to Dashboard</h2>
    <p>Select an option</p>

    <button onclick="location.href='report.html'">Report Violation</button><br><br>
    <button onclick="location.href='status.html'">View Status</button><br><br>
    <button onclick="location.href='logout.php'">Logout</button>
</div>

</body>
</html>
