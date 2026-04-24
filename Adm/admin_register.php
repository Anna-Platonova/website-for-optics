<?php
session_start();
require_once __DIR__ . '/functions.php';

// Доступ только для существующих администраторов
if (!isset($_SESSION['my_inside']) || !isAdmin()) {
    header("Location: admin_login.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login = trim($_POST['login'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $full_name = trim($_POST['full_name'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Валидация
    if (empty($login)) {
        $error = 'Введите логин!';
    } elseif (strlen($login) < 3) {
        $error = 'Логин должен содержать минимум 3 символа!';
    } elseif (!isLoginUnique($login)) {
        $error = 'Пользователь с таким логином уже существует!';
    } elseif (empty($email)) {
        $error = 'Введите email!';
    } elseif (!isValidEmail($email)) {
        $error = 'Введите корректный email!';
    } elseif (!isEmailUnique($email)) {
        $error = 'Пользователь с таким email уже существует!';
    } elseif (empty($password)) {
        $error = 'Введите пароль!';
    } elseif (strlen($password) < 4) {
        $error = 'Пароль должен содержать минимум 4 символа!';
    } elseif ($password !== $confirm_password) {
        $error = 'Пароли не совпадают!';
    } else {
        global $db;
        $login_safe = mysqli_real_escape_string($db, $login);
        $email_safe = mysqli_real_escape_string($db, $email);
        $phone_safe = mysqli_real_escape_string($db, $phone);
        $name_safe = mysqli_real_escape_string($db, $full_name);
        $hashed_password = md5($password);
        
        // Роль автоматически устанавливается как 'admin'
        $sql = "INSERT INTO site_users (login, email, phone, full_name, password, role, created_at) 
                VALUES ('$login_safe', '$email_safe', '$phone_safe', '$name_safe', '$hashed_password', 'admin', NOW())";
        
        if (mysqli_query($db, $sql)) {
            $success = 'Новый администратор успешно зарегистрирован!';
        } else {
            $error = 'Ошибка: ' . mysqli_error($db);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация администратора - Оптика</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="admin-container">
        <div class="admin-card">
            <div class="admin-header">
                <h1>Регистрация администратора</h1>
                <p>Создание нового администратора системы</p>
            </div>
            
            <?php if ($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Логин *</label>
                    <input type="text" name="login" value="<?php echo htmlspecialchars($_POST['login'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label>ФИО</label>
                    <input type="text" name="full_name" value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label>Телефон</label>
                    <input type="text" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label>Пароль *</label>
                    <input type="password" name="password" required>
                </div>
                
                <div class="form-group">
                    <label>Подтверждение пароля *</label>
                    <input type="password" name="confirm_password" required>
                </div>
                
                <button type="submit">Зарегистрировать администратора</button>
            </form>
            
            <p class="links">
                <a href="index_adm.php">← Вернуться в панель управления</a>
            </p>
        </div>
    </div>
</body>
</html>