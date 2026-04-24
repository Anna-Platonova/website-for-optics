<?php
session_start();
require_once __DIR__ . '/../functions.php';

// Проверяем авторизацию и права администратора
if (!isset($_SESSION['my_inside']) || !isAdmin()) {
    header("Location: admin_login.php");
    exit;
}

global $db;
$admin_id = $_SESSION['user_id'];

// Обработка обновления статуса и примечания
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_request'])) {
        $request_id = (int)$_POST['request_id'];
        $status = mysqli_real_escape_string($db, $_POST['status']);
        $note = mysqli_real_escape_string($db, $_POST['note']);
        
        $update_sql = "UPDATE callback_requests 
                       SET status = '$status', 
                           note = '$note', 
                           processed_by = $admin_id, 
                           processed_at = NOW(), 
                           updated_at = NOW() 
                       WHERE id = $request_id";
        mysqli_query($db, $update_sql);
    }
    
    // Массовое обновление статусов
    if (isset($_POST['bulk_update']) && isset($_POST['selected_requests'])) {
        $selected = $_POST['selected_requests'];
        $bulk_status = mysqli_real_escape_string($db, $_POST['bulk_status']);
        
        if (!empty($selected)) {
            $ids = implode(',', array_map('intval', $selected));
            $update_sql = "UPDATE callback_requests 
                           SET status = '$bulk_status', 
                               processed_by = $admin_id, 
                               processed_at = NOW(), 
                               updated_at = NOW() 
                           WHERE id IN ($ids)";
            mysqli_query($db, $update_sql);
        }
    }
}

// Параметры сортировки и фильтрации
$sort_by = $_GET['sort'] ?? 'id';
$sort_order = $_GET['order'] ?? 'DESC';
$status_filter = $_GET['status'] ?? 'all';

// Разрешенные поля для сортировки
$allowed_sort = ['id', 'created_at', 'status', 'name', 'phone'];
if (!in_array($sort_by, $allowed_sort)) {
    $sort_by = 'id';
}
$sort_order = ($sort_order === 'ASC') ? 'ASC' : 'DESC';

// Формируем запрос для получения информации о пользователе
$sql = "SELECT cr.*, 
               su.login as user_login, 
               su.full_name as user_full_name,
               su.email as user_email,
               su.phone as user_phone,
               op.login as operator_login,
               op.full_name as operator_name
        FROM callback_requests cr 
        LEFT JOIN site_users su ON cr.user_id = su.id 
        LEFT JOIN site_users op ON cr.processed_by = op.id";

// Добавляем фильтр по статусу
if ($status_filter !== 'all') {
    $status_filter_safe = mysqli_real_escape_string($db, $status_filter);
    $sql .= " WHERE cr.status = '$status_filter_safe'";
}

$sql .= " ORDER BY cr.$sort_by $sort_order";
$result = mysqli_query($db, $sql);

// Получаем статистику по статусам для фильтра
$stats_sql = "SELECT status, COUNT(*) as count FROM callback_requests GROUP BY status";
$stats_result = mysqli_query($db, $stats_sql);
$status_stats = [];
while ($row = mysqli_fetch_assoc($stats_result)) {
    $status_stats[$row['status']] = $row['count'];
}
$total_requests = array_sum($status_stats);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Управление заявками - Админ-панель</title>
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
            overflow-y: auto;
        }
        
        .sidebar-header {
            padding: 25px;
            text-align: center;
            border-bottom: 1px solid #34495e;
        }
        
        .sidebar-header h2 {
            margin-bottom: 5px;
        }
        
        .sidebar-nav {
            padding: 20px 0;
        }
        
        .sidebar-nav a {
            display: block;
            padding: 12px 25px;
            color: white;
            text-decoration: none;
            transition: background 0.3s;
        }
        
        .sidebar-nav a:hover {
            background: #34495e;
        }
        
        .sidebar-nav a.active {
            background: #FB3034;
        }
        
        .admin-main {
            flex: 1;
            margin-left: 280px;
        }
        
        .admin-topbar {
            background: white;
            padding: 15px 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .admin-user {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .admin-badge {
            background: #FB3034;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
        }
        
        .admin-content {
            padding: 30px;
        }
        
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .page-header h1 {
            color: #333;
        }
        
        /* Фильтры и сортировка */
        .filters-bar {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 25px;
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            align-items: center;
            justify-content: space-between;
        }
        
        .filter-group {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .filter-group label {
            font-weight: bold;
            color: #555;
        }
        
        .filter-select, .sort-select {
            padding: 8px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background: white;
            cursor: pointer;
        }
        
        .status-filter {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .status-filter-btn {
            padding: 6px 15px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s;
        }
        
        .status-filter-btn.all {
            background: #6c757d;
            color: white;
        }
        
        .status-filter-btn.new {
            background: #ff9800;
            color: white;
        }
        
        .status-filter-btn.in_progress {
            background: #2196f3;
            color: white;
        }
        
        .status-filter-btn.completed {
            background: #4caf50;
            color: white;
        }
        
        .status-filter-btn.cancelled {
            background: #f44336;
            color: white;
        }
        
        .status-filter-btn.active {
            box-shadow: 0 0 0 2px #333;
            transform: scale(1.05);
        }
        
        /* Таблица */
        .table-container {
            background: white;
            border-radius: 10px;
            overflow-x: auto;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .data-table th,
        .data-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        .data-table th {
            background: #f8f9fa;
            font-weight: bold;
            cursor: pointer;
            user-select: none;
        }
        
        .data-table th:hover {
            background: #e9ecef;
        }
        
        .data-table th a {
            color: #333;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .data-table tr:hover {
            background: #f8f9fa;
        }
        
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }
        
        .status-new { background: #fff3e0; color: #ff9800; }
        .status-in_progress { background: #e3f2fd; color: #2196f3; }
        .status-completed { background: #e8f5e9; color: #4caf50; }
        .status-cancelled { background: #ffebee; color: #f44336; }
        
        .user-info {
            display: flex;
            flex-direction: column;
        }
        
        .user-name {
            font-weight: bold;
            color: #333;
        }
        
        .user-login {
            font-size: 12px;
            color: #999;
        }
        
        .operator-info {
            font-size: 12px;
            color: #666;
        }
        
        .action-form {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .status-select {
            padding: 6px 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 12px;
        }
        
        .note-input {
            padding: 6px 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            width: 150px;
            font-size: 12px;
        }
        
        .update-btn {
            background: #28a745;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
        }
        
        .update-btn:hover {
            background: #218838;
        }
        
        .checkbox-col {
            width: 30px;
            text-align: center;
        }
        
        .bulk-actions {
            background: white;
            border-radius: 10px;
            padding: 15px 20px;
            margin-bottom: 20px;
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .bulk-actions select, .bulk-actions button {
            padding: 8px 15px;
        }
        
        .btn-primary {
            background: #FB3034;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 5px;
            cursor: pointer;
        }
        
        .empty-message {
            text-align: center;
            padding: 50px;
            color: #999;
        }
        
        .stats-info {
            display: flex;
            gap: 20px;
            align-items: center;
            font-size: 14px;
        }
        
        .stats-info span {
            font-weight: bold;
            color: #FB3034;
        }
        
        @media (max-width: 768px) {
            .admin-sidebar {
                width: 70px;
            }
            .admin-main {
                margin-left: 70px;
            }
            .sidebar-header h2,
            .sidebar-header p {
                display: none;
            }
            .action-form {
                flex-direction: column;
            }
        }
    </style>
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
                <a href="admin_register.php">Новый админ</a>
                <a href="users_list.php">Пользователи</a>
                <a href="callbacks_list.php" class="active">Заявки</a>
                <a href="../index.php">На сайт</a>
                <a href="../logout.php" class="logout-link">Выйти</a>
            </nav>
        </div>
        
        <!-- Основной контент -->
        <div class="admin-main">
            <div class="admin-topbar">
                <div class="stats-info">
                    Всего заявок: <span><?php echo $total_requests; ?></span>
                    Новых: <span><?php echo $status_stats['new'] ?? 0; ?></span>
                    В работе: <span><?php echo $status_stats['in_progress'] ?? 0; ?></span>
                    Выполнено: <span><?php echo $status_stats['completed'] ?? 0; ?></span>
                    Отменено: <span><?php echo $status_stats['cancelled'] ?? 0; ?></span>
                </div>
                <div class="admin-user">
                    <span>Привет, <?php echo htmlspecialchars($_SESSION['current_user']); ?>!</span>
                    <span class="admin-badge">Администратор</span>
                </div>
            </div>
            
            <div class="admin-content">
                <div class="page-header">
                    <h1>Управление заявками на обратный звонок</h1>
                </div>
                
                <!-- Фильтры по статусу -->
                <div class="filters-bar">
                    <div class="status-filter">
                        <a href="?status=all&sort=<?php echo $sort_by; ?>&order=<?php echo $sort_order; ?>" 
                           class="status-filter-btn all <?php echo $status_filter == 'all' ? 'active' : ''; ?>">
                            Все (<?php echo $total_requests; ?>)
                        </a>
                        <a href="?status=new&sort=<?php echo $sort_by; ?>&order=<?php echo $sort_order; ?>" 
                           class="status-filter-btn new <?php echo $status_filter == 'new' ? 'active' : ''; ?>">
                            Новые (<?php echo $status_stats['new'] ?? 0; ?>)
                        </a>
                        <a href="?status=in_progress&sort=<?php echo $sort_by; ?>&order=<?php echo $sort_order; ?>" 
                           class="status-filter-btn in_progress <?php echo $status_filter == 'in_progress' ? 'active' : ''; ?>">
                            В обработке (<?php echo $status_stats['in_progress'] ?? 0; ?>)
                        </a>
                        <a href="?status=completed&sort=<?php echo $sort_by; ?>&order=<?php echo $sort_order; ?>" 
                           class="status-filter-btn completed <?php echo $status_filter == 'completed' ? 'active' : ''; ?>">
                            Выполненные (<?php echo $status_stats['completed'] ?? 0; ?>)
                        </a>
                        <a href="?status=cancelled&sort=<?php echo $sort_by; ?>&order=<?php echo $sort_order; ?>" 
                           class="status-filter-btn cancelled <?php echo $status_filter == 'cancelled' ? 'active' : ''; ?>">
                            Отмененные (<?php echo $status_stats['cancelled'] ?? 0; ?>)
                        </a>
                    </div>
                    
                    <div class="filter-group">
                        <label>Сортировка:</label>
                        <select class="sort-select" onchange="window.location.href='?status=<?php echo $status_filter; ?>&sort='+this.value+'&order=<?php echo $sort_order; ?>'">
                            <option value="id" <?php echo $sort_by == 'id' ? 'selected' : ''; ?>>По ID</option>
                            <option value="created_at" <?php echo $sort_by == 'created_at' ? 'selected' : ''; ?>>По дате</option>
                            <option value="status" <?php echo $sort_by == 'status' ? 'selected' : ''; ?>>По статусу</option>
                            <option value="name" <?php echo $sort_by == 'name' ? 'selected' : ''; ?>>По имени</option>
                            <option value="phone" <?php echo $sort_by == 'phone' ? 'selected' : ''; ?>>По телефону</option>
                        </select>
                        <button class="btn-primary" onclick="window.location.href='?status=<?php echo $status_filter; ?>&sort=<?php echo $sort_by; ?>&order=<?php echo ($sort_order == 'DESC') ? 'ASC' : 'DESC'; ?>'">
                            <?php echo $sort_order == 'DESC' ? '⬇ По убыванию' : '⬆ По возрастанию'; ?>
                        </button>
                    </div>
                </div>
                
                <!-- Массовые действия -->
                <form method="POST" id="bulkForm">
                    <div class="bulk-actions">
                        <span>Выберите заявки:</span>
                        <button type="button" onclick="selectAll()">Выбрать все</button>
                        <button type="button" onclick="deselectAll()">Снять все</button>
                        <select name="bulk_status">
                            <option value="">Изменить статус на...</option>
                            <option value="new">Новая</option>
                            <option value="in_progress">В обработке</option>
                            <option value="completed">Выполнена</option>
                            <option value="cancelled">Отменена</option>
                        </select>
                        <button type="submit" name="bulk_update" class="update-btn">Применить к выбранным</button>
                    </div>
                    
                    <div class="table-container">
                        <?php if (mysqli_num_rows($result) > 0): ?>
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th class="checkbox-col"><input type="checkbox" id="selectAllCheckbox" onclick="toggleSelectAll()"></th>
                                        <th><a href="?status=<?php echo $status_filter; ?>&sort=id&order=<?php echo $sort_by == 'id' && $sort_order == 'ASC' ? 'DESC' : 'ASC'; ?>">ID <?php echo $sort_by == 'id' ? ($sort_order == 'ASC' ? '↑' : '↓') : ''; ?></a></th>
                                        <th>Пользователь</th>
                                        <th><a href="?status=<?php echo $status_filter; ?>&sort=name&order=<?php echo $sort_by == 'name' && $sort_order == 'ASC' ? 'DESC' : 'ASC'; ?>">ФИО / Имя <?php echo $sort_by == 'name' ? ($sort_order == 'ASC' ? '↑' : '↓') : ''; ?></a></th>
                                        <th><a href="?status=<?php echo $status_filter; ?>&sort=phone&order=<?php echo $sort_by == 'phone' && $sort_order == 'ASC' ? 'DESC' : 'ASC'; ?>">Телефон <?php echo $sort_by == 'phone' ? ($sort_order == 'ASC' ? '↑' : '↓') : ''; ?></a></th>
                                        <th>Комментарий</th>
                                        <th>Желаемое время</th>
                                        <th><a href="?status=<?php echo $status_filter; ?>&sort=created_at&order=<?php echo $sort_by == 'created_at' && $sort_order == 'ASC' ? 'DESC' : 'ASC'; ?>">Дата заявки <?php echo $sort_by == 'created_at' ? ($sort_order == 'ASC' ? '↑' : '↓') : ''; ?></a></th>
                                        <th><a href="?status=<?php echo $status_filter; ?>&sort=status&order=<?php echo $sort_by == 'status' && $sort_order == 'ASC' ? 'DESC' : 'ASC'; ?>">Статус <?php echo $sort_by == 'status' ? ($sort_order == 'ASC' ? '↑' : '↓') : ''; ?></a></th>
                                        <th>Примечание</th>
                                        <th>Обработал</th>
                                        <th>Действия</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                        <tr>
                                            <td class="checkbox-col"><input type="checkbox" name="selected_requests[]" value="<?php echo $row['id']; ?>" class="request-checkbox"></td>
                                            <td><?php echo $row['id']; ?></td>
                                            <td>
                                                <div class="user-info">
                                                    <span class="user-name"><?php echo htmlspecialchars($row['user_full_name'] ?: 'Не указано'); ?></span>
                                                    <span class="user-login">Логин: <?php echo htmlspecialchars($row['user_login']); ?></span>
                                                    <span class="user-login">Email: <?php echo htmlspecialchars($row['user_email']); ?></span>
                                                </div>
                                            </td>
                                            <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                            <td style="max-width: 200px;"><?php echo nl2br(htmlspecialchars($row['comment'] ?: '-')); ?></td>
                                            <td><?php echo htmlspecialchars($row['preferred_time'] ?: 'Не указано'); ?></td>
                                            <td><?php echo date('d.m.Y H:i', strtotime($row['created_at'])); ?></td>
                                            <td>
                                                <span class="status-badge status-<?php echo $row['status']; ?>">
                                                    <?php echo getStatusText($row['status']); ?>
                                                </span>
                                            </td>
                                            <td style="max-width: 200px;"><?php echo nl2br(htmlspecialchars($row['note'] ?: '-')); ?></td>
                                            <td>
                                                <?php if ($row['operator_name']): ?>
                                                    <span class="operator-info"><?php echo htmlspecialchars($row['operator_name']); ?></span>
                                                    <br><small><?php echo $row['processed_at'] ? date('d.m.Y H:i', strtotime($row['processed_at'])) : ''; ?></small>
                                                <?php else: ?>
                                                    <span class="operator-info">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <form method="POST" style="display: inline-block;">
                                                    <input type="hidden" name="request_id" value="<?php echo $row['id']; ?>">
                                                    <select name="status" class="status-select">
                                                        <option value="new" <?php echo $row['status'] == 'new' ? 'selected' : ''; ?>>Новая</option>
                                                        <option value="in_progress" <?php echo $row['status'] == 'in_progress' ? 'selected' : ''; ?>>В обработке</option>
                                                        <option value="completed" <?php echo $row['status'] == 'completed' ? 'selected' : ''; ?>>Выполнена</option>
                                                        <option value="cancelled" <?php echo $row['status'] == 'cancelled' ? 'selected' : ''; ?>>Отменена</option>
                                                    </select>
                                                    <input type="text" name="note" class="note-input" placeholder="Примечание..." value="<?php echo htmlspecialchars($row['note']); ?>">
                                                    <button type="submit" name="update_request" class="update-btn">Сохранить</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="empty-message">
                                <p>Нет заявок на обратный звонок</p>
                                <p style="font-size: 14px;">Заявки появятся здесь после того, как пользователи оставят запросы</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        function toggleSelectAll() {
            var checkboxes = document.getElementsByClassName('request-checkbox');
            var selectAll = document.getElementById('selectAllCheckbox');
            for (var i = 0; i < checkboxes.length; i++) {
                checkboxes[i].checked = selectAll.checked;
            }
        }
        
        function selectAll() {
            var checkboxes = document.getElementsByClassName('request-checkbox');
            for (var i = 0; i < checkboxes.length; i++) {
                checkboxes[i].checked = true;
            }
        }
        
        function deselectAll() {
            var checkboxes = document.getElementsByClassName('request-checkbox');
            for (var i = 0; i < checkboxes.length; i++) {
                checkboxes[i].checked = false;
            }
        }
    </script>
</body>
</html>