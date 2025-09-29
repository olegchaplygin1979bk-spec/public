
<?php
$host = "MySQL-8.4";
$db   = "registerUser";
$user = "root";   // логин для MySQL
$pass = "";       // пароль (в OSPanel по умолчанию пустой)

try {
    // Пробуем подключиться к базе данных
    $conn = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Подключение к базе данных успешно<br>";
} catch(PDOException $e) {
    // Если базы данных нет, создаем ее
    try {
        $conn = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass);
        $conn->exec("CREATE DATABASE IF NOT EXISTS $database");
        $conn->exec("USE $database");
        $conn->exec("CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            number VARCHAR(20) UNIQUE NOT NULL,
            pass VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
        echo "✅ База данных и таблица созданы<br>";
    } catch(PDOException $e2) {
        die("❌ Ошибка: Не удалось подключиться к MySQL. Проверьте настройки OSPanel: " . $e2->getMessage());
    }
}
?>