<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VAGRUS</title>
    <link rel="stylesheet" href="homes.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&display=swap" rel="stylesheet">
</head>
<body>
    <style>
            .partners-slider {
                max-width: 800px;
                margin: 0 auto 30px;
                position: relative;
            }
            
            .slider-container {
                overflow: hidden;
                position: relative;
            }
            
            .slider-track {
                display: flex;
                transition: transform 0.5s ease;
            }
            
            .slider-item {
                min-width: 100%;
                padding: 0 15px;
                box-sizing: border-box;
            }
            
            .slider-item img {
                max-width: 100%;
                height: auto;
                display: block;
                margin: 0 auto;
            }
            
            .slider-nav {
                display: flex;
                justify-content: center;
                align-items: center;
                margin-top: 20px;
            }
            
            .slider-prev, .slider-next {
                background: rgba(255,255,255,0.3);
                border: none;
                color: white;
                font-size: 20px;
                width: 40px;
                height: 40px;
                border-radius: 50%;
                cursor: pointer;
                transition: all 0.3s;
            }
            
            .slider-prev:hover, .slider-next:hover {
                background: rgba(255,255,255,0.5);
            }
            
            .slider-dots {
                display: flex;
                margin: 0 20px;
            }
            
            .dot {
                width: 12px;
                height: 12px;
                border-radius: 50%;
                background: rgba(255,255,255,0.3);
                margin: 0 5px;
                cursor: pointer;
            }
            
            .dot.active {
                background: white;
            }
            
            @media (max-width: 768px) {
                .slider-item {
                    padding: 0 5px;
                }
            }
        </style>
<header class="site-header">
                <div class="logo" onclick="document.location='#'">
                </div>
                <nav class="navigation">
                    <a href="#tuning">Тюнинг</a>
                    <a href="#store">Магазин</a>
                    <a href="#detailing">Детейлинг</a>
                    <a href="#partners">Партнеры</a>
                    <a href="#about-us">О нас</a>
                </nav>
                <div class="profile-icons">
                    <div class="icon-profile" onclick="document.location='login.php'"></div>
                    <div class="icon-telegram" onclick="document.location='form.php'"></div>
                </div>
            </header>
<div class="main-content-wrapper">
    <div class="page-container">
        <section id="home-content" class="section">
            <div class="section-background" style="background-image: url('images/audi.jpg');"></div>
            <main class="section-content home-content">
                <div class="info-block">
                    <h2>VAGRUS</h2>
                    <p>Мы специализируемся на тюнинге и доработке автомобилей, превращая вашу страсть к скорости и стилю в реальность. В VAGRus мощь соединяется с искусством точного тюнинга.</p>
                    <button onclick="document.location='form.php'" class="btn-main">Записаться</button>
                </div>
            </main>
        </section>

        <!-- Блок 3: Тюнинг -->
        <section id="tuning" class="section">
            <div class="section-background" style="background-image: url('images/photo_2025-06-24_10-44-29.jpg');"></div>
            <main class="section-content info-content align-left">
                <div class="info-block">
                    <h2>ТЮНИНГ</h2>
                    <p>Отдел тюнинга VAGRus — это ваше место для воплощения автомобильных мечт в реальность. Мы предлагаем широкий спектр услуг по индивидуальному тюнингу.</p>
                    <button onclick="document.location='tuning.php'" class="btn-main">Записаться</button>
                </div>
            </main>
        </section>

        <!-- Блок 4: Магазин (TunZAPRus) -->
        <section id="store" class="section">
            <div class="section-background" style="background-image: url('images/photo_2025-06-24_10-49-03.jpg');"></div>
            <main class="section-content info-content align-left">
                <div class="info-block">
                    <h2>TunZAPRus</h2>
                    <p>TunZAPRus — это магазин запчастей, входящий в наше тюнинг-ателье, предлагающий широкий ассортимент качественных деталей и аксессуаров для авто. Мы обеспечиваем надежные запчасти для тюнинга и модернизации вашего автомобиля.</p>
                    <button onclick="document.location='katalog.php'" class="btn-main">КАТАЛОГ</button>
                </div>
            </main>
        </section>

        <!-- Блок 5: Детейлинг -->
        <section id="detailing" class="section">
            <div class="section-background" style="background-image: url('images/photo_2025-06-24_10-22-35.jpg');"></div>
            <main class="section-content info-content align-left">
                <div class="info-block">
                    <h2>ДЕТЕЙЛИНГ</h2>
                    <p>Детейлинг — это профессиональная очистка и восстановление автомобиля до идеального состояния. В процессе используются специальные средства и техники чтобы он выглядел как новый и сохранял свою красоту на долгое время.</p>
                    <button onclick="document.location='deteling.php'" class="btn-main">Записаться</button>
                </div>
            </main>
        </section>

        <!-- Блок 6: Партнеры -->
        <section id="partners" class="section">
            <div class="section-background" style="background-image: url('images/photo_2025-06-24_10-52-06.jpg');"></div>
            <main class="section-content partners-content">
                <div class="partners-info">
                    <h2>ПАРТНЕРЫ</h2>
                    
                    <!-- Интерактивный слайдер -->
                    <div class="partners-slider">
                        <div class="slider-container">
                            <div class="slider-track">
                                <div class="slider-item">
                                    <img src="images/photo_2025-06-24_11-00-33.jpg" alt="Brembo">
                                </div>
                                <div class="slider-item">
                                    <img src="images/photo_2025-06-24_11-00-37.jpg" alt="Garrett">
                                </div>
                                <div class="slider-item">
                                    <img src="images/photo_2025-06-24_11-00-36.jpg" alt="Eibach">
                                </div>
                                <div class="slider-item dark-card">
                                    <img src="images/photo_2025-06-24_11-00-39.jpg" alt="HKS">
                                </div>
                            </div>
                        </div>
                        <div class="slider-nav">
                            <button class="slider-prev">&lt;</button>
                            <div class="slider-dots">
                                <span class="dot active"></span>
                                <span class="dot"></span>
                                <span class="dot"></span>
                                <span class="dot"></span>
                            </div>
                            <button class="slider-next">&gt;</button>
                        </div>
                    </div>
                    
                    <p>Партнеры играют важную роль в обеспечении высокого качества и уникальности. Благодаря сотрудничеству с ведущими производителями запчастей, наше ателье может предлагать клиентам только лучшие решения.</p>
                </div>
                <a href="partners.php" class="btn-main">Больше о наших партнерах</a>
            </main>
        </section>

        <!-- Блок 7: Промо-блок -->
        <section id="promo-final" class="section">
            <div class="promo-background"></div>
            <main class="section-content promo-final-content">
                <div class="promo-final-title">
                    <img src="images/Vagrus.png">
                </div>
            </main>
        </section>

        <!-- Блок 8: О нас -->
        <section id="about-us" class="section">
        
            <div class="about-wrapper">
                <img src="images/Vagrus.png">
                <p>
                    VAGRus — это молодая и амбициозная команда, специализирующаяся на тюнинге автомобилей и создании уникальных решений для автолюбителей. Наша страсть заключается в том, чтобы превратить стандартные автомобили в настоящие произведения искусства, подчеркивая индивидуальность и предпочтения каждого клиента.
                </p>
            </div>
            <a href="about.php" class="btn-more">Больше о нас</a>
        </section>

        <!-- Блок 9: Контакты -->
        <section id="contacts" class="section">
            
            <main class="contacts-main-content">
                <div class="contacts-wrapper">
                    <div class="contact-info">
                        <h2>КОНТАКТЫ</h2>
                        <ul>
                            <li><strong>Телефон техцентра и магазина:</strong><br>+7 (495) 555-76-60</li>
                            <li><strong>Адрес:</strong><br>г. Москва, ул. Примерная, д. 20, к. 2</li>
                        </ul>
                        <div class="working-hours">
                            <p>Техцентр и тюнинг работает с понедельника по пятницу с 9:00 до 20:00.</p>
                            <p>Отдел детейлинга и магазин работают с 9:00 до 21:00 без выходных.</p>
                        </div>
                    </div>
                    <div class="map-container">
                        <a href="https://yandex.ru/maps" target="_blank">
                            <img src="images/carta.png" alt="Карта расположения VagRus">
                        </a>
                    </div>
                </div>
            </main>
            <footer class="site-footer">
                <div class="logo"></span></div>
                <div class="phone-number">+7 800 000 11 22</div>
            </footer>
        </section>
    </div>
</div>
<script>
            document.addEventListener('DOMContentLoaded', function() {
                const track = document.querySelector('.slider-track');
                const items = document.querySelectorAll('.slider-item');
                const dots = document.querySelectorAll('.dot');
                const prevBtn = document.querySelector('.slider-prev');
                const nextBtn = document.querySelector('.slider-next');
                
                let currentSlide = 0;
                const itemWidth = items[0].clientWidth;
                const totalSlides = items.length;
                
                function updateSlider() {
                    track.style.transform = `translateX(-${currentSlide * itemWidth}px)`;
                    
                    // Обновляем активную точку
                    dots.forEach((dot, index) => {
                        dot.classList.toggle('active', index === currentSlide);
                    });
                }
                
                // Клик по точкам
                dots.forEach((dot, index) => {
                    dot.addEventListener('click', () => {
                        currentSlide = index;
                        updateSlider();
                    });
                });
                
                // Кнопка "Назад"
                prevBtn.addEventListener('click', () => {
                    currentSlide = (currentSlide > 0) ? currentSlide - 1 : totalSlides - 1;
                    updateSlider();
                });
                
                // Кнопка "Вперед"
                nextBtn.addEventListener('click', () => {
                    currentSlide = (currentSlide < totalSlides - 1) ? currentSlide + 1 : 0;
                    updateSlider();
                });
                
                // Автопрокрутка (опционально)
                setInterval(() => {
                    currentSlide = (currentSlide < totalSlides - 1) ? currentSlide + 1 : 0;
                    updateSlider();
                }, 5000);
                
                // Адаптация при изменении размера окна
                window.addEventListener('resize', () => {
                    updateSlider();
                });
            });
        </script>
</body>
</html>