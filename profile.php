<?php
session_start();
require_once 'boot.php';

// Проверяем авторизацию пользователя
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Получаем данные пользователя из БД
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
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет</title>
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
    </style>
</head>
<body>

    <div class="page-container">
        <!-- Шапка сайта -->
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

        <!-- Основное содержимое -->
        <main class="main-content with-bg with-sidebar">
            <aside class="sidebar">
                <nav class="sidebar-nav">
                    <a href="cart.php" class="sidebar-btn">Корзина</a>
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
                <!-- Дополнительная информация о пользователе может быть добавлена здесь -->
                <?php if (!empty($user['car_model'])): ?>
                    <div class="car-info">
                        <h3>Информация об авто:</h3>
                        <p>Модель: <?= htmlspecialchars($user['car_model']) ?></p>
                        <?php if (!empty($user['car_year'])): ?>
                            <p>Год выпуска: <?= htmlspecialchars($user['car_year']) ?></p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </main>

        <!-- Подвал сайта -->
        <footer class="footer fixed-footer">
            <div class="logo"></div>
            <div class="phone-number">+7 800 000 11 22</div>
        </footer>
    </div>

</body>
</html>