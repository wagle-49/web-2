<?php
// 60

session_start();
$error = "";

if (isset($_POST['login'])) {
    $username = trim((string)(isset($_POST['username']) ? $_POST['username'] : ''));
    $password = trim((string)(isset($_POST['password']) ? $_POST['password'] : ''));

    if ($username === "admin" && $password === "12345") {
        session_regenerate_id(true);
        $_SESSION['user'] = $username;
        $self = isset($_SERVER['PHP_SELF']) ? basename((string)$_SERVER['PHP_SELF']) : 'index.php';
        header("Location: " . $self);
        exit();
    } else {
        $error = "Invalid Username or Password!";
    }
}

if (isset($_GET['action']) && (string)$_GET['action'] === 'logout') {
    $_SESSION = array();
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }
    session_destroy();
    $self = isset($_SERVER['PHP_SELF']) ? basename((string)$_SERVER['PHP_SELF']) : 'index.php';
    header("Location: " . $self);
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Session Dashboard - Q60</title>
</head>
<body style="font-family: Arial; background: #f4f4f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0;">

    <div style="background: white; padding: 30px; border-radius: 6px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); width: 300px; text-align: center;">
        <?php if (!isset($_SESSION['user'])): ?>
            <h2 style="margin-top: 0; color: #333;">Login</h2>

            <?php if ($error !== ""): ?>
                <p style='color: red; font-size: 13px;'><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endif; ?>

            <form method="POST">
                <input type="text" name="username" placeholder="Username" required style="width: 100%; padding: 8px; margin-bottom: 12px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px;">
                <input type="password" name="password" placeholder="Password" required style="width: 100%; padding: 8px; margin-bottom: 15px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px;">
                <button type="submit" name="login" style="width: 100%; padding: 9px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer;">Login</button>
            </form>

        <?php else: ?>
            <h2 style="margin-top: 0; color: #333;">Dashboard</h2>
            <p style="color: #555;">Welcome, <strong><?php echo htmlspecialchars((string)$_SESSION['user'], ENT_QUOTES, 'UTF-8'); ?></strong>!</p>
            <a href="?action=logout" style="background: #dc3545; padding: 8px 16px; text-decoration: none; color: white; border-radius: 4px; display: inline-block; margin-top: 10px;">Logout</a>
        <?php endif; ?>
    </div>

</body>
</html>