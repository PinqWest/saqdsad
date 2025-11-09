<?php
// tuning.php
require_once '../boot.php';

if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: auth.php');
    exit;
}

try {
    $pdo = pdo();
    
    // Параметры фильтрации
    $serviceFilter = $_GET['service_filter'] ?? '';
    $priceFilter = $_GET['price_filter'] ?? '';
    $brandFilter = $_GET['brand_filter'] ?? '';
    $modelFilter = $_GET['model_filter'] ?? '';
    $sort = $_GET['sort'] ?? '';

    // 1. Список всех услуг тюнинга с сортировкой
    $orderBy = "ts.engine_id, ts.stage";
    if ($sort == 'price_asc') $orderBy = "ts.price ASC";
    if ($sort == 'price_desc') $orderBy = "ts.price DESC";

    $tuningServices = $pdo->query("
        SELECT ts.*, 
               e.name as engine_name, 
               ts.power_before, ts.torque_before,
               b.name as brand_name, 
               m.name as model_name, 
               y.year
        FROM tuning_services ts
        JOIN engines e ON ts.engine_id = e.id
        JOIN years y ON e.year_id = y.id
        JOIN models m ON y.model_id = m.id
        JOIN brands b ON m.brand_id = b.id
        ORDER BY $orderBy
    ")->fetchAll(PDO::FETCH_ASSOC);

    // 2. Список автомобилей для тюнинга
    $carsForTuning = $pdo->query("
        SELECT b.name as brand, m.name as model, y.year, e.name as engine,
               ts.power_before, ts.torque_before
        FROM engines e
        JOIN tuning_services ts ON ts.engine_id = e.id
        JOIN years y ON e.year_id = y.id
        JOIN models m ON y.model_id = m.id
        JOIN brands b ON m.brand_id = b.id
        GROUP BY e.id
        ORDER BY b.name, m.name, y.year
    ")->fetchAll(PDO::FETCH_ASSOC);

    // 3. Клиенты и их расходы на тюнинг (исправленный запрос)
    $clientsTuningSpending = $pdo->query("
        SELECT u.id, u.username, u.name, SUM(oi.price * oi.quantity) as total_spent
        FROM users u
        JOIN orders o ON u.id = o.user_id
        JOIN order_items oi ON o.id = oi.order_id
        JOIN tuning_services ts ON oi.tuning_service_id = ts.id
        WHERE oi.item_type = 'tuning'
        GROUP BY u.id
        ORDER BY total_spent DESC
    ")->fetchAll(PDO::FETCH_ASSOC);

    // 4. Популярные услуги тюнинга (исправленный запрос)
    $popularTuningServices = $pdo->query("
        SELECT ts.id, ts.name, COUNT(oi.id) as order_count
        FROM tuning_services ts
        LEFT JOIN order_items oi ON oi.tuning_service_id = ts.id AND oi.item_type = 'tuning'
        GROUP BY ts.id
        ORDER BY order_count DESC
        LIMIT 10
    ")->fetchAll(PDO::FETCH_ASSOC);

    // 5. Клиенты по определенной услуге (исправленный запрос)
    if ($serviceFilter) {
        $serviceClients = $pdo->prepare("
            SELECT DISTINCT u.id, u.username, u.name
            FROM users u
            JOIN orders o ON u.id = o.user_id
            JOIN order_items oi ON o.id = oi.order_id
            JOIN tuning_services ts ON oi.tuning_service_id = ts.id
            WHERE ts.name LIKE :service AND oi.item_type = 'tuning'
        ");
        $serviceClients->execute([':service' => "%$serviceFilter%"]);
        $serviceClients = $serviceClients->fetchAll(PDO::FETCH_ASSOC);
    }

    // 6. Услуги дороже определенной суммы
    if ($priceFilter) {
        $expensiveServices = $pdo->prepare("
            SELECT ts.*, 
                   e.name as engine_name, 
                   ts.power_before, ts.torque_before,
                   b.name as brand_name, 
                   m.name as model_name, 
                   y.year
            FROM tuning_services ts
            JOIN engines e ON ts.engine_id = e.id
            JOIN years y ON e.year_id = y.id
            JOIN models m ON y.model_id = m.id
            JOIN brands b ON m.brand_id = b.id
            WHERE ts.price > :price
            ORDER BY ts.price
        ");
        $expensiveServices->execute([':price' => $priceFilter]);
        $expensiveServices = $expensiveServices->fetchAll(PDO::FETCH_ASSOC);
    }

    // 7. Клиенты по марке авто (исправленный запрос)
    if ($brandFilter) {
        $brandClients = $pdo->prepare("
            SELECT DISTINCT u.id, u.username, u.name
            FROM users u
            JOIN orders o ON u.id = o.user_id
            JOIN order_items oi ON o.id = oi.order_id
            JOIN tuning_services ts ON oi.tuning_service_id = ts.id
            JOIN engines e ON ts.engine_id = e.id
            JOIN years y ON e.year_id = y.id
            JOIN models m ON y.model_id = m.id
            JOIN brands b ON m.brand_id = b.id
            WHERE b.name LIKE :brand AND oi.item_type = 'tuning'
        ");
        $brandClients->execute([':brand' => "%$brandFilter%"]);
        $brandClients = $brandClients->fetchAll(PDO::FETCH_ASSOC);
    }

    // 8. Услуги по модели авто
    if ($modelFilter) {
        $modelServices = $pdo->prepare("
            SELECT ts.*, 
                   e.name as engine_name, 
                   ts.power_before, ts.torque_before,
                   b.name as brand_name, 
                   m.name as model_name, 
                   y.year
            FROM tuning_services ts
            JOIN engines e ON ts.engine_id = e.id
            JOIN years y ON e.year_id = y.id
            JOIN models m ON y.model_id = m.id
            JOIN brands b ON m.brand_id = b.id
            WHERE CONCAT(b.name, ' ', m.name) LIKE :model
        ");
        $modelServices->execute([':model' => "%$modelFilter%"]);
        $modelServices = $modelServices->fetchAll(PDO::FETCH_ASSOC);
    }

} catch (Exception $e) {
    die('Ошибка подключения к базе данных: ' . $e->getMessage());
}

require_once __DIR__ . '/includes/header.php';
?>
<div class="container-fluid">
    <!-- Фильтры -->
    <div class="card mb-4">
        <div class="card-header">
            <h3>Фильтры</h3>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label for="service_filter" class="form-label">По услуге</label>
                    <input type="text" id="service_filter" name="service_filter" class="form-control" 
                           value="<?= htmlspecialchars($serviceFilter) ?>" placeholder="Название услуги">
                </div>
                <div class="col-md-2">
                    <label for="price_filter" class="form-label">Цена от</label>
                    <input type="number" id="price_filter" name="price_filter" class="form-control" 
                           value="<?= htmlspecialchars($priceFilter) ?>" placeholder="Сумма">
                </div>
                <div class="col-md-2">
                    <label for="brand_filter" class="form-label">По марке</label>
                    <input type="text" id="brand_filter" name="brand_filter" class="form-control" 
                           value="<?= htmlspecialchars($brandFilter) ?>" placeholder="Марка авто">
                </div>
                <div class="col-md-3">
                    <label for="model_filter" class="form-label">По модели</label>
                    <input type="text" id="model_filter" name="model_filter" class="form-control" 
                           value="<?= htmlspecialchars($modelFilter) ?>" placeholder="Модель авто">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary">Применить</button>
                    <a href="tuning.php" class="btn btn-secondary ms-2">Сбросить</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Все услуги тюнинга -->
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Все услуги тюнинга</h3>
            <a href="add_tuning_service.php" class="btn btn-success">Добавить услугу</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Услуга</th>
                            <th>Автомобиль</th>
                            <th>Stage</th>
                            <th>Мощность</th>
                            <th>Крутящий момент</th>
                            <th>
                                Цена 
                                <a href="?sort=price_asc" class="text-white"><i class="fas fa-arrow-up ms-1"></i></a>
                                <a href="?sort=price_desc" class="text-white"><i class="fas fa-arrow-down"></i></a>
                            </th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tuningServices as $service): ?>
                        <tr>
                            <td><?= $service['id'] ?></td>
                            <td><?= htmlspecialchars($service['name']) ?></td>
                            <td><?= htmlspecialchars($service['brand_name'] . ' ' . $service['model_name'] . ' ' . $service['year'] . ' (' . $service['engine_name'] . ')') ?></td>
                            <td><?= $service['stage'] ?></td>
                            <td><?= $service['power_before'] ?> → <?= $service['power_after'] ?> л.с.</td>
                            <td><?= $service['torque_before'] ?> → <?= $service['torque_after'] ?> Нм</td>
                            <td><?= number_format($service['price'], 0, '', ' ') ?> ₽</td>
                            <td>
                                <a href="edit_tuning_service.php?id=<?= $service['id'] ?>" class="btn btn-sm btn-warning">Изменить</a>
                                <a href="delete_tuning_service.php?id=<?= $service['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Вы уверены?')">Удалить</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Автомобили для тюнинга -->
    <div class="card mb-4">
        <div class="card-header">
            <h3>Автомобили для тюнинга</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Марка</th>
                            <th>Модель</th>
                            <th>Год</th>
                            <th>Двигатель</th>
                            <th>Мощность</th>
                            <th>Крутящий момент</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($carsForTuning as $car): ?>
                        <tr>
                            <td><?= htmlspecialchars($car['brand']) ?></td>
                            <td><?= htmlspecialchars($car['model']) ?></td>
                            <td><?= $car['year'] ?></td>
                            <td><?= htmlspecialchars($car['engine']) ?></td>
                            <td><?= $car['power_before'] ?> л.с.</td>
                            <td><?= $car['torque_before'] ?> Нм</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Клиенты и их расходы -->
    <div class="card mb-4">
        <div class="card-header">
            <h3>Клиенты и их расходы на тюнинг</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Логин</th>
                            <th>Имя</th>
                            <th>Потрачено на тюнинг</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clientsTuningSpending as $client): ?>
                        <tr>
                            <td><?= $client['id'] ?></td>
                            <td><?= htmlspecialchars($client['username']) ?></td>
                            <td><?= htmlspecialchars($client['name']) ?></td>
                            <td><?= number_format($client['total_spent'], 0, '', ' ') ?> ₽</td>
                            <td>
                                <a href="client_details.php?id=<?= $client['id'] ?>" class="btn btn-sm btn-info">Подробнее</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Популярные услуги -->
    <div class="card mb-4">
        <div class="card-header">
            <h3>Топ-10 популярных услуг тюнинга</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Услуга</th>
                            <th>Количество заказов</th>
                            <th>Доля от всех заказов</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $totalOrders = array_sum(array_column($popularTuningServices, 'order_count'));
                        foreach ($popularTuningServices as $service): 
                            $percentage = $totalOrders > 0 ? round(($service['order_count'] / $totalOrders) * 100, 2) : 0;
                        ?>
                        <tr>
                            <td><?= $service['id'] ?></td>
                            <td><?= htmlspecialchars($service['name']) ?></td>
                            <td><?= $service['order_count'] ?></td>
                            <td>
                                <div class="progress">
                                    <div class="progress-bar" role="progressbar" style="width: <?= $percentage ?>%" 
                                         aria-valuenow="<?= $percentage ?>" aria-valuemin="0" aria-valuemax="100">
                                        <?= $percentage ?>%
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Результаты фильтрации (условные блоки) -->
    <?php if ($serviceFilter && !empty($serviceClients)): ?>
    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            <h3>Клиенты по услуге "<?= htmlspecialchars($serviceFilter) ?>"</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Логин</th>
                            <th>Имя</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($serviceClients as $client): ?>
                        <tr>
                            <td><?= $client['id'] ?></td>
                            <td><?= htmlspecialchars($client['username']) ?></td>
                            <td><?= htmlspecialchars($client['name']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($priceFilter && !empty($expensiveServices)): ?>
    <div class="card mb-4">
        <div class="card-header bg-warning">
            <h3>Услуги дороже <?= number_format($priceFilter, 0, '', ' ') ?> ₽</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Услуга</th>
                            <th>Автомобиль</th>
                            <th>Цена</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($expensiveServices as $service): ?>
                        <tr>
                            <td><?= $service['id'] ?></td>
                            <td><?= htmlspecialchars($service['name']) ?></td>
                            <td><?= htmlspecialchars($service['brand_name'] . ' ' . $service['model_name']) ?></td>
                            <td><?= number_format($service['price'], 0, '', ' ') ?> ₽</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($brandFilter && !empty($brandClients)): ?>
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h3>Клиенты по марке "<?= htmlspecialchars($brandFilter) ?>"</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Логин</th>
                            <th>Имя</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($brandClients as $client): ?>
                        <tr>
                            <td><?= $client['id'] ?></td>
                            <td><?= htmlspecialchars($client['username']) ?></td>
                            <td><?= htmlspecialchars($client['name']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($modelFilter && !empty($modelServices)): ?>
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h3>Услуги для "<?= htmlspecialchars($modelFilter) ?>"</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Услуга</th>
                            <th>Двигатель</th>
                            <th>Цена</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($modelServices as $service): ?>
                        <tr>
                            <td><?= $service['id'] ?></td>
                            <td><?= htmlspecialchars($service['name']) ?></td>
                            <td><?= htmlspecialchars($service['engine_name']) ?></td>
                            <td><?= number_format($service['price'], 0, '', ' ') ?> ₽</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php
require_once 'includes/footer.php';
?>