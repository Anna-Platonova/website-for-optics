<?php
// register.php - Регистрация пользователя
require_once "functions.php";

// Если уже авторизован - редирект на главную
if (check_user()) {
    header('Location: index.php');
    exit;
}

$sql_insert = "INSERT INTO site_users (login, email, phone, address, full_name, password, role, created_at) 
               VALUES ('l_safe', 'e_safe', 'p_safe', 'a_safe', 'f_safe', 'hashed_password', 'user', NOW())";
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login = trim($_POST['login'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $full_name = trim($_POST['full_name'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Валидация
    if (empty($login) || empty($email) || empty($password)) {
        $error = 'Заполните все обязательные поля!';
    } elseif (strlen($login) < 3) {
        $error = 'Логин должен содержать минимум 3 символа!';
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $login)) {
        $error = 'Логин может содержать только буквы, цифры и знак подчеркивания!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Введите корректный email!';
    } elseif (strlen($password) < 6) {
        $error = 'Пароль должен содержать минимум 6 символов!';
    } elseif ($password !== $confirm_password) {
        $error = 'Пароли не совпадают!';
    } else {
        global $db;
        
        // Проверка уникальности логина
        $check_login = mysqli_query($db, "SELECT id FROM site_users WHERE login = '$login'");
        if (mysqli_num_rows($check_login) > 0) {
            $error = 'Пользователь с таким логином уже существует!';
        } else {
            // Проверка уникальности email
            $check_email = mysqli_query($db, "SELECT id FROM site_users WHERE email = '$email'");
            if (mysqli_num_rows($check_email) > 0) {
                $error = 'Пользователь с таким email уже существует!';
            } else {
                $hashed_password = md5($password);
                $sql = "INSERT INTO site_users (login, email, phone, address, full_name, password, role, created_at) 
                        VALUES ('$login', '$email', '$phone', '$address', '$full_name', '$hashed_password', 'user', NOW())";
                
                if (mysqli_query($db, $sql)) {
                    $user_id = mysqli_insert_id($db);
                    $_SESSION['my_inside'] = 1;
                    $_SESSION['current_user'] = $login;
                    $_SESSION['user_id'] = $user_id;
                    $_SESSION['user_role'] = 'user';
                    
                    $success = 'Регистрация прошла успешно!';
                    header("refresh:2;url=index.php");
                } else {
                    $error = 'Ошибка при регистрации: ' . mysqli_error($db);
                }
            }
        }
    }
}

include "top/head.php";
?>



<main class="content-wrapper">
    <div class="register-container">
        <h2>📝 Регистрация</h2>
        
        <?php if ($error): ?>
            <div class="error">❌ <?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success">✅ <?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label class="required">Логин</label>
                <input type="text" name="login" value="<?php echo htmlspecialchars($_POST['login'] ?? ''); ?>" required>
                <small style="color: #666;">Только буквы, цифры и _ (от 3 символов)</small>
            </div>
            
            <div class="form-group">
                <label class="required">Email</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
            </div>
            
            <div class="row">
                <div class="form-group">
                    <label>ФИО</label>
                    <input type="text" name="full_name" value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Телефон</label>
                    <input type="tel" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>" placeholder="+7 (999) 123-45-67">
                </div>
            </div>
            
            <div class="form-group">
                <label>Адрес</label>
                <textarea name="address" rows="2"><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>
            </div>
            
            <div class="row">
                <div class="form-group">
                    <label class="required">Пароль</label>
                    <input type="password" name="password" required>
                    <small style="color: #666;">Минимум 6 символов</small>
                </div>
                <div class="form-group">
                    <label class="required">Подтверждение пароля</label>
                    <input type="password" name="confirm_password" required>
                </div>
            </div>
            
            <button type="submit">Зарегистрироваться</button>
        </form>
        
        <div class="links">
            <p>Уже есть аккаунт? <a href="login.php">Войти</a></p>
            <p><a href="index.php">← Вернуться на главную</a></p>
        </div>
    </div>
</main>

<?php include "top/foot.php"; ?>