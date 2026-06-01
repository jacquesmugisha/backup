<?php
session_start();
$configured_user = "admin";
$configured_pass = "12345";

if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    if ($user === $configured_user && $pass === $configured_pass) {
        $_SESSION['loggedin'] = true;
        header("Location: index.html"); 
        exit;
    } else {
        $error = "Username cyangwa Password ntabwo ari zo!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body { font-family: Arial; background: #aae8ec; color: #fff; text-align: center; margin-top: 100px; }
        .login-box { max-width: 320px; margin: auto; background: #222; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.5); }
        h2 { margin-bottom: 20px; color: #00ffff; }
        .input-field { width: 90%; padding: 10px; margin: 10px 0; border-radius: 4px; border: 1px solid #444; background: #333; color: #fff; }
        .login-btn { width: 97%; padding: 10px; background: #1565c0; color: white; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; margin-top: 10px; }
        .login-btn:hover { background: #1976d2; }
        .error-msg { color: #ff5252; font-size: 14px; margin-bottom: 10px; }
    </style>
</head>
<body>

    <div class="login-box">
        <h2>System Login</h2>
        
        <?php if(isset($error)): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <input type="text" name="username" class="input-field" placeholder="Username" required>
            <input type="password" name="password" class="input-field" placeholder="Password" required>
            <button type="submit" name="login" class="login-btn">ENTER</button>
        </form>
    </div>

</body>
</html>
