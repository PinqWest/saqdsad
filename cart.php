<?php
session_start();
require_once 'boot.php';

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

try {
    // Получаем данные пользователя
    $stmt = pdo()->prepare("SELECT u.*, ud.current_discount 
                           FROM users u
                           LEFT JOIN user_discounts ud ON u.id = ud.user_id
                           WHERE u.id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        throw new Exception("Пользователь не найден");
    }

    // Устанавливаем скидку (0 если нет записи в user_discounts)
    $discount = $user['current_discount'] ?? 0;

    // Получаем содержимое корзины с объединением товаров и услуг тюнинга
    $stmt = pdo()->prepare("
        SELECT 
            c.id as cart_id,
            COALESCE(p.id, ts.id) as item_id,
            COALESCE(p.name, ts.name) as name,
            COALESCE(p.price, ts.price) as price,
            COALESCE(p.image_url, 'images/tuning-icon.png') as image_url,
            c.quantity,
            CASE WHEN c.product_id IS NOT NULL THEN 'product' ELSE 'tuning' END as item_type,
            c.tuning_stage,
            e.name as engine_name
        FROM cart c
        LEFT JOIN products p ON c.product_id = p.id
        LEFT JOIN tuning_services ts ON c.tuning_engine_id = ts.engine_id AND c.tuning_stage = ts.stage
        LEFT JOIN engines e ON c.tuning_engine_id = e.id
        WHERE c.user_id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Рассчитываем суммы
    $subtotal = 0;
    foreach ($cartItems as $item) {
        $subtotal += $item['price'] * $item['quantity'];
    }
    $discountAmount = $subtotal * ($discount / 100);
    $total = $subtotal - $discountAmount;

} catch (Exception $e) {
    die("Ошибка: " . $e->getMessage());
}

// Обработка удаления из корзины
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_item'])) {
    $cartId = (int)$_POST['cart_id'];
    
    try {
        $stmt = pdo()->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
        $stmt->execute([$cartId, $_SESSION['user_id']]);
        header('Location: cart.php');
        exit;
    } catch (PDOException $e) {
        die("Ошибка удаления из корзины: " . $e->getMessage());
    }
}

// Обработка оформления заказа
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {
    if (empty($cartItems)) {
        header('Location: cart.php');
        exit;
    }
    
    try {
        pdo()->beginTransaction();

        // Создаем заказ
        $stmt = pdo()->prepare("
            INSERT INTO orders (user_id, subtotal, discount, total, status) 
            VALUES (?, ?, ?, ?, 'pending')
        ");
        $stmt->execute([$_SESSION['user_id'], $subtotal, $discount, $total]);
        $orderId = pdo()->lastInsertId();

        // Добавляем элементы заказа
        $stmt = pdo()->prepare("
            INSERT INTO order_items 
            (order_id, product_id, tuning_service_id, quantity, price, item_type) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        foreach ($cartItems as $item) {
            $stmt->execute([
                $orderId,
                $item['item_type'] === 'product' ? $item['item_id'] : NULL,
                $item['item_type'] === 'tuning' ? $item['item_id'] : NULL,
                $item['quantity'],
                $item['price'],
                $item['item_type']
            ]);
        }

        // Обновляем сумму потраченных денег для скидки
        $stmt = pdo()->prepare("
            INSERT INTO user_discounts (user_id, total_spent) 
            VALUES (?, ?)
            ON DUPLICATE KEY UPDATE total_spent = total_spent + ?
        ");
        $stmt->execute([$_SESSION['user_id'], $total, $total]);

        // Очищаем корзину
        $stmt = pdo()->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);

        pdo()->commit();
        header('Location: orders.php?order_success=1');
        exit;
    } catch (PDOException $e) {
        pdo()->rollBack();
        die("Ошибка оформления заказа: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Корзина</title>
    <link rel="stylesheet" href="users.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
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
            overflow: hidden; /* Убираем внутреннюю прокрутку */
        }

        .sidebar {
            width: 250px;
            padding: 20px;
            overflow-y: auto; /* Прокрутка для сайдбара если нужно */

        }

        .content-area {
            flex: 1;
            padding: 20px;
            overflow-y: auto; /* Включаем прокрутку для основного контента */
        }

        .cart-item {
            display: flex;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #eee;
            position: relative;
        }
        .cart-item img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 4px;
            margin-right: 15px;
        }
        .item-info {
            flex-grow: 1;
        }
        .item-name {
            font-weight: 500;
            margin: 5px 0;
        }
        .item-price {
            font-weight: 700;
            color: #333;
        }
        .item-stage {
            font-size: 14px;
            color: #666;
            font-style: italic;
        }
        .item-quantity {
            font-size: 14px;
            color: #666;
        }
        .item-remove {
            position: absolute;
            top: 15px;
            right: 15px;
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: #999;
        }
        .item-remove:hover {
            color: #f00;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        .summary-row.discount {
            color: #e74c3c;
        }
        .summary-row.total {
            font-size: 18px;
            font-weight: 700;
            margin: 15px 0;
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }
        .btn-main {
            width: 100%;
            padding: 12px;
            background: #5C6EF2;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }
        .btn-main:hover {
            opacity: 0.9;
        }
        .empty-cart {
            text-align: center;
            padding: 40px;
            font-size: 18px;
            color: #666;
        }
        .discount-info {
            background: #5C6EF2;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
            text-align: center;
        }
        .discount-percent {
            font-weight: bold;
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
            </div>
        </header>

        <main class="main-content with-bg with-sidebar">
            <aside class="sidebar">
                <nav class="sidebar-nav">
                    <a href="cart.php" class="sidebar-btn active">Корзина</a>
                    <a href="my-cars.php" class="sidebar-btn">Мои авто</a>
                    <a href="orders.php" class="sidebar-btn">Заказы</a>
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
                <div class="cart-wrapper">
                    <div class="cart-items">
                        <?php if (empty($cartItems)): ?>
                            <p class="empty-cart">Ваша корзина пуста</p>
                        <?php else: ?>
                            <?php if ($discount > 0): ?>
                                <div class="discount-info">
                                    Ваша текущая скидка: <span class="discount-percent"><?= $discount ?>%</span>
                                </div>
                            <?php endif; ?>
                            
                            <?php foreach ($cartItems as $item): ?>
                            <div class="cart-item">
                                <img src="<?= htmlspecialchars($item['image_url']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                                <div class="item-info">
                                    <p class="item-price"><?= number_format($item['price'], 0, '', ' ') ?> ₽</p>
                                    <p class="item-name"><?= htmlspecialchars($item['name']) ?></p>
                                    <?php if ($item['is_tuning']): ?>
                                        <p class="item-stage"><?= htmlspecialchars($item['name']) ?></p>
                                    <?php endif; ?>
                                    <p class="item-quantity">Количество: <?= $item['cart_quantity'] ?></p>
                                </div>
                                <form method="post">
                                    <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
                                    <input type="hidden" name="is_tuning" value="<?= $item['is_tuning'] ?>">
                                    <button type="submit" name="remove_item" class="item-remove">&times;</button>
                                </form>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <?php if (!empty($cartItems)): ?>
                    <div class="cart-summary">
                        <div class="summary-row">
                            <span>Подытог:</span>
                            <span><?= number_format($subtotal, 0, '', ' ') ?> ₽</span>
                        </div>
                        <?php if ($discount > 0): ?>
                        <div class="summary-row discount">
                            <span>Скидка (<?= $discount ?>%):</span>
                            <span>-<?= number_format($discountAmount, 0, '', ' ') ?> ₽</span>
                        </div>
                        <?php endif; ?>
                        <div class="summary-row total">
                            <span>Итого к оплате:</span>
                            <span><?= number_format($total, 0, '', ' ') ?> ₽</span>
                        </div>
                        <form method="post">
                            <button type="submit" name="checkout" class="btn-main">Оформить заказ</button>
                        </form>
                    </div>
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