<?php
require_once "functions.php";

// Проверяем авторизацию
if (!check_user()) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Получаем данные пользователя из БД
global $db;
$sql = "SELECT * FROM site_users WHERE id = '$user_id'";
$result = mysqli_query($db, $sql);
$user = mysqli_fetch_assoc($result);

include "top/head.php";
?>



<main class="content-wrapper">
    <div class="profile-container">
        <div class="profile-header">
            
            <h1><?php echo htmlspecialchars($user['full_name'] ?: $user['login']); ?></h1>
            <p>Личный кабинет</p>
        </div>
        
        <div class="profile-content">
            <div class="info-group">
                <h3>Личная информация</h3>
                <div class="info-row">
                    <div class="info-label">Логин:</div>
                    <div class="info-value"><?php echo htmlspecialchars($user['login']); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Email:</div>
                    <div class="info-value"><?php echo htmlspecialchars($user['email']); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">ФИО:</div>
                    <div class="info-value"><?php echo htmlspecialchars($user['full_name'] ?: 'Не указано'); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Телефон:</div>
                    <div class="info-value"><?php echo htmlspecialchars($user['phone'] ?: 'Не указан'); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Адрес:</div>
                    <div class="info-value"><?php echo nl2br(htmlspecialchars($user['address'] ?: 'Не указан')); ?></div>
                </div>
            </div>
            
            <div class="info-group">
                <h3>Активность</h3>
                <div class="info-row">
                    <div class="info-label">Дата регистрации:</div>
                    <div class="info-value"><?php echo date('d.m.Y H:i', strtotime($user['created_at'])); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Статус:</div>
                    <div class="info-value"><?php echo $user['role'] == 'admin' ? 'Администратор' : 'Пользователь'; ?></div>
                </div>
            </div>
            
            <div class="btn-group">
                <a href="change_password.php" class="btn btn-primary">Сменить пароль</a>
                <a href="temp_password.php" class="btn btn-warning">Временный пароль</a>
                <a href="../shop/orders.php" class="btn btn-secondary">Мои заказы</a>
                <a href="../index.php" class="btn btn-secondary">На главную</a>
                <a href="../logout.php" class="btn btn-danger">Выйти</a>
            </div>
        </div>
    </div>
</main>

<?php include "top/foot.php"; ?>