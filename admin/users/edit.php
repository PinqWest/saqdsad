<?php
$page_title = "Редактировать пользователя";
require_once '../includes/header.php';

// Проверка ID пользователя
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$user_id = (int)$_GET['id'];

// Получаем данные пользователя
$stmt = pdo()->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    header('Location: index.php');
    exit;
}

// Обработка формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $username = trim($_POST['username']);
        $name = trim($_POST['name']);
        $club = trim($_POST['club']);
        $role_id = (int)$_POST['role_id'];
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];

        if (empty($username)) {
            throw new Exception('Логин не может быть пустым');
        }

        // Проверка уникальности логина
        $stmt = pdo()->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
        $stmt->execute([$username, $user_id]);
        if ($stmt->fetch()) {
            throw new Exception('Пользователь с таким логином уже существует');
        }

        // Обновление данных
        $update_data = [
            'username' => $username,
            'name' => $name,
            'club' => $club,
            'role_id' => $role_id,
            'id' => $user_id
        ];

        // Обновление пароля, если он указан
        if (!empty($password)) {
            if ($password !== $confirm_password) {
                throw new Exception('Пароли не совпадают');
            }
            $update_data['password'] = password_hash($password, PASSWORD_DEFAULT);
            $sql = "UPDATE users SET username = :username, name = :name, club = :club, role_id = :role_id, password = :password WHERE id = :id";
        } else {
            $sql = "UPDATE users SET username = :username, name = :name, club = :club, role_id = :role_id WHERE id = :id";
        }

        $stmt = pdo()->prepare($sql);
        $stmt->execute($update_data);

        $_SESSION['success'] = 'Данные пользователя обновлены';
        header('Location: index.php');
        exit;
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

// Получаем список ролей
$roles = pdo()->query("SELECT * FROM roles")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="card">
    <div class="card-header">
        <h2>Редактировать пользователя</h2>
    </div>
    <div class="card-body">
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="username">Логин *</label>
                <input type="text" class="form-control" id="username" name="username" required 
                       value="<?= htmlspecialchars($user['username']) ?>">
            </div>

            <div class="form-group">
                <label for="name">Имя</label>
                <input type="text" class="form-control" id="name" name="name" 
                       value="<?= htmlspecialchars($user['name']) ?>">
            </div>

            <div class="form-group">
                <label for="club">Клуб</label>
                <input type="text" class="form-control" id="club" name="club" 
                       value="<?= htmlspecialchars($user['club']) ?>">
            </div>

            <div class="form-group">
                <label for="role_id">Роль *</label>
                <select class="form-control" id="role_id" name="role_id" required>
                    <?php foreach ($roles as $role): ?>
                        <option value="<?= $role['id'] ?>" <?= $user['role_id'] == $role['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($role['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="password">Новый пароль</label>
                <input type="password" class="form-control" id="password" name="password">
                <small class="text-muted">Оставьте пустым, если не хотите менять пароль</small>
            </div>

            <div class="form-group">
                <label for="confirm_password">Подтверждение пароля</label>
                <input type="password" class="form-control" id="confirm_password" name="confirm_password">
            </div>

            <button type="submit" class="btn btn-primary">Сохранить изменения</button>
            <a href="index.php" class="btn btn-secondary">Отмена</a>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>