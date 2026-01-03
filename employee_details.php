<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit; }

$id = intval($_GET['id'] ?? 0);
if ($id == 0) { header("Location: admin.php?view=employees_list"); exit; }

// 1. ОТРИМУЄМО ДАНІ ПРО ПРАЦІВНИКА + МАГАЗИН (JOIN)
$sql_emp = "SELECT e.*, s.name as store_name, s.address as store_address, s.city 
            FROM employees e 
            LEFT JOIN stores s ON e.store_id = s.id 
            WHERE e.id = ?";
$stmt = $conn->prepare($sql_emp);
$stmt->bind_param("i", $id);
$stmt->execute();
$employee = $stmt->get_result()->fetch_assoc();

if (!$employee) die("Працівника не знайдено");

// 2. ОТРИМУЄМО ТОВАРИ, ЗА ЯКІ ВІН ВІДПОВІДАЄ
$sql_prod = "SELECT p.*, sup.name as supplier_name 
             FROM products p 
             LEFT JOIN suppliers sup ON p.supplier_id = sup.id 
             WHERE p.employee_id = ? 
             ORDER BY p.name ASC";
$stmt_p = $conn->prepare($sql_prod);
$stmt_p->bind_param("i", $id);
$stmt_p->execute();
$products = $stmt_p->get_result();

$total_responsibility = 0;
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <title>Картка: <?= htmlspecialchars($employee['name']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --bg-dark: #0f0f11; --card-bg: #18181b; --text-white: #ffffff; --accent-blue: #0d6efd; --border: #2a2a2e; }
        body { background-color: var(--bg-dark); color: var(--text-white); font-family: 'Segoe UI', sans-serif; padding: 40px; }
        .card { background-color: var(--card-bg); border: 1px solid var(--border); border-radius: 16px; margin-bottom: 30px; box-shadow: 0 4px 20px rgba(0,0,0,0.5); }
        .section-title { border-bottom: 1px solid #333; padding-bottom: 15px; margin-bottom: 20px; color: #aaa; text-transform: uppercase; font-size: 0.9rem; letter-spacing: 1px; }
        .data-label { color: #666; font-size: 0.85rem; text-transform: uppercase; }
        .data-value { font-size: 1.2rem; font-weight: 500; color: white; margin-bottom: 15px; }
        .btn-back { text-decoration: none; color: #888; font-size: 0.9rem; transition: 0.3s; } .btn-back:hover { color: white; }
        
        .table { --bs-table-bg: transparent; color: white; vertical-align: middle; }
        .table thead th { background: #202024; border-bottom: 2px solid var(--accent-blue); color: #ccc; font-size: 0.85rem; text-transform: uppercase; text-align: center; }
        .table tbody td { border-bottom: 1px solid #333; text-align: center; padding: 12px; }
        .table tbody td:nth-child(2) { text-align: left; } /* Назва товару зліва */
        
        .badge-store { background: #0d6efd; color: white; padding: 5px 10px; border-radius: 6px; font-size: 0.9rem; }
        .icon-box { width: 100px; height: 100px; background: #222; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; border: 2px solid #333; }
    </style>
</head>
<body>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="m-0 text-uppercase">Особова справа №<?= $employee['id'] ?></h2>
            <a href="admin.php?view=employees_list" class="btn-back">← НАЗАД ДО СПИСКУ</a>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="card p-4">
                    <div class="text-center mb-4">
                        <div class="icon-box">
                            <i class="fas fa-user fa-3x text-secondary"></i>
                        </div>
                        <h4 class="mt-3"><?= htmlspecialchars($employee['name']) ?></h4>
                        <div class="text-info"><?= htmlspecialchars($employee['position']) ?></div>
                    </div>
                    
                    <div class="section-title">Контакти</div>
                    <div class="data-label">Телефон</div>
                    <div class="data-value"><?= htmlspecialchars($employee['phone'] ?? '-') ?></div>
                    <div class="data-label">Email</div>
                    <div class="data-value" style="font-size: 1rem;"><?= htmlspecialchars($employee['email'] ?? '-') ?></div>
                    
                    <div class="section-title mt-3">Робота</div>
                    <div class="data-label">Дата найму</div>
                    <div class="data-value"><?= $employee['hire_date'] ?></div>
                    <div class="data-label">Зарплата</div>
                    <div class="data-value text-success"><?= number_format($employee['salary'], 0) ?> ₴</div>
                </div>

                <div class="card p-4">
                    <div class="section-title">Місце роботи (Зв'язок)</div>
                    <?php if($employee['store_name']): ?>
                        <div class="data-label">Магазин</div>
                        <div class="data-value"><span class="badge-store"><i class="fas fa-store"></i> <?= htmlspecialchars($employee['store_name']) ?></span></div>
                        <div class="data-label">Адреса</div>
                        <div class="data-value fs-6"><?= htmlspecialchars($employee['city']) ?>, <?= htmlspecialchars($employee['store_address']) ?></div>
                    <?php else: ?>
                        <div class="text-danger">Магазин не призначено</div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card p-4" style="min-height: 100%;">
                    <div class="section-title d-flex justify-content-between">
                        <span><i class="fas fa-boxes"></i> Закріплені товари</span>
                        <span class="text-muted"><?= $products->num_rows ?> поз.</span>
                    </div>

                    <?php if ($products->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Товар</th>
                                        <th>Постачальник</th>
                                        <th>Ціна</th>
                                        <th>Залишок</th>
                                        <th>Статус</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($row = $products->fetch_assoc()): 
                                        $total_responsibility += ($row['price'] * $row['quantity']);
                                        // Очищуємо статус від зайвих пробілів
                                        $st = trim($row['status']);
                                    ?>
                                    <tr>
                                        <td class="text-muted"><?= $row['id'] ?></td>
                                        <td class="fw-bold"><?= htmlspecialchars($row['name']) ?></td>
                                        <td class="small text-info"><?= htmlspecialchars($row['supplier_name'] ?? '-') ?></td>
                                        <td class="text-muted"><?= $row['price'] ?></td>
                                        <td class="text-white"><?= $row['quantity'] ?></td>
                                        <td>
                                            <?php if($st == 'В наявності'): ?>
                                                <span class="badge bg-success">В наявності</span>
                                            <?php elseif($st == 'Закінчується'): ?>
                                                <span class="badge bg-warning text-dark">Закінчується</span>
                                            <?php elseif($st == 'Немає'): ?>
                                                <span class="badge bg-danger">Немає</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary"><?= htmlspecialchars($st) ?></span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mt-4 p-3 bg-dark rounded border border-secondary d-flex justify-content-between align-items-center">
                            <span class="text-muted text-uppercase small">Матеріальна відповідальність (сума):</span>
                            <span class="fw-bold text-white fs-4"><?= number_format($total_responsibility, 2) ?> ₴</span>
                        </div>

                    <?php else: ?>
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-box-open fa-3x mb-3 opacity-25"></i><br>
                            За цим працівником не закріплено жодного товару.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

</body>
</html>