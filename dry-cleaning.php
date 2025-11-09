<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Химчистка салона</title>
    <link rel="stylesheet" href="cleanings.css">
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
                        <h1>ХИМЧИСТКА САЛОНА АВТОМОБИЛЯ</h1>
                        <p>
                            Чтобы салон всегда выглядел безупречно, мы рекомендуем регулярно, не реже, чем раз в год, производить химчистку салона автомобиля. Ведь загрязнения обивки — это источник пыли и скопление микробов.
                        </p>
                        <p>
                            Элементы внутренней отделки автомобиля спустя какое-то время теряют свой лоск и привлекательность. Салон выцветает под действием солнечных лучей, пропитан жидкость, пыль, грязь, сигаретный дым и пепел - всё это со временем сказывается на состоянии материала обивки салона автомобиля.
                        </p>
                        <a href="#prices-block" class="action-btn secondary">Цены</a>
                    </div>
                </div>
            </section>

            <!-- Секция 2: Нижний блок с ценами -->
            <section id="prices-block" class="scroll-section">
                <div class="content-wrapper">
                    <div class="prices-content">
                    
                        <div class="price-info">
                            <p class="price">От 15 000 ₽</p>
                            <p class="duration">От 2 дней</p>
                        </div>
                        <div class="included-services">
                            <h4>Что входит в стоимость химчистки?</h4>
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
