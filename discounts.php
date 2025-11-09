<?php
session_start();
require_once 'boot.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Получаем данные пользователя
try {
    $stmt = pdo()->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        throw new Exception("Пользователь не найден");
    }
} catch (Exception $e) {
    die("Ошибка загрузки данных: " . $e->getMessage());
}

// Получаем информацию о скидках пользователя
try {
    // Проверяем, есть ли запись о скидках для пользователя
    $stmt = pdo()->prepare("SELECT * FROM user_discounts WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $discountInfo = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Если записи нет - создаем
    if (!$discountInfo) {
        $stmt = pdo()->prepare("INSERT INTO user_discounts (user_id, total_spent, current_discount, next_threshold) VALUES (?, 0, 0, 150000)");
        $stmt->execute([$_SESSION['user_id']]);
        $discountInfo = [
            'total_spent' => 0,
            'current_discount' => 0,
            'next_threshold' => 150000
        ];
    }
    
    // Получаем общую сумму всех заказов пользователя
$stmt = pdo()->prepare("SELECT COALESCE(SUM(total), 0) as total FROM orders WHERE user_id = ? AND status = 'completed'");
    $stmt->execute([$_SESSION['user_id']]);
    $totalSpent = $stmt->fetchColumn();
    
    // Определяем текущий уровень скидки
    $discountLevels = [
        150000 => 15,
        450000 => 20,
        750000 => 25,
        1500000 => 30,
        5000000 => 50
    ];
    
    $currentDiscount = 0;
    $nextThreshold = 150000;
    foreach ($discountLevels as $threshold => $discount) {
        if ($totalSpent >= $threshold) {
            $currentDiscount = $discount;
            $nextThreshold = $threshold * 2; // Просто пример, можно настроить свою логику
        } else {
            $nextThreshold = $threshold;
            break;
        }
    }
    
    // Обновляем информацию о скидке, если изменилась
    if ($currentDiscount != $discountInfo['current_discount'] || $totalSpent != $discountInfo['total_spent']) {
        $stmt = pdo()->prepare("UPDATE user_discounts SET total_spent = ?, current_discount = ?, next_threshold = ? WHERE user_id = ?");
        $stmt->execute([$totalSpent, $currentDiscount, $nextThreshold, $_SESSION['user_id']]);
        $discountInfo['current_discount'] = $currentDiscount;
        $discountInfo['total_spent'] = $totalSpent;
        $discountInfo['next_threshold'] = $nextThreshold;
    }
    
    // Рассчитываем прогресс до следующего уровня
    $progress = 0;
    $remaining = 0;
    if ($nextThreshold > $totalSpent) {
        $progress = ($totalSpent / $nextThreshold) * 100;
        $remaining = $nextThreshold - $totalSpent;
    } else {
        $progress = 100;
    }
    
} catch (PDOException $e) {
    die("Ошибка загрузки скидок: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Скидки - VR</title>
    <link rel="stylesheet" href="users.css">
    <style>
        /* Основные стили для корректного отображения прокрутки */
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

        .discounts-page {
            padding: 2rem;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .discount-card {
            background: linear-gradient(135deg, #6e8efb, #a777e3);
            color: white;
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .discount-percent {
            font-size: 4rem;
            font-weight: 700;
            margin: 0;
            line-height: 1;
        }
        
        .discount-label {
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }
        
        .progress-section {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        
        .progress-bar {
            height: 20px;
            background: #f0f0f0;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 1rem;
            padding-bottom: 20px;
        }
        
        .progress-fill {
            height: 100%;
            border-radius: 10px;
            transition: width 0.5s ease;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding-right: 10px;
            color: white;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .progress-text {
            text-align: center;
            color: #666;
            margin: 0;
        }
        
        .discount-levels {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .discount-level {
            display: flex;
            justify-content: space-between;
            padding: 1rem;
            border-bottom: 1px solid #eee;
            transition: all 0.3s;
            border-radius: 10px;
        }
        
        .discount-level:hover {
            background: #f9f9f9;
        }
        
        .level-active {
            background: #f0f8ff;
            font-weight: 600;
        }
        
        .level-amount {
            font-weight: 600;
            color: #3498db;
        }
        
        .level-discount {
            font-weight: 600;
            color: #2ecc71;
        }
        
        .total-spent {
            text-align: center;
            font-size: 1.2rem;
            margin-top: 2rem;
            color: #555;
        }
        
        .total-amount {
            font-weight: 700;
            color: #e74c3c;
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
                    <a href="orders.php" class="sidebar-btn">Заказы</a>
                    <a href="discounts.php" class="sidebar-btn active">Скидки</a>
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

            <section class="content-area discounts-page">
                <div class="discount-card">
                    <h2 class="discount-label">Ваша текущая скидка</h2>
                    <p class="discount-percent"><?= $discountInfo['current_discount'] ?>%</p>
                    <p>Спасибо, что вы с нами!</p>
                </div>
                
                <div class="progress-section">
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: <?= $progress ?>%;">
                            <?= round($progress) ?>%
                        </div>
                    </div>
                    <p class="progress-text">
                        <?php if ($progress < 100): ?>
                            До следующего уровня осталось: <?= number_format($remaining, 0, '', ' ') ?> ₽
                        <?php else: ?>
                            Вы достигли максимального уровня скидки!
                        <?php endif; ?>
                    </p>
                </div>
                
                <div class="total-spent">
                    Общая сумма ваших заказов: <span class="total-amount"><?= number_format($totalSpent, 0, '', ' ') ?> ₽</span>
                </div>
                
                <h3>Уровни скидок</h3>
                <ul class="discount-levels">
                    <?php
                    $levels = [
                        150000 => 15,
                        450000 => 20,
                        750000 => 25,
                        1500000 => 30,
                        5000000 => 50
                    ];
                    
                    foreach ($levels as $amount => $percent): 
                        $isActive = $totalSpent >= $amount;
                    ?>
                        <li class="discount-level <?= $isActive ? 'level-active' : '' ?>">
                            <span class="level-amount"><?= number_format($amount, 0, '', ' ') ?> ₽</span>
                            <span class="level-discount"><?= $percent ?>% скидка</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>
        </main>

        <footer class="fixed-footer">
            <div class="logo"></div>
            <div class="phone-number">+7 800 000 11 22</div>
        </footer>
    </div>

</body>
</html>