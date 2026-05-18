<?php
session_start();
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['admin'] = true;
        header("Location: admin.php");
        exit;
    } else {
        $error = "Username atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <style>
        body { background-color: #0f0f11; color: #eaeaea; font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background: #1a1a1d; padding: 40px; border-radius: 8px; border: 1px solid #2a2a2e; width: 320px; }
        h2 { text-align: center; margin-bottom: 24px; font-weight: 400; letter-spacing: 1px; }
        h2 span { color: #d4af37; }
        input[type="text"], input[type="password"] { width: 100%; padding: 12px; margin-bottom: 20px; background: #0f0f11; border: 1px solid #2a2a2e; color: #eaeaea; border-radius: 4px; box-sizing: border-box; }
        input:focus { border-color: #d4af37; outline: none; }
        button { width: 100%; padding: 12px; background: #d4af37; border: none; color: #0f0f11; font-weight: bold; border-radius: 4px; cursor: pointer; }
        button:hover { background: #bda030; }
        .error { color: #ff6b6b; font-size: 14px; margin-bottom: 15px; text-align: center; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Admin <span>Login</span></h2>
        <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>
        <form action="" method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Masuk</button>
        </form>
    </div>
</body>
</html>