<?php
session_start();
require_once __DIR__ . '/functions.php';

// Если уже админ - в панель
if (isset($_SESSION['my_inside']) && isAdmin()) {
    header("Location: index_adm.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($login) && !empty($password)) {
        global $db;
        $login_safe = mysqli_real_escape_string($db, $login);
        
        $sql = "SELECT * FROM site_users WHERE (login='$login_safe' OR email='$login_safe') AND role = 'admin' LIMIT 1";
        $result = mysqli_query($db, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);
            
            if ($user['password'] === md5($password)) {
                $_SESSION['my_inside'] = 1;
                $_SESSION['current_user'] = $user['login'];
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_role'] = 'admin';
                
                header("Location: index_adm.php");
                exit;
            } else {
                $error = 'Неверный пароль!';
            }
        } else {
            $error = 'Администратор не найден!';
        }
    } else {
        $error = 'Заполните все поля!';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Вход в админ-панель</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #67021F 0%, #9F0632 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .admin-login {
            background: white;
            padding: 40px;
            border-radius: 24px;
            width: 400px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        .admin-login h1 {
            text-align: center;
            color: #9F0632;
            margin-bottom: 30px;
            font-size: 28px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }
        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 12px;
            font-size: 14px;
        }
        input:focus {
            outline: none;
            border-color: #9F0632;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #9F0632;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
        }
        button:hover {
            background: #67021F;
        }
        .error {
            background: #FFEBEE;
            color: #C62828;
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 20px;
            text-align: center;
        }
        .links {
            text-align: center;
            margin-top: 20px;
        }
        .links a {
            color: #666;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="admin-login">
        <h1>Админ-панель</h1>
        
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Логин администратора</label>
                <input type="text" name="login" required>
            </div>
            <div class="form-group">
                <label>Пароль</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit">Войти</button>
        </form>
        
        <div class="links">
            <a href="../index.php">← Вернуться на сайт</a>
        </div>
    </div>
</body>
</html>