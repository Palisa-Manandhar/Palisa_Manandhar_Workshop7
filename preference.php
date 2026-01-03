<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['theme'])) {
    $theme = $_POST['theme'];
    setcookie('theme', $theme, time() + (86400 * 30), "/");
    header("Location: dashboard.php");
    exit();
}

$current_theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';
$bgColor = $current_theme === 'dark' ? '#111' : '#fff';
$textColor = $current_theme === 'dark' ? '#fff' : '#000';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Theme Preference</title>
    <style>
        body { 
            font-family: Arial; 
            background: <?php echo $bgColor; ?>; 
            color: <?php echo $textColor; ?>;
            margin: 0;
            padding: 20px;
        }
        .container { 
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
            border-radius: 8px;
            background: <?php echo $current_theme === 'dark' ? '#222' : '#f5f5f5'; ?>;
        }
        .nav { margin-bottom: 20px; }
        .nav a {
            color: #007bff;
            text-decoration: none;
        }
        .nav a:hover { text-decoration: underline; }
        .theme-option { 
            padding: 15px;
            margin: 10px 0;
            border: 2px solid #ddd;
            border-radius: 8px;
            cursor: pointer;
        }
        .theme-option:hover { 
            background: <?php echo $current_theme === 'dark' ? '#333' : '#e9ecef'; ?>;
        }
        .light { 
            background: white; 
            color: black;
            border-color: #ccc;
        }
        .dark { 
            background: #333; 
            color: white;
            border-color: #555;
        }
        button { 
            background: #007bff;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 20px;
            width: 100%;
        }
        button:hover { background: #0069d9; }
        { 
            margin-top: 20px;
            padding: 10px;
            background: <?php echo $current_theme === 'dark' ? '#333' : '#e9ecef'; ?>;
            border-radius: 4px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav">
            <a href="dashboard.php">← Back to Dashboard</a>
        </div>
        
        <h2>Theme Preference</h2>
        
        <form method="POST" action="">
            <div class="theme-option light">
                <input type="radio" name="theme" value="light" id="light" <?php echo ($current_theme == 'light') ? 'checked' : ''; ?>>
                <label for="light"><strong>Light Mode</strong> - White background with dark text</label>
            </div>
            
            <div class="theme-option dark">
                <input type="radio" name="theme" value="dark" id="dark" <?php echo ($current_theme == 'dark') ? 'checked' : ''; ?>>
                <label for="dark"><strong>Dark Mode</strong> - Dark background with light text</label>
            </div>
            
            <button type="submit">Save Preference</button>
        </form>
    </div>
</body>
</html>