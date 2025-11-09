<?php
session_start();
require_once 'boot.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Получаем данные пользователя
$user = [];
try {
    $stmt = pdo()->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Ошибка при загрузке данных пользователя: " . $e->getMessage());
}

// Получаем автомобили пользователя
$cars = [];
try {
    $stmt = pdo()->prepare("
        SELECT uc.*, b.name AS brand_name, m.name AS model_name, 
               y.year AS production_year, e.name AS engine_name
        FROM user_cars uc
        LEFT JOIN brands b ON uc.brand_id = b.id
        LEFT JOIN models m ON uc.model_id = m.id
        LEFT JOIN years y ON uc.year_id = y.id
        LEFT JOIN engines e ON uc.engine_id = e.id
        WHERE uc.user_id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $cars = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Ошибка при загрузке автомобилей: " . $e->getMessage());
}

// Получаем все марки для формы
$brands = [];
try {
    $brands = pdo()->query("SELECT * FROM brands ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Ошибка при загрузке марок: " . $e->getMessage());
}

// Обработка добавления авто
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_car'])) {
    try {
        $brandId = (int)$_POST['brand_id'];
        $modelId = (int)$_POST['model_id'];
        $yearId = (int)$_POST['year_id'];
        $engineId = (int)$_POST['engine_id'];
        $plate = trim($_POST['plate']);
        
        // Проверяем заполнение всех полей
        if (empty($brandId) || empty($modelId) || empty($yearId) || empty($engineId) || empty($plate)) {
            throw new Exception("Все поля обязательны для заполнения");
        }
        
        // Проверяем совместимость выбранных значений
        $stmt = pdo()->prepare("
            SELECT COUNT(*) 
            FROM engines e
            JOIN years y ON e.year_id = y.id
            JOIN models m ON y.model_id = m.id
            JOIN brands b ON m.brand_id = b.id
            WHERE e.id = ? 
            AND y.id = ? 
            AND m.id = ? 
            AND b.id = ?
        ");
        $stmt->execute([$engineId, $yearId, $modelId, $brandId]);
        
        if ($stmt->fetchColumn() == 0) {
            throw new Exception("Выбранная комбинация марки, модели, года и двигателя несовместима");
        }
        
        $stmt = pdo()->prepare("
            INSERT INTO user_cars (user_id, brand_id, model_id, year_id, engine_id, plate)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$_SESSION['user_id'], $brandId, $modelId, $yearId, $engineId, $plate]);
        
        header('Location: my-cars.php');
        exit;
    } catch (PDOException $e) {
        $error = "Ошибка при добавлении автомобиля: " . $e->getMessage();
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

// Обработка удаления авто
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_car'])) {
    try {
        $carId = (int)$_POST['car_id'];
        $stmt = pdo()->prepare("DELETE FROM user_cars WHERE id = ? AND user_id = ?");
        $stmt->execute([$carId, $_SESSION['user_id']]);
        
        header('Location: my-cars.php');
        exit;
    } catch (PDOException $e) {
        $error = "Ошибка при удалении автомобиля: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мои авто</title>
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
            overflow: hidden; 
        }

        .sidebar {
            width: 250px;
            padding: 20px;
            overflow-y: auto;
        }
        .form-select, .form-input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            font-size: 0.95rem;
            background-color: #fff;
            transition: all 0.2s ease;
            box-sizing: border-box;
        }
        
        .form-select {
            appearance: none;
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 16px;
        }
        
        .form-select:focus, .form-input:focus {
            outline: none;
            border-color: #555;
            box-shadow: 0 0 0 2px rgba(0, 0, 0, 0.05);
        }
        
        /* Обновленные стили для кнопок */
        .btn {
            padding: 10px 18px;
            border-radius: 6px;
            font-size: 0.95rem;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 40px;
            box-sizing: border-box;
        }
        
        .btn-primary {
            background-color: #333;
            color: white;
            font-weight: 500;
        }
        
        .btn-primary:hover {
            background-color: #555;
            transform: translateY(-1px);
        }
        
        .btn-danger {
            background-color: transparent;
            color: #d32f2f;
            border: 1px solid #d32f2f;
            font-weight: 500;
        }
        
        .btn-danger:hover {
            background-color: #ffebee;
            transform: translateY(-1px);
        }
        
        /* Отступы между кнопками */
        .car-actions {
            margin-top: 20px;
            display: flex;
            gap: 12px; /* Добавляем отступ между кнопками */
        }
        
        /* Кнопка отправки формы */
        .submit-btn {
            background-color: #333;
            color: white;
            padding: 12px 24px;
            border-radius: 6px;
            font-size: 0.95rem;
            font-weight: 500;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            width: 100%;
            margin-top: 10px;
        }
        
        .submit-btn:hover {
            background-color: #555;
            transform: translateY(-1px);
        }
        
        /* Анимация при наведении на кнопки */
        .btn:hover, .submit-btn:hover {
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        /* Фокус для кнопок */
        .btn:focus, .submit-btn:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.1);
        }
        .car-card {
            background: #282828;
            border: 1px solid #e0e0e0;
            border-radius: 4px;
            padding: 20px;
            margin-bottom: 20px;
            max-width: 600px;
        }
        
        .car-title {
            font-size: 1.2rem;
            font-weight: 500;
            margin: 0 0 10px 0;
            color: white;
        }
        
        .car-detail {
            font-size: 0.9rem;
            color: white;
            margin: 5px 0;
            display: flex;
        }
        
        .car-detail-label {
            font-weight: 500;
            width: 120px;
            color: #444;
        }
        
        .car-actions {
            margin-top: 15px;
            display: flex;
            gap: 10px;
        }
        
        .btn {
            padding: 8px 16px;
            border-radius: 4px;
            font-size: 0.9rem;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 10px;
        }
        
        .btn-primary {
            background-color: #333;
            color: white;
        }
        
        .btn-danger {
            background-color: transparent;
            color: #d32f2f;
            border: 1px solid #d32f2f;
        }
        
        /* Минималистичная форма добавления авто */
        .add-car-form {
            background: #282828;
            border: 1px solid #e0e0e0;
            border-radius: 4px;
            padding: 20px;
            margin-top: 30px;
            max-width: 600px;
        }
        
        .form-title {
            font-size: 1.2rem;
            font-weight: 500;
            margin: 0 0 20px 0;
            color: #333;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-label {
            display: block;
            font-size: 0.9rem;
            margin-bottom: 5px;
            color: #666;
        }
        
        .form-select, .form-input {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #e0e0e0;
            border-radius: 4px;
            font-size: 0.9rem;
            background-color: #fff;
        }
        
        .form-select:focus, .form-input:focus {
            outline: none;
            border-color: #333;
        }
        
        .submit-btn {
            background-color: #333;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            font-size: 0.9rem;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .submit-btn:hover {
            background-color: #555;
        }
        
        .error {
            color: #d32f2f;
            font-size: 0.9rem;
            margin: 15px 0;
            padding: 10px;
            background: #ffebee;
            border-radius: 4px;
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

    <main class="main-content with-bg with-sidebar">
        <aside class="sidebar">
            <nav class="sidebar-nav">
                <a href="cart.php" class="sidebar-btn">Корзина</a>
                <a href="my-cars.php" class="sidebar-btn active">Мои авто</a>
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
            <h1>Мои автомобили</h1>
            
            <?php if (isset($error)): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <?php if (empty($cars)): ?>
                <p>У вас пока нет добавленных автомобилей</p>
            <?php else: ?>
                <?php foreach ($cars as $car): ?>
                <div class="car-card">
                    <?php if (!empty($car['image_url'])): ?>
                        <img src="<?= htmlspecialchars($car['image_url']) ?>" 
                             class="car-image"
                             alt="<?= htmlspecialchars($car['brand_name'] . ' ' . $car['model_name']) ?>">
                    <?php endif; ?>
                    
                    <h3 class="car-title"><?= htmlspecialchars($car['brand_name'] ?? 'Неизвестная марка') ?> <?= htmlspecialchars($car['model_name'] ?? 'Неизвестная модель') ?></h3>
                    <p class="car-detail">Год выпуска: <?= htmlspecialchars($car['production_year'] ?? 'не указан') ?></p>
                    <p class="car-detail">Двигатель: <?= htmlspecialchars($car['engine_name'] ?? 'не указан') ?></p>
                    <p class="car-detail">Гос. номер: <?= htmlspecialchars($car['plate'] ?? 'не указан') ?></p>
                    
                    <div class="actions">
                        <a href="katalog.php?engine_id=<?= $car['engine_id'] ?>" class="btn btn-primary">
                            Запчасти для этого авто
                        </a>
                        <form method="post" style="display:inline;">
                            <input type="hidden" name="car_id" value="<?= $car['id'] ?>">
                            <button type="submit" name="delete_car" class="btn btn-danger">
                                Удалить
                            </button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
            
            <div class="add-car-form">
                <h2>Добавить автомобиль</h2>
                <form method="post" id="addCarForm">
                    <div class="form-group">
                        <label for="brand_id">Марка:</label>
                        <select name="brand_id" id="brand_id" class="form-select" required>
                            <option value="">Выберите марку</option>
                            <?php foreach ($brands as $brand): ?>
                                <option value="<?= $brand['id'] ?>"><?= htmlspecialchars($brand['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="model_id">Модель:</label>
                        <select name="model_id" id="model_id" class="form-select" required disabled>
                            <option value="">Сначала выберите марку</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="year_id">Год выпуска:</label>
                        <select name="year_id" id="year_id" class="form-select" required disabled>
                            <option value="">Сначала выберите модель</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="engine_id">Двигатель:</label>
                        <select name="engine_id" id="engine_id" class="form-select" required disabled>
                            <option value="">Сначала выберите год</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="plate">Гос. номер:</label>
                        <input type="text" name="plate" id="plate" class="form-input" required>
                    </div>
                    
                    <button type="submit" name="add_car" class="btn btn-primary">Добавить автомобиль</button>
                </form>
            </div>
        </div>
    </main>

    <footer class="footer fixed-footer">
        <div class="logo"></div>
        <div class="phone-number">+7 800 000 11 22</div>
    </footer>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const brandSelect = document.getElementById('brand_id');
    const modelSelect = document.getElementById('model_id');
    const yearSelect = document.getElementById('year_id');
    const engineSelect = document.getElementById('engine_id');

    // Загружаем модели при изменении марки
    brandSelect.addEventListener('change', function() {
        const brandId = this.value;
        modelSelect.innerHTML = '<option value="">Загрузка моделей...</option>';
        modelSelect.disabled = true;
        yearSelect.innerHTML = '<option value="">Сначала выберите модель</option>';
        yearSelect.disabled = true;
        engineSelect.innerHTML = '<option value="">Сначала выберите год</option>';
        engineSelect.disabled = true;
        
        if (!brandId) {
            modelSelect.innerHTML = '<option value="">Сначала выберите марку</option>';
            return;
        }
        
        fetch(`get_models.php?brand_id=${brandId}`)
            .then(response => response.json())
            .then(models => {
                modelSelect.innerHTML = '<option value="">Выберите модель</option>';
                models.forEach(model => {
                    const option = document.createElement('option');
                    option.value = model.id;
                    option.textContent = model.name;
                    modelSelect.appendChild(option);
                });
                modelSelect.disabled = false;
            })
            .catch(error => {
                modelSelect.innerHTML = '<option value="">Ошибка загрузки</option>';
                console.error('Ошибка загрузки моделей:', error);
            });
    });

    // Загружаем годы при изменении модели
    modelSelect.addEventListener('change', function() {
        const modelId = this.value;
        yearSelect.innerHTML = '<option value="">Загрузка годов...</option>';
        yearSelect.disabled = true;
        engineSelect.innerHTML = '<option value="">Сначала выберите год</option>';
        engineSelect.disabled = true;
        
        if (!modelId) {
            yearSelect.innerHTML = '<option value="">Сначала выберите модель</option>';
            return;
        }
        
        fetch(`get_years.php?model_id=${modelId}`)
            .then(response => response.json())
            .then(years => {
                yearSelect.innerHTML = '<option value="">Выберите год</option>';
                years.forEach(year => {
                    const option = document.createElement('option');
                    option.value = year.id;
                    option.textContent = year.year;
                    yearSelect.appendChild(option);
                });
                yearSelect.disabled = false;
            })
            .catch(error => {
                yearSelect.innerHTML = '<option value="">Ошибка загрузки</option>';
                console.error('Ошибка загрузки годов:', error);
            });
    });

    // Загружаем двигатели при изменении года
    yearSelect.addEventListener('change', function() {
        const yearId = this.value;
        engineSelect.innerHTML = '<option value="">Загрузка двигателей...</option>';
        engineSelect.disabled = true;
        
        if (!yearId) {
            engineSelect.innerHTML = '<option value="">Сначала выберите год</option>';
            return;
        }
        
        fetch(`get_engines.php?year_id=${yearId}`)
            .then(response => response.json())
            .then(engines => {
                engineSelect.innerHTML = '<option value="">Выберите двигатель</option>';
                engines.forEach(engine => {
                    const option = document.createElement('option');
                    option.value = engine.id;
                    option.textContent = engine.name;
                    engineSelect.appendChild(option);
                });
                engineSelect.disabled = false;
            })
            .catch(error => {
                engineSelect.innerHTML = '<option value="">Ошибка загрузки</option>';
                console.error('Ошибка загрузки двигателей:', error);
            });
    });
});
</script>

</body>
</html>