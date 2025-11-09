<?php
require_once __DIR__ . '/../../boot.php';

if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    $_SESSION['error'] = 'Требуется авторизация';
    header('Location: ../auth.php');
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = 'Неверный ID товара';
    header('Location: index.php');
    exit;
}

$product_id = (int)$_GET['id'];

try {
    $pdo = pdo();
    
    // Удаляем связанные записи (если есть)
    $pdo->prepare("DELETE FROM product_engine_compatibility WHERE product_id = ?")
        ->execute([$product_id]);
    
    // Удаляем товар
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$product_id]);

    if ($stmt->rowCount() > 0) {
        $_SESSION['success'] = 'Товар успешно удалён';
    } else {
        $_SESSION['error'] = 'Товар не найден';
    }
} catch (PDOException $e) {
    $_SESSION['error'] = 'Ошибка базы данных: ' . $e->getMessage();
}

header('Location: index.php');
exit;
?>