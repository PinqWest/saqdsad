<?php
session_start();
require_once 'boot.php';

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

try {
    // Получаем данные пользователя и его скидку одним запросом
    $stmt = pdo()->prepare("
        SELECT u.*, ud.current_discount 
        FROM users u
        LEFT JOIN user_discounts ud ON u.id = ud.user_id
        WHERE u.id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        throw new Exception("Пользователь не найден");
    }

    // Получаем заказы пользователя с детализацией
    $stmt = pdo()->prepare("
        SELECT 
            o.id as order_id,
            o.order_date,
            o.subtotal,
            o.discount,
            o.total,
            o.status,
            oi.id as item_id,
            oi.item_type,
            oi.quantity,
            oi.price,
            COALESCE(p.name, ts.name) as item_name,
            COALESCE(p.image_url, 'images/tuning-icon.png') as item_image,
            oi.tuning_service_id,
            e.name as engine_name,
            e.description as engine_description
        FROM orders o
        JOIN order_items oi ON o.id = oi.order_id
        LEFT JOIN products p ON oi.product_id = p.id AND oi.item_type = 'product'
        LEFT JOIN tuning_services ts ON oi.tuning_service_id = ts.id AND oi.item_type = 'tuning'
        LEFT JOIN engines e ON ts.engine_id = e.id
        WHERE o.user_id = ?
        ORDER BY o.order_date DESC, oi.id
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $orderItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Группируем товары по заказам
    $orders = [];
    foreach ($orderItems as $item) {
        $orderId = $item['order_id'];
        
        if (!isset($orders[$orderId])) {
            $orders[$orderId] = [
                'order_id' => $item['order_id'],
                'order_date' => $item['order_date'],
                'formatted_date' => date('d.m.Y H:i', strtotime($item['order_date'])),
                'subtotal' => $item['subtotal'],
                'discount' => $item['discount'],
                'total' => $item['total'],
                'status' => $item['status'],
                'items' => []
            ];
        }
        
        $orders[$orderId]['items'][] = [
            'id' => $item['item_id'],
            'name' => $item['item_name'],
            'price' => $item['price'],
            'quantity' => $item['quantity'],
            'image' => $item['item_image'],
            'type' => $item['item_type'],
            'stage' => $item['tuning_stage'],
            'engine_name' => $item['engine_name'],
            'description' => $item['engine_description']
        ];
    }

} catch (Exception $e) {
    die("Ошибка: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Заказы</title>
    <link rel="stylesheet" href="users.css">
    <style>
        /* Оптимизированные стили */
        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            background-color: #000;
            color: #e0e0e0;
            font-family: 'Roboto', sans-serif;
        }
        .logo{
    background-image: url('images/Vagrus-mini 1.png');
    width: 74px;
    height: 74px;
    background-size: 60%;
    background-position: center;
    background-repeat: no-repeat;
}

        .page-container {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .main-content.with-sidebar {
            display: flex;
            flex: 1;
        }

        .sidebar {
            width: 250px;
            padding: 20px;
            background-color: #000;
        }

        .content-area {
            flex: 1;
            padding: 20px;
            background-color: #000;
        }

        .order-group {
            background: #282828;
            border-radius: 8px;
            margin-bottom: 20px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        
        .order-header {
            padding: 15px;
            border-bottom: 1px solid #333;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
        }
        
        .order-date {
            font-weight: 600;
            margin: 0;
            color: #e0e0e0;
        }
        
        .order-status {
            margin: 0;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.9rem;
            background-color: #1976d2;
            color: white;
        }
        
        .order-total {
            margin: 10px 0 0;
            width: 100%;
            text-align: right;
            font-weight: 600;
        }
        
        .order-summary {
            padding: 15px;
            border-top: 1px solid #333;
            background-color: #333;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
        
        .summary-row.discount {
            color: #ff5252;
        }
        
        .order-item {
            display: flex;
            padding: 15px;
            border-bottom: 1px solid #333;
        }
        
        .order-item img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 4px;
            margin-right: 15px;
            background-color: #282828;
        }
        
        .item-info {
            flex-grow: 1;
        }
        
        .item-header {
            display: flex;
            align-items: center;
            margin-bottom: 5px;
        }
        
        .tuning-stage-badge {
            background: #0d47a1;
            color: white;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 0.8rem;
            margin-right: 10px;
        }
        
        .item-name {
            font-weight: 500;
            margin: 0;
            color: #e0e0e0;
        }
        
        .item-price {
            color: #b0b0b0;
            margin: 5px 0;
        }
        
        .tuning-details {
            margin-top: 10px;
            padding: 10px;
            background: #333;
            border-radius: 4px;
        }
        
        .tuning-details h4 {
            margin: 0 0 5px 0;
            font-size: 0.9rem;
            color: #b0b0b0;
        }
        
        .tuning-description {
            font-size: 0.9rem;
            color: #b0b0b0;
        }
        
        .empty-orders {
            text-align: center;
            padding: 40px;
            color: #b0b0b0;
            font-size: 1.1rem;
        }

        /* Статусы заказов */
        .status-pending {
            background-color: #ff9800;
        }
        
        .status-processing {
            background-color: #2196f3;
        }
        
        .status-completed {
            background-color: #4caf50;
        }
        
        .status-cancelled {
            background-color: #f44336;
        }
    </style>
</head>
<body>
    <div class="page-container">
        <header class="fixed-header">
            <div class="logo" onclick="document.location='home.php'"></div>
            <nav class="navigation">
                <a href="tuning.php">Тюнинг</a>
                <a href="katalog.php">Магазин</a>
                <a href="deteling.php">Детейлинг</a>
                <a href="partners.php">Партнеры</a>
                <a href="about.php">О нас</a>
            </nav>
            <div class="profile-icons">
                <div class="icon-profile" onclick="document.location='login.php'"></div>
                <div class="icon-telegram" onclick="document.location='form.php'"></div>
                <div class="cart-icon" onclick="location.href='cart.php'">
                    🛒
                    <span class="cart-count">
                        <?php
                        if (isset($_SESSION['user_id'])) {
                            $stmt = pdo()->prepare("SELECT SUM(quantity) FROM cart WHERE user_id = ?");
                            $stmt->execute([$_SESSION['user_id']]);
                            $count = $stmt->fetchColumn();
                            echo $count > 0 ? $count : '';
                        }
                        ?>
                    </span>
                </div>
            </div>
        </header>

        <main class="main-content with-sidebar">
            <aside class="sidebar">
                <nav class="sidebar-nav">
                    <a href="cart.php" class="sidebar-btn">Корзина</a>
                    <a href="my-cars.php" class="sidebar-btn">Мои авто</a>
                    <a href="orders.php" class="sidebar-btn active">Заказы</a>
                    <a href="discounts.php" class="sidebar-btn">Скидки</a>
                </nav>
                <div class="user-info">
                    <p class="user-name"><?= htmlspecialchars($user['name'] ?? '') ?></p>
                    <p class="user-id"><?= htmlspecialchars($user['username'] ?? '') ?></p>
                    <p class="user-car"><?= htmlspecialchars($user['club'] ?? '') ?></p>
                    <div class="user-actions">
                        <a href="logout.php" class="btn-small">Выйти</a>
                    </div>
                </div>
            </aside>
            <div class="content-area">
                <div class="orders-list">
                    <?php if (empty($orders)): ?>
                        <p class="empty-orders">У вас пока нет заказов</p>
                    <?php else: ?>
                        <?php foreach ($orders as $order): ?>
                        <div class="order-group">
                            <div class="order-header">
                                <p class="order-date">Заказ #<?= $order['order_id'] ?> от <?= $order['formatted_date'] ?></p>
                                <p class="order-status status-<?= $order['status'] ?>">
                                    <?= 
                                        $order['status'] === 'pending' ? 'Ожидает обработки' : 
                                        ($order['status'] === 'processing' ? 'В обработке' : 
                                        ($order['status'] === 'completed' ? 'Завершен' : 'Отменен')) 
                                    ?>
                                </p>
                                <p class="order-total">Итого: <?= number_format($order['total'], 0, '', ' ') ?> ₽</p>
                            </div>
                            
                            <?php foreach ($order['items'] as $item): ?>
                            <div class="order-item">
                                <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                                <div class="item-info">
                                    <div class="item-header">
                                        <?php if ($item['type'] === 'tuning' && !empty($item['stage'])): ?>
                                            <span class="tuning-stage-badge">Stage <?= $item['stage'] ?></span>
                                        <?php endif; ?>
                                        <p class="item-name"><?= htmlspecialchars($item['name']) ?></p>
                                    </div>
                                    <p class="item-price"><?= number_format($item['price'], 0, '', ' ') ?> ₽ × <?= $item['quantity'] ?></p>
                                    
                                    <?php if ($item['type'] === 'tuning' && !empty($item['description'])): ?>
                                    <div class="tuning-details">
                                        <h4>Детали тюнинга <?= htmlspecialchars($item['engine_name']) ?>:</h4>
                                        <div class="tuning-description"><?= nl2br(htmlspecialchars($item['description'])) ?></div>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            
                            <div class="order-summary">
                                <div class="summary-row">
                                    <span>Подытог:</span>
                                    <span><?= number_format($order['subtotal'], 0, '', ' ') ?> ₽</span>
                                </div>
                                <?php if ($order['discount'] > 0): ?>
                                <div class="summary-row discount">
                                    <span>Скидка (<?= $order['discount'] ?>%):</span>
                                    <span>-<?= number_format($order['subtotal'] * ($order['discount'] / 100), 0, '', ' ') ?> ₽</span>
                                </div>
                                <?php endif; ?>
                                <div class="summary-row" style="font-weight: 600; margin-top: 8px;">
                                    <span>Итого:</span>
                                    <span><?= number_format($order['total'], 0, '', ' ') ?> ₽</span>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </main>

        <footer class="footer fixed-footer">
            <div class="logo"></div>
            <div class="phone-number">+7 800 000 11 22</div>
        </footer>
    </div>
</body>
</html>