<?php
/**
 * Dashboard Page
 */
require_once '../config/config.php';

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Task Management</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; }
        .header { background: #007bff; color: white; padding: 15px; margin: -20px -20px 20px; }
        .stats { display: flex; gap: 20px; margin: 20px 0; }
        .stat-box { flex: 1; padding: 20px; background: #f8f9fa; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Dashboard</h1>
    </div>
    
    <div class="stats">
        <div class="stat-box">
            <h3>Total Tasks</h3>
            <p style="font-size: 2em;">0</p>
        </div>
        <div class="stat-box">
            <h3>Completed</h3>
            <p style="font-size: 2em;">0</p>
        </div>
        <div class="stat-box">
            <h3>Pending</h3>
            <p style="font-size: 2em;">0</p>
        </div>
    </div>
    
    <p>Welcome to the Task Management System!</p>
    <p>This is a demo dashboard. Full implementation available in source code.</p>
</body>
</html>
