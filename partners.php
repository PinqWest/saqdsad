<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Íàøè Ïàðòíåðû - VR</title>
    <!-- Ïîäêëþ÷åíèå âíåøíåãî ôàéëà ñòèëåé -->
    <link rel="stylesheet" href="partners.css">

    <!-- Ïîäêëþ÷åíèå øðèôòîâ Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,400;0,500;0,700;0,900;1,700&display=swap" rel="stylesheet">
</head>
<body>

    <div class="page-container">

        <!-- Øàïêà ñàéòà -->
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

        <!-- Îñíîâíîé êîíòåíò ñ ïðîêðóòêîé -->
        <main class="scroll-container">

            <!-- Ñåêöèÿ 1: Íàøè ïàðòíåðû -->
            <section id="partners" class="scroll-section">
                <div class="section-content">
                    <h1>Наши партнеры</h1>
                    <div class="logos-grid">
                        <img src="images/photo_2025-06-24_11-00-38.jpg" alt="Ôîðâàðä Àâòî">
                        <img src="images/photo_2025-06-24_11-00-33.jpg" alt="Brembo">
                        <img src="images/photo_2025-06-24_11-00-37.jpg" alt="Garrett">
                        <img src="images/photo_2025-06-24_11-00-36.jpg" alt="BC Racing">
                        <img src="images/photo_2025-06-24_10-59-08.jpg" alt="KT Racing">
                    </div>
                    <p>Наши партнеры играют важную роль в обеспечении высокого качества и уникальности каждого проекта. Благодаря сотрудничеству с ведущими производителями запчастей, аксессуаров и материалов, наше ателье может предлагать клиентам только лучшие решения для индивидуализации их автомобилей.</p>
                </div>
            </section>

            <!-- Ñåêöèÿ 2: Ôîðâàðä Àâòî -->
            <section id="forward-auto" class="scroll-section">
                <div class="section-content">
                    <div class="partner-block">
                        <img src="images/photo_2025-06-24_11-00-38.jpg" alt="Ôîðâàðä Àâòî Ëîãî" class="logo">
                        <p>Форвард Авто - известная профессиональная команда по дрифту, которая активно участвует в российских и международных соревнованиях, лидером которой является Георгий Чивчян</p>
                    </div>
                </div>
            </section>


            <!-- Ñåêöèÿ 4: Brembo (ÈÇÌÅÍÅÍÀ ÑÒÐÓÊÒÓÐÀ) -->
            <section id="brembo" class="scroll-section">
                <div class="section-content brembo-layout">
                    <div class="partner-block">
                        <img src="images/photo_2025-06-24_11-00-33.jpg" alt="Brembo Ëîãî" class="logo">
                        <p>Brembo S.p.A. — итальянский производитель автомобильных тормозных систем, в основном использующихся на спортивных и гоночных автомобилях и мотоциклах</p>
                    </div>
                </div>
            </section>

            <!-- Ñåêöèÿ 5: Garrett -->
            <section id="garrett" class="scroll-section">
                <div class="section-content">
                    <div class="partner-block">
                        <img src="images/photo_2025-06-24_11-00-37.jpg" alt="Garrett Ëîãî" class="logo">
                        <p>Garrett — один из самых знаковых брендов автомобильной промышленности. Это имя является синонимом шести десятилетий первых в мире инноваций, ответственных за революционные технологии турбонаддува, которые изменили наше представление о производительности. От обычных легковых автомобилей до гоночных автомобилей Формулы-1; </p>
                    </div>
                    <div class="garrett-text">
                        <img src="images/turbo.png" alt="Òóðáèíà Garrett" class="product-image">
                        <p>Турботехнология Garrett послужила толчком к самым важным моментам в истории автомобилестроения. Благодаря опыту, таланту и мышлению, бросающему вызов условностям, бренд Garrett продолжит задавать темп; создать дифференцированные высокопроизводительные системы, которые обеспечат нашим клиентам конкурентные преимущества и помогут по-новому взглянуть на опыт конечных пользователей.</p>
                    </div>
                </div>
            </section>
            </main>
        <footer class="footer fixed-footer">
            <div class="logo"></div>
            <div class="phone-number">+7 800 000 11 22</div>
        </footer>

</body>
</html>
