<?php
session_start();
include '../db.php';

$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admin_users WHERE username=? LIMIT 1");
    $stmt->bind_param("s",$username);
    $stmt->execute();
    $result = $stmt->get_result();

    if($row = $result->fetch_assoc()){
        if(password_verify($password, $row['password'])) {
            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['admin_name'] = $row['name'];
            header("Location: index.php");
            exit;
        } else {
            $error = "Invalid password";
        }
    } else {
        $error = "Invalid username";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<style>
    * { margin:0; padding:0; box-sizing:border-box; font-family:'Inter', sans-serif; }

    body {
        display:flex; justify-content:center; align-items:center; height:100vh;
        background:#f9fafb; /* light gray background */
    }

    .login-card {
        background:#fff; border-radius:12px; padding:40px; width:380px;
        box-shadow:0 10px 30px rgba(0,0,0,0.12);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .login-card:hover {
        transform: translateY(-3px);
        box-shadow:0 20px 40px rgba(0,0,0,0.15);
    }

    .login-card h2 {
        text-align:center; margin-bottom:25px; color:#111827; font-weight:700;
    }

    .login-card form {
        display:flex; flex-direction:column;
    }

    .login-card input {
        padding:12px 15px; margin-bottom:18px; border:1px solid #d1d5db;
        border-radius:8px; font-size:15px; outline:none;
        transition:border 0.3s ease, box-shadow 0.3s ease;
    }
    .login-card input:focus {
        border-color:#2563eb;
        box-shadow:0 0 8px rgba(37,99,235,0.2);
    }

    .btn-login {
        background:#2563eb; color:#fff; padding:12px; border:none;
        border-radius:8px; font-weight:600; cursor:pointer; font-size:16px;
        transition: background 0.3s ease;
    }
    .btn-login:hover {
        background:#3b82f6;
    }

    .error-msg {
        background:#fee2e2; color:#b91c1c; padding:10px; border-radius:6px;
        margin-bottom:15px; font-size:14px; text-align:center;
    }

    .login-footer {
        text-align:center; margin-top:20px; font-size:13px; color:#6b7280;
    }

    @media(max-width:420px){
        .login-card { width:90%; padding:30px; }
    }
</style>
</head>
<body>

<div class="login-card">
    <h2>Admin Login</h2>
    <?php if($error): ?>
        <div class="error-msg"><?= $error ?></div>
    <?php endif; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" class="btn-login">Login</button>
    </form>
    <div class="login-footer">
        &copy; <?= date('Y') ?> Sethu Properties
    </div>
</div>

</body>
</html>
