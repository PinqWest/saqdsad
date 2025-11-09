<?php
// Включение вывода ошибок для отладки
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Используем DIR вместо DIR
require_once __DIR__.'/boot.php';

// Начинаем сессию (должно быть в boot.php, но на всякий случай)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Проверяем, что запрос POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Доступ запрещен');
}

// Проверяем наличие обязательных полей
if (empty($_POST['username']) || empty($_POST['password'])) {
    die('Необходимо заполнить все поля');
}

try {
    // Проверяем наличие пользователя
    $stmt = pdo()->prepare("SELECT * FROM users WHERE username = :username");
    $stmt->execute(['username' => $_POST['username']]);
    
    if (!$stmt->rowCount()) {
        die('Пользователь с такими данными не зарегистрирован');
    }
    
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Проверяем пароль
    if (password_verify($_POST['password'], $user['password'])) {
        // Проверяем необходимость рехэширования
        if (password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
            $newHash = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $stmt = pdo()->prepare('UPDATE users SET password = :password WHERE id = :id');
            $stmt->execute([
                'id' => $user['id'],
                'password' => $newHash
            ]);
        }
        
        // Устанавливаем сессию
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['is_admin'] = (bool)($user['is_admin'] ?? false);
        $_SESSION['username'] = $user['username'];
        
        // Перенаправляем
        header("Location: profile.php");
        exit;
    } else {
        die('Неверный пароль');
    }
} catch (PDOException $e) {
    error_log("Login Error: " . $e->getMessage());
    die('Ошибка при авторизации. Пожалуйста, попробуйте позже.');
}