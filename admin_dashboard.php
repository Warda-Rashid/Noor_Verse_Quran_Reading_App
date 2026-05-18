<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);
include 'config.php';
 
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: dashboard.php");
    exit();
}
 
$message = "";
 
// UPDATE ADMIN PROFILE
if (isset($_POST['update_profile'])) {
    $new_name = mysqli_real_escape_string($conn, trim($_POST['new_name']));
    $new_pass = trim($_POST['new_password']);
    $admin_id = intval($_SESSION['user_id']);
 
    if (!empty($new_pass)) {
        $safe_pass = mysqli_real_escape_string($conn, $new_pass);
        $sql = "UPDATE username SET name='$new_name', password='$safe_pass' WHERE id=$admin_id";
    } else {
        $sql = "UPDATE username SET name='$new_name' WHERE id=$admin_id";
    }
    if ($conn->query($sql)) {
        $_SESSION['username'] = $new_name;
        $message = "<p style='color:green;'>✅ Profile updated successfully!</p>";
    } else {
        $message = "<p style='color:red;'>❌ Error: " . $conn->error . "</p>";
    }
}
 
// ADD NEW USER
if (isset($_POST['add_user'])) {
    $name     = mysqli_real_escape_string($conn, trim($_POST['name']));
    $password = mysqli_real_escape_string($conn, trim($_POST['password']));
    $role     = mysqli_real_escape_string($conn, $_POST['role']);
 
    $check = $conn->query("SELECT id FROM username WHERE name='$name'");
    if ($check && $check->num_rows > 0) {
        $message = "<p style='color:orange;'>⚠️ Username already exists!</p>";
    } else {
        $sql = "INSERT INTO username (name, password, role) VALUES ('$name', '$password', '$role')";
        if ($conn->query($sql)) {
            $message = "<p style='color:green;'>✅ New user added successfully!</p>";
        } else {
            $message = "<p style='color:red;'>❌ DB Error: " . $conn->error . "</p>";
        }
    }
}
 
// DELETE USER
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($id === intval($_SESSION['user_id'])) {
        $message = "<p style='color:orange;'>⚠️ Aap apna khud ka account delete nahi kar sakte!</p>";
    } else {
        $conn->query("DELETE FROM username WHERE id=$id");
        $message = "<p style='color:red;'>🗑️ User deleted!</p>";
    }
}
 
$users_result = $conn->query("SELECT id, name, role FROM username");
$admin_id     = intval($_SESSION['user_id'] ?? 0);
$admin_row    = $conn->query("SELECT name FROM username WHERE id=$admin_id")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard – Quran App</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { background:#FFF5F7; font-family:'Segoe UI',sans-serif; margin:0; }
        .navbar { background:#4A3E41; padding:15px 25px; display:flex; justify-content:space-between; align-items:center; }
        .navbar h2 { color:#D4AF37; margin:0; }
        .navbar a { background:#DC3545; color:white; padding:8px 15px; text-decoration:none; border-radius:5px; }
        .container { max-width:900px; margin:30px auto; padding:0 15px; }
        .card { background:white; padding:25px; border-radius:12px; border:1px solid #FFD1DC; margin-bottom:25px; }
        h3 { color:#4A3E41; margin-top:0; }
        input[type=text], input[type=password], select {
            padding:8px 12px; border:1px solid #FFD1DC; border-radius:6px;
            margin:4px 4px 8px 0; font-size:14px;
        }
        .btn { padding:9px 18px; border:none; border-radius:6px; cursor:pointer; font-weight:bold; font-size:14px; }
        .btn-gold  { background:#D4AF37; color:white; }
        .btn-red   { background:#DC3545; color:white; font-size:12px; padding:5px 12px; }
        .btn-green { background:#28A745; color:white; }
        table { width:100%; border-collapse:collapse; }
        td, th { padding:12px; border:1px solid #FFD1DC; text-align:center; }
        th { background:#FFF0F2; color:#AA7C11; }
        tr:hover { background:#FFF8F9; }
        .badge-admin { background:#FFF0C0; color:#AA7C11; padding:3px 10px; border-radius:12px; font-size:12px; font-weight:bold; }
        .badge-user  { background:#E8F5E9; color:#2E7D32; padding:3px 10px; border-radius:12px; font-size:12px; font-weight:bold; }
        .note { font-size:12px; color:#888; margin:4px 0 0; }
        .form-row { display:flex; gap:8px; flex-wrap:wrap; align-items:flex-end; }
        .form-row input, .form-row select { flex:1; min-width:140px; }
    </style>
</head>
<body>
<div class="navbar">
    <h2>👑 Admin Dashboard</h2>
    <div>
        <span style="color:#D4AF37; margin-right:15px;">👤 <?php echo htmlspecialchars($_SESSION['username']); ?></span>
        <a href="logout.php">Logout</a>
    </div>
</div>
 
<div class="container">
    <?php if ($message) echo "<div class='card'>$message</div>"; ?>
 
    <!-- ADMIN PROFILE UPDATE -->
    <div class="card">
        <h3>⚙️ Update Your Admin Profile</h3>
        <form action="admin_dashboard.php" method="POST">
            <div class="form-row">
                <div style="flex:1">
                    <label style="font-size:13px;color:#666;">Username</label><br>
                    <input type="text" name="new_name"
                           value="<?php echo htmlspecialchars($admin_row['name'] ?? ''); ?>"
                           placeholder="Admin username" required>
                </div>
                <div style="flex:1">
                    <label style="font-size:13px;color:#666;">New Password</label><br>
                    <input type="password" name="new_password" placeholder="Leave blank = no change">
                </div>
                <div style="padding-top:18px;">
                    <button type="submit" name="update_profile" class="btn btn-green">💾 Save</button>
                </div>
            </div>
            <p class="note">⚠️ Password blank chhod dein agar change nahi karna.</p>
        </form>
    </div>
 
    <!-- ADD USER -->
    <div class="card">
        <h3>➕ Add New User</h3>
        <form action="admin_dashboard.php" method="POST">
            <div class="form-row">
                <input type="text"     name="name"     placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <select name="role">
                    <option value="user">Standard User</option>
                    <option value="admin">Admin</option>
                </select>
                <button type="submit" name="add_user" class="btn btn-gold">Insert</button>
            </div>
        </form>
    </div>
 
    <!-- USER LIST -->
    <div class="card">
        <h3>📋 All Users (<?php echo $users_result->num_rows; ?>)</h3>
        <table>
            <tr><th>ID</th><th>Username</th><th>Role</th><th>Action</th></tr>
            <?php while ($row = $users_result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                <td>
                    <span class="<?php echo $row['role']==='admin' ? 'badge-admin' : 'badge-user'; ?>">
                        <?php echo strtoupper($row['role'] ?? 'USER'); ?>
                    </span>
                </td>
                <td>
                    <?php if ($row['id'] != ($_SESSION['user_id'] ?? 0)): ?>
                    <a href="admin_dashboard.php?delete=<?php echo $row['id']; ?>"
                       class="btn btn-red"
                       style="text-decoration:none;"
                       onclick="return confirm('Delete this user?')">🗑️ Delete</a>
                    <?php else: ?>
                    <span style="color:#aaa;font-size:12px;">(You)</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>
</body>
</html>