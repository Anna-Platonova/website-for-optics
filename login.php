<?php
require_once "functions.php";

if (check_user()) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($login) && !empty($password)) {
        global $db;
        $login_safe = mysqli_real_escape_string($db, $login);
        
        // Ищем пользователя (НЕ админа)
        $sql = "SELECT * FROM site_users WHERE (login='$login_safe' OR email='$login_safe') AND role != 'admin' LIMIT 1";
        $result = mysqli_query($db, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);
            
            if ($user['password'] === md5($password)) {
                $_SESSION['my_inside'] = 1;
                $_SESSION['current_user'] = $user['login'];
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_role'] = $user['role'];
                
                header('Location: index.php');
                exit;
            } else {
                $error = 'Неверный пароль!';
            }
        } else {
            $error = 'Пользователь не найден!';
        }
    } else {
        $error = 'Заполните все поля!';
    }
}

include "top/head.php";
?>

<main class="container">
    <div class="form-card">
        <h1>Вход в систему</h1>
        
        <?php if ($error): ?>
            <div style="background: #FFEBEE; color: #C62828; padding: 12px; border-radius: 12px; margin-bottom: 20px;">
                ❌ <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Логин или Email</label>
                <input type="text" name="login" placeholder="Введите логин или email" required>
            </div>
            
            <div class="form-group">
                <label>Пароль</label>
                <input type="password" name="password" placeholder="Введите пароль" required>
            </div>
            
            <button type="submit">Войти</button>
        </form>
        
        <div style="text-align: center; margin-top: 15px;">
            <a href="forgot_password.php" style="color: #666; font-size: 14px;">Забыли пароль?</a>
        </div>
        
        <div class="links">
            <p>Нет аккаунта? <a href="register.php">Зарегистрироваться</a></p>
            <p><a href="index.php">← Вернуться на главную</a></p>
        </div>
    </div>
</main>

<?php include "top/foot.php"; ?>