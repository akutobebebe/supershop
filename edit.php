<?php
// УВІМКНЕННЯ ПОМИЛОК
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once 'db.php';

if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit; }

$id = $_GET['id'] ?? null;
if (!$id) { header("Location: admin.php?view=list"); exit; }

// --- ЛОГІКА ОНОВЛЕННЯ ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Оновлений запит
    $stmt = $conn->prepare("UPDATE products SET name=?, store_id=?, supplier_id=?, employee_id=?, category=?, price=?, quantity=?, barcode=?, status=? WHERE id=?");
    
    // ВИПРАВЛЕНО ТУТ: Рядок типів має 10 символів, як і кількість змінних
    // s=string, i=int, d=double
    // Порядок: name(s), store(i), supp(i), emp(i), cat(s), price(d), qty(i), barcode(s), status(s), id(i)
    $stmt->bind_param("siiisdissi", 
        $_POST['name'], 
        $_POST['store_id'], 
        $_POST['supplier_id'], 
        $_POST['employee_id'], 
        $_POST['category'], 
        $_POST['price'], 
        $_POST['quantity'], 
        $_POST['barcode'], 
        $_POST['status'], 
        $id
    );
    
    if ($stmt->execute()) {
        writeLog($conn, "Відредаговано товар: " . $_POST['name'] . " (ID: $id)");
        header("Location: admin.php?view=list");
        exit;
    } else {
        die("Помилка збереження: " . $stmt->error);
    }
}

// Отримуємо дані
$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
if (!$product) die("Товар не знайдено!");

$barcode_val = isset($product['barcode']) ? $product['barcode'] : '';

// Отримуємо списки
$stores = $conn->query("SELECT * FROM stores");
$suppliers = $conn->query("SELECT * FROM suppliers");
$employees = $conn->query("SELECT * FROM employees");
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <title>Редагування - Neon Market</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --bg-dark: #0f0f11; --card-bg: #18181b; --text-white: #ffffff; --text-muted: #a0a0a0; --accent-red: #ff3b3b; --accent-glow: rgba(255, 59, 59, 0.4); --border-color: #2a2a2e; }
        body { background-color: var(--bg-dark); color: var(--text-white) !important; font-family: 'Segoe UI', sans-serif; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }

        .edit-card { background-color: var(--card-bg); border: 1px solid var(--border-color); border-radius: 16px; width: 100%; max-width: 700px; box-shadow: 0 0 50px rgba(0, 0, 0, 0.7); position: relative; overflow: hidden; }
        .edit-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 4px; background: var(--accent-red); box-shadow: 0 0 20px var(--accent-red); }
        
        .card-header { background-color: rgba(255, 255, 255, 0.02); border-bottom: 1px solid var(--border-color); padding: 1.5rem; text-align: center; }
        .header-title { color: white !important; font-size: 1.5rem; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; margin: 0; text-shadow: 0 0 10px var(--accent-glow); }
        .header-subtitle { font-size: 0.9rem; color: var(--text-muted) !important; margin-top: 5px; }
        .card-body { padding: 2rem; }

        .form-label { color: var(--text-muted) !important; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px; display: block; font-weight: 600; }
        .form-control, .form-select { background-color: #222 !important; border: 1px solid #333 !important; color: white !important; padding: 12px; font-size: 1.1rem; border-radius: 8px; }
        .form-control:focus, .form-select:focus { background-color: #2a2a2a !important; border-color: var(--accent-red) !important; box-shadow: 0 0 15px var(--accent-glow) !important; color: white !important; }
        
        .input-group-text { background-color: #333; border: 1px solid #444; color: white; }
        .barcode-preview { margin-top: 10px; background: white; padding: 10px; border-radius: 8px; display: inline-block; }

        .btn-save { background: linear-gradient(135deg, #d32f2f, #b71c1c); border: none; color: white !important; font-weight: bold; padding: 12px; text-transform: uppercase; letter-spacing: 1px; box-shadow: 0 4px 15px rgba(211, 47, 47, 0.3); transition: 0.3s; }
        .btn-save:hover { box-shadow: 0 0 25px var(--accent-red); transform: translateY(-2px); }
        .btn-cancel { border: 1px solid #444; color: #aaa !important; padding: 12px; text-transform: uppercase; letter-spacing: 1px; transition: 0.3s; text-decoration: none; display: inline-block; }
        .btn-cancel:hover { background-color: #333; color: white !important; border-color: white; }
        .btn-gen { border: 1px solid #0dcaf0; color: #0dcaf0; background: transparent; padding: 0 15px; }
        .btn-gen:hover { background: #0dcaf0; color: black; }
    </style>
</head>
<body>

    <div class="edit-card">
        <div class="card-header">
            <h2 class="header-title"><i class="fas fa-edit text-danger"></i> Редагування</h2>
            <div class="header-subtitle">Товар ID: <span class="text-white fw-bold">#<?= $id ?></span></div>
        </div>
        
        <div class="card-body">
            <form method="POST" class="row g-4">
                
                <div class="col-12">
                    <label class="form-label">Назва товару</label>
                    <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($product['name']) ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Магазин</label>
                    <select name="store_id" class="form-select">
                        <?php while($s = $stores->fetch_assoc()): ?>
                            <option value="<?= $s['id'] ?>" <?= $s['id'] == $product['store_id'] ? 'selected' : '' ?>><?= $s['name'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label text-info">Постачальник</label>
                    <select name="supplier_id" class="form-select">
                        <option value="">Не вказано</option>
                        <?php while($sup = $suppliers->fetch_assoc()): ?>
                            <option value="<?= $sup['id'] ?>" <?= ($product['supplier_id'] ?? '') == $sup['id'] ? 'selected' : '' ?>><?= $sup['name'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-md-12">
                    <label class="form-label text-warning">Відповідальний працівник</label>
                    <select name="employee_id" class="form-select">
                        <option value="">Не вказано</option>
                        <?php while($emp = $employees->fetch_assoc()): ?>
                            <option value="<?= $emp['id'] ?>" <?= ($product['employee_id'] ?? '') == $emp['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($emp['name']) ?> (<?= htmlspecialchars($emp['position']) ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Категорія</label>
                    <input type="text" name="category" class="form-control" value="<?= htmlspecialchars($product['category']) ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Ціна (грн)</label>
                    <input type="number" step="0.01" name="price" class="form-control" value="<?= $product['price'] ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Кількість</label>
                    <input type="number" name="quantity" class="form-control" value="<?= $product['quantity'] ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label text-info">Штрих-код</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-barcode"></i></span>
                        <input type="number" name="barcode" id="barcodeInput" class="form-control" value="<?= htmlspecialchars($barcode_val) ?>">
                        <button type="button" class="btn btn-gen" onclick="generateBarcode()">Gen</button>
                    </div>
                    <?php if(!empty($barcode_val)): ?>
                        <div class="text-center mt-3">
                            <div style="background: white; padding: 10px; display: inline-block; border-radius: 5px;">
                                <img src="https://bwipjs-api.metafloor.com/?bcid=code128&text=<?= $barcode_val ?>&scale=2&height=20&color=000000" alt="barcode" style="max-width: 100%;">
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="col-12">
                    <label class="form-label">Статус наявності</label>
                    <select name="status" class="form-select">
                        <option <?= $product['status']=='В наявності'?'selected':'' ?>>В наявності</option>
                        <option <?= $product['status']=='Закінчується'?'selected':'' ?>>Закінчується</option>
                        <option <?= $product['status']=='Немає'?'selected':'' ?>>Немає</option>
                    </select>
                </div>

                <div class="col-12 mt-4 d-flex gap-3">
                    <a href="admin.php?view=list" class="btn btn-cancel w-50 text-center">Скасувати</a>
                    <button type="submit" class="btn btn-save w-50">Зберегти зміни</button>
                </div>

            </form>
        </div>
    </div>

    <script>
        function generateBarcode() {
            let code = Math.floor(Math.random() * 900000000000) + 100000000000;
            document.getElementById('barcodeInput').value = code;
        }
    </script>

</body>
</html>