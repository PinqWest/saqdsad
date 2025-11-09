<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'boot.php';

// Проверка подключения к БД
try {
    $pdo = pdo();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Ошибка подключения к БД: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Проверка заполнения полей
        $required = ['username', 'password', 'name', 'club'];
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                throw new Exception("Поле {$field} должно быть заполнено");
            }
        }

        // Проверка существования пользователя
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$_POST['username']]);
        if ($stmt->fetch()) {
            throw new Exception("Логин уже занят");
        }

        // Добавление пользователя
        $stmt = $pdo->prepare("INSERT INTO users (username, password, name, club) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $_POST['username'],
            password_hash($_POST['password'], PASSWORD_DEFAULT),
            $_POST['name'],
            $_POST['club']
        ]);

        header("Location: login.php");
        exit;
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>
