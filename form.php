<?php
// Подключаем boot.php для инициализации сессии и PDO
require_once 'boot.php';

// Обработка отправки формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $name = $_POST['name'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $car = $_POST['car'] ?? '';
        $work_type = $_POST['work_type'] ?? '';
        $created_at = date('Y-m-d H:i:s');

        // Валидация данных
        $errors = [];
        if (empty($name)) $errors[] = 'Укажите имя';
        if (empty($phone)) $errors[] = 'Укажите телефон';
        if (empty($car)) $errors[] = 'Укажите автомобиль';
        if (empty($work_type)) $errors[] = 'Укажите вид работ';

        if (empty($errors)) {
            // Используем функцию pdo() из boot.php
            $pdo = pdo();
            
            $stmt = $pdo->prepare("INSERT INTO feedback_requests 
                                  (name, phone, car, work_type, created_at) 
                                  VALUES (:name, :phone, :car, :work_type, :created_at)");
            
            $stmt->execute([
                ':name' => $name,
                ':phone' => $phone,
                ':car' => $car,
                ':work_type' => $work_type,
                ':created_at' => $created_at
            ]);

            // Перенаправление после успешной отправки
            header('Location: form.php?success=1');
            exit;
        }
    } catch (PDOException $e) {
        error_log('Database error: ' . $e->getMessage());
        $errors[] = 'Произошла ошибка при сохранении заявки';
    } catch (RuntimeException $e) {
        error_log('Config error: ' . $e->getMessage());
        $errors[] = 'Ошибка конфигурации системы';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VAGAUS - Форма обратной связи</title>
    <link rel="stylesheet" href="form.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            background-image: url('images/photo_2025-06-24_10-22-00.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: 'Roboto', sans-serif;
        }

        .page-container {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .main-content {
            flex: 1;
            padding: 20px;
            display: flex;
            justify-content: flex-start;
        }

        .form-container {
            max-width: 400px;
            width: 100%;
            margin: 50px; 
            padding: 20px;
            border-radius: 10px;
            background-color: rgba(0, 0, 0, 0.5);
            height: 300px;
        }
        
        .form-container input {
            width: 95%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 25px;
            font-size: 16px;
            border-color: #5C6EF2;
            background-color: transparent;
            color: white;
        }
        
        .form-container .btn {
            background: #333;
            color: white;
            border: none;
            padding: 12px 20px;
            width: 100%;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s;
        }
        
        .form-container .btn:hover {
            background: #555;
        }
        
        .error-message {
            color: red;
            margin-bottom: 15px;
        }
        
        .success-message {
            color: green;
            margin-bottom: 15px;
            text-align: center;
            font-weight: bold;
        }

        .fixed-footer {
            background-color: #333;
            color: white;
            padding: 20px;
            text-align: center;
            margin-top: auto;
        }

        .fixed-footer .logo {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .fixed-footer .phone-number {
            margin: 0;
            font-size: 18px;
        }

        /* Адаптация для мобильных устройств */
        @media (max-width: 768px) {
            .main-content {
                justify-content: center; /* На мобильных центрируем форму */
                padding: 20px 15px;
            }
            
            .form-container {
                margin: 20px 0;
            }
        }
    </style>
</head>
<body>
    <div class="page-container">
        <header class="site-header">
            <div class="logo" onclick="document.location='/form/home.php'">V<span class="logo-alt">R</span></div>
            <nav class="navigation">
                <a href="/form/tuning.php">Тюнинг</a>
                <a href="/form/katalog.php">Магазин</a>
                <a href="/form/deteling.php">Детейлинг</a>
                <a href="/form/partners.php">Партнеры</a>
                <a href="/form/about.php">О нас</a>
            </nav>
            <div class="profile-icons">
                <div class="icon-profile" onclick="document.location='/form/login.php'"></div>
                <div class="icon-telegram" onclick="document.location='/form/form.php'"></div>
            </div>
        </header>

        <main class="main-content with-bg">
            <div class="form-container">
                <?php if (!empty($errors)): ?>
                    <div class="error-message">
                        <?php foreach ($errors as $error): ?>
                            <p><?= htmlspecialchars($error) ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_GET['success'])): ?>
                    <div class="success-message">
                        Спасибо! Ваша заявка принята. Мы свяжемся с вами в ближайшее время.
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="/form/form.php">
                    <input type="text" name="name" placeholder="Имя" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                    <input type="tel" name="phone" placeholder="Телефон" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                    <input type="text" name="car" placeholder="Автомобиль" value="<?= htmlspecialchars($_POST['car'] ?? '') ?>">
                    <input type="text" name="work_type" placeholder="Вид работ" value="<?= htmlspecialchars($_POST['work_type'] ?? '') ?>">
                    <button type="submit" class="btn">Связаться</button>
                </form>
            </div>
            
        </main>

        <footer class="fixed-footer">
            <div class="logo">VR</div>
            <p class="phone-number">+7 800 000 11 22</p>
        </footer>
    </div>
</body>
</html>