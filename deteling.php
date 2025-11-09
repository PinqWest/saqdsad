<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Äåòåéëèíã</title>
    <link rel="stylesheet" href="detelings.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body>

    <div class="container detailing-page">
        <!-- Øàïêà ñàéòà (òà æå, ÷òî è íà ïðîøëûõ ñòðàíèöàõ) -->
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

        <!-- Îñíîâíîå ñîäåðæèìîå -->
        <main class="main-content">
            <section class="hero-detailing">
                <div class="hero-text-content">
                    <h1>ДЕТЕЙЛИНГ</h1>
                    <p>
                        Детейлинг — это профессиональная очистка и восстановление автомобиля до идеального состояния. В процессе используются специальные средства и техники чтобы он выглядел как новый и сохранял свою красоту на долгое время.
                    </p>
                    <div class="hero-buttons">
                        <button class="action-btn secondary" onclick="document.location='car-wash.php'">Мойка</button>
                        <button class="action-btn secondary" onclick="document.location='dry-cleaning.php'">Химчистка</button>
                    </div>
                </div>
            </section>
        </main>

        <!-- Ïîäâàë ñàéòà (òîò æå, ÷òî è íà ïðîøëûõ ñòðàíèöàõ) -->
        <footer class="footer">
            <div class="logo"></div>
            <div class="phone-number">+7 800 000 11 22</div>
        </footer>
    </div>

</body>
</html>
