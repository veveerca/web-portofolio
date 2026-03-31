<?php
session_start();
require '../db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // Verify hash, fallback to direct compare if we inserted it plainly (for local testing convenience without a register form)
    if ($user && (password_verify($password, $user['password']) || $password === $user['password'])) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $user['username'];
        
        // If password was stored plainly, let's hash it and update the db
        if ($password === $user['password']) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $upd = $pdo->prepare("UPDATE admin_users SET password = ? WHERE id = ?");
            $upd->execute([$hashed, $user['id']]);
        }
        
        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login - Portfolio</title>
    <!-- Using Bootstrap 5 for fast pristine UI -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .login-card { width: 100%; max-width: 400px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border: none; }
        .login-card .card-header { background: #0056b3; color: white; text-align: center; border-radius: 12px 12px 0 0; padding: 20px; font-weight: bold; }
        .btn-primary { background: #0056b3; border: none; }
        .btn-primary:hover { background: #004494; }
    </style>
</head>
<body>
    <div class="card login-card">
        <div class="card-header">
            <h4>Admin Panel</h4>
        </div>
        <div class="card-body p-4">
            <?php if(isset($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>
        </div>
    </div>
</body>
</html>
