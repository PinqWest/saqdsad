<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Авторизация</title>
    <link rel="stylesheet" href="user.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            background-color: #000;
            color: #fff;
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
            text-align: center;
        }

        .fixed-footer {
            background-color: #1a1a1a;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto; /* Прижимаем футер к низу */
        }

        /* Стили формы */
        .form-container input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #444;
            border-radius: 5px;
            background-color: transparent;
            color: #fff;
        }

        .btn-main {
            background-color: #333;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            margin-bottom: 10px;
        }

        .form-actions {
            margin-bottom: 15px;
        }

        .link-secondary {
            color: #b0b0b0;
            text-decoration: none;
        }

        .form-footer {
            margin-top: 20px;
            color: #b0b0b0;
        }

        .form-footer a {
            color: #fff;
            text-decoration: none;
            margin-left: 5px;
        }

        /* Шапка */
        .fixed-header {
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #000;
        }

        .logo {
            font-size: 2rem;
            font-weight: bold;
            cursor: pointer;
        }

        .navigation a {
            color: #fff;
            text-decoration: none;
            margin: 0 15px;
        }

        .profile-icons {
            display: flex;
            gap: 15px;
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
                <h1>АВТОРИЗАЦИЯ</h1>
                <form method="post" action="do_login.php">
                    <input type="text" id="username" name="username" placeholder="Логин" required>
                    <input type="password" id="password" name="password" placeholder="Пароль" required>
                    <div class="form-actions">
                        <button type="submit" class="btn-main">Войти</button>
                        <a href="#" class="link-secondary">Забыли пароль?</a>
                    </div>
                </form>
                <div class="form-footer">
                    <span>Впервые у нас?</span>
                    <a href="index.php">Регистрация</a>
                </div>
            </div>
        </main>

        <!-- Подвал сайта -->
        <footer class="fixed-footer">
            <div class="logo"></div>
            <div class="phone-number">+7 800 000 11 22</div>
        </footer>
    </div>

</body>
</html>