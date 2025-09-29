<?php
// register.php
session_start();

// Подключаем базу данных
require_once 'db.php';

// Проверяем, что подключение установлено
if (!isset($conn)) {
    die("❌ Ошибка: Нет подключения к базе данных");
}

// Получаем данные из формы
$number = $_POST["number"] ?? '';
$pass = $_POST["pass"] ?? '';
$repeatpass = $_POST["repeatpass"] ?? '';

// Проверяем заполненность полей
if (empty($number) || empty($pass) || empty($repeatpass)) {
    die("❌ Заполните все поля");
}

// Проверяем совпадение паролей
if ($pass !== $repeatpass) {
    die("❌ Пароли не совпадают");
}

try {
    // Хешируем пароль
    $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
    
    // Подготовленный запрос для безопасности
    $sql = "INSERT INTO user (number, pass) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    
    if ($stmt->execute([$number, $hashed_pass])) {
        echo "✅ Успешная регистрация!";
    } else {
        echo "❌ Ошибка при регистрации";
    }
    
} catch(PDOException $e) {
    if ($e->getCode() == 23000) { // Ошибка дублирования (уникальности)
        echo "❌ Этот номер уже зарегистрирован";
    } else {
        echo "❌ Ошибка базы данных: " . $e->getMessage();
    }
}
?>