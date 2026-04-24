<?php
require_once "functions.php";

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email'] ?? '');
    
    if (empty($email)) {
        $error = 'Введите email!';
    } else {
        global $db;
        $email_safe = mysqli_real_escape_string($db, $email);
        
        $sql = "SELECT id, login FROM site_users WHERE email = '$email_safe' LIMIT 1";
        $result = mysqli_query($db, $sql);
        
        if (mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);
            $token = bin2hex(random_bytes(50));
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            mysqli_query($db, "UPDATE site_users SET reset_token = '$token', reset_expires = '$expires' WHERE id = {$user['id']}");
            
            $resetLink = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']) . "/reset_password.php?token=" . $token;
            $success = "Ссылка для восстановления пароля отправлена на email: $email";
        } else {
            $error = 'Пользователь с таким email не найден!';
        }
    }
}

include "top/head.php";
?>



<main class="content-wrapper">
    <div class="forgot-container">
        <h2>Восстановление пароля</h2>
        <p style="text-align: center; margin-bottom: 25px;">Введите ваш email, мы отправим ссылку для сброса пароля</p>
        
        <?php if ($error): ?>
            <div class="error">❌ <?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success">✅ <?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <input type="email" name="email" placeholder="Ваш email" required>
            </div>
            <button type="submit">Отправить ссылку</button>
        </form>
        
        <p style="text-align: center; margin-top: 20px;">
            <a href="login.php">← Вернуться к входу</a>
        </p>
    </div>
</main>

<?php include "top/foot.php"; ?>