<?php
require_once __DIR__ . '/../../boot.php';

if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: ../auth.php');
    exit;
}

try {
    $pdo = pdo();
    
    // Обработка сообщений
    $success = $_SESSION['success'] ?? '';
    $error = $_SESSION['error'] ?? '';
    unset($_SESSION['success'], $_SESSION['error']);

    // Получаем товары с категориями
    $products = $pdo->query("
        SELECT p.*, c.name as category_name 
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        ORDER BY p.created_at DESC
    ")->fetchAll(PDO::FETCH_ASSOC);

    // Получаем список категорий для формы
    $categories = $pdo->query("SELECT * FROM categories")->fetchAll();

} catch (Exception $e) {
    die('Ошибка: ' . $e->getMessage());
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h2>Список товаров</h2>
        <a href="add.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Добавить товар
        </a>
    </div>
    <div class="card-body">
        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Название</th>
                        <th>Категория</th>
                        <th>Цена</th>
                        <th>Количество</th>
                        <th>Дата добавления</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?= $product['id'] ?></td>
                        <td><?= htmlspecialchars($product['name']) ?></td>
                        <td><?= htmlspecialchars($product['category_name'] ?? 'Без категории') ?></td>
                        <td><?= number_format($product['price'], 2, '.', ' ') ?> ₽</td>
                        <td><?= $product['quantity'] ?></td>
                        <td><?= date('d.m.Y H:i', strtotime($product['created_at'])) ?></td>
                        <td>
                            <a href="edit.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-primary">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="delete.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-danger" 
                               onclick="return confirm('Удалить товар &quot;<?= htmlspecialchars($product['name']) ?>&quot;?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>