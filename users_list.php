<?php
require_once "functions.php";

$login1 = check_user();
if (empty($login1)) {
    header("Location: login.php");
    exit;
}

addToHistory('Список пользователей', 'users_list.php');
include "top/head.php";

global $db;
$sql = "SELECT id, login, created_at FROM site_users ORDER BY id ASC";
$result = mysqli_query($db, $sql);
$users = [];
while ($row = mysqli_fetch_assoc($result)) {
    $users[] = $row;
}
?>

<main class="content-wrapper">
    <div style="background: white; border-radius: 10px; padding: 20px;">
        <h2>Список зарегистрированных пользователей</h2>
        <p>Всего пользователей: <strong><?php echo count($users); ?></strong></p>
        
        <?php if (empty($users)): ?>
            <p style="color: #999; text-align: center;">Пока нет зарегистрированных пользователей</p>
        <?php else: ?>
            <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
                <thead>
                    <tr style="background: #f8f9fa; border-bottom: 2px solid #dee2e6;">
                        <th style="padding: 12px; text-align: left;">ID</th>
                        <th style="padding: 12px; text-align: left;">Логин</th>
                        <th style="padding: 12px; text-align: left;">Дата регистрации</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 10px;"><?php echo $user['id']; ?></td>
                            <td style="padding: 10px;"><?php echo htmlspecialchars($user['login']); ?></td>
                            <td style="padding: 10px;"><?php echo $user['created_at']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
        
        <p style="margin-top: 20px;">
            <a href="index.php" style="color: #FB3034;">← Вернуться на главную</a>
        </p>
    </div>
</main>

<?php include "top/foot.php"; ?>