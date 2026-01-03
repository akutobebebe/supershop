<?php
// test.php - Перевірка підключення
require_once 'db.php';

echo "<h1>🔍 Діагностика Бази Даних</h1>";

function checkTable($conn, $table) {
    echo "<h3>Перевірка таблиці: $table</h3>";
    $sql = "SELECT * FROM $table";
    $result = $conn->query($sql);

    if ($result) {
        echo "✅ Таблиця існує. Кількість записів: <b>" . $result->num_rows . "</b><br>";
        if ($result->num_rows > 0) {
            echo "<table border='1' cellpadding='5' style='border-collapse:collapse; margin-top:5px;'><tr>";
            // Шапка
            $fields = $result->fetch_fields();
            foreach ($fields as $field) echo "<th style='background:#ddd'>{$field->name}</th>";
            echo "</tr>";
            // Дані
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                foreach ($row as $cell) echo "<td>$cell</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<span style='color:red'>⚠️ Таблиця пуста!</span>";
        }
    } else {
        echo "<span style='color:red'>❌ Помилка SQL: " . $conn->error . "</span>";
    }
    echo "<hr>";
}

checkTable($conn, 'stores');
checkTable($conn, 'suppliers');
checkTable($conn, 'employees');
?>