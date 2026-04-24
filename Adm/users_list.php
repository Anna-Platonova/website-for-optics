<?php
session_start();
require_once __DIR__ . '/../functions.php';

// Проверяем авторизацию и права администратора
if (!isset($_SESSION['my_inside']) || !isAdmin()) {
    header("Location: admin_login.php");
    exit;
}

global $db;
$users = getAllUsers();


?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Управление пользователями - Админ-панель</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
        }
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }
        .admin-sidebar {
            width: 280px;
            background: #2c3e50;
            color: white;
            position: fixed;
            height: 100vh;
        }
        .sidebar-header {
            padding: 25px;
            text-align: center;
            border-bottom: 1px solid #34495e;
        }
        .sidebar-nav {
            padding: 20px 0;
        }
        .sidebar-nav a {
            display: block;
            padding: 12px 25px;
            color: white;
            text-decoration: none;
        }
        .sidebar-nav a:hover, .sidebar-nav a.active {
            background: #FB3034;
        }
        .admin-main {
            flex: 1;
            margin-left: 280px;
        }
        .admin-topbar {
            background: white;
            padding: 15px 30px;
            display: flex;
            justify-content: flex-end;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .admin-content {
            padding: 30px;
        }
        .page-header {
            margin-bottom: 25px;
        }
        .data-table {
            width: 100%;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .data-table th, .data-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        .data-table th {
            background: #f8f9fa;
        }
        .role-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }
        .role-admin {
            background: #FB3034;
            color: white;
        }
        .role-user {
            background: #28a745;
            color: white;
        }
        @media (max-width: 768px) {
            .admin-sidebar { width: 70px; }
            .admin-main { margin-left: 70px; }
            .sidebar-header h2, .sidebar-header p { display: none; }
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <div class="admin-sidebar">
            <div class="sidebar-header">
                <h2>Админ-панель</h2>
                <p>Оптика доктора Цветкова</p>
            </div>
            <nav class="sidebar-nav">
                <a href="index.php">Главная</a>
                <a href="admin_register.php">Новый админ</a>
                <a href="users_list.php" class="active">Пользователи</a>
                <a href="callbacks_list.php">Заявки</a>
                <a href="../index.php">На сайт</a>
                <a href="../logout.php">Выйти</a>
            </nav>
        </div>
        
        <div class="admin-main">
            <div class="admin-topbar">
                <div>Привет, <?php echo htmlspecialchars($_SESSION['current_user']); ?>!</div>
            </div>
            
            <div class="admin-content">
                <div class="page-header">
                    <h1>Список пользователей</h1>
                    <p>Всего зарегистрированных пользователей: <?php echo count($users); ?></p>
                </div>
                
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Логин</th>
                            <th>Email</th>
                            <th>ФИО</th>
                            <th>Телефон</th>
                            <th>Роль</th>
                            <th>Дата регистрации</th>
                            <th>Последний вход</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($user['login']); ?></strong></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><?php echo htmlspecialchars($user['full_name'] ?: '-'); ?></td>
                                <td><?php echo htmlspecialchars($user['phone'] ?: '-'); ?></td>
                                <td>
                                    <span class="role-badge role-<?php echo $user['role']; ?>">
                                        <?php echo $user['role'] == 'admin' ? 'Администратор' : 'Пользователь'; ?>
                                    </span>
                                </td>
                                <td><?php echo date('d.m.Y H:i', strtotime($user['created_at'])); ?></td>
                                <td><?php echo $user['last_login'] ? date('d.m.Y H:i', strtotime($user['last_login'])) : '-'; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>