<?php
session_start();
require_once 'config/db.php';

// ========== ПРОВЕРКА АВТОРИЗАЦИИ ==========
function check_user() {
    return isset($_SESSION['my_inside']) ? $_SESSION['current_user'] ?? '' : '';
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

// ========== ФУНКЦИИ ДЛЯ ГЛАВНОЙ СТРАНИЦЫ ==========
function getBestSellers($limit = 4) {
    global $pdo;
    $sql = "SELECT * FROM products WHERE is_active = 1 AND stock > 0 ORDER BY stock DESC LIMIT " . (int)$limit;
    return $pdo->query($sql)->fetchAll();
}

function getLatestNews($limit = 3) {
    global $pdo;
    $sql = "SELECT * FROM news WHERE is_active = 1 ORDER BY published_at DESC LIMIT " . (int)$limit;
    $result = $pdo->query($sql)->fetchAll();
    foreach ($result as &$item) {
        $item['title'] = $item['name_News'];
        $item['content'] = $item['short_News'];
        $item['id'] = $item['id_news'];
    }
    return $result;
}

function getCompanyInfo() {
    global $pdo;
    return $pdo->query("SELECT * FROM company_info LIMIT 1")->fetch();
}

// ========== ФУНКЦИИ ДЛЯ ТОВАРОВ ==========
function getAllProducts() {
    global $pdo;
    return $pdo->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.is_active = 1 ORDER BY p.id")->fetchAll();
}

function getProductById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ? AND p.is_active = 1");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getAllCategories() {
    global $pdo;
    return $pdo->query("SELECT * FROM categories ORDER BY sort_order")->fetchAll();
}

// ========== ФУНКЦИИ ДЛЯ КОРЗИНЫ ==========
function addToCart($product_id, $quantity = 1) {
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
}

function getCartCount() {
    return isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
}

// ========== ФУНКЦИИ ДЛЯ ИСТОРИИ ==========
function addToHistory($pageName, $pageUrl) {
    if (!isset($_SESSION['my_inside'])) return;
    if (!isset($_SESSION['visit_history'])) $_SESSION['visit_history'] = [];
    array_unshift($_SESSION['visit_history'], [
        'name' => $pageName,
        'url' => $pageUrl,
        'time' => date('Y-m-d H:i:s')
    ]);
    if (count($_SESSION['visit_history']) > 50) {
        $_SESSION['visit_history'] = array_slice($_SESSION['visit_history'], 0, 50);
    }
}

function getHistory() {
    return $_SESSION['visit_history'] ?? [];
}

function getUserName() {
    return $_SESSION['current_user'] ?? $_SESSION['login'] ?? '';
}
// ========== ФУНКЦИИ ДЛЯ ОБРАТНОГО ЗВОНКА ==========
function getUserCallbackRequests($user_id) {
    global $db;
    $user_id_safe = (int)$user_id;
    $sql = "SELECT * FROM callback_requests WHERE user_id = $user_id_safe ORDER BY created_at DESC";
    $result = mysqli_query($db, $sql);
    $requests = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $requests[] = $row;
    }
    return $requests;
}

function saveCallbackRequest($user_id, $phone, $name, $preferred_time, $comment) {
    global $db;
    $user_id_safe = (int)$user_id;
    $phone_safe = mysqli_real_escape_string($db, $phone);
    $name_safe = mysqli_real_escape_string($db, $name);
    $time_safe = mysqli_real_escape_string($db, $preferred_time);
    $comment_safe = mysqli_real_escape_string($db, $comment);
    
    $sql = "INSERT INTO callback_requests (user_id, phone, name, preferred_time, comment, status, created_at) 
            VALUES ($user_id_safe, '$phone_safe', '$name_safe', '$time_safe', '$comment_safe', 'new', NOW())";
    return mysqli_query($db, $sql);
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
// ========== ФУНКЦИИ ДЛЯ АДМИН-ПАНЕЛИ (ЗАКАЗЫ) ==========

function getAllOrders() {
    global $db;
    $sql = "SELECT o.*, u.full_name, u.phone, u.login 
            FROM orders o 
            LEFT JOIN site_users u ON o.user_id = u.id 
            ORDER BY o.created_at DESC";
    $result = mysqli_query($db, $sql);
    $orders = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $orders[] = $row;
    }
    return $orders;
}

function getOrderItems($order_id) {
    global $db;
    $order_id_safe = (int)$order_id;
    $sql = "SELECT * FROM order_items WHERE order_id = $order_id_safe";
    $result = mysqli_query($db, $sql);
    $items = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $items[] = $row;
    }
    return $items;
}

function updateOrderStatus($order_id, $status, $admin_note = '') {
    global $db;
    $order_id_safe = (int)$order_id;
    $status_safe = mysqli_real_escape_string($db, $status);
    $note_safe = mysqli_real_escape_string($db, $admin_note);
    $sql = "UPDATE orders SET status = '$status_safe', admin_note = '$note_safe' WHERE id = $order_id_safe";
    return mysqli_query($db, $sql);
}
?>