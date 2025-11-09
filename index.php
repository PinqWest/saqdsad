<!DOCTYPE html>
<html lang="ru">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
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

        .main-content {
            flex: 1; /* Занимает все доступное пространство */
            display: flex;
            justify-content: flex-start;
            align-items: center;
            padding: 20px;
        }

        .form-container {
            width: 100%;
            max-width: 400px;
            padding: 30px;
            background-color: rgba(0, 0, 0, 0.8);
            border-radius: 10px;
        }

        .fixed-footer {
            background-color: #1a1a1a;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto; /* Прижимаем футер к низу */
        }

        /* Остальные стили */
        .log-holder, .pas-holder, .name-holder, .club-holder {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #444;
            border-radius: 5px;
            background-color: transparent;
            color: white;
        }

        .btn-main {
            background-color: #333;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }

        .form-footer {
            margin-top: 20px;
            text-align: center;
            color: #b0b0b0;
        }

        .form-footer a {
            color: white;
            text-decoration: none;
        }

        .error-message {
            color: #ff3333;
            text-align: center;
            padding: 10px;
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
        <main class="main-content">
            <div class="form-container">
                <h1>Зарегистрироваться</h1>
                <form method="post" action="do_register.php">
                    <input class="log-holder" type="text" placeholder="Логин" id="username" name="username" required>
                    <input class="pas-holder" type="password" placeholder="Пароль" id="password" name="password" required>
                    <input class="name-holder" type="text" placeholder="Имя" id="name" name="name" required>
                    <input class="club-holder" type="text" placeholder="Клуб" id="club" name="club">
                    <div class="form-actions">
                        <button type="submit" class="btn-main">Зарегистрироваться</button>
                    </div>
                </form>
                <div class="form-footer">
                    <span>Уже были у нас?</span>
                    <a href="login.php">Войти</a>
                </div>
            </div>
        </main>

        <!-- Подвал сайта -->
        <footer class="fixed-footer">
            <div class="logo"></div>
            <div class="phone-number">+7 800 000 11 22</div>
        </footer>
    </div>

    <?php if (!empty($error)): ?>
        <div class="error-message"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

</body>
</html>