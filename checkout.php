<?php
session_start();
require_once "functions.php";

if (!check_user()) {
    header("Location: login.php");
    exit;
}

global $db;
$user_id = $_SESSION['user_id'];
$error = '';

$user_sql = "SELECT * FROM site_users WHERE id = $user_id";
$user_result = mysqli_query($db, $user_sql);
$user = mysqli_fetch_assoc($user_result);

if (empty($_SESSION['cart'])) {
    header("Location: index_shop.php");
    exit;
}

$ids = implode(',', array_keys($_SESSION['cart']));
$cart_sql = "SELECT * FROM products WHERE id IN ($ids)";
$cart_result = mysqli_query($db, $cart_sql);
$cart_items = [];
$cart_total = 0;

while ($row = mysqli_fetch_assoc($cart_result)) {
    $row['cart_quantity'] = $_SESSION['cart'][$row['id']];
    $row['subtotal'] = $row['price'] * $row['cart_quantity'];
    $cart_total += $row['subtotal'];
    $cart_items[] = $row;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $address = trim($_POST['address'] ?? $user['address']);
    $phone = trim($_POST['phone'] ?? $user['phone']);
    $comment = trim($_POST['comment'] ?? '');
    
    if (empty($address)) {
        $error = 'Введите адрес доставки!';
    } elseif (empty($phone)) {
        $error = 'Введите номер телефона!';
    } else {
        $order_number = 'ORD-' . date('Ymd') . '-' . rand(1000, 9999);
        $order_sql = "INSERT INTO orders (user_id, order_number, total_amount, shipping_address, phone, comment, status, created_at) 
                      VALUES ($user_id, '$order_number', $cart_total, '$address', '$phone', '$comment', 'new', NOW())";
        
        if (mysqli_query($db, $order_sql)) {
            $order_id = mysqli_insert_id($db);
            foreach ($cart_items as $item) {
                $item_sql = "INSERT INTO order_items (order_id, product_id, product_name, quantity, price) 
                             VALUES ($order_id, {$item['id']}, '{$item['name']}', {$item['cart_quantity']}, {$item['price']})";
                mysqli_query($db, $item_sql);
                mysqli_query($db, "UPDATE products SET stock = stock - {$item['cart_quantity']} WHERE id = {$item['id']}");
            }
            $_SESSION['cart'] = [];
            header("Location: orders.php?success=1");
            exit;
        } else {
            $error = 'Ошибка при оформлении заказа';
        }
    }
}

include "top/head.php";
?>

<style>
    .checkout-container { max-width: 800px; margin: 0 auto; display: flex; gap: 30px; flex-wrap: wrap; }
    .checkout-form { flex: 2; background: white; border-radius: 10px; padding: 25px; }
    .order-summary { flex: 1; background: white; border-radius: 10px; padding: 25px; }
    .form-group { margin-bottom: 20px; }
    label { display: block; margin-bottom: 8px; font-weight: bold; }
    input, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
    .btn-submit { background: #FB3034; color: white; border: none; padding: 12px; border-radius: 5px; cursor: pointer; width: 100%; font-size: 16px; }
    .summary-item { display: flex; justify-content: space-between; margin-bottom: 10px; padding: 8px 0; border-bottom: 1px solid #eee; }
    .summary-total { margin-top: 15px; padding-top: 15px; border-top: 2px solid #FB3034; font-size: 18px; font-weight: bold; }
    .error { background: #ffebee; color: #c62828; padding: 12px; border-radius: 5px; margin-bottom: 20px; }
</style>

<main class="content-wrapper">
    <h1>📝 Оформление заказа</h1>
    <div class="checkout-container">
        <div class="checkout-form">
            <?php if ($error): ?><div class="error">❌ <?php echo $error; ?></div><?php endif; ?>
            <form method="POST">
                <div class="form-group"><label>Адрес доставки *</label><input type="text" name="address" value="<?php echo htmlspecialchars($user['address'] ?? ''); ?>" required></div>
                <div class="form-group"><label>Телефон *</label><input type="tel" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" required></div>
                <div class="form-group"><label>Комментарий</label><textarea name="comment" rows="3"></textarea></div>
                <button type="submit" class="btn-submit">Подтвердить заказ</button>
            </form>
        </div>
        <div class="order-summary">
            <h3>Ваш заказ</h3>
            <?php foreach ($cart_items as $item): ?>
                <div class="summary-item"><span><?php echo htmlspecialchars($item['name']); ?> × <?php echo $item['cart_quantity']; ?></span><span><?php echo number_format($item['subtotal'], 0, '.', ' '); ?> ₽</span></div>
            <?php endforeach; ?>
            <div class="summary-total"><span>Итого:</span><span><?php echo number_format($cart_total, 0, '.', ' '); ?> ₽</span></div>
        </div>
    </div>
</main>

<?php include "top/foot.php"; ?>