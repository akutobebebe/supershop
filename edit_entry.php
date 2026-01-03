<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit; }

$table = $_GET['table'] ?? '';
$id = intval($_GET['id'] ?? 0);

$allowed_tables = ['stores', 'suppliers', 'users', 'employees'];
if (!in_array($table, $allowed_tables) || $id == 0) { die("Помилка: Невідома таблиця або ID"); }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($table == 'employees') {
        $stmt = $conn->prepare("UPDATE employees SET name=?, position=?, email=?, phone=?, salary=?, store_id=?, hire_date=? WHERE id=?");
        $stmt->bind_param("ssssdisi", $_POST['name'], $_POST['position'], $_POST['email'], $_POST['phone'], $_POST['salary'], $_POST['store_id'], $_POST['hire_date'], $id);
        $log_name = $_POST['name'];
    } elseif ($table == 'stores') {
        $stmt = $conn->prepare("UPDATE stores SET name=?, address=?, city=? WHERE id=?");
        $stmt->bind_param("sssi", $_POST['name'], $_POST['address'], $_POST['city'], $id);
        $log_name = $_POST['name'];
    } elseif ($table == 'suppliers') {
        $stmt = $conn->prepare("UPDATE suppliers SET name=?, phone=?, email=?, address=? WHERE id=?");
        $stmt->bind_param("ssssi", $_POST['name'], $_POST['phone'], $_POST['email'], $_POST['address'], $id);
        $log_name = $_POST['name'];
    } elseif ($table == 'users') {
        if (!empty($_POST['password'])) {
            $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET username=?, password=? WHERE id=?");
            $stmt->bind_param("ssi", $_POST['username'], $pass, $id);
        } else {
            $stmt = $conn->prepare("UPDATE users SET username=? WHERE id=?");
            $stmt->bind_param("si", $_POST['username'], $id);
        }
        $log_name = $_POST['username'];
    }
    
    if ($stmt->execute()) {
        writeLog($conn, "Оновлено запис ($table): $log_name (ID: $id)");
        header("Location: admin.php?view={$table}_list");
        exit;
    }
}

$data = $conn->query("SELECT * FROM $table WHERE id=$id")->fetch_assoc();
$stores = ($table == 'employees') ? $conn->query("SELECT * FROM stores") : null;
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <title>Редагування</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #0f0f11; color: white; display: flex; align-items: center; justify-content: center; height: 100vh; font-family: sans-serif; }
        .card { background-color: #18181b; border: 1px solid #2a2a2e; width: 100%; max-width: 500px; padding: 2rem; border-radius: 15px; }
        .form-control, .form-select { background-color: #222 !important; border: 1px solid #333 !important; color: white !important; margin-bottom: 15px; }
        label { color: #aaa; margin-bottom: 5px; display: block; font-size: 0.8rem; text-transform: uppercase; }
        .btn-success { background: linear-gradient(135deg, #d32f2f, #b71c1c); border: none; width: 100%; padding: 10px; font-weight: bold; margin-top: 10px; color: white !important; }
        .btn-back { display: block; text-align: center; margin-top: 15px; color: #888; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <h4 class="text-center mb-4 text-uppercase">Редагування</h4>
        <form method="POST">
            <?php if ($table == 'employees'): ?>
                <label>ПІБ</label><input type="text" name="name" class="form-control" value="<?= htmlspecialchars($data['name']) ?>" required>
                <label>Посада</label><input type="text" name="position" class="form-control" value="<?= htmlspecialchars($data['position']) ?>" required>
                <label>Магазин</label>
                <select name="store_id" class="form-select">
                    <?php while($s = $stores->fetch_assoc()): ?><option value="<?= $s['id'] ?>" <?= $s['id'] == $data['store_id'] ? 'selected' : '' ?>><?= $s['name'] ?></option><?php endwhile; ?>
                </select>
                <label>Зарплата</label><input type="number" name="salary" class="form-control" value="<?= $data['salary'] ?>">
                <label>Дата найму</label><input type="date" name="hire_date" class="form-control" value="<?= $data['hire_date'] ?>">
                <label>Телефон</label><input type="text" name="phone" class="form-control" value="<?= $data['phone'] ?? '' ?>">
                <label>Email</label><input type="text" name="email" class="form-control" value="<?= $data['email'] ?? '' ?>">
            
            <?php elseif ($table == 'stores'): ?>
                <label>Назва магазину</label><input type="text" name="name" class="form-control" value="<?= htmlspecialchars($data['name']) ?>" required>
                <label>Адреса</label><input type="text" name="address" class="form-control" value="<?= htmlspecialchars($data['address'] ?? '') ?>">
                <label>Місто</label><input type="text" name="city" class="form-control" value="<?= htmlspecialchars($data['city'] ?? '') ?>">
            
            <?php elseif ($table == 'suppliers'): ?>
                <label>Назва компанії</label><input type="text" name="name" class="form-control" value="<?= htmlspecialchars($data['name']) ?>" required>
                <label>Телефон</label><input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($data['phone'] ?? '') ?>">
                <label>Email</label><input type="text" name="email" class="form-control" value="<?= htmlspecialchars($data['email'] ?? '') ?>">
                <label>Адреса</label><input type="text" name="address" class="form-control" value="<?= htmlspecialchars($data['address'] ?? '') ?>">

            <?php elseif ($table == 'users'): ?>
                <label>Логін</label><input type="text" name="username" class="form-control" value="<?= htmlspecialchars($data['username']) ?>" required>
                <label>Новий пароль</label><input type="password" name="password" class="form-control" placeholder="******">
            <?php endif; ?>

            <button type="submit" class="btn btn-success">ЗБЕРЕГТИ</button>
            <a href="admin.php?view=<?= $table ?>_list" class="btn-back">Скасувати</a>
        </form>
    </div>
</body>
</html>