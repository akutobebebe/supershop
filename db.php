<?php
$host = 'localhost';
$db   = 'course_supermarkets';
$user = 'root';
$pass = ''; 

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Помилка підключення: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// Створюємо таблицю логів автоматично, якщо її немає
$conn->query("CREATE TABLE IF NOT EXISTS logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    action_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    action_desc VARCHAR(255) NOT NULL
)");

// Глобальна функція логування
function writeLog($conn, $message) {
    $stmt = $conn->prepare("INSERT INTO logs (action_desc) VALUES (?)");
    $stmt->bind_param("s", $message);
    $stmt->execute();
}
?>