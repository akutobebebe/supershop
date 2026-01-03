<?php
require_once 'db.php';

echo "<h2>🔧 Діагностика та ремонт бази даних...</h2>";

function addColumnIfNeeded($conn, $table, $column, $type) {
    $check = $conn->query("SHOW COLUMNS FROM $table LIKE '$column'");
    if ($check->num_rows == 0) {
        $sql = "ALTER TABLE $table ADD COLUMN $column $type";
        if ($conn->query($sql)) {
            echo "<p style='color:green'>✅ Додано колонку <b>$column</b> у таблицю <b>$table</b></p>";
        } else {
            echo "<p style='color:red'>❌ Помилка додавання $column: " . $conn->error . "</p>";
        }
    } else {
        echo "<p style='color:gray'>👌 Колонка <b>$column</b> у таблиці <b>$table</b> вже є.</p>";
    }
}

// 1. Перевірка таблиці employees
$conn->query("CREATE TABLE IF NOT EXISTS employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    position VARCHAR(50) DEFAULT 'Касир',
    email VARCHAR(100),
    phone VARCHAR(20),
    salary DECIMAL(10,2) DEFAULT 15000.00,
    store_id INT,
    hire_date DATE DEFAULT CURRENT_DATE
)");
echo "<p>Перевірка таблиці <b>employees</b> завершена.</p>";

// 2. Перевірка таблиці suppliers
$conn->query("CREATE TABLE IF NOT EXISTS suppliers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    email VARCHAR(100),
    address VARCHAR(255)
)");
echo "<p>Перевірка таблиці <b>suppliers</b> завершена.</p>";

// 3. Додавання колонок, яких не вистачає
addColumnIfNeeded($conn, 'stores', 'address', "VARCHAR(255) DEFAULT 'Центр'");
addColumnIfNeeded($conn, 'stores', 'city', "VARCHAR(50) DEFAULT 'Київ'");
addColumnIfNeeded($conn, 'products', 'barcode', "VARCHAR(20) DEFAULT NULL");
addColumnIfNeeded($conn, 'products', 'old_price', "DECIMAL(10,2) DEFAULT 0.00");
addColumnIfNeeded($conn, 'products', 'supplier_id', "INT DEFAULT NULL");
addColumnIfNeeded($conn, 'products', 'employee_id', "INT DEFAULT NULL");
addColumnIfNeeded($conn, 'products', 'image', "VARCHAR(255) DEFAULT NULL");

echo "<h3>🎉 Готово! Тепер спробуйте оновити адмінку.</h3>";
echo "<a href='admin.php'>Перейти в Адмінку</a>";
?>