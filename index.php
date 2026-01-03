<?php
require_once 'db.php';

// Отримуємо пошуковий запит
$search = $_GET['search'] ?? '';

// --- ЛОГІКА СОРТУВАННЯ ---
$allowed_cols = ['name', 'store_name', 'category', 'price', 'quantity', 'status'];
$sort = $_GET['sort'] ?? 'name'; 
$order = $_GET['order'] ?? 'ASC';

if (!in_array($sort, $allowed_cols)) $sort = 'name';
$order = ($order === 'DESC') ? 'DESC' : 'ASC';

$sort_sql = match($sort) {
    'store_name' => 's.name',
    default => 'p.' . $sort
};

$sql = "SELECT p.*, s.name as store_name 
        FROM products p 
        JOIN stores s ON p.store_id = s.id 
        WHERE p.name LIKE ? OR p.category LIKE ? 
        ORDER BY $sort_sql $order";

$stmt = $conn->prepare($sql);
$term = "%$search%";
$stmt->bind_param("ss", $term, $term);
$stmt->execute();
$result = $stmt->get_result();

function sortButtons($column, $title, $currentSearch, $currentSort, $currentOrder) {
    $activeUp = ($currentSort == $column && $currentOrder == 'ASC') ? 'active-glow' : '';
    $activeDown = ($currentSort == $column && $currentOrder == 'DESC') ? 'active-glow' : '';

    $btnUp = "<a href='?search=$currentSearch&sort=$column&order=ASC' class='sort-btn $activeUp'>▲</a>";
    $btnDown = "<a href='?search=$currentSearch&sort=$column&order=DESC' class='sort-btn $activeDown'>▼</a>";

    return "<div class='d-flex flex-column align-items-center'><span class='th-title'>$title</span><div class='btn-group-custom'>$btnUp $btnDown</div></div>";
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Neon Market Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #0f0f11;
            --card-bg: #18181b;
            --text-white: #ffffff;
            --text-muted: #a0a0a0;
            --accent-red: #ff3b3b;
            --accent-glow: rgba(255, 59, 59, 0.5);
            --border-color: #2a2a2e;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-white) !important; /* ГЛОБАЛЬНО БІЛИЙ ТЕКСТ */
            font-family: 'Segoe UI', Roboto, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .main-card {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.7);
            padding: 3rem;
            min-height: 85vh;
        }

        .header-title {
            color: white;
            font-weight: 800;
            font-size: 3rem;
            letter-spacing: 2px;
            text-shadow: 0 0 15px var(--accent-glow);
            text-transform: uppercase;
        }

        /* === ВИПРАВЛЕННЯ ПОЛІВ ПОШУКУ === */
        /* Примусово фарбуємо інпут пошуку */
        input[type="search"], .form-control {
            background-color: #222 !important;
            border: 1px solid #333 !important;
            color: white !important; /* БІЛИЙ ТЕКСТ */
            font-size: 1.2rem;
            padding: 15px;
            border-radius: 8px;
        }

        /* При натисканні і введенні тексту */
        input[type="search"]:focus, .form-control:focus {
            background-color: #2a2a2a !important;
            border-color: var(--accent-red) !important;
            color: white !important;
            box-shadow: 0 0 10px var(--accent-glow) !important;
        }

        /* Колір плейсхолдера (підказки "Пошук...") */
        ::placeholder { color: #888 !important; opacity: 1; }

        .btn-xl { font-size: 1.2rem; padding: 10px 30px; font-weight: bold; }
        
        .btn-primary {
            background: linear-gradient(135deg, #d32f2f, #b71c1c);
            border: none;
            color: white !important;
            box-shadow: 0 4px 15px rgba(211, 47, 47, 0.4);
        }
        .btn-primary:hover { box-shadow: 0 0 25px var(--accent-red); }
        
        .btn-outline-dark { color: #aaa !important; border-color: #444 !important; }
        .btn-outline-dark:hover { background: #333 !important; color: white !important; border-color: white !important; }

        /* ТАБЛИЦЯ */
        .table { --bs-table-bg: transparent; color: var(--text-white) !important; font-size: 1.2rem; }
        
        .table thead th {
            border-bottom: 3px solid var(--accent-red);
            background-color: #202024;
            padding: 20px 10px;
            color: #bbb !important; /* Заголовки трохи сіріші */
        }

        .table tbody td {
            padding: 25px 15px;
            border-bottom: 1px solid #333;
            color: white !important; /* Текст в таблиці білий */
        }

        .table-hover tbody tr:hover {
            background-color: rgba(255, 59, 59, 0.08);
            transform: scale(1.005);
            transition: 0.2s;
        }

        /* Кнопки сортування */
        .th-title { font-size: 1rem; color: #bbb; letter-spacing: 1px; }
        .sort-btn { font-size: 14px; padding: 4px 8px; color: #666; text-decoration: none; }
        .sort-btn:hover { color: white; }
        .active-glow { color: var(--accent-red) !important; text-shadow: 0 0 8px var(--accent-red); transform: scale(1.2); font-weight: bold; }

        /* СТАТУСИ */
        .badge { font-size: 1rem; padding: 10px 15px; border-radius: 8px; }
        .bg-success { background-color: rgba(25, 135, 84, 0.2) !important; color: #75b798; border: 1px solid #198754; }
        .bg-warning { background-color: rgba(255, 193, 7, 0.1) !important; color: #ffda6a; border: 1px solid #ffc107; }
        .bg-danger { background-color: rgba(220, 53, 69, 0.2) !important; color: #ea868f; border: 1px solid #dc3545; }
    </style>
</head>
<body>
    <div class="container-fluid px-5 py-4">
        <div class="main-card">
            <div class="d-flex justify-content-between align-items-center mb-5">
                <h2 class="header-title">RED NEON MARKET</h2>
                <div class="text-muted" style="font-size: 1.5rem; opacity: 0.5;">LIVE DASHBOARD</div>
            </div>

            <form class="d-flex mb-5 gap-3" method="GET">
                <input type="hidden" name="sort" value="<?= $sort ?>">
                <input type="hidden" name="order" value="<?= $order ?>">
                
                <input class="form-control form-control-lg" type="search" name="search" placeholder="Введіть назву товару..." value="<?= htmlspecialchars($search) ?>">
                <button class="btn btn-primary btn-xl" type="submit">ПОШУК</button>
                <a href="login.php" class="btn btn-outline-dark btn-xl d-flex align-items-center">ВХІД</a>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="20%"><?= sortButtons('name', 'ТОВАР', $search, $sort, $order) ?></th>
                            <th width="15%"><?= sortButtons('store_name', 'МАГАЗИН', $search, $sort, $order) ?></th>
                            <th width="15%"><?= sortButtons('category', 'КАТЕГОРІЯ', $search, $sort, $order) ?></th>
                            <th width="15%"><?= sortButtons('price', 'ЦІНА', $search, $sort, $order) ?></th>
                            <th width="15%"><?= sortButtons('quantity', 'КІЛЬКІСТЬ', $search, $sort, $order) ?></th>
                            <th width="20%"><?= sortButtons('status', 'СТАТУС', $search, $sort, $order) ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td class="fw-bold text-white" style="font-size: 1.4rem;"><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['store_name']) ?></td>
                                <td style="color: #bbb !important;"><?= htmlspecialchars($row['category']) ?></td>
                                <td class="text-white" style="font-size: 1.3rem; font-family: monospace;"><?= number_format($row['price'], 2) ?> ₴</td>
                                <td><?= $row['quantity'] ?> шт.</td>
                                <td>
                                    <?php 
                                        $badgeClass = match($row['status']) {
                                            'В наявності' => 'success',
                                            'Закінчується' => 'warning',
                                            'Немає' => 'danger',
                                            default => 'secondary'
                                        };
                                    ?>
                                    <span class="badge bg-<?= $badgeClass ?> w-100"><?= $row['status'] ?></span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="6" class="text-center py-5 text-muted" style="font-size: 1.5rem;">Товарів не знайдено</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>