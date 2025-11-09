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
    $order = pdo()->query("SELECT * FROM orders WHERE id = $order_id")->fetch();
    
    if (!$order) {
        $_SESSION['error'] = 'Заказ не найден';
        header('Location: index.php');
        exit;
    }

    // Получаем элементы заказа
    $order_items = pdo()->query("
        SELECT oi.*, 
               p.name as product_name,
               ts.name as tuning_service_name
        FROM order_items oi
        LEFT JOIN products p ON oi.product_id = p.id
        LEFT JOIN tuning_services ts ON oi.tuning_service_id = ts.id
        WHERE oi.order_id = $order_id
    ")->fetchAll();

    // Получаем список статусов
    $statuses = ['pending', 'processing', 'completed', 'cancelled'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $status = $_POST['status'];
        $cancel_reason = $_POST['cancel_reason'] ?? null;
        $is_paid = isset($_POST['is_paid']) ? 1 : 0;

        if (!in_array($status, $statuses)) {
            throw new Exception('Неверный статус заказа');
        }

        $stmt = pdo()->prepare("
            UPDATE orders SET 
                status = ?,
                cancel_reason = ?,
                is_paid = ?
            WHERE id = ?
        ");
        $stmt->execute([$status, $cancel_reason, $is_paid, $order_id]);

        $_SESSION['success'] = 'Заказ успешно обновлён';
        header('Location: index.php');
        exit;
    }

} catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();
    header('Location: index.php');
    exit;
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h2>Редактирование заказа #<?= $order['id'] ?></h2>
    </div>
    <div class="card-body">
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['error']) ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-6">
                <h4>Информация о заказе</h4>
                <p><strong>Пользователь:</strong> <?= $order['user_id'] ?></p>
                <p><strong>Дата:</strong> <?= date('d.m.Y H:i', strtotime($order['order_date'])) ?></p>
                <p><strong>Сумма:</strong> <?= number_format($order['total'], 2, '.', ' ') ?> ₽</p>
                
                <form method="POST">
                    <div class="form-group">
                        <label>Статус</label>
                        <select name="status" class="form-control">
                            <?php foreach ($statuses as $status): ?>
                                <option value="<?= $status ?>" <?= $order['status'] == $status ? 'selected' : '' ?>>
                                    <?= $status ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Причина отмены (если статус "Отменено")</label>
                        <textarea name="cancel_reason" class="form-control"><?= 
                            htmlspecialchars($order['cancel_reason'] ?? '') 
                        ?></textarea>
                    </div>

                    <div class="form-group form-check">
                        <input type="checkbox" name="is_paid" class="form-check-input" id="is_paid" 
                            <?= $order['is_paid'] ? 'checked' : '' ?>>
                        <label class="form-check-label" for="is_paid">Оплачен</label>
                    </div>

                    <button type="submit" class="btn btn-primary">Сохранить изменения</button>
                    <a href="index.php" class="btn btn-secondary">Отмена</a>
                </form>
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
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order_items as $item): ?>
                        <tr>
                            <td><?= $item['item_type'] ?></td>
                            <td>
                                <?= $item['product_name'] ?? $item['tuning_service_name'] ?? 'N/A' ?>
                            </td>
                            <td><?= $item['quantity'] ?></td>
                            <td><?= number_format($item['price'], 2, '.', ' ') ?> ₽</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>