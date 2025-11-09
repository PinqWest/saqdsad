<?php
// header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Абсолютный путь к корню проекта
define('ROOT_PATH', '/Applications/XAMPP/xamppfiles/htdocs/form/');
define('ADMIN_BASE', '/form/admin/');

// Функция для генерации URL
function admin_url($path = '') {
    return ADMIN_BASE . ltrim($path, '/');
}

// Путь к boot.php
$bootPath = ROOT_PATH . 'boot.php';
if (!file_exists($bootPath)) {
    die('Ошибка: Не найден файл boot.php по пути: ' . $bootPath);
}

require_once $bootPath;

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: ' . admin_url('../auth.php'));
    exit;
}

$page_title = "Админ-панель | VR Tuning";

// Определяем текущий путь
$current_path = str_replace(ADMIN_BASE, '', parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($page_title) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
        :root {
            --primary: #4361ee;
            --primary-light: #e0e7ff;
            --primary-dark: #3a0ca3;
            --secondary: #4cc9f0;
            --success: #4ade80;
            --success-light: #dcfce7;
            --warning: #fbbf24;
            --warning-light: #fef3c7;
            --danger: #f87171;
            --danger-light: #fee2e2;
            --info: #60a5fa;
            --dark: #1e293b;
            --light: #f8fafc;
            --gray: #94a3b8;
            --gray-light: #e2e8f0;
            --radius: 0.5rem;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--light);
            color: var(--dark);
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: white;
            border-right: 1px solid var(--gray-light);
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
            position: fixed;
            height: 100vh;
            z-index: 100;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--gray-light);
        }

        .sidebar-brand-icon {
            color: var(--primary);
            font-size: 1.5rem;
        }

        .sidebar-brand-text {
            font-weight: 700;
            font-size: 1.25rem;
            color: var(--dark);
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            flex-grow: 1;
        }

        .nav-section {
            margin: 1.5rem 0 0.5rem;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--gray);
            font-weight: 600;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            border-radius: var(--radius);
            color: var(--dark);
            text-decoration: none;
            transition: all 0.2s;
        }

        .nav-link:hover {
            background-color: var(--primary-light);
            color: var(--primary);
        }

        .nav-link.active {
            background-color: var(--primary);
            color: white;
        }

        .nav-link i {
            width: 20px;
            text-align: center;
        }

        /* Main content */
        .main-content {
            flex-grow: 1;
            margin-left: 260px;
            padding: 2rem;
            transition: all 0.3s ease;
        }

        /* Topbar */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            margin-bottom: 2rem;
        }

        .topbar-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--dark);
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 1rem;
            position: relative;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        .user-name {
            font-weight: 500;
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow-lg);
            padding: 0.5rem 0;
            min-width: 200px;
            z-index: 10;
            display: none;
        }

        .dropdown-menu.show {
            display: block;
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            color: var(--dark);
            text-decoration: none;
            transition: all 0.2s;
        }

        .dropdown-item:hover {
            background-color: var(--gray-light);
        }

        .dropdown-item i {
            width: 20px;
            text-align: center;
            color: var(--gray);
        }

        /* Cards */
        .card {
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .card-header {
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--dark);
            font-size: 1.125rem;
        }

        /* Stats */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            display: flex;
            flex-direction: column;
            padding: 1.5rem;
            border-radius: var(--radius);
            background: white;
            box-shadow: var(--shadow);
        }

        .stat-title {
            font-size: 0.875rem;
            color: var(--gray);
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        .stat-value {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 0.5rem;
        }

        .stat-icon {
            align-self: flex-end;
            font-size: 1.5rem;
            color: var(--gray-light);
        }

        .stat-card.primary {
            border-left: 4px solid var(--primary);
        }

        .stat-card.success {
            border-left: 4px solid var(--success);
        }

        .stat-card.warning {
            border-left: 4px solid var(--warning);
        }

        .stat-card.danger {
            border-left: 4px solid var(--danger);
        }

        /* Tables */
        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1.5rem;
        }

        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--gray-light);
        }

        th {
            background-color: var(--light);
            font-weight: 600;
            color: var(--dark);
        }

        tr:hover {
            background-color: var(--light);
        }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 0.35rem 0.75rem;
            border-radius: 1rem;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-primary {
            background-color: var(--primary-light);
            color: var(--primary-dark);
        }

        .badge-success {
            background-color: var(--success-light);
            color: #166534;
        }

        .badge-warning {
            background-color: var(--warning-light);
            color: #92400e;
        }

        .badge-danger {
            background-color: var(--danger-light);
            color: #991b1b;
        }

        /* Charts */
        .chart-container {
            position: relative;
            height: 300px;
            width: 100%;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                position: fixed;
                height: 100vh;
                z-index: 1000;
                background: white;
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .mobile-menu-toggle {
                display: block;
                position: fixed;
                top: 1rem;
                left: 1rem;
                z-index: 1001;
                background: var(--primary);
                color: white;
                width: 40px;
                height: 40px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: var(--shadow);
                border: none;
                cursor: pointer;
            }
        }

        /* Modal */
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s;
        }

        .modal.show {
            opacity: 1;
            pointer-events: auto;
        }

        .modal-content {
            background: white;
            border-radius: var(--radius);
            width: 100%;
            max-width: 500px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
        }

        .modal-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--gray-light);
        }

        .modal-title {
            font-weight: 600;
            font-size: 1.25rem;
        }

        .modal-body {
            padding: 1.5rem;
        }

        .modal-footer {
            padding: 1.5rem;
            border-top: 1px solid var(--gray-light);
            display: flex;
            justify-content: flex-end;
            gap: 0.75rem;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.75rem 1.5rem;
            border-radius: var(--radius);
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
        }

        .btn-secondary {
            background-color: var(--gray-light);
            color: var(--dark);
        }

        .btn-secondary:hover {
            background-color: var(--gray);
            color: white;
        }

        /* Utility classes */
        .text-muted {
            color: var(--gray);
        }

        .text-center {
            text-align: center;
        }

        .mt-3 {
            margin-top: 1rem;
        }

        .mb-3 {
            margin-bottom: 1rem;
        }
/* Добавьте эти стили в ваш CSS */
        .user-avatar {
            cursor: pointer;
            transition: transform 0.2s;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .user-avatar:hover {
            transform: scale(1.1);
        }
        
        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow-lg);
            padding: 0.5rem 0;
           min-width: 200px;
            z-index: 1000; /* Увеличьте z-index */
            display: none;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.2s, visibility 0.2s;
        }
        
        .dropdown-menu.show {
            display: block;
            opacity: 1;
            visibility: visible;
        }
        
        .user-menu {
            position: relative;
            display: flex;
            align-items: center;
            gap: 1rem;
            cursor: pointer;
        }

    </style>
</head>
<body>
    <!-- Mobile menu toggle -->
    <button class="mobile-menu-toggle" id="mobileMenuToggle">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <a href="<?= admin_url('index.php') ?>" class="sidebar-brand">
            <i class="fas fa-car sidebar-brand-icon"></i>
            <span class="sidebar-brand-text">VR Tuning</span>
        </a>

        <nav class="sidebar-nav">
            <div class="nav-section">Основное</div>
            <a href="<?= admin_url('index.php') ?>" class="nav-link <?= ($current_path == 'index.php' || $current_path == '') ? 'active' : '' ?>">
                <i class="fas fa-tachometer-alt"></i>
                <span>Главная</span>
            </a>

            <div class="nav-section">Управление</div>
            <a href="<?= admin_url('users/index.php') ?>" class="nav-link <?= strpos($current_path, 'users/') === 0 ? 'active' : '' ?>">
                <i class="fas fa-users"></i>
                <span>Пользователи</span>
            </a>
            <a href="<?= admin_url('tuning.php') ?>" class="nav-link <?= strpos($current_path, 'tuning.php') === 0 ? 'active' : '' ?>">
                <i class="fas fa-tools"></i>
                <span>Тюнинг услуги</span>
            </a>
            <a href="<?= admin_url('products/index.php') ?>" class="nav-link <?= strpos($current_path, 'products/') === 0 ? 'active' : '' ?>">
                <i class="fas fa-boxes"></i>
                <span>Товары</span>
            </a>
            <a href="<?= admin_url('orders/index.php') ?>" class="nav-link <?= strpos($current_path, 'orders/') === 0 ? 'active' : '' ?>">
                <i class="fas fa-shopping-cart"></i>
                <span>Заказы</span>
            </a>
        </nav>
    </div>

    <!-- Main content -->
    <div class="main-content" id="mainContent">
        <!-- Topbar -->
        <div class="topbar">
            <h1 class="topbar-title">Главная панель</h1>
            
            <div class="user-menu">
                <span class="user-name"><?= htmlspecialchars($_SESSION['username'] ?? 'Администратор') ?></span>
                <img src="https://source.unsplash.com/QAB-WJcbgJk/60x60" alt="User" class="user-avatar" id="userAvatar">
                
                <div class="dropdown-menu" id="userDropdown">
                    <div class="dropdown-divider"></div>
                    <a href="<?= admin_url('logout.php') ?>" class="dropdown-item">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Выйти</span>
                    </a>
                </div>
            </div>
        </div>