<?php
$page_title = "Управление заказами";
require_once __DIR__ . '/../../boot.php';

if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: ../auth.php');
    exit;
}

// Фильтры
$status = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';

// Пагинация
$per_page = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $per_page;

// Формируем запрос с учетом фильтров
$where = [];
$params = [];

if ($status) {
    $where[] = "o.status = :status";
    $params[':status'] = $status;
}

if ($search) {
    $where[] = "(u.username LIKE :search OR u.name LIKE :search OR o.id = :search_id)";
    $params[':search'] = "%$search%";
    $params[':search_id'] = is_numeric($search) ? $search : 0;
}

$where_clause = $where ? "WHERE " . implode(" AND ", $where) : "";

try {
    // Общее количество заказов
    $total_query = "SELECT COUNT(*) FROM orders o JOIN users u ON o.user_id = u.id $where_clause";
    $stmt = pdo()->prepare($total_query);
    $stmt->execute($params);
    $total = $stmt->fetchColumn();
    
    // Заказы для текущей страницы
    $query = "
        SELECT o.*, u.username, u.name as user_name 
        FROM orders o
        JOIN users u ON o.user_id = u.id
        $where_clause
        ORDER BY o.order_date DESC
        LIMIT :offset, :per_page
    ";
    
    $stmt = pdo()->prepare($query);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->bindValue(':per_page', $per_page, PDO::PARAM_INT);
    $stmt->execute();
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Ошибка при получении заказов: " . $e->getMessage());
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h2>Список заказов</h2>
        <form method="GET" class="form-inline">
            <div class="input-group">
                <input type="text" class="form-control" name="search" placeholder="Поиск..." 
                       value="<?= htmlspecialchars($search) ?>">
                <select class="form-control" name="status">
                    <option value="">Все статусы</option>
                    <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>Ожидает</option>
                    <option value="processing" <?= $status === 'processing' ? 'selected' : '' ?>>В обработке</option>
                    <option value="completed" <?= $status === 'completed' ? 'selected' : '' ?>>Завершено</option>
                    <option value="cancelled" <?= $status === 'cancelled' ? 'selected' : '' ?>>Отменено</option>
                </select>
                <div class="input-group-append">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search"></i> Поиск
                    </button>
                </div>
            </div>
        </form>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Пользователь</th>
                        <th>Дата</th>
                        <th>Сумма</th>
                        <th>Скидка</th>
                        <th>Итого</th>
                        <th>Статус</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($orders)): ?>
                        <tr>
                            <td colspan="8" class="text-center">Заказы не найдены</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><?= $order['id'] ?></td>
                            <td>
                                <?= htmlspecialchars($order['user_name']) ?>
                                <small class="text-muted">(<?= htmlspecialchars($order['username']) ?>)</small>
                            </td>
                            <td><?= date('d.m.Y H:i', strtotime($order['order_date'])) ?></td>
                            <td><?= number_format($order['subtotal'], 0, '', ' ') ?> ₽</td>
                            <td><?= $order['discount'] ?>%</td>
                            <td><?= number_format($order['total'], 0, '', ' ') ?> ₽</td>
                            <td>
                                <span class="badge badge-<?= 
                                    $order['status'] === 'completed' ? 'success' : 
                                    ($order['status'] === 'processing' ? 'warning' : 
                                    ($order['status'] === 'cancelled' ? 'danger' : 'secondary')) 
                                ?>">
                                    <?= $order['status'] ?>
                                </span>
                            </td>
                            <td>
                                <a href="view.php?id=<?= $order['id'] ?>" class="btn btn-sm btn-primary" title="Просмотр">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="edit.php?id=<?= $order['id'] ?>" class="btn btn-sm btn-warning" title="Редактировать">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="delete.php?id=<?= $order['id'] ?>" class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Вы уверены, что хотите удалить этот заказ?')" title="Удалить">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            
            <!-- Пагинация -->
            <?php if ($total > $per_page): ?>
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center">
                    <?php if ($page > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>" 
                               aria-label="Предыдущая">
                                <span aria-hidden="true">&laquo;</span>
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <?php
                    $total_pages = ceil($total / $per_page);
                    $start_page = max(1, $page - 2);
                    $end_page = min($total_pages, $page + 2);
                    
                    if ($start_page > 1) {
                        echo '<li class="page-item"><a class="page-link" href="?'.http_build_query(array_merge($_GET, ['page' => 1])).'">1</a></li>';
                        if ($start_page > 2) echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                    }
                    
                    for ($i = $start_page; $i <= $end_page; $i++):
                    ?>
                        <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                            <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>">
                                <?= $i ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                    
                    <?php if ($end_page < $total_pages): ?>
                        <?php if ($end_page < $total_pages - 1) echo '<li class="page-item disabled"><span class="page-link">...</span></li>'; ?>
                        <li class="page-item">
                            <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $total_pages])) ?>">
                                <?= $total_pages ?>
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <?php if ($page < $total_pages): ?>
                        <li class="page-item">
                            <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>" 
                               aria-label="Следующая">
                                <span aria-hidden="true">&raquo;</span>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>