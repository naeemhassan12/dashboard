<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Handle login form submission
$error = '';
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Simple hardcoded credentials
    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username;
        header("Location: index.php?page=dashboard");
        exit;
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<div id="layoutSidenav_content">
    <div class="container mt-5" style="max-width:400px;">
        <h2 class="mb-4 text-center">Login</h2>
        <?php if ($error != ''): ?>
            <div class="alert alert-danger"><?= $error; ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
        </form>
    </div>
</div>