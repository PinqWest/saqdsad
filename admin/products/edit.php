<?php
require_once __DIR__ . '/../../boot.php';

if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: ../auth.php');
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$product_id = (int)$_GET['id'];
$product = pdo()->query("SELECT * FROM products WHERE id = $product_id")->fetch();
$categories = pdo()->query("SELECT * FROM categories")->fetchAll();

if (!$product) {
    $_SESSION['error'] = 'Товар не найден';
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $name = trim($_POST['name']);
        $description = trim($_POST['description'] ?? '');
        $price = (float)$_POST['price'];
        $quantity = (int)$_POST['quantity'];
        $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
        $is_active = isset($_POST['is_active']) ? 1 : 0;

        if (empty($name)) {
            throw new Exception('Название товара обязательно');
        }

        $stmt = pdo()->prepare("
    UPDATE products SET 
        name = ?, 
        description = ?, 
        price = ?, 
        quantity = ?, 
        category_id = ?, 
        is_active = ?
    WHERE id = ?
");
        $stmt->execute([$name, $description, $price, $quantity, $category_id, $is_active, $product_id]);

        $_SESSION['success'] = 'Товар успешно обновлён';
        header('Location: index.php');
        exit;
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h2>Редактировать товар</h2>
    </div>
    <div class="card-body">
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Название *</label>
                <input type="text" name="name" class="form-control" required 
                       value="<?= htmlspecialchars($product['name']) ?>">
            </div>

            <div class="form-group">
                <label>Описание</label>
                <textarea name="description" class="form-control"><?= 
                    htmlspecialchars($product['description']) 
                ?></textarea>
            </div>

            <div class="form-group">
                <label>Цена *</label>
                <input type="number" step="0.01" name="price" class="form-control" required 
                       value="<?= htmlspecialchars($product['price']) ?>">
            </div>

            <div class="form-group">
                <label>Количество *</label>
                <input type="number" name="quantity" class="form-control" required 
                       value="<?= htmlspecialchars($product['quantity']) ?>">
            </div>

            <div class="form-group">
                <label>Категория</label>
                <select name="category_id" class="form-control">
                    <option value="">-- Без категории --</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= $category['id'] ?>" 
                            <?= $product['category_id'] == $category['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($category['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group form-check">
                <input type="checkbox" name="is_active" class="form-check-input" id="is_active" 
                    <?= $product['is_active'] ? 'checked' : '' ?>>
                <label class="form-check-label" for="is_active">Активен</label>
            </div>

            <button type="submit" class="btn btn-primary">Сохранить изменения</button>
            <a href="index.php" class="btn btn-secondary">Отмена</a>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>