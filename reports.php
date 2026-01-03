<?php
session_start();
require_once 'db.php';

// Перевірка доступу
if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit; }

// --- ПАРАМЕТРИ СОРТУВАННЯ ---
$sort = $_GET['sort'] ?? '';
$order = $_GET['order'] ?? 'DESC'; // За замовчуванням від більшого до меншого

// 1. ЗАГАЛЬНА СТАТИСТИКА (KPI) - без змін
$total_products = $conn->query("SELECT COUNT(*) as c FROM products")->fetch_assoc()['c'];
$total_value = $conn->query("SELECT SUM(price * quantity) as s FROM products")->fetch_assoc()['s'];
$out_of_stock = $conn->query("SELECT COUNT(*) as c FROM products WHERE status='Немає'")->fetch_assoc()['c'];

// 2. СТАТИСТИКА ПО МАГАЗИНАХ
// Визначаємо, як сортувати цю таблицю
$store_sort_sql = "val DESC"; // Дефолтне сортування (найдорожчі склади зверху)
if (in_array($sort, ['store_name', 'count', 'val'])) {
    $col = match($sort) {
        'store_name' => 's.name',
        'count' => 'count',
        'val' => 'val',
        default => 'val'
    };
    $store_sort_sql = "$col $order";
}

$store_stats = $conn->query("SELECT s.name as store_name, COUNT(p.id) as count, SUM(p.price * p.quantity) as val 
                             FROM stores s LEFT JOIN products p ON s.id = p.store_id 
                             GROUP BY s.id 
                             ORDER BY $store_sort_sql");

// 3. ЗВІТ "КРИТИЧНІ ЗАЛИШКИ"
// Визначаємо, як сортувати цю таблицю
$crit_sort_sql = "quantity ASC"; // Дефолтне сортування (найменше товару зверху)
if (in_array($sort, ['prod_name', 'quantity', 'price'])) {
    $col = match($sort) {
        'prod_name' => 'name',
        'quantity' => 'quantity',
        'price' => 'price',
        default => 'quantity'
    };
    $crit_sort_sql = "$col $order";
}

// Вибираємо тільки проблемні товари (мало або немає)
$critical_items = $conn->query("SELECT name as prod_name, quantity, status, price FROM products 
                                WHERE quantity < 10 OR status='Немає' 
                                ORDER BY $crit_sort_sql LIMIT 10"); // Ліміт 10, щоб не розтягувати

// --- ФУНКЦІЯ КНОПОК СОРТУВАННЯ ---
function sortButtons($col, $title) {
    global $sort, $order;
    
    $activeUp = ($sort == $col && $order == 'ASC') ? 'active-glow' : '';
    $activeDown = ($sort == $col && $order == 'DESC') ? 'active-glow' : '';
    
    // Формуємо посилання
    $linkBase = "?sort=$col";

    return "<div class='d-flex flex-column align-items-center justify-content-center' style='min-height: 40px;'>
            <span class='th-title'>$title</span>
            <div class='btn-group-custom mt-1'>
            <a href='{$linkBase}&order=ASC' class='sort-btn $activeUp'>▲</a>
            <a href='{$linkBase}&order=DESC' class='sort-btn $activeDown'>▼</a></div></div>";
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <title>Analytics - Neon Market</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --bg-dark: #0f0f11; --card-bg: #18181b; --text-white: #ffffff; --text-muted: #a0a0a0; --accent-red: #ff3b3b; --accent-blue: #0dcaf0; --accent-green: #198754; --accent-glow: rgba(255, 59, 59, 0.4); --border-color: #2a2a2e; }
        body { background-color: var(--bg-dark); color: var(--text-white); font-family: 'Segoe UI', sans-serif; min-height: 100vh; }

        .header-title { font-size: 2.5rem; font-weight: 800; text-transform: uppercase; letter-spacing: 2px; text-shadow: 0 0 15px var(--accent-glow); margin: 0; }
        .page-header p { color: var(--text-muted); font-size: 1.1rem; }
        
        /* КАРТКИ */
        .stat-card { background-color: var(--card-bg); border: 1px solid var(--border-color); border-radius: 16px; padding: 2rem; height: 100%; transition: 0.3s; position: relative; overflow: hidden; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        .stat-card.blue { border-bottom: 3px solid #0dcaf0; } .stat-card.green { border-bottom: 3px solid #198754; } .stat-card.red { border-bottom: 3px solid #dc3545; }
        .stat-title { color: var(--text-muted); font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px; }
        .stat-value { font-size: 3rem; font-weight: 700; line-height: 1; }
        .val-blue { color: #0dcaf0; text-shadow: 0 0 15px rgba(13, 202, 240, 0.4); } .val-green { color: #198754; text-shadow: 0 0 15px rgba(25, 135, 84, 0.4); } .val-red { color: #ff3b3b; text-shadow: 0 0 15px rgba(255, 59, 59, 0.4); }

        /* СЕКЦІЇ ТАБЛИЦЬ */
        .report-section { background-color: var(--card-bg); border: 1px solid var(--border-color); border-radius: 16px; padding: 2rem; height: 100%; }
        .section-title { font-size: 1.3rem; font-weight: 700; color: white; border-bottom: 1px solid #333; padding-bottom: 1rem; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 10px; }
        
        /* ТАБЛИЦІ */
        .table { --bs-table-bg: transparent; color: var(--text-white); font-size: 1rem; vertical-align: middle; }
        .table thead th { background-color: #202024; border-bottom: 2px solid var(--accent-red); color: #bbb; text-transform: uppercase; font-size: 0.85rem; padding: 10px; text-align: center; }
        .table tbody td { padding: 15px; border-bottom: 1px solid #333; text-align: center; }
        .table tbody td:first-child { text-align: left; padding-left: 20px; } /* Вирівнювання назв ліворуч */
        .table-hover tbody tr:hover { background-color: rgba(255, 255, 255, 0.03); }

        /* Кнопки сортування */
        .sort-btn { color: #666; text-decoration: none; font-size: 10px; padding: 0 3px; }
        .sort-btn:hover { color: white; }
        .active-glow { color: var(--accent-red) !important; font-weight: bold; text-shadow: 0 0 5px var(--accent-red); }
        .th-title { white-space: nowrap; }

        .btn-back { border: 1px solid #444; color: #aaa; padding: 10px 20px; text-decoration: none; border-radius: 8px; transition: 0.3s; }
        .btn-back:hover { background: #333; color: white; }
    </style>
</head>
<body>
    <div class="container-fluid px-5 py-5">
        
        <div class="d-flex justify-content-between align-items-center mb-5 page-header">
            <div>
                <h2><i class="fas fa-chart-pie text-danger"></i> Центр Аналітики</h2>
                <p>Огляд стану складів у реальному часі</p>
            </div>
            <a href="admin.php" class="btn-back">← ПОВЕРНУТИСЯ В АДМІНКУ</a>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-4"><div class="stat-card blue"><div class="stat-title"><i class="fas fa-boxes me-2"></i> Всього товарів</div><div class="stat-value val-blue"><?= $total_products ?></div><div class="text-muted mt-2 small">позицій у базі даних</div></div></div>
            <div class="col-md-4"><div class="stat-card green"><div class="stat-title"><i class="fas fa-coins me-2"></i> Вартість складу</div><div class="stat-value val-green"><?= number_format($total_value, 0, ',', ' ') ?> ₴</div><div class="text-muted mt-2 small">сумарна ціна всіх товарів</div></div></div>
            <div class="col-md-4"><div class="stat-card red"><div class="stat-title"><i class="fas fa-exclamation-triangle me-2"></i> Немає в наявності</div><div class="stat-value val-red"><?= $out_of_stock ?></div><div class="text-muted mt-2 small">критичні позиції</div></div></div>
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="report-section">
                    <div class="section-title"><i class="fas fa-store text-success"></i> АНАЛІЗ МАГАЗИНІВ</div>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th><?= sortButtons('store_name', 'Назва Магазину') ?></th>
                                    <th><?= sortButtons('count', 'Позицій') ?></th>
                                    <th><?= sortButtons('val', 'Вартість запасів') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = $store_stats->fetch_assoc()): ?>
                                <tr>
                                    <td class="fw-bold text-white" style="font-size: 1.1rem;"><?= htmlspecialchars($row['store_name']) ?></td>
                                    <td><span class="badge bg-dark border border-secondary"><?= $row['count'] ?></span></td>
                                    <td class="text-success fw-bold"><?= number_format($row['val'], 2) ?> ₴</td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="report-section" style="border-color: #dc3545;">
                    <div class="section-title"><i class="fas fa-bell text-danger"></i> УВАГА! ЗАКІНЧУЮТЬСЯ</div>
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th><?= sortButtons('prod_name', 'Товар') ?></th>
                                    <th><?= sortButtons('quantity', 'Залишок') ?></th>
                                    <th><?= sortButtons('price', 'Ціна') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($critical_items->num_rows > 0): ?>
                                    <?php while($item = $critical_items->fetch_assoc()): ?>
                                    <tr>
                                        <td class="text-white"><?= htmlspecialchars($item['prod_name']) ?></td>
                                        <td>
                                            <?php if($item['quantity'] == 0): ?>
                                                <span class="badge bg-danger">НЕМАЄ</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning text-dark"><?= $item['quantity'] ?> шт.</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-muted"><?= $item['price'] ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="3" class="text-center text-success py-4"><i class="fas fa-check-circle"></i> Дефіциту немає!</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</body>
</html>