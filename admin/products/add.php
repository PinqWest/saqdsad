
<?php
require_once __DIR__ . '/../../boot.php';

if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: ../auth.php');
    exit;
}

$categories = pdo()->query("SELECT * FROM categories")->fetchAll();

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
            INSERT INTO products (name, description, price, quantity, category_id, is_active)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$name, $description, $price, $quantity, $category_id, $is_active]);

        $_SESSION['success'] = 'Товар успешно добавлен';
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
        <h2>Добавить новый товар</h2>
    </div>
    <div class="card-body">
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Название *</label>
                <input type="text" name="name" class="form-control" required 
                       value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Описание</label>
                <textarea name="description" class="form-control"><?= 
                    htmlspecialchars($_POST['description'] ?? '') 
                ?></textarea>
            </div>

            <div class="form-group">
                <label>Цена *</label>
                <input type="number" step="0.01" name="price" class="form-control" required 
                       value="<?= htmlspecialchars($_POST['price'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Количество *</label>
                <input type="number" name="quantity" class="form-control" required 
                       value="<?= htmlspecialchars($_POST['quantity'] ?? 0) ?>">
            </div>

            <div class="form-group">
                <label>Категория</label>
                <select name="category_id" class="form-control">
                    <option value="">-- Без категории --</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= $category['id'] ?>" 
                            <?= isset($_POST['category_id']) && $_POST['category_id'] == $category['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($category['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group form-check">
                <input type="checkbox" name="is_active" class="form-check-input" id="is_active" 
                    <?= isset($_POST['is_active']) ? 'checked' : 'checked' ?>>
                <label class="form-check-label" for="is_active">Активен</label>
            </div>

            <button type="submit" class="btn btn-primary">Добавить товар</button>
            <a href="index.php" class="btn btn-secondary">Отмена</a>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>