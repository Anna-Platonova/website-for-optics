<?php
require_once "functions.php";

// Проверяем авторизацию
if (!check_user()) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$temp_password = '';
$success = '';

// Получаем email пользователя
global $db;
$sql = "SELECT email, login FROM site_users WHERE id = '$user_id'";
$result = mysqli_query($db, $sql);
$user = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Генерируем временный пароль
    $temp_password = saveTempPassword($user_id);
    
    if ($temp_password) {
        // Отправляем письмо с временным паролем
        $subject = "Временный пароль - Оптика доктора Цветкова";
        $message = "
        <html>
        <head>
            <title>Временный пароль</title>
        </head>
        <body>
            <h2>Здравствуйте, {$user['login']}!</h2>
            <p>Вы запросили временный пароль для входа на сайт Оптика доктора Цветкова.</p>
            <p><strong>Ваш временный пароль:</strong> <span style='font-size: 24px; font-family: monospace; background: #f0f0f0; padding: 5px 10px;'>$temp_password</span></p>
            <p>Этот пароль действителен в течение 30 минут.</p>
            <p>После входа с временным паролем вы будете перенаправлены на страницу смены пароля.</p>
            <hr>
            <p>С уважением,<br>Оптика доктора Цветкова</p>
        </body>
        </html>
        ";
        
        sendEmail($user['email'], $subject, $message);
        $success = 'Временный пароль отправлен на вашу почту! Проверьте email.';
        
        // Также показываем на экране (для тестирования)
        // В реальном проекте лучше показывать только на почте
    } else {
        $error = 'Ошибка при генерации временного пароля.';
    }
}

include "top/head.php";
?>

<main class="content-wrapper">
    <div style="max-width: 500px; margin: 50px auto; background: white; border-radius: 15px; padding: 30px;">
        <h2 style="text-align: center;">Временный пароль</h2>
        
        <?php if ($success): ?>
            <div class="temp-password-box">
                <p>✅ <?php echo $success; ?></p>
                <p style="margin-top: 15px; font-size: 14px; color: #666;">
                    Временный пароль также показан ниже:
                </p>
                <div class="temp-password"><?php echo $temp_password; ?></div>
            </div>
        <?php endif; ?>
        
        <form method="post">
            <p style="margin-bottom: 20px; color: #666;">
                Нажмите кнопку ниже, чтобы получить временный пароль. 
                Он будет отправлен на вашу почту и действителен 30 минут.
            </p>
            <button type="submit" style="background: #ffc107; color: #333; border: none; padding: 12px; width: 100%; border-radius: 5px; cursor: pointer; font-weight: bold;">
                Получить временный пароль
            </button>
        </form>
        
        <p style="text-align: center; margin-top: 20px;">
            <a href="profile.php">← Вернуться в личный кабинет</a>
        </p>
    </div>
</main>

<?php include "top/foot.php"; ?>