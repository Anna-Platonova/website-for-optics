<?php
require_once "functions.php";

// Проверяем авторизацию
if (!check_user()) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';
$use_temp = isset($_GET['temp']) || isset($_SESSION['temp_login']);

// Если вход по временному паролю - очищаем флаг
if (isset($_SESSION['temp_login'])) {
    unset($_SESSION['temp_login']);
}

// Проверяем, используется ли временный пароль
if (isset($_GET['temp']) && $_GET['temp'] == 1) {
    $use_temp = true;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Если используется временный пароль, проверяем его
    if ($use_temp) {
        if (checkTempPassword($user_id, $current_password)) {
            // Временный пароль верный, меняем на новый
            if (empty($new_password)) {
                $error = 'Введите новый пароль!';
            } elseif (strlen($new_password) < 4) {
                $error = 'Новый пароль должен содержать минимум 4 символа!';
            } elseif ($new_password !== $confirm_password) {
                $error = 'Новые пароли не совпадают!';
            } else {
                if (updatePassword($user_id, $new_password)) {
                    clearTempPassword($user_id);
                    $success = 'Пароль успешно изменен!';
                    header("refresh:2;url=profile.php?password_changed=1");
                } else {
                    $error = 'Ошибка при изменении пароля.';
                }
            }
        } else {
            $error = 'Неверный или истекший временный пароль!';
        }
    } else {
        // Обычная смена пароля - проверяем старый
        global $db;
        $sql = "SELECT password FROM site_users WHERE id = '$user_id'";
        $result = mysqli_query($db, $sql);
        $user = mysqli_fetch_assoc($result);
        
        if (md5($current_password) !== $user['password']) {
            $error = 'Неверный текущий пароль!';
        } elseif (empty($new_password)) {
            $error = 'Введите новый пароль!';
        } elseif (strlen($new_password) < 4) {
            $error = 'Новый пароль должен содержать минимум 4 символа!';
        } elseif ($new_password !== $confirm_password) {
            $error = 'Новые пароли не совпадают!';
        } else {
            if (updatePassword($user_id, $new_password)) {
                $success = 'Пароль успешно изменен!';
                header("refresh:2;url=profile.php?password_changed=1");
            } else {
                $error = 'Ошибка при изменении пароля.';
            }
        }
    }
}

include "top/head.php";
?>

<main class="content-wrapper">
    <div style="max-width: 450px; margin: 50px auto; background: white; border-radius: 15px; padding: 30px;">
        <h2 style="text-align: center;"><?php echo $use_temp ? 'Смена пароля (временный доступ)' : 'Смена пароля'; ?></h2>
        
        <?php if ($error): ?>
            <p style="color: red; background: #ffebee; padding: 10px; border-radius: 5px;">❌ <?php echo $error; ?></p>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <p style="color: green; background: #e8f5e9; padding: 10px; border-radius: 5px;">✅ <?php echo $success; ?></p>
        <?php endif; ?>
        
        <form method="post">
            <div style="margin-bottom: 15px;">
                <label><?php echo $use_temp ? 'Временный пароль:' : 'Текущий пароль:'; ?></label>
                <input type="password" name="current_password" required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ddd; border-radius: 5px;">
                <?php if ($use_temp): ?>
                    <small style="color: #666;">Введите временный пароль, который был отправлен на почту</small>
                <?php endif; ?>
            </div>
            
            <div style="margin-bottom: 15px;">
                <label>Новый пароль:</label>
                <input type="password" name="new_password" required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ddd; border-radius: 5px;">
            </div>
            
            <div style="margin-bottom: 20px;">
                <label>Подтвердите новый пароль:</label>
                <input type="password" name="confirm_password" required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ddd; border-radius: 5px;">
            </div>
            
            <button type="submit" style="background: #28a745; color: white; border: none; padding: 12px; width: 100%; border-radius: 5px; cursor: pointer;">
                Сохранить новый пароль
            </button>
        </form>
        
        <p style="text-align: center; margin-top: 20px;">
            <a href="profile.php">← Вернуться в личный кабинет</a>
        </p>
    </div>
</main>

<?php include "top/foot.php"; ?>