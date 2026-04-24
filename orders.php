<?php
session_start();
require_once "functions.php";

if (!check_user()) {
    header("Location: login.php");
    exit;
}

global $db;
$user_id = $_SESSION['user_id'];

$orders_sql = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC";
$orders_result = mysqli_query($db, $orders_sql);

include "top/head.php";
?>



<main class="content-wrapper">
    <h1>Мои заказы</h1>
    <?php if (isset($_GET['success'])): ?><div class="success-message">Заказ успешно оформлен! Спасибо за покупку!</div><?php endif; ?>
    <div class="orders-container">
        <?php if (mysqli_num_rows($orders_result) > 0): ?>
            <?php while ($order = mysqli_fetch_assoc($orders_result)): ?>
                <div class="order-card">
                    <div class="order-header">
                        <div><span class="order-number">Заказ #<?php echo $order['order_number']; ?></span><span style="margin-left: 15px; color: #666;">от <?php echo date('d.m.Y H:i', strtotime($order['created_at'])); ?></span></div>
                        <span class="order-status status-<?php echo $order['status']; ?>"><?php $statuses = ['new' => 'Новый', 'processing' => 'В обработке', 'shipped' => 'Отправлен', 'delivered' => 'Доставлен', 'cancelled' => 'Отменен']; echo $statuses[$order['status']] ?? $order['status']; ?></span>
                    </div>
                    <p>Сумма: <strong><?php echo number_format($order['total_amount'], 0, '.', ' '); ?> ₽</strong></p>
                    <p>Адрес: <?php echo htmlspecialchars($order['shipping_address']); ?></p>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty-orders"><p>У вас пока нет заказов</p><a href="index_shop.php" style="color: #FB3034;">Перейти к покупкам</a></div>
        <?php endif; ?>
    </div>
</main>

<?php include "top/foot.php"; ?>