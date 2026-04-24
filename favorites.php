<?php
session_start();
require_once "functions.php";

if (!check_user()) {
    header("Location: login.php");
    exit;
}

global $db;
$user_id = $_SESSION['user_id'];

$sql = "SELECT p.* FROM products p 
        JOIN favorites f ON p.id = f.product_id 
        WHERE f.user_id = $user_id AND p.is_active = 1";
$result = mysqli_query($db, $sql);

include "top/head.php";
?>

<style>
    .favorites-container { max-width: 1200px; margin: 0 auto; }
    .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 25px; margin-top: 20px; }
    .product-card { background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
    .product-image { height: 200px; background: #f9f9f9; display: flex; align-items: center; justify-content: center; font-size: 60px; }
    .product-info { padding: 15px; }
    .product-name { font-size: 16px; font-weight: bold; }
    .product-price { font-size: 18px; font-weight: bold; color: #FB3034; }
    .btn-remove { background: #dc3545; color: white; border: none; padding: 8px; border-radius: 5px; cursor: pointer; width: 100%; margin-top: 10px; }
    .empty { text-align: center; padding: 50px; background: white; border-radius: 10px; }
</style>

<main class="content-wrapper">
    <h1>Избранное</h1>
    <div class="favorites-container">
        <?php if (mysqli_num_rows($result) > 0): ?>
            <div class="products-grid">
                <?php while ($product = mysqli_fetch_assoc($result)): ?>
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
                            <form method="POST" action="favorite.php">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <input type="hidden" name="return_url" value="favorites.php">
                                <button type="submit" name="toggle_favorite" class="btn-remove">Удалить</button>
                            </form>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty"><p>У вас пока нет избранных товаров</p><a href="index_shop.php" style="color: #FB3034;">Перейти в каталог</a></div>
        <?php endif; ?>
    </div>
</main>

<?php include "top/foot.php"; ?>