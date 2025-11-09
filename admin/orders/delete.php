<?php
require_once __DIR__ . '/../../boot.php';

if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    $_SESSION['error'] = 'Требуется авторизация';
    header('Location: ../auth.php');
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = 'Неверный ID заказа';
    header('Location: index.php');
    exit;
}

$order_id = (int)$_GET['id'];

try {
    $pdo = pdo();
    $pdo->beginTransaction();

    // 1. Удаляем элементы заказа
    $pdo->prepare("DELETE FROM order_items WHERE order_id = ?")->execute([$order_id]);
    
    // 2. Удаляем сам заказ
    $stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
    $stmt->execute([$order_id]);

    if ($stmt->rowCount() > 0) {
        $_SESSION['success'] = 'Заказ успешно удалён';
        $pdo->commit();
    } else {
        $_SESSION['error'] = 'Заказ не найден';
        $pdo->rollBack();
    }
} catch (PDOException $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $_SESSION['error'] = 'Ошибка базы данных: ' . $e->getMessage();
} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $_SESSION['error'] = $e->getMessage();
}

header('Location: index.php');
exit;
?>