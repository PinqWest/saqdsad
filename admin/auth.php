<?php


// Стартуем сессию
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Подключаем boot.php
require_once __DIR__ . '/../boot.php';

try {
    // Получаем подключение к БД
    $pdo = pdo();
    
    // Проверка авторизации
    if (isset($_SESSION['admin_logged_in'])) {
        header('Location: index.php');
        exit;
    }

    $error = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');
        
        if (empty($username) || empty($password)) {
            throw new Exception('Логин и пароль не могут быть пустыми');
        }

        // Ищем пользователя в базе данных
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        
        // Проверяем пользователя и пароль с использованием password_verify
        if ($user && password_verify($password, $user['password'])) {
            // Дополнительная проверка, если хеш пароля нуждается в обновлении
            if (password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $pdo->prepare("UPDATE users SET password = ? WHERE id = ?")
                    ->execute([$newHash, $user['id']]);
            }

            $_SESSION['admin_logged_in'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role_id'] = $user['role_id'];
            
            header('Location: index.php');
            exit;
        } else {
            $error = 'Неверные учетные данные';
        }
    }
} catch (PDOException $e) {
    $error = 'Ошибка подключения к базе данных';
    error_log('Database error: ' . $e->getMessage());
} catch (Exception $e) {
    $error = $e->getMessage();
    error_log('System error: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Авторизация - Админ панель</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .login-container { max-width: 400px; margin-top: 100px; }
        .card { border: none; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,0.1); }
        .card-header { 
            background-color: #4e73df; 
            color: white; 
            border-radius: 10px 10px 0 0 !important; 
            text-align: center;
            padding: 1.5rem;
        }
        .btn-primary { 
            background-color: #4e73df; 
            border-color: #4e73df; 
            padding: 0.5rem;
        }
        .alert { margin-bottom: 1rem; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 login-container">
                <div class="card">
                    <div class="card-header">
                        <h4>Административная панель</h4>
                    </div>
                    <div class="card-body p-4">
                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="username" class="form-label">Логин</label>
                                <input type="text" class="form-control" id="username" name="username" required autofocus>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Пароль</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Войти</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>