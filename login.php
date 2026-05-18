<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
 
include 'config.php';
session_start();
 
$error_message = "";
 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_input     = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password_input = mysqli_real_escape_string($conn, trim($_POST['password']));
 
    
    $query  = "SELECT * FROM username WHERE name='$user_input' AND password='$password_input'";
    $result = $conn->query($query);
 
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['name'];
        $_SESSION['role']     = $user['role'] ?? 'user';
 
        if ($_SESSION['role'] === 'admin') {
            header("Location: admin_dashboard.php");
        } else {
            header("Location: dashboard.php");
        }
        exit();
    } else {
        $error_message = "<p style='color:red; font-weight:bold;'>❌ Invalid Username or Password!</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Quran App</title>
    <style>
        body { background:#FFF5F7; font-family:'Segoe UI',sans-serif; display:flex; justify-content:center; align-items:center; height:100vh; margin:0; }
        .card { background:white; border:1px solid #FFD1DC; padding:40px; border-radius:15px; box-shadow:0 4px 15px rgba(255,209,220,0.4); text-align:center; width:320px; }
        h2 { color:#AA7C11; margin-bottom:25px; }
        .input-field { width:100%; padding:12px; margin-bottom:15px; border:1px solid #D4AF37; border-radius:8px; background:#FFF0F2; box-sizing:border-box; outline:none; }
        .btn { background:#D4AF37; color:white; border:none; width:100%; padding:12px; border-radius:25px; font-weight:bold; cursor:pointer; }
        .btn:hover { background:#AA7C11; }
        a { margin-top:15px; display:block; color:#4A3E41; text-decoration:none; font-size:14px; font-weight:bold; }
        a:hover { color:#D4AF37; }
    </style>
</head>
<body>
<div class="card">
    <h2>✨ Quran App Login</h2>
    <?php echo $error_message; ?>
    <form action="login.php" method="POST">
        <input type="text"     name="username" class="input-field" placeholder="Username" required>
        <input type="password" name="password" class="input-field" placeholder="Password"  required>
        <button type="submit" class="btn">Sign In</button>
    </form>
    <a href="register.php">Don't have an account? Register here</a>
</div>
</body>
</html>