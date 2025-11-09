<?php
session_start();
require_once 'boot.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$pdo = pdo();

// Получение данных из базы
$brands = [];
$models = [];
$years = [];
$engines = [];
$tuningData = null;
$stages = [1, 2, 3]; // Доступные стадии тюнинга

try {
    // Получаем список марок
    $stmt = $pdo->query("SELECT * FROM brands ORDER BY name");
    $brands = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Если выбрана марка, получаем модели
    if (isset($_GET['brand_id'])) {
        $stmt = $pdo->prepare("SELECT * FROM models WHERE brand_id = ? ORDER BY name");
        $stmt->execute([$_GET['brand_id']]);
        $models = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Если выбрана модель, получаем годы
    if (isset($_GET['model_id'])) {
        $stmt = $pdo->prepare("SELECT * FROM years WHERE model_id = ? ORDER BY year DESC");
        $stmt->execute([$_GET['model_id']]);
        $years = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Если выбран год, получаем двигатели
    if (isset($_GET['year_id'])) {
        $stmt = $pdo->prepare("SELECT * FROM engines WHERE year_id = ? ORDER BY name");
        $stmt->execute([$_GET['year_id']]);
        $engines = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Если выбран двигатель, получаем данные тюнинга из tuning_services
    if (isset($_GET['engine_id'])) {
        $activeStage = isset($_GET['stage']) ? (int)$_GET['stage'] : 2;
        
        // Получаем данные для выбранного stage из tuning_services
        $stmt = $pdo->prepare("
            SELECT ts.*, e.name as engine_name 
            FROM tuning_services ts
            JOIN engines e ON ts.engine_id = e.id
            WHERE ts.engine_id = ? AND ts.stage = ?
        ");
        $stmt->execute([$_GET['engine_id'], $activeStage]);
        $tuningData = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Обработка добавления в корзину
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
        $engineId = (int)$_POST['engine_id'];
        $stage = (int)$_POST['stage'];
        
        // Проверяем, есть ли уже такой тюнинг в корзине
        $stmt = $pdo->prepare("
            SELECT * FROM cart 
            WHERE user_id = ? 
            AND tuning_engine_id = ? 
            AND tuning_stage = ?
        ");
        $stmt->execute([$_SESSION['user_id'], $engineId, $stage]);
        
        if ($stmt->rowCount() > 0) {
            // Уже есть в корзине - обновляем количество
            $stmt = $pdo->prepare("
                UPDATE cart 
                SET quantity = quantity + 1 
                WHERE user_id = ? 
                AND tuning_engine_id = ? 
                AND tuning_stage = ?
            ");
        } else {
            // Добавляем новый товар
            $stmt = $pdo->prepare("
                INSERT INTO cart 
                (user_id, tuning_engine_id, tuning_stage, quantity) 
                VALUES (?, ?, ?, 1)
            ");
        }
        
        $stmt->execute([$_SESSION['user_id'], $engineId, $stage]);
        
        header('Location: cart.php');
        exit;
    }

} catch (PDOException $e) {
    die("Ошибка базы данных: " . $e->getMessage());
}

// Определяем активный stage
$activeStage = isset($_GET['stage']) ? (int)$_GET['stage'] : 2;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Чип тюнинг</title>
    <link rel="stylesheet" href="tuning.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Roboto', sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background-color: #f5f5f5;
        }
        
        .container {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            width: 100%;
        }
        
        /* Фиксированный хедер */
        .site-header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background-color: rgba(0, 0, 0, 0.9);
            z-index: 1000;
            padding: 15px 50px;
            box-sizing: border-box;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        /* Основной контент с отступом под хедер */
        .main-content {
            flex: 1;
            margin-top: 80px; /* Высота хедера */
            padding-bottom: 60px; /* Место для футера */
        }
        
        /* Секция с фоновым изображением */
        .hero {
            width: 100%;
            background-image: url('images/audi_2.png');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            padding: 100px 20px;
            box-sizing: border-box;
            position: relative;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }
        
        .hero-content {
            position: relative;
            z-index: 1;
            color: white;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        /* Стили для фильтров и кнопок */
        .filters {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 20px;
        }
        
        select {
            padding: 12px 15px;
            border-radius: 4px;
            border: none;
            background-color: rgba(255, 255, 255, 0.9);
            font-size: 16px;
            min-width: 200px;
        }
        
        /* Стили для таблицы результатов */
        .results-section {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
        }
        
        .tab-btn {
            padding: 10px 20px;
            background-color: #9624FA;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        
        .tab-btn.active {
            background-color: #A14BED;
            color: white;
        }
        
        /* Стили для футера */
        .footer {
            background-color: #1a1a1a;
            color: white;
            padding: 20px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto; /* Прижимаем футер к низу */
        }

        /* Стили для таблицы с результатами */
        .results-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        
        .results-table th, .results-table td {
            padding: 12px 15px;
            text-align: left;
        }
        
        .highlighted-row {
            background-color: black;
            color: white;
        }

        .highlighted-row {
    background-color: black;
}
        
        /* Кнопки действий */
        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        
        .action-btn {
            padding: 12px 25px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .action-btn.primary {
            background-color: #4CAF50;
            color: white;
        }
        
        .action-btn.secondary {
            background-color: #f0f0f0;
            color: #333;
        }
        
        .action-btn:hover {
            opacity: 0.9;
        }
        
        /* График */
        .graph-container {
            margin: 30px 0;
            padding: 20px;
            background-color: #9624FB;
            border-radius: 4px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .graph-container h2 {
            margin-top: 0;
            color: white;
        }
        
        .graph-image {
            max-width: 100%;
            height: auto;
            display: block;
            margin: 0 auto;
        }
    </style>
</head>
<body>

    <div class="container">
        <!-- Шапка сайта -->
        <header class="site-header">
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
        <main class="main-content">

            <!-- Секция с изображением и фильтрами -->
            <section class="hero">
                <div class="hero-content">
                    <h1>Чип тюнинг</h1>
                    <div class="filters">
                        <form method="get" action="tuning.php">
                            <!-- Выбор марки -->
                            <select name="brand_id" onchange="this.form.submit()">
                                <option value="">Выберите марку</option>
                                <?php foreach ($brands as $brand): ?>
                                    <option value="<?= htmlspecialchars($brand['id']) ?>" <?= (isset($_GET['brand_id']) && $_GET['brand_id'] == $brand['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($brand['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <!-- Выбор модели -->
                            <?php if (!empty($models)): ?>
                            <select name="model_id" onchange="this.form.submit()">
                                <option value="">Выберите модель</option>
                                <?php foreach ($models as $model): ?>
                                    <option value="<?= htmlspecialchars($model['id']) ?>" <?= (isset($_GET['model_id']) && $_GET['model_id'] == $model['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($model['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php endif; ?>

                            <!-- Выбор года -->
                            <?php if (!empty($years)): ?>
                            <select name="year_id" onchange="this.form.submit()">
                                <option value="">Выберите год</option>
                                <?php foreach ($years as $year): ?>
                                    <option value="<?= htmlspecialchars($year['id']) ?>" <?= (isset($_GET['year_id']) && $_GET['year_id'] == $year['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($year['year']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php endif; ?>

                            <!-- Выбор двигателя -->
                            <?php if (!empty($engines)): ?>
                            <select name="engine_id" onchange="this.form.submit()">
                                <option value="">Выберите двигатель</option>
                                <?php foreach ($engines as $engine): ?>
                                    <option value="<?= htmlspecialchars($engine['id']) ?>" <?= (isset($_GET['engine_id']) && $_GET['engine_id'] == $engine['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($engine['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </section>

            <?php if (isset($_GET['engine_id'])): ?>
            <!-- Секция с таблицей результатов -->
            <section class="results-section">
                <div class="tabs">
                    <form method="get" action="tuning.php">
                        <!-- Сохраняем предыдущие параметры в скрытых полях -->
                        <input type="hidden" name="brand_id" value="<?= htmlspecialchars($_GET['brand_id'] ?? '') ?>">
                        <input type="hidden" name="model_id" value="<?= htmlspecialchars($_GET['model_id'] ?? '') ?>">
                        <input type="hidden" name="year_id" value="<?= htmlspecialchars($_GET['year_id'] ?? '') ?>">
                        <input type="hidden" name="engine_id" value="<?= htmlspecialchars($_GET['engine_id'] ?? '') ?>">
                        
                        <?php foreach ($stages as $stage): ?>
                            <button type="submit" name="stage" value="<?= $stage ?>" class="tab-btn <?= $activeStage == $stage ? 'active' : '' ?>">
                                Stage <?= $stage ?>
                            </button>
                        <?php endforeach; ?>
                    </form>
                </div>
                
                <?php if ($tuningData): ?>
                <!-- Секция с описанием услуги -->
                <div class="service-description">
                    <h2><?= htmlspecialchars($tuningData['name']) ?></h2>
                    <?php if (!empty($tuningData['description'])): ?>
                        <p><?= htmlspecialchars($tuningData['description']) ?></p>
                    <?php endif; ?>
                </div>

                <!-- Секция с графиком -->
                <div class="graph-container">
                    <h2>График мощности и крутящего момента</h2>
                    <?php if (!empty($tuningData['graph_image'])): ?>
                        <?php 
                        // Формируем полный путь к изображению
                        $graphPath = 'images/graphs/' . htmlspecialchars($tuningData['graph_image']);
                        ?>
                        <img src="<?= $graphPath ?>" 
                             alt="График Stage <?= $activeStage ?> для двигателя <?= htmlspecialchars($tuningData['engine_name'] ?? '') ?>" 
                             class="graph-image">
                    <?php else: ?>
                        <p>График недоступен</p>
                    <?php endif; ?>
                </div>

                <table class="results-table">
                    <thead>
                        <tr>
                            <th></th>
                            <th>ДО</th>
                            <th>ПОСЛЕ</th>
                            <th>РЕЗУЛЬТАТ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="highlighted-row">
                            <td>Мощность (л. с.) с колес</td>
                            <td><?= htmlspecialchars($tuningData['power_before']) ?></td>
                            <td><?= htmlspecialchars($tuningData['power_after']) ?></td>
                            <td>+<?= htmlspecialchars($tuningData['power_after'] - $tuningData['power_before']) ?></td>
                        </tr>
                        <tr>
                            <td>Крутящий момент (Нм)</td>
                            <td><?= htmlspecialchars($tuningData['torque_before']) ?></td>
                            <td><?= htmlspecialchars($tuningData['torque_after']) ?></td>
                            <td>+<?= htmlspecialchars($tuningData['torque_after'] - $tuningData['torque_before']) ?></td>
                        </tr>
                        <tr class="highlighted-row">
                            <td>Стоимость услуги</td>
                            <td colspan="3"><?= number_format($tuningData['price'], 0, '', ' ') ?> ₽</td>
                        </tr>
                    </tbody>
                </table>
                
                <!-- Кнопки действий -->
                <div class="action-buttons">
                    <form method="post">
                        <input type="hidden" name="engine_id" value="<?= htmlspecialchars($_GET['engine_id']) ?>">
                        <input type="hidden" name="stage" value="<?= $activeStage ?>">
                        <button type="submit" name="add_to_cart" class="action-btn primary">В корзину</button>
                    </form>
                    <button class="action-btn secondary" onclick="document.location='form.php'">Связаться</button>
                </div>
                <?php else: ?>
                <p>Данные для Stage <?= $activeStage ?> не найдены.</p>
                <?php endif; ?>
            </section>
            <?php endif; ?>

        </main>

        <!-- Подвал сайта -->
        <footer class="footer">
            <div class="logo"></div>
            <div class="phone-number">+7 800 000 11 22</div>
        </footer>
    </div>

</body>
</html>