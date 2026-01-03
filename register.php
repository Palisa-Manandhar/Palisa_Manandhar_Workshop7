<?php
session_start();
require_once 'db.php';

$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';
$bgColor = $theme === 'dark' ? '#111' : '#fff';
$textColor = $theme === 'dark' ? '#fff' : '#000';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = trim($_POST['student_id']);
    $full_name = trim($_POST['full_name']);  
    $password = trim($_POST['password']);
    
    if (empty($student_id) || empty($full_name) || empty($password)) {
        $error = "All fields are required!";
    } else {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        
        try {
            $stmt = $pdo->prepare("INSERT INTO students (student_id, full_name, password_hash) VALUES (:student_id, :full_name, :password_hash)");
            $stmt->execute([
                ':student_id' => $student_id,
                ':full_name' => $full_name,
                ':password_hash' => $hashed_password
            ]);
            
            $success = "Registration successful! You will be redirected to login...";
            header("refresh:3;url=login.php");
            
        } catch(PDOException $e) {
            $error = "Error: Student ID might already exist or " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - Student Portal</title>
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
            background: #28a745;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover { background: #218838; }
        .error { 
            color: #dc3545; 
            background: #f8d7da;
            padding: 10px;
            border-radius: 4px;
            margin: 10px 0;
        }
        .success { 
            color: #155724; 
            background: #d4edda;
            padding: 10px;
            border-radius: 4px;
            margin: 10px 0;
        }
        .login-link { 
            text-align: center; 
            margin-top: 20px;
        }
        .login-link a { color: #007bff; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Student Registration</h2>
        
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <input type="text" name="student_id" placeholder="Student ID" required>
            <input type="text" name="full_name" placeholder="Full Name" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Register</button>
        </form>
        
        <div class="login-link">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </div>
</body>
</html>