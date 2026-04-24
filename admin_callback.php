<?php
session_start();
require_once __DIR__ . '/../functions.php';

// Проверяем авторизацию и права админа
if (!check_user()) {
    header("Location: login.php");
    exit;
}

// Проверяем, является ли пользователь админом
global $db;
$user_id = $_SESSION['user_id'];
$sql = "SELECT role FROM site_users WHERE id = $user_id";
$result = mysqli_query($db, $sql);
$user = mysqli_fetch_assoc($result);

if ($user['role'] != 'admin') {
    header("Location: index.php");
    exit;
}

// Обработка изменения статуса и примечания
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_request'])) {
    $request_id = (int)$_POST['request_id'];
    $status = mysqli_real_escape_string($db, $_POST['status']);
    $note = mysqli_real_escape_string($db, $_POST['note']);
    
    $update_sql = "UPDATE callback_requests SET status = '$status', note = '$note', updated_at = NOW() WHERE id = $request_id";
    mysqli_query($db, $update_sql);
}

// Получаем все заявки
$requests_sql = "SELECT cr.*, su.login as user_login, su.email as user_email 
                 FROM callback_requests cr 
                 LEFT JOIN site_users su ON cr.user_id = su.id 
                 ORDER BY cr.created_at DESC";
$requests_result = mysqli_query($db, $requests_sql);

include "top/head.php";
?>

<main class="content-wrapper">
    <style>
        .admin-container {
            background: white;
            border-radius: 15px;
            padding: 25px;
        }
        .admin-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .admin-header h2 {
            color: #FB3034;
        }
        .requests-table {
            width: 100%;
            border-collapse: collapse;
        }
        .requests-table th {
            background: #f8f9fa;
            padding: 12px;
            text-align: left;
            border-bottom: 2px solid #dee2e6;
        }
        .requests-table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            vertical-align: top;
        }
        .requests-table tr:hover {
            background: #f8f9fa;
        }
        .status-select {
            padding: 5px 10px;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        .note-input {
            width: 200px;
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .update-btn {
            background: #28a745;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
        }
        .badge {
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        @media (max-width: 768px) {
            .requests-table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>

    <div class="admin-container">
        <div class="admin-header">
            <h2>Управление заявками на обратный звонок</h2>
            <p>Всего заявок: <?php echo mysqli_num_rows($requests_result); ?></p>
        </div>
        
        <table class="requests-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Пользователь</th>
                    <th>Телефон</th>
                    <th>Имя</th>
                    <th>Время</th>
                    <th>Комментарий</th>
                    <th>Статус</th>
                    <th>Примечание</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($request = mysqli_fetch_assoc($requests_result)): ?>
                    <form method="POST">
                        <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>">
                        <tr>
                            <td><?php echo $request['id']; ?></td>
                            <td>
                                <?php echo htmlspecialchars($request['user_login']); ?><br>
                                <small><?php echo htmlspecialchars($request['user_email']); ?></small>
                            </td>
                            <td><?php echo htmlspecialchars($request['phone']); ?></td>
                            <td><?php echo htmlspecialchars($request['name']); ?></td>
                            <td>
                                <?php echo date('d.m.Y H:i', strtotime($request['created_at'])); ?>
                                <?php if ($request['preferred_time']): ?>
                                    <br><small>Желаемое: <?php echo $request['preferred_time']; ?></small>
                                <?php endif; ?>
                            </td>
                            <td style="max-width: 200px;"><?php echo nl2br(htmlspecialchars($request['comment'])); ?></td>
                            <td>
                                <select name="status" class="status-select">
                                    <option value="new" <?php echo $request['status'] == 'new' ? 'selected' : ''; ?>>Новая</option>
                                    <option value="in_progress" <?php echo $request['status'] == 'in_progress' ? 'selected' : ''; ?>>В обработке</option>
                                    <option value="completed" <?php echo $request['status'] == 'completed' ? 'selected' : ''; ?>>Выполнена</option>
                                    <option value="cancelled" <?php echo $request['status'] == 'cancelled' ? 'selected' : ''; ?>>Отменена</option>
                                </select>
                            </td>
                            <td>
                                <input type="text" name="note" class="note-input" value="<?php echo htmlspecialchars($request['note']); ?>" placeholder="Примечание...">
                            </td>
                            <td>
                                <button type="submit" name="update_request" class="update-btn">Обновить</button>
                            </td>
                        </tr>
                    </form>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</main>

<?php include "top/foot.php"; ?>