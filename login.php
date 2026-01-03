<?php
session_start();
require_once 'db.php';

$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';
$bgColor = $theme === 'dark' ? '#111' : '#fff';
$textColor = $theme === 'dark' ? '#fff' : '#000';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = trim($_POST['student_id']);
    $password = trim($_POST['password']);
    
    if (empty($student_id) || empty($password)) {
        $error = "Please fill all fields!";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT student_id, full_name, password_hash FROM students WHERE student_id = ?");
            $stmt->execute([$student_id]);
            $student = $stmt->fetch();
            
            if ($student && password_verify($password, $student['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['logged_in'] = true;
                $_SESSION['student_id'] = $student['student_id'];
                $_SESSION['name'] = $student['full_name'];
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Invalid Student ID or Password!";
            }
        } catch(PDOException $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Student Portal</title>
    <style>
        body { 
            font-family: Arial; 
            background: <?php echo $bgColor; ?>; 
            color: <?php echo $textColor; ?>;
            margin: 0;
            padding: 20px;
        }
        .container { 
            max-width: 400px;
            margin: 50px auto;
            padding: 20px;
            border-radius: 8px;
            background: <?php echo $theme === 'dark' ? '#222' : '#f5f5f5'; ?>;
        }
        h2 { margin-top: 0; }
        input, button {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
        }
        button {
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover { background: #0069d9; }
        .error { 
            color: #dc3545; 
            background: #f8d7da;
            padding: 10px;
            border-radius: 4px;
            margin: 10px 0;
        }
        .register-link { 
            text-align: center; 
            margin-top: 20px;
        }
        .register-link a { color: #007bff; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Student Login</h2>
        
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <input type="text" name="student_id" placeholder="Student ID" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        
        <div class="register-link">
            Don't have an account? <a href="register.php">Register here</a>
        </div>
    </div>
</body>
</html>