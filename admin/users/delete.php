<?php
// Включение отображения ошибок
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Подключение boot.php
require_once __DIR__ . '/../../boot.php';

// Проверка авторизации
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    $_SESSION['error'] = 'Требуется авторизация администратора';
    header('Location: ../auth.php');
    exit;
}

// Проверка ID пользователя
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = 'Неверный идентификатор пользователя';
    header('Location: index.php');
    exit;
}

$user_id = (int)$_GET['id'];

try {
    // Получаем подключение к БД через функцию pdo() из boot.php
    $pdo = pdo();
    
    // Нельзя удалить самого себя
    if ($_SESSION['user_id'] == $user_id) {
        throw new Exception('Вы не можете удалить свой собственный аккаунт');
    }

    // Начинаем транзакцию
    $pdo->beginTransaction();

    // 1. Удаляем связанные записи (если есть внешние ключи)
    $tables = ['user_cars', 'orders', 'cart', 'user_discounts'];
    foreach ($tables as $table) {
        $stmt = $pdo->prepare("DELETE FROM $table WHERE user_id = ?");
        $stmt->execute([$user_id]);
    }

    // 2. Удаляем самого пользователя
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$user_id]);

    if ($stmt->rowCount() > 0) {
        $_SESSION['success'] = 'Пользователь успешно удалён';
        $pdo->commit();
    } else {
        $_SESSION['error'] = 'Пользователь не найден';
        $pdo->rollBack();
    }
} catch (PDOException $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $_SESSION['error'] = 'Ошибка базы данных: ' . $e->getMessage();
    error_log('DB Error: ' . $e->getMessage());
} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $_SESSION['error'] = $e->getMessage();
    error_log('Error: ' . $e->getMessage());
}

header('Location: index.php');
exit;
?>