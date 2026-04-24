<?php
require_once __DIR__ . '/../functions.php';


$orders = getAllOrders();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Категории - Админ-панель</title>
    <link rel="stylesheet" href="style.css">
    <style>
    .admin-container { max-width: 1200px; margin: 0 auto; padding: 20px; }
    .order-card { background: white; border-radius: 12px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
    .order-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; margin-bottom: 15px; }
    .order-status { padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; }
    .status-new { background: #FFF3E0; color: #FF9800; }
    .status-processing { background: #E3F2FD; color: #2196F3; }
    .status-shipped { background: #E8EAF6; color: #3F51B5; }
    .status-delivered { background: #E8F5E9; color: #4CAF50; }
    .status-cancelled { background: #FFEBEE; color: #F44336; }
    .order-items-table { width: 100%; border-collapse: collapse; margin: 15px 0; background: #f8f9fa; border-radius: 8px; overflow: hidden; }
    .order-items-table th, .order-items-table td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
    .order-items-table th { background: #e9ecef; }
    .total-row { background: #e9ecef; font-weight: bold; }
    .order-form { margin-top: 15px; display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
    .order-form select, .order-form textarea { padding: 8px; border: 1px solid #ddd; border-radius: 5px; }
    .order-form textarea { flex: 1; }
    .order-form button { background: #28a745; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer; }
    </style>
<body>
    <div class="admin-wrapper">
        <div class="admin-sidebar">
            <div class="sidebar-header"><h2>Админ-панель</h2><p>Оптика доктора Цветкова</p></div>
            <nav class="sidebar-nav">
                <a href="index_adm.php">Главная</a>
                <a href="products.php">Товары</a>
                <a href="categories.php" class="active">Категории</a>
                <a href="orders.php">Заказы</a>
                <a href="admin_register.php">Новый админ</a>
                <a href="../index.php">На сайт</a>
                <a href="../logout.php">Выйти</a>
            </nav>
        </div>
<div class="admin-container">
    <h1>📋 Управление заказами</h1>
    
    <?php if (empty($orders)): ?>
        <p>Заказов пока нет</p>
    <?php else: ?>
        <?php foreach ($orders as $order): 
            $items = getOrderItems($order['id']);
            $total_sum = 0;
        ?>
            <div class="order-card">
                <div class="order-header">
                    <h3>Заказ #<?= htmlspecialchars($order['order_number']) ?></h3>
                    <p>от <?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></p>
                    <span class="order-status status-<?= $order['status'] ?>">
                        <?php 
                            $statuses = [
                                'new' => '🟡 Новый',
                                'processing' => '🔵 В обработке',
                                'shipped' => '📦 Отправлен',
                                'delivered' => '✅ Доставлен',
                                'cancelled' => '❌ Отменен'
                            ];
                            echo $statuses[$order['status']] ?? $order['status'];
                        ?>
                    </span>
                </div>
                
                <p><strong>Покупатель:</strong> <?= htmlspecialchars($order['full_name'] ?? $order['login']) ?></p>
                <p><strong>Телефон:</strong> <?= htmlspecialchars($order['phone']) ?></p>
                <p><strong>Адрес доставки:</strong> <?= htmlspecialchars($order['shipping_address']) ?></p>
                
                <h4>📦 Состав заказа:</h4>
                <table class="order-items-table">
                    <thead>
                        <tr>
                            <th>Товар</th>
                            <th>Количество</th>
                            <th>Цена за шт.</th>
                            <th>Сумма</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): 
                            $subtotal = $item['price_at_moment'] * $item['quantity'];
                            $total_sum += $subtotal;
                        ?>
                            <tr>
                                <td><?= htmlspecialchars($item['product_name']) ?></td>
                                <td><?= $item['quantity'] ?> шт.</td>
                                <td><?= number_format($item['price_at_moment'], 0, '.', ' ') ?> ₽</td>
                                <td><?= number_format($subtotal, 0, '.', ' ') ?> ₽</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="total-row">
                            <td colspan="3"><strong>Итого:</strong></td>
                            <td><strong><?= number_format($total_sum, 0, '.', ' ') ?> ₽</strong></td>
                        </tr>
                    </tfoot>
                </table>
                
                <!-- Форма изменения статуса -->
                <form method="POST" class="order-form">
                    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                    <select name="status">
                        <option value="new" <?= $order['status'] == 'new' ? 'selected' : '' ?>>🟡 Новый</option>
                        <option value="processing" <?= $order['status'] == 'processing' ? 'selected' : '' ?>>🔵 В обработке</option>
                        <option value="shipped" <?= $order['status'] == 'shipped' ? 'selected' : '' ?>>📦 Отправлен</option>
                        <option value="delivered" <?= $order['status'] == 'delivered' ? 'selected' : '' ?>>✅ Доставлен</option>
                        <option value="cancelled" <?= $order['status'] == 'cancelled' ? 'selected' : '' ?>>❌ Отменен</option>
                    </select>
                    <textarea name="admin_note" placeholder="Примечание администратора..."><?= htmlspecialchars($order['admin_note'] ?? '') ?></textarea>
                    <button type="submit" name="update_order">Сохранить изменения</button>
                </form>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
</body>
</html>
