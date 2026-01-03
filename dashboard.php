<?php
session_start();

if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';
$bgColor = $theme === 'dark' ? '#111' : '#fff';
$textColor = $theme === 'dark' ? '#fff' : '#000';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Student Portal</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background: <?php echo $bgColor; ?>; 
            color: <?php echo $textColor; ?>;
            margin: 0;
            padding: 20px;
        }
        .container { 
            max-width: 800px;
            margin: 0 auto;
        }
        .header { 
            background: #007bff; 
            color: white; 
            padding: 20px; 
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .nav { 
            margin: 20px 0;
        }
        .nav a {
            display: inline-block;
            padding: 10px 15px;
            margin-right: 10px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
        }
        .nav a:hover { 
            opacity: 0.9; 
        }
        .nav a.logout { 
            background: #dc3545; 
        }
        .content { 
            padding: 20px; 
            border-radius: 8px;
            background: <?php echo $theme === 'dark' ? '#222' : '#f5f5f5'; ?>;
        }
        ul { 
            padding-left: 20px;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['name'] ?? 'Student'); ?>!</h1>
            <p>Student ID: <?php echo htmlspecialchars($_SESSION['student_id'] ?? 'N/A'); ?></p>
        </div>
        
        <div class="nav">
            <a href="dashboard.php">Dashboard</a>
            <a href="preference.php">Theme Preference</a>
            <a href="dashboard.php?logout=true" class="logout">Logout</a>
        </div>
        
        <div class="content">
            <h2>Student Grade Portal</h2>
            <p>This is your dashboard.</p>
            <p>Current theme: <strong><?php echo $theme; ?> mode</strong></p>
        </div>
    </div>
</body>
</html>