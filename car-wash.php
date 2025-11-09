<!DOCTYPE html>
<html lang="ru">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мойка автомобиля</title>
    <link rel="stylesheet" href="car-washs.css">
</head>
<body>

    <div class="page-wrapper">

        <!-- Шапка сайта (фиксированная) -->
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

        <!-- Контейнер для скролл-секций -->
        <div class="scroll-container">

            <!-- Секция 1: Верхний блок -->
            <section id="top-block" class="scroll-section">
                <div class="content-wrapper">
                    <div class="text-content">
                        <h1>МОЙКА АВТОМОБИЛЯ</h1>
                        <p>
                            Грязный автомобиль — не просто эстетически неприятное зрелище. Грязь представляет собой мелкий абразив, который с течением времени царапает поверхность кузова, что приводит к порче лакокрасочного покрытия, также в отложениях могут содержаться компоненты с коррозийным и разрушающим действием. Мы используем безопасные технологии очищения автотранспорта без повреждения лакокрасочного покрытия.
                        </p>
                        <a href="#prices-block" class="action-btn secondary">Цены</a>
                    </div>
                </div>
            </section>

            <!-- Секция 2: Нижний блок с ценами -->
            <section id="prices-block" class="scroll-section">
                <div class="content-wrapper">
                    <div class="prices-content">
                        <h2>ЦЕНЫ НА МОЙКУ АВТО</h2>
                    
                        <div class="price-info">
                            <p class="price">От 15 000 ₽</p>
                            <p class="duration">От 2 дней</p>
                        </div>
                        <div class="included-services">
                            <h4>Что входит в стоимость мойки?</h4>
                            <ul>
                                <li>Мойка автомобиля</li>
                                <li>Комплексная химчистка салона</li>
                                <li>Сушка салона</li>
                                <li>Обработка уплотнителей специальным составом</li>
                                <li>Чернение резины</li>
                            </ul>
                        </div>
                        <button class="action-btn secondary" onclick="document.location='form.php'">Записаться</button>
                    </div>
                </div>
            </section>

        </div>

        <!-- Подвал сайта (фиксированный) -->
        <footer class="footer fixed-footer">
            <div class="logo"></div>
            <div class="phone-number">+7 800 000 11 22</div>
        </footer>

    </div>

</body>
</html>
