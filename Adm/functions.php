<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Подключаем БД из корня
require_once __DIR__ . '/../config/db.php';

// Функции для админ-панели
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function isLoggedIn() {
    return isset($_SESSION['user_id']) || isset($_SESSION['my_inside']);
}

function getUserName() {
    return $_SESSION['current_user'] ?? $_SESSION['login'] ?? '';
}

// Функция для истории (заглушка)
function addToHistory($pageName, $pageUrl) {
    // Для админ-панели история не нужна
    return true;
}

function getStatusText($status) {
    $statuses = [
        'new' => '🟡 Новая',
        'in_progress' => '🔵 В обработке',
        'completed' => '✅ Выполнена',
        'cancelled' => '❌ Отменена'
    ];
    return $statuses[$status] ?? $status;
}

function getAllUsers() {
    global $db;
    $sql = "SELECT id, login, email, phone, full_name, role, created_at, last_login FROM site_users ORDER BY id ASC";
    $result = mysqli_query($db, $sql);
    $users = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
    return $users;
}
?>