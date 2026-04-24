<?php
session_start();
require_once __DIR__ . '/functions.php';

// Проверяем авторизацию и права администратора
if (!isset($_SESSION['my_inside']) || !isAdmin()) {
    header("Location: admin_login.php");
    exit;
}

// Получаем информацию об администраторе
$user_id = $_SESSION['user_id'];
global $db;
$sql = "SELECT * FROM site_users WHERE id = $user_id";
$result = mysqli_query($db, $sql);
$admin = mysqli_fetch_assoc($result);

// Получаем статистику
$stats = [];
$stats['total_users'] = mysqli_num_rows(mysqli_query($db, "SELECT id FROM site_users"));
$stats['total_admins'] = mysqli_num_rows(mysqli_query($db, "SELECT id FROM site_users WHERE role = 'admin'"));
$stats['total_users_regular'] = $stats['total_users'] - $stats['total_admins'];
$stats['total_callbacks'] = mysqli_num_rows(mysqli_query($db, "SELECT id FROM callback_requests"));
$stats['new_callbacks'] = mysqli_num_rows(mysqli_query($db, "SELECT id FROM callback_requests WHERE status = 'new'"));
$stats['completed_callbacks'] = mysqli_num_rows(mysqli_query($db, "SELECT id FROM callback_requests WHERE status = 'completed'"));

// Получаем последние заявки
$recent_callbacks = mysqli_query($db, "SELECT * FROM callback_requests ORDER BY created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Панель администратора - Оптика</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="admin-wrapper">
        <!-- Боковое меню -->
        <div class="admin-sidebar">
            <div class="sidebar-header">
                <h2>Админ-панель</h2>
                <p>Оптика доктора Цветкова</p>
            </div>
            <nav class="sidebar-nav">
                <a href="index_adm.php">Главная</a>
                <a href="products.php">Товары</a>
                <a href="categories.php">Категории</a>
                <a href="orders.php">Заказы</a>
                <a href="admin_register.php">Новый админ</a>
                <a href="../index.php">На сайт</a>
                <a href="../logout.php">Выйти</a>
            </nav>
        </div>
        
        <!-- Основной контент -->
        <div class="admin-main">
            <div class="admin-topbar">
                <div class="admin-user">
                    <span>Привет, <?php echo htmlspecialchars($admin['full_name'] ?: $admin['login']); ?>!</span>
                    <span class="admin-badge">Администратор</span>
                </div>
            </div>
            
            <div class="admin-content">
                <h1>Панель управления</h1>
                
                <!-- Карточки статистики -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-info">
                            <div class="stat-number"><?php echo $stats['total_users']; ?></div>
                            <div class="stat-label">Всего пользователей</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        
                        <div class="stat-info">
                            <div class="stat-number"><?php echo $stats['total_admins']; ?></div>
                            <div class="stat-label">Администраторов</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        
                        <div class="stat-info">
                            <div class="stat-number"><?php echo $stats['total_users_regular']; ?></div>
                            <div class="stat-label">Обычных пользователей</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        
                        <div class="stat-info">
                            <div class="stat-number"><?php echo $stats['total_callbacks']; ?></div>
                            <div class="stat-label">Заявок на звонок</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        
                        <div class="stat-info">
                            <div class="stat-number"><?php echo $stats['new_callbacks']; ?></div>
                            <div class="stat-label">Новых заявок</div>
                        </div>
                    </div>
                    <div class="stat-card">
                    
                        <div class="stat-info">
                            <div class="stat-number"><?php echo $stats['completed_callbacks']; ?></div>
                            <div class="stat-label">Выполненных заявок</div>
                        </div>
                    </div>
                </div>
                
                <!-- Информация об администраторе -->
                <div class="info-section">
                    <h2>Информация об администраторе</h2>
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-label">Логин:</span>
                            <span class="info-value"><?php echo htmlspecialchars($admin['login']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Email:</span>
                            <span class="info-value"><?php echo htmlspecialchars($admin['email']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">ФИО:</span>
                            <span class="info-value"><?php echo htmlspecialchars($admin['full_name'] ?: 'Не указано'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Телефон:</span>
                            <span class="info-value"><?php echo htmlspecialchars($admin['phone'] ?: 'Не указан'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Дата регистрации:</span>
                            <span class="info-value"><?php echo date('d.m.Y H:i', strtotime($admin['created_at'])); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Роль:</span>
                            <span class="info-value admin-role">Администратор</span>
                        </div>
                    </div>
                </div>
                
                <!-- Последние заявки -->
                <div class="info-section">
                    <h2>Последние заявки на обратный звонок</h2>
                    <?php if (mysqli_num_rows($recent_callbacks) > 0): ?>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Имя</th>
                                    <th>Телефон</th>
                                    <th>Дата</th>
                                    <th>Статус</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($callback = mysqli_fetch_assoc($recent_callbacks)): ?>
                                    <tr>
                                        <td><?php echo $callback['id']; ?></td>
                                        <td><?php echo htmlspecialchars($callback['name']); ?></td>
                                        <td><?php echo htmlspecialchars($callback['phone']); ?></td>
                                        <td><?php echo date('d.m.Y H:i', strtotime($callback['created_at'])); ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo $callback['status']; ?>">
                                                <?php echo getStatusText($callback['status']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                        <p class="view-all"><a href="callbacks_list.php">Просмотреть все заявки →</a></p>
                    <?php else: ?>
                        <p class="empty-message">Нет заявок на обратный звонок</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>