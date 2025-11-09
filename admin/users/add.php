<?php
$page_title = "Добавить пользователя";
require_once '../includes/header.php';

// Обработка формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Валидация данных
        $username = trim($_POST['username']);
        $name = trim($_POST['name']);
        $club = trim($_POST['club']);
        $role_id = (int)$_POST['role_id'];
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];

        if (empty($username)) {
            throw new Exception('Логин не может быть пустым');
        }

        if (empty($password)) {
            throw new Exception('Пароль не может быть пустым');
        }

        if ($password !== $confirm_password) {
            throw new Exception('Пароли не совпадают');
        }

        // Проверка существования пользователя
        $stmt = pdo()->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            throw new Exception('Пользователь с таким логином уже существует');
        }

        // Хеширование пароля
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Добавление пользователя
        $stmt = pdo()->prepare("INSERT INTO users (username, password, name, club, role_id) VALUES (?, ?, ?, ?, ?)");
        $result = $stmt->execute([$username, $hashed_password, $name, $club, $role_id]);

        if (!$result) {
            throw new Exception('Ошибка при добавлении пользователя в базу данных');
        }

        $_SESSION['success'] = 'Пользователь успешно добавлен';
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        $error = 'Ошибка базы данных: ' . $e->getMessage();
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

// Получаем список ролей
$roles = pdo()->query("SELECT * FROM roles")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="card">
    <div class="card-header">
        <h2>Добавить нового пользователя</h2>
    </div>
    <div class="card-body">
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="username">Логин *</label>
                <input type="text" class="form-control" id="username" name="username" required 
                       value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="name">Имя</label>
                <input type="text" class="form-control" id="name" name="name" 
                       value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="club">Клуб</label>
                <input type="text" class="form-control" id="club" name="club" 
                       value="<?= htmlspecialchars($_POST['club'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="role_id">Роль *</label>
                <select class="form-control" id="role_id" name="role_id" required>
                    <?php foreach ($roles as $role): ?>
                        <option value="<?= $role['id'] ?>" <?= isset($_POST['role_id']) && $_POST['role_id'] == $role['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($role['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="password">Пароль *</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="confirm_password">Подтверждение пароля *</label>
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
            </div>

            <button type="submit" class="btn btn-primary">Добавить пользователя</button>
            <a href="index.php" class="btn btn-secondary">Отмена</a>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>