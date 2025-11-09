<?php
// index.php
require_once '../boot.php';

if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: auth.php');
    exit;
}

try {
    $pdo = pdo();
} catch (Exception $e) {
    die('Ошибка подключения к базе данных: ' . $e->getMessage());
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="stats-grid">
    <!-- Статистика пользователей -->
    <div class="stat-card primary">
        <div class="stat-title">Пользователи</div>
        <div class="stat-value">
            <?php 
                $stmt = pdo()->query("SELECT COUNT(*) FROM users");
                echo $stmt->fetchColumn();
            ?>
        </div>
        <i class="fas fa-users stat-icon"></i>
    </div>

    <!-- Статистика заказов -->
    <div class="stat-card success">
        <div class="stat-title">Заказы (всего)</div>
        <div class="stat-value">
            <?php 
                $stmt = pdo()->query("SELECT COUNT(*) FROM orders");
                echo $stmt->fetchColumn();
            ?>
        </div>
        <i class="fas fa-shopping-cart stat-icon"></i>
    </div>

    <!-- Статистика дохода -->
    <div class="stat-card warning">
        <div class="stat-title">Доход (общий)</div>
        <div class="stat-value">
            <?php 
                $stmt = pdo()->query("SELECT SUM(total) FROM orders WHERE status = 'completed'");
                $total = $stmt->fetchColumn();
                echo $total ? number_format($total, 0, '', ' ') . ' ₽' : '0 ₽';
            ?>
        </div>
        <i class="fas fa-ruble-sign stat-icon"></i>
    </div>

    <!-- Статистика товаров -->
    <div class="stat-card danger">
        <div class="stat-title">Товары</div>
        <div class="stat-value">
            <?php 
                $stmt = pdo()->query("SELECT COUNT(*) FROM products");
                echo $stmt->fetchColumn();
            ?>
        </div>
        <i class="fas fa-boxes stat-icon"></i>
    </div>
</div>

<div class="card">
    <div class="card-header">Последние заказы</div>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Пользователь</th>
                    <th>Дата</th>
                    <th>Сумма</th>
                    <th>Статус</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = pdo()->query("
                    SELECT o.*, u.username 
                    FROM orders o
                    JOIN users u ON o.user_id = u.id
                    ORDER BY o.order_date DESC
                    LIMIT 5
                ");
                while ($order = $stmt->fetch(PDO::FETCH_ASSOC)):
                ?>
                <tr>
                    <td><?= $order['id'] ?></td>
                    <td><?= htmlspecialchars($order['username']) ?></td>
                    <td><?= date('d.m.Y H:i', strtotime($order['order_date'])) ?></td>
                    <td><?= number_format($order['total'], 0, '', ' ') ?> ₽</td>
                    <td>
                        <span class="badge badge-<?= 
                            $order['status'] === 'completed' ? 'success' : 
                            ($order['status'] === 'processing' ? 'warning' : 
                            ($order['status'] === 'cancelled' ? 'danger' : 'primary')) 
                        ?>">
                            <?= $order['status'] ?>
                        </span>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>


<?php
require_once 'includes/footer.php';
?>