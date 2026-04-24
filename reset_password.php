<?php
require_once "functions.php";

$error = '';
$success = '';
$token = $_GET['token'] ?? '';

// Проверяем токен
$user = checkResetToken($token);

if (!$user) {
    $error = 'Неверная или истекшая ссылка для восстановления пароля.';
} else {
    $user_id = $user['id'];
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $password1 = $_POST['password1'] ?? '';
        $password2 = $_POST['password2'] ?? '';
        
        if (empty($password1)) {
            $error = 'Введите новый пароль!';
        } elseif (strlen($password1) < 4) {
            $error = 'Пароль должен содержать минимум 4 символа!';
        } elseif ($password1 !== $password2) {
            $error = 'Пароли не совпадают!';
        } else {
            // Обновляем пароль
            if (updatePassword($user_id, $password1)) {
                // Очищаем токен
                clearResetToken($user_id);
                $success = 'Пароль успешно изменен! Теперь вы можете войти.';
                header("refresh:2;url=login.php");
            } else {
                $error = 'Ошибка при изменении пароля. Попробуйте позже.';
            }
        }
    }
}

include "top/head.php";
?>

<main class="content-wrapper">
    <div style="max-width: 450px; margin: 50px auto; background: white; border-radius: 15px; padding: 30px;">
        <h2 style="text-align: center;">Сброс пароля</h2>
        
        <?php if ($error): ?>
            <p style="color: red; background: #ffebee; padding: 10px; border-radius: 5px;">❌ <?php echo $error; ?></p>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <p style="color: green; background: #e8f5e9; padding: 10px; border-radius: 5px;">✅ <?php echo $success; ?></p>
        <?php endif; ?>
        
        <?php if (!$error && !$success): ?>
            <form method="post">
                <div style="margin-bottom: 15px;">
                    <label>Новый пароль:</label>
                    <input type="password" name="password1" required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                <div style="margin-bottom: 20px;">
                    <label>Подтвердите пароль:</label>
                    <input type="password" name="password2" required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                <button type="submit" style="background: #28a745; color: white; border: none; padding: 12px; width: 100%; border-radius: 5px; cursor: pointer;">Сохранить новый пароль</button>
            </form>
        <?php endif; ?>
        
        <p style="text-align: center; margin-top: 20px;">
            <a href="login.php">← Вернуться к входу</a>
        </p>
    </div>
</main>

<?php include "top/foot.php"; ?>