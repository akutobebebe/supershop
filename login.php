<?php
session_start();
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $hash);
        $stmt->fetch();
        if (password_verify($password, $hash)) {
            $_SESSION['admin_id'] = $id;
            
            // ДОДАНО: Запис про вхід
            writeLog($conn, "Вхід в систему користувача: $username");
            
            header("Location: admin.php");
            exit;
        }
    }
    $error = "Доступ заборонено: Невірні дані";
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <title>Secure Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --bg-dark: #0f0f11; --card-bg: #18181b; --text-main: #e0e0e0; --accent-red: #ff3b3b; --accent-glow: rgba(255, 59, 59, 0.5); --border-color: #2a2a2e; }
        body { background-color: var(--bg-dark); color: var(--text-main); height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Segoe UI', sans-serif; }
        .login-card { background-color: var(--card-bg); border: 1px solid var(--border-color); border-radius: 16px; width: 100%; max-width: 400px; padding: 3rem 2rem; box-shadow: 0 0 40px rgba(0, 0, 0, 0.6); position: relative; overflow: hidden; }
        .login-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; background: var(--accent-red); box-shadow: 0 0 15px var(--accent-red); }
        h4 { font-weight: 700; letter-spacing: 2px; text-transform: uppercase; text-shadow: 0 0 10px var(--accent-glow); margin-bottom: 2rem; }
        .form-control { background-color: #222; border: 1px solid #333; color: white; padding: 12px; font-size: 1.1rem; }
        .form-control:focus { background-color: #2a2a2a; border-color: var(--accent-red); box-shadow: 0 0 10px var(--accent-glow); color: white; }
        .btn-primary { background: linear-gradient(135deg, #d32f2f, #b71c1c); border: none; padding: 12px; font-weight: bold; font-size: 1.1rem; letter-spacing: 1px; box-shadow: 0 4px 15px rgba(211, 47, 47, 0.3); transition: 0.3s; }
        .btn-primary:hover { box-shadow: 0 0 25px var(--accent-red); transform: translateY(-2px); }
        .alert-danger { background-color: rgba(220, 53, 69, 0.1); border: 1px solid #dc3545; color: #ea868f; }
        .back-link { color: #666; text-decoration: none; font-size: 0.9rem; transition: 0.3s; }
        .back-link:hover { color: var(--accent-red); }
    </style>
</head>
<body>
    <div class="login-card">
        <h4 class="text-center">System Access</h4>
        <?php if(isset($error)) echo "<div class='alert alert-danger p-2 text-center mb-4'>$error</div>"; ?>
        <form method="post">
            <div class="mb-4"><label class="form-label">Логін</label><input type="text" name="username" class="form-control" required></div>
            <div class="mb-4"><label class="form-label">Пароль</label><input type="password" name="password" class="form-control" required></div>
            <button type="submit" class="btn btn-primary w-100 mb-4">УВІЙТИ</button>
            <div class="text-center"><a href="index.php" class="back-link">← ПОВЕРНУТИСЯ</a></div>
        </form>
    </div>
</body>
</html>