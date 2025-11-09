<?php
require_once __DIR__ . '/../../boot.php';

if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: ../auth.php');
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$order_id = (int)$_GET['id'];

try {
    // Получаем данные заказа
    $order = pdo()->query("
        SELECT o.*, u.username, u.name as user_name 
        FROM orders o
        JOIN users u ON o.user_id = u.id
        WHERE o.id = $order_id
    ")->fetch();

    if (!$order) {
        $_SESSION['error'] = 'Заказ не найден';
        header('Location: index.php');
        exit;
    }

    // Получаем элементы заказа
    $order_items = pdo()->query("
        SELECT oi.*, 
               p.name as product_name, p.image_url as product_image,
               ts.name as tuning_service_name
        FROM order_items oi
        LEFT JOIN products p ON oi.product_id = p.id
        LEFT JOIN tuning_services ts ON oi.tuning_service_id = ts.id
        WHERE oi.order_id = $order_id
    ")->fetchAll();

} catch (Exception $e) {
    die('Ошибка: ' . $e->getMessage());
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h2>Просмотр заказа #<?= $order['id'] ?></h2>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h4>Информация о заказе</h4>
                <div class="table-responsive">
                    <table class="table">
                        <tr>
                            <th>ID</th>
                            <td><?= $order['id'] ?></td>
                        </tr>
                        <tr>
                            <th>Пользователь</th>
                            <td><?= htmlspecialchars($order['user_name']) ?> (<?= htmlspecialchars($order['username']) ?>)</td>
                        </tr>
                        <tr>
                            <th>Дата заказа</th>
                            <td><?= date('d.m.Y H:i', strtotime($order['order_date'])) ?></td>
                        </tr>
                        <tr>
                            <th>Статус</th>
                            <td>
                                <span class="badge badge-<?= 
                                    $order['status'] === 'completed' ? 'success' : 
                                    ($order['status'] === 'processing' ? 'warning' : 
                                    ($order['status'] === 'cancelled' ? 'danger' : 'secondary')) 
                                ?>">
                                    <?= $order['status'] ?>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Оплачен</th>
                            <td><?= $order['is_paid'] ? 'Да' : 'Нет' ?></td>
                        </tr>
                        <?php if ($order['status'] === 'cancelled' && $order['cancel_reason']): ?>
                        <tr>
                            <th>Причина отмены</th>
                            <td><?= htmlspecialchars($order['cancel_reason']) ?></td>
                        </tr>
                        <?php endif; ?>
                        <tr>
                            <th>Итого</th>
                            <td><?= number_format($order['total'], 2, '.', ' ') ?> ₽</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="col-md-6">
                <h4>Состав заказа</h4>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Тип</th>
                            <th>Наименование</th>
                            <th>Кол-во</th>
                            <th>Цена</th>
                            <th>Сумма</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order_items as $item): ?>
                        <tr>
                            <td><?= $item['item_type'] ?></td>
                            <td>
                                <?php if ($item['product_name']): ?>
                                    <?= htmlspecialchars($item['product_name']) ?>
                                <?php elseif ($item['tuning_service_name']): ?>
                                    <?= htmlspecialchars($item['tuning_service_name']) ?>
                                <?php else: ?>
                                    N/A
                                <?php endif; ?>
                            </td>
                            <td><?= $item['quantity'] ?></td>
                            <td><?= number_format($item['price'], 2, '.', ' ') ?> ₽</td>
                            <td><?= number_format($item['price'] * $item['quantity'], 2, '.', ' ') ?> ₽</td>
                        </tr>
                        <?php endforeach; ?>
                        <tr>
                            <th colspan="4">Итого</th>
                            <th><?= number_format($order['total'], 2, '.', ' ') ?> ₽</th>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4">
            <a href="index.php" class="btn btn-secondary">Назад к списку</a>
            <a href="edit.php?id=<?= $order['id'] ?>" class="btn btn-primary">Редактировать</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>