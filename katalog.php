<?php
session_start();
require_once 'boot.php';

// Обработка добавления в корзину
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    try {
        if (!isset($_SESSION['user_id'])) {
            header('Location: login.php');
            exit;
        }

        $productId = (int)$_POST['product_id'];
        $userId = (int)$_SESSION['user_id'];
        
        // Проверяем существование товара
        $stmt = pdo()->prepare("SELECT id FROM products WHERE id = ?");
        $stmt->execute([$productId]);
        if (!$stmt->fetch()) {
            throw new Exception("Товар не найден");
        }
        
        // Проверяем, есть ли уже такой товар в корзине
        $stmt = pdo()->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$userId, $productId]);
        $existingItem = $stmt->fetch();
        
        if ($existingItem) {
            // Обновляем количество
            $stmt = pdo()->prepare("UPDATE cart SET quantity = quantity + 1 WHERE id = ?");
            $stmt->execute([$existingItem['id']]);
        } else {
            // Добавляем новый товар
            $stmt = pdo()->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)");
            $stmt->execute([$userId, $productId]);
        }
        
        // Перенаправляем обратно с сохранением фильтра
        $redirectUrl = 'katalog.php';
        if (isset($_POST['engine_id'])) {
            $redirectUrl .= '?engine_id='.(int)$_POST['engine_id'];
        }
        header("Location: $redirectUrl");
        exit;
        
    } catch (Exception $e) {
        die("Ошибка при добавлении в корзину: " . $e->getMessage());
    }
}

// Получаем ID двигателя для фильтрации
$engineId = isset($_GET['engine_id']) ? (int)$_GET['engine_id'] : null;

// Получаем название двигателя для заголовка
$engineName = '';
if ($engineId) {
    try {
        $stmt = pdo()->prepare("SELECT name FROM engines WHERE id = ?");
        $stmt->execute([$engineId]);
        $engineName = $stmt->fetchColumn();
    } catch (PDOException $e) {
        $engineId = null; // В случае ошибки - сбрасываем фильтр
    }
}

// Получаем список товаров
$products = [];
try {
    $query = "SELECT p.* FROM products p";
    $params = [];
    
    if ($engineId) {
        // Фильтруем по совместимости с двигателем через таблицу product_engine_compatibility
        $query .= " LEFT JOIN product_engine_compatibility pec ON p.id = pec.product_id";
        $query .= " WHERE pec.engine_id = ?";
        $params[] = $engineId;
    }
    
    $query .= " ORDER BY p.name";
    
    $stmt = pdo()->prepare($query);
    $stmt->execute($params);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Для каждого товара получаем список совместимых двигателей
    foreach ($products as &$product) {
        $stmt = pdo()->prepare("
            SELECT e.name 
            FROM product_engine_compatibility pec
            JOIN engines e ON pec.engine_id = e.id
            WHERE pec.product_id = ?
        ");
        $stmt->execute([$product['id']]);
        $compatibleEngines = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        $product['compatible_engines'] = implode(', ', $compatibleEngines);
    }
    unset($product);
    
} catch (PDOException $e) {
    die("Ошибка загрузки товаров: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Каталог запчастей</title>
    <link rel="stylesheet" href="users.css">
    <style>
        /* Основные стили */
        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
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
            margin-top: 100px;
            width: 250px;
            padding: 20px;
            overflow-y: auto;
        }

        .content-area {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            background: #000;
        }

        /* Остальные стили остаются без изменений */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-top: 1.5rem;
        }

        .product-card {
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .content-area {
            padding: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        /* Карточки товаров */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-top: 1.5rem;
        }
        
        .product-card {
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.12);
        }
        
        .product-image-container {
            height: 200px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
        }
        
        .product-image {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }
        
        .product-info {
            padding: 1.25rem;
        }
        
        .product-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #2c3e50;
        }
        
        .product-price {
            font-size: 1.25rem;
            font-weight: 700;
            color: #27ae60;
            margin-bottom: 0.75rem;
        }
        
        .compatibility-badge {
            display: inline-block;
            background: #e3f2fd;
            color: #1976d2;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.8rem;
            margin-bottom: 0.5rem;
        }
        
        .compatibility-list {
            font-size: 0.85rem;
            color: #7f8c8d;
            margin-bottom: 1rem;
            line-height: 1.4;
        }
        
        .btn-add-to-cart {
            width: 100%;
            padding: 0.75rem;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }
        
        .btn-add-to-cart:hover {
            background: #2980b9;
        }
        
        /* Фильтр */
        .filter-header {
            background: #3498db;
            color: white;
            padding: 1rem;
            border-radius: 8px 8px 0 0;
            margin-bottom: 0;
        }
        
        .filter-notice {
            background: #e3f2fd;
            padding: 1rem;
            border-radius: 0 0 8px 8px;
            margin-bottom: 2rem;
            font-size: 1rem;
        }
        
        .no-products {
            text-align: center;
            padding: 2rem;
            color: #7f8c8d;
            font-size: 1.1rem;
        }
        
        .cart-icon {
            position: relative;
            cursor: pointer;
            font-size: 24px;
            margin-left: 15px;
        }
        
        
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
                <a href="my-cars.php" class="sidebar-btn">Мои авто</a>
                <a href="orders.php" class="sidebar-btn">Заказы</a>
                <a href="discounts.php" class="sidebar-btn">Скидки</a>
            </nav>
        </aside>
        
        <div class="content-area">
            <h1>Каталог запчастей</h1>
            
            <?php if ($engineId && $engineName): ?>
                <h2 class="filter-header">Фильтр по двигателю</h2>
                <div class="filter-notice">
                    Показаны только запчасти, совместимые с: 
                    <strong><?= htmlspecialchars($engineName) ?></strong>
                    <a href="katalog.php" style="margin-left: 15px; color: #3498db;">Показать все товары</a>
                </div>
            <?php endif; ?>
            
            <?php if (empty($products)): ?>
                <div class="no-products">
                    <p>Товары не найдены</p>
                    <?php if ($engineId): ?>
                        <p>Попробуйте <a href="katalog.php">посмотреть все товары</a></p>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="products-grid">
                    <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <div class="product-image-container">
                            <img src="<?= htmlspecialchars($product['image_url'] ?? 'images/no-image.png') ?>" 
                                 class="product-image"
                                 alt="<?= htmlspecialchars($product['name']) ?>">
                        </div>
                        <div class="product-info">
                            <h3 class="product-title"><?= htmlspecialchars($product['name']) ?></h3>
                            <div class="product-price"><?= number_format($product['price'], 0, '', ' ') ?> ₽</div>
                            
                            <?php if (!empty($product['compatible_engines'])): ?>
                                <span class="compatibility-badge">Совместимость</span>
                                <div class="compatibility-list">
                                    <?= htmlspecialchars($product['compatible_engines']) ?>
                                </div>
                            <?php endif; ?>
                            
                            <form method="post" action="katalog.php">
                                <input type="hidden" name="add_to_cart" value="1">
                                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                <?php if ($engineId): ?>
                                    <input type="hidden" name="engine_id" value="<?= $engineId ?>">
                                <?php endif; ?>
                                <button type="submit" class="btn-add-to-cart">
                                    Добавить в корзину
                                </button>
                            </form>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
    
    <footer class="footer fixed-footer">
        <div class="logo"></div>
        <div class="phone-number">+7 800 000 11 22</div>
    </footer>
</div>

</body>
</html>