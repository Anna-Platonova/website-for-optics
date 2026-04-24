<?php
// top/head.php
$bg = $_COOKIE['bg_color'] ?? '#F5F5F0';
$username = $_SESSION['current_user'] ?? $_SESSION['login'] ?? '';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Оптика доктора Цветкова</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* ========================================
           ПОЛНЫЙ ДИЗАЙН САЙТА ОПТИКА ДОКТОРА ЦВЕТКОВА
           ======================================== */
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f8f9fa;
            color: #1a1a2e;
            line-height: 1.5;
        }

        /* ========== ШАПКА ========== */
        .top-bar {
            background: white;
            padding: 10px 40px;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 20px;
            border-bottom: 1px solid #e9ecef;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }

        .greeting {
            color: #9F0632;
            font-weight: 500;
            font-size: 14px;
        }

        .btn-login, .btn-logout, .btn-settings {
            padding: 8px 20px;
            border-radius: 30px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .btn-login {
            background: #9F0632;
            color: white;
        }

        .btn-login:hover {
            background: #7a0426;
            transform: translateY(-1px);
        }

        .btn-logout {
            background: #6c757d;
            color: white;
        }

        .btn-logout:hover {
            background: #5a6268;
        }

        .btn-settings {
            background: #05784A;
            color: white;
        }

        .btn-settings:hover {
            background: #045c39;
        }

        /* ========== ЛОГОТИП ========== */
        .logo-area {
            text-align: center;
            padding: 40px 20px;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        }

        .logo {
            font-size: 48px;
            font-weight: 800;
            letter-spacing: 4px;
            color: #9F0632;
            font-family: 'Georgia', serif;
        }

        .logo span {
            color: #8CAA06;
        }

        .logo-sub {
            color: #6c757d;
            font-size: 12px;
            letter-spacing: 3px;
            margin-top: 8px;
            text-transform: uppercase;
        }

        /* ========== МЕНЮ ========== */
        .main-nav {
            background: #67021F;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 5px;
            padding: 0 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .main-nav a {
            color: white;
            text-decoration: none;
            padding: 14px 22px;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.2s ease;
            border-radius: 8px 8px 0 0;
        }

        .main-nav a:hover {
            background: rgba(255,255,255,0.12);
        }

        /* ========== ОСНОВНОЙ КОНТЕЙНЕР ========== */
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px 30px;
            min-height: 60vh;
        }

        /* ========== ЗАГОЛОВКИ ========== */
        h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 25px;
            color: #1a1a2e;
            padding-bottom: 12px;
            border-bottom: 3px solid #9F0632;
            display: inline-block;
        }

        h2 {
            font-size: 22px;
            font-weight: 600;
            margin: 25px 0 15px;
            color: #2c3e50;
        }
        /* ========== СЛАЙДЕР ========== */
/* Слайдер */
.slider-box {
    width: 100%;
    height: auto;
    background-color: rgb(233, 233, 233);
    padding: 10px;
    text-align: center;
    font-size: 20pt;
    border-radius: 12px;
}

.sl {
    width: 450px; 
    overflow: hidden;
    margin: auto;
    position: relative;
}
        
.list {
    display: flex;
    width: 400%;
    transition: 1s;
}

.img_list {
    width: 25%;
    height: 15;
    display: block;
}

/* Скрываем радиокнопки */
input[type="radio"] {
    display: none;
}

/* Логика переключения */
#s1:checked ~ .list { transform: translateX(0); }
#s2:checked ~ .list { transform: translateX(-25%); }
#s3:checked ~ .list { transform: translateX(-50%); }
#s4:checked ~ .list { transform: translateX(-75%); }

/* Точки */
.dots {
    text-align: center;
    margin-top: 15px;
}

.dots label { 
    display: inline-block;
    width: 12px;
    height: 12px; 
    background: #ccc;
    border-radius: 50%;
    cursor: pointer;
    margin: 5px;
}

/* Цвет активной точки */
#s1:checked ~ .dots label[for="s1"],
#s2:checked ~ .dots label[for="s2"],
#s3:checked ~ .dots label[for="s3"],
#s4:checked ~ .dots label[for="s4"] {
    background: #67021F;
}



        /* ========== КАРТОЧКИ ========== */
        .card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.1);
        }

        /* ========== ТАБЛИЦА ИСТОРИИ ========== */
        .history-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }

        .history-header {
            background: linear-gradient(135deg, #9F0632, #67021F);
            padding: 20px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .history-header h2 {
            color: white;
            margin: 0;
            border: none;
            font-size: 20px;
        }

        .btn-clear {
            background: rgba(255,255,255,0.2);
            color: white;
            border: none;
            padding: 8px 18px;
            border-radius: 30px;
            cursor: pointer;
            font-size: 13px;
            transition: all 0.2s;
        }

        .btn-clear:hover {
            background: rgba(255,255,255,0.3);
        }

        .history-table {
            width: 100%;
            border-collapse: collapse;
        }

        .history-table th {
            background: #f8f9fa;
            padding: 15px 20px;
            text-align: left;
            font-weight: 600;
            color: #495057;
            border-bottom: 1px solid #e9ecef;
        }

        .history-table td {
            padding: 15px 20px;
            border-bottom: 1px solid #f0f0f0;
            color: #495057;
        }

        .history-table tr:hover {
            background: #f8f9fa;
        }

        .link-page {
            color: #9F0632;
            text-decoration: none;
            font-weight: 500;
            font-size: 13px;
        }

        .link-page:hover {
            text-decoration: underline;
        }

        .empty-history {
            text-align: center;
            padding: 60px;
            color: #adb5bd;
        }

        /* ========== ФОРМЫ ========== */
        .form-card {
            max-width: 480px;
            margin: 0 auto;
            background: white;
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        }

        .form-group {
            margin-bottom: 24px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #2c3e50;
            font-size: 14px;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px 16px;
            border: 1.5px solid #e9ecef;
            border-radius: 12px;
            font-size: 14px;
            transition: all 0.2s;
            font-family: inherit;
        }

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #9F0632;
            box-shadow: 0 0 0 3px rgba(159,6,50,0.1);
        }

        button, .btn {
            background: #9F0632;
            color: white;
            border: none;
            padding: 12px 28px;
            border-radius: 40px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-block;
            text-decoration: none;
        }

        button:hover, .btn:hover {
            background: #7a0426;
            transform: translateY(-1px);
        }

        .btn-green {
            background: #05784A;
        }

        .btn-green:hover {
            background: #045c39;
        }

        .btn-outline {
            background: transparent;
            border: 2px solid #9F0632;
            color: #9F0632;
        }

        .btn-outline:hover {
            background: #9F0632;
            color: white;
        }

        /* ========== ТОВАРЫ ========== */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }

        .product-item {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }

        .product-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        .product-img {
            height: 220px;
            background: #f5f5f5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 60px;
        }

        .product-info {
            padding: 20px;
        }

        .product-name {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .product-price {
            font-size: 22px;
            font-weight: 700;
            color: #9F0632;
        }

        /* ========== КОРЗИНА ========== */
        .cart-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }

        .cart-header {
            padding: 20px 25px;
            border-bottom: 1px solid #e9ecef;
            font-weight: 600;
            font-size: 18px;
            background: #f8f9fa;
        }

        .cart-item {
            padding: 20px 25px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 20px;
            border-bottom: 1px solid #f0f0f0;
        }

        .cart-footer {
            padding: 20px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            background: #f8f9fa;
        }

        /* ========== ПРОФИЛЬ ========== */
        .profile-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }

        .profile-cover {
            background: linear-gradient(135deg, #9F0632, #67021F);
            padding: 40px;
            text-align: center;
            color: white;
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 48px;
        }

        .profile-body {
            padding: 30px;
        }

        .info-row {
            display: flex;
            padding: 12px 0;
            border-bottom: 1px solid #e9ecef;
        }

        .info-label {
            width: 130px;
            font-weight: 600;
            color: #6c757d;
        }

        .info-value {
            color: #2c3e50;
        }

        /* ========== ФУТЕР ========== */
        .footer {
            background: #1a1a2e;
            color: white;
            padding: 50px 30px 30px;
            margin-top: 60px;
        }

        .footer-content {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
        }

        .footer-section h4 {
            margin-bottom: 15px;
            color: #8CAA06;
        }

        .footer-section p {
            color: rgba(255,255,255,0.7);
            font-size: 14px;
            line-height: 1.6;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 40px;
            margin-top: 40px;
            border-top: 1px solid rgba(255,255,255,0.1);
            font-size: 13px;
            color: rgba(255,255,255,0.5);
        }

        /* ========== АДАПТИВ ========== */
        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }
            
            .logo {
                font-size: 32px;
            }
            
            .main-nav a {
                padding: 10px 16px;
                font-size: 12px;
            }
            
            .history-table th,
            .history-table td {
                padding: 10px 12px;
                font-size: 13px;
            }
            
            .info-row {
                flex-direction: column;
            }
            
            .info-label {
                width: auto;
                margin-bottom: 5px;
            }
        }
    </style>
</head>
<body>

<div class="top-bar">
    <?php if (!empty($username)): ?>
        <span class="greeting">Привет, <?php echo htmlspecialchars($username); ?>!</span>
        <a href="settings.php" class="btn-settings">Настройки</a>
        <a href="logout.php" class="btn-logout">Выйти</a>
    <?php else: ?>
        <a href="login.php" class="btn-login">Войти / Регистрация</a>
    <?php endif; ?>
</div>

<div class="logo-area">
    <div class="logo">ОПТИКА <span>ДОКТОРА</span> ЦВЕТКОВА</div>
    <div class="logo-sub">ПРОФЕССИОНАЛЬНЫЙ ПОДБОР ОЧКОВ И ЛИНЗ</div>
</div>

<div class="main-nav">
    <a href="index.php">Главная</a>
    <a href="news.php">Новости</a>
    <a href="index_shop.php">Магазин</a>
    <?php if (!empty($username)): ?>
        <a href="history.php">История</a>
        <a href="profile.php">Личный кабинет</a>
        <a href="callback.php">Обратный звонок</a>
        <a href="favorites.php">Избранное</a>
        <a href="orders.php">Заказы</a>
        <?php if (function_exists('isAdmin') && isAdmin()): ?>
            <a href="index_adm.php" style="background: #8CAA06;">Админ</a>
        <?php endif; ?>
    <?php endif; ?>
</div>

<main class="container">