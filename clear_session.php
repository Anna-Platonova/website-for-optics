<?php
session_start();

// Полностью очищаем сессию
$_SESSION = array();

// Удаляем куки сессии
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Уничтожаем сессию
session_destroy();

echo "Сессия очищена!<br>";
echo "<a href='index.php'>Перейти на главную</a>";
?>