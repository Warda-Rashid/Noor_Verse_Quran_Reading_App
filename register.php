<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
 
include 'config.php';
 
$message = "";
 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = trim($_POST['password']);
 
    if (empty($name) || empty($password)) {
        $message = "<p style='color:red; font-weight:bold;'>Username aur Password dono zaroori hain!</p>";
    } else {
        // Check duplicate username
        $check = $conn->query("SELECT id FROM username WHERE name='$name'");
        if ($check && $check->num_rows > 0) {
            $message = "<p style='color:red; font-weight:bold;'>❌ Yeh username pehle se exist karta hai!</p>";
        } else {
            // Plain password save (login.php se match karne ke liye)
            $safe_pass = mysqli_real_escape_string($conn, $password);
            $sql = "INSERT INTO username (name, password, role) VALUES ('$name', '$safe_pass', 'user')";
            if ($conn->query($sql)) {
                echo "<script>alert('✅ Registration Successful! Please Login.'); window.location.href='login.php';</script>";
                exit();
            } else {
                $message = "<p style='color:red;'>DB Error: " . $conn->error . "</p>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Quran App</title>
    <style>
        body { background:#FFF5F7; font-family:'Segoe UI',sans-serif; display:flex; justify-content:center; align-items:center; height:100vh; margin:0; }
        .card { background:white; border:1px solid #FFD1DC; padding:40px; border-radius:15px; box-shadow:0 4px 15px rgba(255,209,220,0.4); text-align:center; width:320px; }
        h2 { color:#AA7C11; margin-bottom:20px; }
        .input-field { width:100%; padding:12px; margin-bottom:15px; border:1px solid #D4AF37; border-radius:8px; background:#FFF0F2; box-sizing:border-box; outline:none; }
        .btn { background:#D4AF37; color:white; border:none; width:100%; padding:12px; border-radius:25px; font-weight:bold; cursor:pointer; }
        .btn:hover { background:#AA7C11; }
        a { margin-top:15px; display:block; color:#4A3E41; text-decoration:none; font-size:14px; font-weight:bold; }
        a:hover { color:#D4AF37; }
    </style>
</head>
<body>
<div class="card">
    <h2>✨ Create Account</h2>
    <?php echo $message; ?>
    <form action="register.php" method="POST">
        <input type="text"     name="username" class="input-field" placeholder="Choose Username" required>
        <input type="password" name="password" class="input-field" placeholder="Create Password"  required>
        <button type="submit" class="btn">Register Now</button>
    </form>
    <a href="login.php">Already have an account? Login</a>
</div>
</body>
</html>