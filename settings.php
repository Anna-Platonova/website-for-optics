<?php
require_once "functions.php";

// Проверяем авторизацию
$login1 = check_user();
if (empty($login1)) {
    header("Location: login.php");
    exit;
}

// Сохранение настроек
if (isset($_POST['save_settings'])) {
    setcookie('bg_color', $_POST['bg_color'], time() + (3600 * 24 * 30), "/");
    $_SESSION['nickname'] = $_POST['nickname'];
    header("Location: settings.php");
    exit;
}

$current_bg = $_COOKIE['bg_color'] ?? '#f4f7f6';
$display_name = $_SESSION['nickname'] ?? $login1;

addToHistory('Настройки пользователя', 'settings.php');
include "top/head.php";
?>

<main class="content-wrapper">
    <div style="max-width: 500px; margin: 0 auto; background: white; border-radius: 10px; padding: 30px;">
        <h2 style="text-align: center;">Персональные настройки</h2>
        
        <form method="post">
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px;">Ваш ник:</label>
                <input type="text" name="nickname" value="<?php echo htmlspecialchars($display_name); ?>" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px;">Фон страницы:</label>
                <select name="bg_color" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="#f4f7f6" <?php if($current_bg == '#f4f7f6') echo 'selected'; ?>>Светлый</option>
                    <option value="#e3f2fd" <?php if($current_bg == '#e3f2fd') echo 'selected'; ?>>Голубой</option>
                    <option value="#f1f8e9" <?php if($current_bg == '#f1f8e9') echo 'selected'; ?>>Зеленоватый</option>
                </select>
            </div>
            
            <div style="display: flex; gap: 10px; justify-content: center;">
                <input type="submit" name="save_settings" value="Сохранить" style="background: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">
                <a href="index.php" style="background: #6c757d; color: white; text-decoration: none; padding: 10px 20px; border-radius: 5px;">На главную</a>
            </div>
        </form>
    </div>
</main>

<?php include "top/foot.php"; ?>