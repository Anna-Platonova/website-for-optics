<?php
session_start();
require_once "functions.php";

if (!check_user()) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$return_url = isset($_POST['return_url']) ? $_POST['return_url'] : 'index_shop.php';

if ($product_id > 0) {
    global $db;
    $check_sql = "SELECT id FROM favorites WHERE user_id = $user_id AND product_id = $product_id";
    $check_result = mysqli_query($db, $check_sql);
    
    if (mysqli_num_rows($check_result) > 0) {
        mysqli_query($db, "DELETE FROM favorites WHERE user_id = $user_id AND product_id = $product_id");
    } else {
        mysqli_query($db, "INSERT INTO favorites (user_id, product_id) VALUES ($user_id, $product_id)");
    }
}

header("Location: $return_url");
exit;
?>