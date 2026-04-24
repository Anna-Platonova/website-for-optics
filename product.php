<?php
session_start();
require_once "functions.php";

global $db;
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($product_id <= 0) {
    header("Location: index_shop.php");
    exit;
}

$product_sql = "SELECT * FROM products WHERE id = $product_id AND is_active = 1";
$product_result = mysqli_query($db, $product_sql);
$product = mysqli_fetch_assoc($product_result);

if (!$product) {
    header("Location: index_shop.php");
    exit;
}

addToHistory('Товар: ' . $product['name'], 'product.php?id=' . $product_id);

// Добавление в корзину
if (isset($_POST['add_to_cart'])) {
    $quantity = (int)$_POST['quantity'];
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
    header("Location: index_shop.php");
    exit;
}

// Проверка в избранном
$is_favorite = false;
if (check_user()) {
    $user_id = $_SESSION['user_id'];
    $fav_sql = "SELECT id FROM favorites WHERE user_id = $user_id AND product_id = $product_id";
    $fav_result = mysqli_query($db, $fav_sql);
    $is_favorite = mysqli_num_rows($fav_result) > 0;
}

include "top/head.php";
?>



<main class="content-wrapper">
    <div class="product-container">
        <div class="product-image">
            <?php if ($product['image']): ?>
                <img src="images/<?php echo $product['image']; ?>" style="max-width: 100%;">
            <?php else: ?>
                👓
            <?php endif; ?>
        </div>
        <div class="product-info">
            <div class="product-name"><?php echo htmlspecialchars($product['name']); ?></div>
            <div class="product-price"><?php echo number_format($product['price'], 0, '.', ' '); ?> ₽</div>
            <div class="product-stock stock-<?php echo $product['stock'] > 0 ? 'in' : 'out'; ?>">
                <?php echo $product['stock'] > 0 ? "В наличии: {$product['stock']} шт." : "Нет в наличии"; ?>
            </div>
            <div class="product-description">
                <h3>Описание</h3>
                <p><?php echo nl2br(htmlspecialchars($product['description'] ?: 'Описание отсутствует')); ?></p>
            </div>
            <form method="POST">
                <div class="quantity-selector">
                    <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" <?php echo $product['stock'] <= 0 ? 'disabled' : ''; ?>>
                    <button type="submit" name="add_to_cart" class="btn btn-cart">Добавить в корзину</button>
                </div>
            </form>
            <?php if (check_user()): ?>
                <form method="POST" action="favorite.php">
                    <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                    <input type="hidden" name="return_url" value="product.php?id=<?php echo $product_id; ?>">
                    <button type="submit" name="toggle_favorite" class="btn btn-favorite <?php echo $is_favorite ? 'active' : ''; ?>">
                        <?php echo $is_favorite ? 'В избранном' : 'В избранное'; ?>
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
    <div style="text-align: center; margin-top: 20px;"><a href="index_shop.php">← Вернуться в каталог</a></div>
</main>

<?php include "top/foot.php"; ?>