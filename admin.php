<?php
// УВІМКНЕННЯ ВІДОБРАЖЕННЯ ПОМИЛОК
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once 'db.php';

if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit; }

// --- ВИДАЛЕННЯ ---
if (isset($_GET['delete_product'])) {
    $id = intval($_GET['delete_product']);
    $conn->query("DELETE FROM products WHERE id=$id");
    writeLog($conn, "Видалено товар ID: $id");
    header("Location: admin.php?view=list"); exit;
}
if (isset($_GET['delete_employee'])) {
    $id = intval($_GET['delete_employee']);
    $conn->query("DELETE FROM employees WHERE id=$id");
    writeLog($conn, "Звільнено працівника ID: $id");
    header("Location: admin.php?view=employees_list"); exit;
}
if (isset($_GET['delete_store'])) {
    $id = intval($_GET['delete_store']);
    $conn->query("DELETE FROM stores WHERE id=$id");
    writeLog($conn, "Видалено магазин ID: $id");
    header("Location: admin.php?view=stores_list"); exit;
}
if (isset($_GET['delete_supplier'])) {
    $id = intval($_GET['delete_supplier']);
    $conn->query("DELETE FROM suppliers WHERE id=$id");
    writeLog($conn, "Видалено постачальника ID: $id");
    header("Location: admin.php?view=suppliers_list"); exit;
}
if (isset($_GET['delete_user'])) {
    $id = intval($_GET['delete_user']);
    if ($id != $_SESSION['admin_id']) {
        $conn->query("DELETE FROM users WHERE id=$id");
        writeLog($conn, "Видалено адміна ID: $id");
    }
    header("Location: admin.php?view=users_list"); exit;
}

// --- ДОДАВАННЯ ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_product'])) {
        $barcode = !empty($_POST['barcode']) ? $_POST['barcode'] : rand(1000000000, 9999999999);
        $op = $_POST['old_price'] ?: 0;
        $stmt = $conn->prepare("INSERT INTO products (name, store_id, supplier_id, employee_id, category, price, old_price, quantity, barcode, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        if (!$stmt) die("Помилка підготовки запиту (Products): " . $conn->error);
        $stmt->bind_param("siiisddiss", $_POST['name'], $_POST['store_id'], $_POST['supplier_id'], $_POST['employee_id'], $_POST['category'], $_POST['price'], $op, $_POST['quantity'], $barcode, $_POST['status']);
        $stmt->execute();
        writeLog($conn, "Додано товар: " . $_POST['name']);
        header("Location: admin.php?view=list"); exit;
    }
    if (isset($_POST['add_employee'])) {
        $stmt = $conn->prepare("INSERT INTO employees (name, position, email, phone, salary, store_id, hire_date) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if (!$stmt) die("Помилка підготовки запиту (Employees): " . $conn->error);
        $stmt->bind_param("ssssdis", $_POST['name'], $_POST['position'], $_POST['email'], $_POST['phone'], $_POST['salary'], $_POST['store_id'], $_POST['hire_date']);
        $stmt->execute();
        writeLog($conn, "Найнято: " . $_POST['name']);
        header("Location: admin.php?view=employees_list"); exit;
    }
    if (isset($_POST['add_store'])) {
        $stmt = $conn->prepare("INSERT INTO stores (name, address, city) VALUES (?, ?, ?)");
        if (!$stmt) die("Помилка підготовки запиту (Stores): " . $conn->error);
        $stmt->bind_param("sss", $_POST['name'], $_POST['address'], $_POST['city']);
        $stmt->execute();
        header("Location: admin.php?view=stores_list"); exit;
    }
    if (isset($_POST['add_supplier'])) {
        $stmt = $conn->prepare("INSERT INTO suppliers (name, phone, email, address) VALUES (?, ?, ?, ?)");
        if (!$stmt) die("Помилка підготовки запиту (Suppliers): " . $conn->error);
        $stmt->bind_param("ssss", $_POST['name'], $_POST['phone'], $_POST['email'], $_POST['address']);
        $stmt->execute();
        header("Location: admin.php?view=suppliers_list"); exit;
    }
    if (isset($_POST['add_user'])) {
        $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        if (!$stmt) die("Помилка підготовки запиту (Users): " . $conn->error);
        $stmt->bind_param("ss", $_POST['username'], $pass);
        $stmt->execute();
        header("Location: admin.php?view=users_list"); exit;
    }
}

// --- НАЛАШТУВАННЯ VIEW ---
$view = $_GET['view'] ?? 'menu';
$sort = $_GET['sort'] ?? 'id';
$order = $_GET['order'] ?? 'ASC';
$search = $_GET['search'] ?? '';
$term = "%$search%";

// Завантаження списків (із захистом)
$stores_dd = $conn->query("SELECT * FROM stores ORDER BY name ASC");
$suppliers_dd = $conn->query("SELECT * FROM suppliers ORDER BY name ASC");
$employees_dd = $conn->query("SELECT * FROM employees ORDER BY name ASC");
$categories_dd = $conn->query("SELECT DISTINCT category FROM products ORDER BY category ASC");

// Функція кнопок сортування
function sortButtons($targetView, $col, $title) {
    global $sort, $order, $search; // Простий набір глобальних змінних
    $activeUp = ($sort == $col && $order == 'ASC') ? 'active-glow' : '';
    $activeDown = ($sort == $col && $order == 'DESC') ? 'active-glow' : '';
    $link = "?view=$targetView&search=$search&sort=$col";
    
    // Додаємо фільтри, якщо вони є в URL
    foreach($_GET as $key => $val) {
        if(strpos($key, 'f_') === 0) $link .= "&$key=$val";
    }

    return "<div class='d-flex flex-column align-items-center justify-content-center' style='min-height: 40px;'>
            <span class='th-title'>$title</span>
            <div class='btn-group-custom mt-1'>
            <a href='{$link}&order=ASC' class='sort-btn $activeUp'>▲</a>
            <a href='{$link}&order=DESC' class='sort-btn $activeDown'>▼</a></div></div>";
}

function renderSearchForm($targetView, $searchValue) {
    return '<form class="d-flex" method="GET">
            <input type="hidden" name="view" value="'.$targetView.'">
            <input class="form-control me-2" name="search" placeholder="Пошук..." value="'.htmlspecialchars($searchValue).'">
            <button class="btn btn-outline-light">🔍</button>
            </form>';
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Admin System - Ultra Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --bg-dark: #0f0f11; --card-bg: #18181b; --text-white: #ffffff; --accent-red: #ff3b3b; --accent-blue: #0d6efd; --border: #2a2a2e; }
        body { background-color: var(--bg-dark); color: var(--text-white); font-family: 'Segoe UI', sans-serif; min-height: 100vh; }
        .card { background-color: var(--card-bg); border: 1px solid var(--border); border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.5); }
        .header-title { font-size: 2rem; font-weight: 800; text-transform: uppercase; letter-spacing: 2px; text-shadow: 0 0 15px rgba(255, 59, 59, 0.4); }
        .btn-back { border: 1px solid #444; color: #aaa; padding: 8px 20px; border-radius: 8px; text-decoration: none; }
        .btn-back:hover { background: #333; color: white; }
        .form-control, .form-select { background-color: #222 !important; border: 1px solid #333 !important; color: white !important; padding: 10px; margin-bottom: 10px; }
        .form-control:focus, .form-select:focus { border-color: var(--accent-red) !important; box-shadow: 0 0 10px rgba(255, 59, 59, 0.3) !important; }
        .form-label { color: #aaa; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 2px; display: block; font-weight: 600; }
        .table { --bs-table-bg: transparent; color: white !important; vertical-align: middle; }
        .table thead th { background: #202024; border-bottom: 2px solid var(--accent-red); color: #ccc !important; font-size: 0.85rem; text-transform: uppercase; text-align: center; padding: 15px; }
        .table tbody td { border-bottom: 1px solid #333; color: white !important; padding: 15px; }
        .table-hover tbody tr:hover { background-color: rgba(255, 59, 59, 0.08); }
        .td-center { text-align: center; } .td-left { text-align: left; padding-left: 20px !important; }
        .action-btn { margin: 0 3px; font-size: 1.1rem; transition: 0.2s; }
        .btn-edit { color: #ffc107; } .btn-del { color: #dc3545; }
        .sort-btn { color: #666; text-decoration: none; font-size: 10px; padding: 0 2px; }
        .sort-btn:hover { color: white; } .active-glow { color: var(--accent-red) !important; font-weight: bold; }
        .menu-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
        .menu-card { background: var(--card-bg); border: 1px solid var(--border); padding: 2rem; text-align: center; color: white; text-decoration: none; border-radius: 15px; transition: 0.3s; }
        .menu-card:hover { border-color: var(--accent-red); transform: translateY(-5px); box-shadow: 0 0 20px rgba(255, 59, 59, 0.15); }
        .menu-icon { font-size: 3rem; margin-bottom: 15px; color: #555; transition: 0.3s; }
        .menu-card:hover .menu-icon { color: var(--accent-red); transform: scale(1.1); text-shadow: 0 0 15px var(--accent-red); }
        .card-blue:hover { border-color: var(--accent-blue); } .card-blue:hover .menu-icon { color: var(--accent-blue); text-shadow: 0 0 15px var(--accent-blue); }
        .barcode-img { background: white; padding: 5px; border-radius: 4px; max-height: 40px; }
        .filter-bar { background: #222; padding: 15px; border-radius: 10px; border: 1px solid #333; margin-bottom: 20px; display: flex; gap: 10px; flex-wrap: wrap; align-items: end; }
        .filter-item { flex: 1; min-width: 150px; }
        .filter-item label { font-size: 0.7rem; margin-bottom: 2px; }
        .filter-item select, .filter-item input { margin-bottom: 0; font-size: 0.9rem; padding: 8px; }
        .btn-filter { height: 40px; padding: 0 20px; font-weight: bold; display: flex; align-items: center; justify-content: center; }
    </style>
</head>
<body>
    <div class="container-fluid px-5 py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="header-title">ADMIN <span style="opacity:0.5;">PANEL</span></h2>
            <div>
                <?php if($view !== 'menu'): ?> <a href="admin.php?view=menu" class="btn-back me-3">← МЕНЮ</a> <?php endif; ?>
                <a href="logout.php" class="btn btn-outline-danger px-4">ВИХІД</a>
            </div>
        </div>

        <?php if ($view == 'menu'): ?>
        <h5 class="text-muted mb-3">ОСНОВНЕ</h5>
        <div class="menu-grid mb-5">
            <a href="admin.php?view=list" class="menu-card"><i class="fas fa-boxes menu-icon"></i><h5>ТОВАРИ</h5></a>
            <a href="reports.php" class="menu-card"><i class="fas fa-chart-pie menu-icon"></i><h5>АНАЛІТИКА</h5></a>
            <a href="index.php" class="menu-card"><i class="fas fa-desktop menu-icon"></i><h5>ТАБЛО КЛІЄНТА</h5></a>
        </div>
        <h5 class="text-muted mb-3">ДОВІДНИКИ</h5>
        <div class="menu-grid">
            <a href="admin.php?view=employees_list" class="menu-card card-blue"><i class="fas fa-id-card menu-icon"></i><h5>ПРАЦІВНИКИ</h5></a>
            <a href="admin.php?view=stores_list" class="menu-card card-blue"><i class="fas fa-store menu-icon"></i><h5>МАГАЗИНИ</h5></a>
            <a href="admin.php?view=suppliers_list" class="menu-card card-blue"><i class="fas fa-truck menu-icon"></i><h5>ПОСТАЧАЛЬНИКИ</h5></a>
            <a href="admin.php?view=users_list" class="menu-card card-blue"><i class="fas fa-users-cog menu-icon"></i><h5>АДМІНИ</h5></a>
            <a href="admin.php?view=logs" class="menu-card card-blue"><i class="fas fa-history menu-icon"></i><h5>ЖУРНАЛ</h5></a>
        </div>
        <?php endif; ?>

        <?php if ($view == 'list'): 
            $f_store = $_GET['f_store'] ?? ''; $f_cat = $_GET['f_cat'] ?? ''; $f_supp = $_GET['f_supp'] ?? ''; $f_stat = $_GET['f_stat'] ?? ''; $f_emp = $_GET['f_emp'] ?? '';
            
            $sql = "SELECT p.*, s.name as store_name, sup.name as supplier_name, e.name as employee_name 
                    FROM products p 
                    LEFT JOIN stores s ON p.store_id = s.id 
                    LEFT JOIN suppliers sup ON p.supplier_id = sup.id
                    LEFT JOIN employees e ON p.employee_id = e.id
                    WHERE 1=1";
            $types = ""; $params = [];
            if (!empty($search)) { $sql .= " AND (p.name LIKE ? OR p.barcode LIKE ?)"; $types .= "ss"; $params[] = "%$search%"; $params[] = "%$search%"; }
            if (!empty($f_store)) { $sql .= " AND p.store_id = ?"; $types .= "i"; $params[] = $f_store; }
            if (!empty($f_cat))   { $sql .= " AND p.category = ?"; $types .= "s"; $params[] = $f_cat; }
            if (!empty($f_supp))  { $sql .= " AND p.supplier_id = ?"; $types .= "i"; $params[] = $f_supp; }
            if (!empty($f_stat))  { $sql .= " AND p.status = ?"; $types .= "s"; $params[] = $f_stat; }
            if (!empty($f_emp))   { $sql .= " AND p.employee_id = ?"; $types .= "i"; $params[] = $f_emp; }

            $sort_sql = match($sort) { 'store_name' => 's.name', 'supplier_name' => 'sup.name', 'employee_name' => 'e.name', default => 'p.' . $sort };
            $sql .= " ORDER BY $sort_sql $order";

            $stmt = $conn->prepare($sql);
            if (!empty($types)) { $stmt->bind_param($types, ...$params); }
            if (!$stmt->execute()) { echo "<div class='alert alert-danger'>Помилка SQL (Товари): " . $stmt->error . "</div>"; $products = false; }
            else { $products = $stmt->get_result(); }
        ?>
        <div class="card p-0">
            <div class="p-4 border-bottom border-secondary">
                <div class="d-flex justify-content-between align-items-center mb-3"><h4 class="m-0 text-white">СКЛАД ТОВАРІВ</h4><a href="admin.php?view=add_product_form" class="btn btn-success">+ ДОДАТИ ТОВАР</a></div>
                <form class="filter-bar" method="GET">
                    <input type="hidden" name="view" value="list">
                    <div class="filter-item"><label>Магазин</label><select name="f_store" class="form-select form-select-sm"><option value="">Всі магазини</option><?php foreach($stores_dd as $s): ?><option value="<?= $s['id'] ?>" <?= $f_store == $s['id'] ? 'selected' : '' ?>><?= $s['name'] ?></option><?php endforeach; ?></select></div>
                    <div class="filter-item"><label>Категорія</label><select name="f_cat" class="form-select form-select-sm"><option value="">Всі категорії</option><?php foreach($categories_dd as $c): ?><option value="<?= $c['category'] ?>" <?= $f_cat == $c['category'] ? 'selected' : '' ?>><?= $c['category'] ?></option><?php endforeach; ?></select></div>
                    <div class="filter-item"><label>Постачальник</label><select name="f_supp" class="form-select form-select-sm"><option value="">Всі постачальники</option><?php foreach($suppliers_dd as $sup): ?><option value="<?= $sup['id'] ?>" <?= $f_supp == $sup['id'] ? 'selected' : '' ?>><?= $sup['name'] ?></option><?php endforeach; ?></select></div>
                    <div class="filter-item"><label>Відповідальний</label><select name="f_emp" class="form-select form-select-sm"><option value="">Всі працівники</option><?php foreach($employees_dd as $emp): ?><option value="<?= $emp['id'] ?>" <?= $f_emp == $emp['id'] ? 'selected' : '' ?>><?= $emp['name'] ?></option><?php endforeach; ?></select></div>
                    <div class="filter-item"><label>Статус</label><select name="f_stat" class="form-select form-select-sm"><option value="">Всі статуси</option><option value="В наявності" <?= $f_stat == 'В наявності' ? 'selected' : '' ?>>В наявності</option><option value="Закінчується" <?= $f_stat == 'Закінчується' ? 'selected' : '' ?>>Закінчується</option><option value="Немає" <?= $f_stat == 'Немає' ? 'selected' : '' ?>>Немає</option></select></div>
                    <div class="filter-item" style="flex: 2;"><label>Пошук</label><input type="text" name="search" class="form-control form-control-sm" placeholder="Назва або штрих-код..." value="<?= htmlspecialchars($search) ?>"></div>
                    <button type="submit" class="btn btn-primary btn-filter">ФІЛЬТР</button><a href="admin.php?view=list" class="btn btn-outline-danger btn-filter ms-2">✖</a>
                </form>
            </div>
            <table class="table table-hover mb-0">
                <thead><tr><th><?= sortButtons('list', 'id', 'ID') ?></th><th>ШТРИХ-КОД</th><th><?= sortButtons('list', 'name', 'ТОВАР') ?></th><th><?= sortButtons('list', 'employee_name', 'ВІДПОВІДАЛЬНИЙ') ?></th><th><?= sortButtons('list', 'store_name', 'МАГАЗИН') ?></th><th><?= sortButtons('list', 'price', 'ЦІНА') ?></th><th><?= sortButtons('list', 'quantity', 'К-СТЬ') ?></th><th><?= sortButtons('list', 'status', 'СТАТУС') ?></th><th>ДІЇ</th></tr></thead>
                <tbody>
                    <?php if ($products && $products->num_rows > 0): ?>
                        <?php while($row = $products->fetch_assoc()): ?>
                        <tr><td class="td-center text-muted"><?= $row['id'] ?></td><td class="td-center"><?= !empty($row['barcode']) ? '<img src="https://bwipjs-api.metafloor.com/?bcid=code128&text='.$row['barcode'].'&scale=1&height=10&color=ffffff" class="barcode-img" style="background:none; filter: invert(1);">' : '-' ?></td><td class="td-left fw-bold"><?= htmlspecialchars($row['name']) ?></td><td class="td-center text-info"><?= htmlspecialchars($row['employee_name'] ?? '-') ?></td><td class="td-center"><?= htmlspecialchars($row['store_name']) ?></td><td class="td-center text-danger fw-bold"><?= $row['price'] ?></td><td class="td-center"><?= $row['quantity'] ?></td><td class="td-center"><span class="badge bg-secondary"><?= $row['status'] ?></span></td><td class="td-center"><a href="edit.php?id=<?= $row['id'] ?>" class="action-btn btn-edit"><i class="fas fa-edit"></i></a><a href="admin.php?delete_product=<?= $row['id'] ?>" class="action-btn btn-del" onclick="return confirm('Видалити?')"><i class="fas fa-trash"></i></a></td></tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="9" class="text-center py-5 text-muted">Нічого не знайдено</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>

        <?php if ($view == 'employees_list'): 
            $sort_sql = match($sort) { 'store_name' => 's.name', default => 'e.' . $sort };
            $sql = "SELECT e.*, s.name as store_name FROM employees e LEFT JOIN stores s ON e.store_id = s.id 
                    WHERE e.name LIKE ? OR e.position LIKE ? ORDER BY $sort_sql $order";
            $stmt = $conn->prepare($sql); $stmt->bind_param("ss", $term, $term);
            if (!$stmt->execute()) { echo "<div class='alert alert-danger'>Помилка SQL (Працівники): ".$stmt->error."</div>"; $res = false; }
            else { $res = $stmt->get_result(); }
        ?>
        <div class="row">
            <div class="col-md-4 mb-4"><div class="card p-4"><h5 class="text-white mb-3">Найняти Працівника</h5><form method="POST"><label class="form-label">ПІБ</label><input type="text" name="name" class="form-control" required><label class="form-label">Посада</label><input type="text" name="position" class="form-control" required><label class="form-label">Магазин</label><select name="store_id" class="form-select"><?php foreach($stores_dd as $s): ?><option value="<?= $s['id'] ?>"><?= $s['name'] ?></option><?php endforeach; ?></select><label class="form-label">Зарплата</label><input type="number" name="salary" class="form-control" required><label class="form-label">Дата найму</label><input type="date" name="hire_date" class="form-control" value="<?= date('Y-m-d') ?>"><label class="form-label">Телефон</label><input type="text" name="phone" class="form-control"><label class="form-label">Email</label><input type="text" name="email" class="form-control"><button type="submit" name="add_employee" class="btn btn-success w-100 mt-2">НАЙНЯТИ</button></form></div></div>
            <div class="col-md-8"><div class="card p-0"><div class="p-3 border-bottom border-secondary d-flex justify-content-between align-items-center"><h5 class="m-0 text-white">ШТАТ ПРАЦІВНИКІВ</h5><?= renderSearchForm('employees_list', $search) ?></div><table class="table table-hover mb-0"><thead><tr><th><?= sortButtons('employees_list', 'id', 'ID') ?></th><th><?= sortButtons('employees_list', 'name', 'ІМ\'Я') ?></th><th><?= sortButtons('employees_list', 'position', 'ПОСАДА') ?></th><th><?= sortButtons('employees_list', 'store_name', 'МАГАЗИН') ?></th><th><?= sortButtons('employees_list', 'salary', 'ЗП') ?></th><th><?= sortButtons('employees_list', 'hire_date', 'ДАТА') ?></th><th>ДІЇ</th></tr></thead><tbody>
            <?php if($res): while($row = $res->fetch_assoc()): ?><tr><td class="td-center"><?= $row['id'] ?></td><td class="td-left fw-bold"><?= htmlspecialchars($row['name']) ?></td><td class="td-center"><?= htmlspecialchars($row['position']) ?></td><td class="td-center"><?= htmlspecialchars($row['store_name'] ?? '-') ?></td><td class="td-center text-success"><?= number_format($row['salary'], 0) ?></td><td class="td-center text-muted"><?= $row['hire_date'] ?></td><td class="td-center"><a href="edit_entry.php?table=employees&id=<?= $row['id'] ?>" class="action-btn btn-edit"><i class="fas fa-edit"></i></a><a href="admin.php?delete_employee=<?= $row['id'] ?>" class="action-btn btn-del" onclick="return confirm('Звільнити?')"><i class="fas fa-user-times"></i></a></td></tr><?php endwhile; endif; ?></tbody></table></div></div>
        </div>
        <?php endif; ?>

        <?php if ($view == 'stores_list'): 
            $sql = "SELECT * FROM stores WHERE name LIKE ? OR address LIKE ? OR city LIKE ? ORDER BY $sort $order";
            $stmt = $conn->prepare($sql); $stmt->bind_param("sss", $term, $term, $term); 
            if (!$stmt->execute()) { echo "<div class='alert alert-danger'>Помилка SQL (Магазини): ".$stmt->error."</div>"; $res = false; } else { $res = $stmt->get_result(); }
        ?>
        <div class="row"><div class="col-md-4 mb-4"><div class="card p-4"><h5 class="text-white mb-3">Додати Магазин</h5><form method="POST"><label class="form-label">Назва</label><input type="text" name="name" class="form-control" required><label class="form-label">Адреса</label><input type="text" name="address" class="form-control"><label class="form-label">Місто</label><input type="text" name="city" class="form-control"><button type="submit" name="add_store" class="btn btn-success w-100 mt-2">ЗБЕРЕГТИ</button></form></div></div><div class="col-md-8"><div class="card p-0"><div class="p-3 border-bottom border-secondary d-flex justify-content-between align-items-center"><h5 class="m-0 text-white">СПИСОК МАГАЗИНІВ</h5><?= renderSearchForm('stores_list', $search) ?></div><table class="table table-hover mb-0"><thead><tr><th><?= sortButtons('stores_list', 'id', 'ID') ?></th><th><?= sortButtons('stores_list', 'name', 'НАЗВА') ?></th><th><?= sortButtons('stores_list', 'address', 'АДРЕСА') ?></th><th><?= sortButtons('stores_list', 'city', 'МІСТО') ?></th><th>ДІЇ</th></tr></thead><tbody><?php if($res): while($row = $res->fetch_assoc()): ?><tr><td class="td-center"><?= $row['id'] ?></td><td class="td-left fw-bold"><?= htmlspecialchars($row['name']) ?></td><td class="td-center"><?= htmlspecialchars($row['address']) ?></td><td class="td-center text-info"><?= htmlspecialchars($row['city']) ?></td><td class="td-center"><a href="edit_entry.php?table=stores&id=<?= $row['id'] ?>" class="action-btn btn-edit"><i class="fas fa-edit"></i></a><a href="admin.php?delete_store=<?= $row['id'] ?>" class="action-btn btn-del" onclick="return confirm('Видалити?')"><i class="fas fa-trash"></i></a></td></tr><?php endwhile; endif; ?></tbody></table></div></div></div>
        <?php endif; ?>

        <?php if ($view == 'suppliers_list'): 
            $sql = "SELECT * FROM suppliers WHERE name LIKE ? OR phone LIKE ? OR email LIKE ? OR address LIKE ? ORDER BY $sort $order";
            $stmt = $conn->prepare($sql); $stmt->bind_param("ssss", $term, $term, $term, $term);
            if (!$stmt->execute()) { echo "<div class='alert alert-danger'>Помилка SQL (Постачальники): ".$stmt->error."</div>"; $res = false; } else { $res = $stmt->get_result(); }
        ?>
        <div class="row"><div class="col-md-4 mb-4"><div class="card p-4"><h5 class="text-white mb-3">Додати Постачальника</h5><form method="POST"><label class="form-label">Назва</label><input type="text" name="name" class="form-control" required><label class="form-label">Телефон</label><input type="text" name="phone" class="form-control"><label class="form-label">Email</label><input type="text" name="email" class="form-control"><label class="form-label">Адреса</label><input type="text" name="address" class="form-control"><button type="submit" name="add_supplier" class="btn btn-success w-100 mt-2">ЗБЕРЕГТИ</button></form></div></div><div class="col-md-8"><div class="card p-0"><div class="p-3 border-bottom border-secondary d-flex justify-content-between align-items-center"><h5 class="m-0 text-white">БАЗА ПОСТАЧАЛЬНИКІВ</h5><?= renderSearchForm('suppliers_list', $search) ?></div><table class="table table-hover mb-0"><thead><tr><th><?= sortButtons('suppliers_list', 'id', 'ID') ?></th><th><?= sortButtons('suppliers_list', 'name', 'НАЗВА') ?></th><th><?= sortButtons('suppliers_list', 'phone', 'ТЕЛЕФОН') ?></th><th><?= sortButtons('suppliers_list', 'email', 'EMAIL') ?></th><th><?= sortButtons('suppliers_list', 'address', 'АДРЕСА') ?></th><th>ДІЇ</th></tr></thead><tbody><?php if($res): while($row = $res->fetch_assoc()): ?><tr><td class="td-center"><?= $row['id'] ?></td><td class="td-left fw-bold"><?= htmlspecialchars($row['name']) ?></td><td class="td-center small"><?= htmlspecialchars($row['phone']) ?></td><td class="td-center small"><?= htmlspecialchars($row['email']) ?></td><td class="td-center small"><?= htmlspecialchars($row['address']) ?></td><td class="td-center"><a href="edit_entry.php?table=suppliers&id=<?= $row['id'] ?>" class="action-btn btn-edit"><i class="fas fa-edit"></i></a><a href="admin.php?delete_supplier=<?= $row['id'] ?>" class="action-btn btn-del" onclick="return confirm('Видалити?')"><i class="fas fa-trash"></i></a></td></tr><?php endwhile; endif; ?></tbody></table></div></div></div>
        <?php endif; ?>

        <?php if ($view == 'users_list'): 
            $sql = "SELECT * FROM users WHERE username LIKE ? ORDER BY $sort $order";
            $stmt = $conn->prepare($sql); $stmt->bind_param("s", $term); 
            if (!$stmt->execute()) { echo "<div class='alert alert-danger'>Помилка SQL (Користувачі): ".$stmt->error."</div>"; $res = false; } else { $res = $stmt->get_result(); }
        ?>
        <div class="row"><div class="col-md-4 mb-4"><div class="card p-4"><h5 class="text-white mb-3">Додати Адміна</h5><form method="POST"><label class="form-label">Логін</label><input type="text" name="username" class="form-control" required><label class="form-label">Пароль</label><input type="password" name="password" class="form-control" required><button type="submit" name="add_user" class="btn btn-success w-100 mt-2">ЗБЕРЕГТИ</button></form></div></div><div class="col-md-8"><div class="card p-0"><div class="p-3 border-bottom border-secondary d-flex justify-content-between align-items-center"><h5 class="m-0 text-white">СПИСОК АДМІНІВ</h5><?= renderSearchForm('users_list', $search) ?></div><table class="table table-hover mb-0"><thead><tr><th><?= sortButtons('users_list', 'id', 'ID') ?></th><th><?= sortButtons('users_list', 'username', 'ЛОГІН') ?></th><th>ПАРОЛЬ</th><th>ДІЇ</th></tr></thead><tbody><?php if($res): while($row = $res->fetch_assoc()): ?><tr><td class="td-center"><?= $row['id'] ?></td><td class="td-left fw-bold text-white"><?= htmlspecialchars($row['username']) ?></td><td class="td-center text-muted small">********</td><td class="td-center"><a href="edit_entry.php?table=users&id=<?= $row['id'] ?>" class="action-btn btn-edit"><i class="fas fa-edit"></i></a><a href="admin.php?delete_user=<?= $row['id'] ?>" class="action-btn btn-del" onclick="return confirm('Видалити?')"><i class="fas fa-trash"></i></a></td></tr><?php endwhile; endif; ?></tbody></table></div></div></div>
        <?php endif; ?>

        <?php if ($view == 'logs'): 
             $sql = "SELECT * FROM logs WHERE action_desc LIKE ? ORDER BY $sort $order LIMIT 50";
             $stmt = $conn->prepare($sql); $stmt->bind_param("s", $term); 
             if (!$stmt->execute()) { echo "<div class='alert alert-danger'>Помилка SQL (Логи): ".$stmt->error."</div>"; $logs = false; } else { $logs = $stmt->get_result(); }
        ?>
        <div class="card p-0"><div class="p-3 border-bottom border-secondary d-flex justify-content-between align-items-center"><h5 class="m-0 text-white">ЖУРНАЛ ПОДІЙ</h5><?= renderSearchForm('logs', $search) ?></div><table class="table table-striped mb-0"><thead><tr><th><?= sortButtons('logs', 'action_date', 'ЧАС') ?></th><th class="td-left"><?= sortButtons('logs', 'action_desc', 'ОПИС ПОДІЇ') ?></th></tr></thead><tbody><?php if($logs): while($log = $logs->fetch_assoc()): ?><tr><td class="td-center text-muted" style="font-family: monospace;"><?= $log['action_date'] ?></td><td class="td-left text-white"><?= htmlspecialchars($log['action_desc']) ?></td></tr><?php endwhile; endif; ?></tbody></table></div>
        <?php endif; ?>

        <?php if ($view == 'add_product_form'): ?>
        <div class="row justify-content-center"><div class="col-md-8"><div class="card p-5"><h4 class="m-0 text-white mb-4">ПРИЙОМ ТОВАРУ</h4><form method="POST" action="admin.php"><div class="row g-4"><div class="col-md-6"><label class="form-label">Назва</label><input type="text" name="name" class="form-control" required></div><div class="col-md-6"><label class="form-label">Магазин</label><select name="store_id" class="form-select"><?php foreach($stores_dd as $s): ?><option value="<?= $s['id'] ?>"><?= $s['name'] ?></option><?php endforeach; ?></select></div><div class="col-md-6"><label class="form-label">Постачальник</label><select name="supplier_id" class="form-select"><?php foreach($suppliers_dd as $sup): ?><option value="<?= $sup['id'] ?>"><?= $sup['name'] ?></option><?php endforeach; ?></select></div><div class="col-md-6"><label class="form-label">Відповідальний</label><select name="employee_id" class="form-select"><option value="">Не вказано</option><?php foreach($employees_dd as $emp): ?><option value="<?= $emp['id'] ?>"><?= $emp['name'] ?> (<?= $emp['position'] ?>)</option><?php endforeach; ?></select></div><div class="col-md-6"><label class="form-label">Категорія</label><input type="text" name="category" class="form-control" required></div><div class="col-md-4"><label class="form-label">Ціна</label><input type="number" step="0.01" name="price" class="form-control" required></div><div class="col-md-4"><label class="form-label">Стара ціна</label><input type="number" step="0.01" name="old_price" class="form-control" placeholder="0.00"></div><div class="col-md-4"><label class="form-label">Кількість</label><input type="number" name="quantity" class="form-control" required></div><div class="col-12"><label class="form-label">Статус</label><select name="status" class="form-select"><option value="В наявності">В наявності</option><option value="Закінчується">Закінчується</option><option value="Немає">Немає</option></select></div><div class="col-12 mt-4"><button type="submit" name="add_product" class="btn btn-success w-100 py-3">ЗБЕРЕГТИ ТОВАР</button></div></div></form></div></div></div>
        <?php endif; ?>
    </div>
</body>
</html>