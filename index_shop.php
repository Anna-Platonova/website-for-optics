<?php
session_start();
require_once "functions.php";

global $db;

// Получаем товары
$products_sql = "SELECT * FROM products WHERE is_active = 1 ORDER BY id";
$products_result = mysqli_query($db, $products_sql);
$products = [];
while ($row = mysqli_fetch_assoc($products_result)) {
    $products[] = $row;
}

// Корзина в сессии
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Добавление в корзину
if (isset($_POST['add_to_cart'])) {
    $product_id = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
    header("Location: index_shop.php");
    exit;
}

// Удаление из корзины
if (isset($_GET['remove'])) {
    unset($_SESSION['cart'][(int)$_GET['remove']]);
    header("Location: index_shop.php");
    exit;
}

// Очистка корзины
if (isset($_GET['clear_cart'])) {
    $_SESSION['cart'] = [];
    header("Location: index_shop.php");
    exit;
}

// Обновление количества
if (isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $id => $qty) {
        if ($qty <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id] = (int)$qty;
        }
    }
    header("Location: index_shop.php");
    exit;
}

// Получаем товары в корзине
$cart_items = [];
$cart_total = 0;
if (!empty($_SESSION['cart'])) {
    $ids = implode(',', array_keys($_SESSION['cart']));
    $cart_sql = "SELECT * FROM products WHERE id IN ($ids)";
    $cart_result = mysqli_query($db, $cart_sql);
    while ($row = mysqli_fetch_assoc($cart_result)) {
        $row['cart_quantity'] = $_SESSION['cart'][$row['id']];
        $row['subtotal'] = $row['price'] * $row['cart_quantity'];
        $cart_total += $row['subtotal'];
        $cart_items[] = $row;
    }
}

include "top/head.php";
?>

<style>
    .catalog { max-width: 1200px; margin: 0 auto 40px; }
    .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 25px; }
    .product-card { background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
    .product-image { height: 200px; background: #f9f9f9; display: flex; align-items: center; justify-content: center; }
    .product-info { padding: 15px; }
    .product-price { font-size: 22px; font-weight: bold; color: #9F0632; }
    .shopping-cart { max-width: 900px; margin: 40px auto; background: white; border-radius: 10px; box-shadow: 0 2px 15px rgba(0,0,0,0.1); }
</style>

<main class="content-wrapper">
    <div class="catalog">
        <h2>Наши товары</h2>
        <div class="products-grid">
            <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <a href="product.php?id=<?php echo $product['id']; ?>" style="text-decoration: none; color: inherit;">
                        <div class="product-image">
                            <?php if ($product['image']): ?>
                                <img src="images/<?php echo $product['image']; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                                👓
                            <?php endif; ?>
                        </div>
                        <div class="product-info">
                            <div class="product-name"><?php echo htmlspecialchars($product['name']); ?></div>
                            <div class="product-price"><?php echo number_format($product['price'], 0, '.', ' '); ?> ₽</div>
                        </div>
                    </a>
                    <div class="product-info">
                        <form method="POST" class="product-form">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>">
                            <button type="submit" name="add_to_cart" class="btn-add">В корзину</button>
                        </form>
                        <?php if (check_user()): ?>
                            <form method="POST" action="favorite.php" style="margin-top: 10px;">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <input type="hidden" name="return_url" value="index_shop.php">
                                <button type="submit" name="toggle_favorite" style="width: 100%; padding: 8px; background: #ffc107; border: none; border-radius: 5px; cursor: pointer;">В избранное</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <!-- КОРЗИНА -->
    <div class="shopping-cart">
        <div class="title">Корзина</div>
        <?php if (empty($cart_items)): ?>
            <div class="empty-cart"><p>Ваша корзина пуста</p><p><a href="index_shop.php">Перейти к покупкам</a></p></div>
        <?php else: ?>
            <form method="POST">
                <?php foreach ($cart_items as $item): ?>
                    <div class="item">
                        <div class="item-image">👓</div>
                        <div class="item-info">
                            <div class="item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                            <div class="item-price"><?php echo number_format($item['price'], 0, '.', ' '); ?> ₽</div>
                        </div>
                        <div class="item-quantity">
                            <input type="number" name="quantity[<?php echo $item['id']; ?>]" value="<?php echo $item['cart_quantity']; ?>" min="1">
                        </div>
                        <div class="item-total"><?php echo number_format($item['subtotal'], 0, '.', ' '); ?> ₽</div>
                        <div class="item-remove"><a href="?remove=<?php echo $item['id']; ?>" onclick="return confirm('Удалить?')">🗑️</a></div>
                    </div>
                <?php endforeach; ?>
                <div class="cart-footer">
                    <div class="cart-total">Итого: <?php echo number_format($cart_total, 0, '.', ' '); ?> ₽</div>
                    <div>
                        <button type="submit" name="update_cart" class="btn btn-secondary">🔄 Обновить</button>
                        <a href="?clear_cart=1" class="btn btn-secondary" onclick="return confirm('Очистить корзину?')">Очистить</a>
                        <a href="checkout.php" class="btn btn-primary">Оформить заказ</a>
                    </div>
                </div>
            </form>
        <?php endif; ?>
    </div>
</main>

<?php include "top/foot.php"; ?>