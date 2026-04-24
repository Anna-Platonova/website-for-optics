<?php
session_start();
require_once __DIR__ . '/functions.php';

if (!isset($_SESSION['my_inside']) || !isAdmin()) {
    header("Location: admin_login.php");
    exit;
}

global $db;

// Обработка удаления
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($db, "DELETE FROM products WHERE id = $id");
    header("Location: products.php");
    exit;
}

// Обработка добавления/редактирования
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_product'])) {
    $id = (int)$_POST['id'];
    $name = mysqli_real_escape_string($db, $_POST['name']);
    $description = mysqli_real_escape_string($db, $_POST['description']);
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $category_id = (int)$_POST['category_id'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    if ($id > 0) {
        mysqli_query($db, "UPDATE products SET name='$name', description='$description', price=$price, stock=$stock, category_id=$category_id, is_active=$is_active WHERE id=$id");
    } else {
        mysqli_query($db, "INSERT INTO products (name, description, price, stock, category_id, is_active) VALUES ('$name', '$description', $price, $stock, $category_id, $is_active)");
    }
    header("Location: products.php");
    exit;
}

$products = mysqli_query($db, "SELECT p.*, c.name as cat_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC");
$categories = mysqli_query($db, "SELECT * FROM categories ORDER BY name");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Товары - Админ-панель</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .btn-add { background: #28a745; color: white; padding: 10px 20px; text-decoration: none; display: inline-block; margin-bottom: 20px; border-radius: 5px; }
        .btn-edit { background: #ffc107; color: #333; padding: 5px 10px; text-decoration: none; border-radius: 5px; }
        .btn-delete { background: #dc3545; color: white; padding: 5px 10px; text-decoration: none; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; }
        .form-popup { display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 30px rgba(0,0,0,0.3); z-index: 1000; width: 500px; }
        .overlay { display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 999; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px; }
        .btn-save { background: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; }
        .btn-cancel { background: #666; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; margin-left: 10px; }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <div class="admin-sidebar">
            <div class="sidebar-header"><h2>Админ-панель</h2><p>Оптика доктора Цветкова</p></div>
            <nav class="sidebar-nav">
                <a href="index_adm.php">Главная</a>
                <a href="products.php" class="active">Товары</a>
                <a href="categories.php">Категории</a>
                <a href="orders.php">Заказы</a>
                <a href="admin_register.php">Новый админ</a>
                <a href="../index.php">На сайт</a>
                <a href="../logout.php">Выйти</a>
            </nav>
        </div>
        <div class="admin-main">
            <div class="admin-topbar"><div class="admin-user">Привет, <?php echo htmlspecialchars($_SESSION['current_user']); ?>!</div></div>
            <div class="admin-content">
                <h1>Управление товарами</h1>
                <button class="btn-add" onclick="showForm()">+ Добавить товар</button>
                <table>
                    <thead><tr><th>ID</th><th>Название</th><th>Категория</th><th>Цена</th><th>Остаток</th><th>Статус</th><th>Действия</th></tr></thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($products)): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['cat_name'] ?? '-'); ?></td>
                                <td><?php echo number_format($row['price'], 0, '.', ' '); ?> ₽</td>
                                <td><?php echo $row['stock']; ?></td>
                                <td><?php echo $row['is_active'] ? 'Активен' : 'Неактивен'; ?></td>
                                <td>
                                    <a href="#" class="btn-edit" onclick="editProduct(<?php echo htmlspecialchars(json_encode($row)); ?>)">✏️</a>
                                    <a href="?delete=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Удалить?')">🗑️</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="overlay" id="overlay" onclick="hideForm()"></div>
    <div class="form-popup" id="productForm">
        <h3 id="formTitle">Добавить товар</h3>
        <form method="POST">
            <input type="hidden" name="id" id="product_id" value="0">
            <div class="form-group"><label>Название</label><input type="text" name="name" id="product_name" required></div>
            <div class="form-group"><label>Описание</label><textarea name="description" id="product_description" rows="3"></textarea></div>
            <div class="form-group"><label>Цена</label><input type="number" name="price" id="product_price" step="0.01" required></div>
            <div class="form-group"><label>Остаток</label><input type="number" name="stock" id="product_stock" required></div>
            <div class="form-group"><label>Категория</label><select name="category_id" id="product_category"><?php mysqli_data_seek($categories, 0); while($cat = mysqli_fetch_assoc($categories)): ?><option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option><?php endwhile; ?></select></div>
            <div class="form-group"><label><input type="checkbox" name="is_active" id="product_active" checked> Активен</label></div>
            <button type="submit" name="save_product" class="btn-save">Сохранить</button>
            <button type="button" class="btn-cancel" onclick="hideForm()">Отмена</button>
        </form>
    </div>
    
    <script>
        function showForm() { document.getElementById('productForm').style.display = 'block'; document.getElementById('overlay').style.display = 'block'; document.getElementById('formTitle').innerText = 'Добавить товар'; document.getElementById('product_id').value = '0'; document.getElementById('product_name').value = ''; document.getElementById('product_description').value = ''; document.getElementById('product_price').value = ''; document.getElementById('product_stock').value = ''; document.getElementById('product_category').value = ''; document.getElementById('product_active').checked = true; }
        function hideForm() { document.getElementById('productForm').style.display = 'none'; document.getElementById('overlay').style.display = 'none'; }
        function editProduct(p) { showForm(); document.getElementById('formTitle').innerText = 'Редактировать товар'; document.getElementById('product_id').value = p.id; document.getElementById('product_name').value = p.name; document.getElementById('product_description').value = p.description || ''; document.getElementById('product_price').value = p.price; document.getElementById('product_stock').value = p.stock; document.getElementById('product_category').value = p.category_id; document.getElementById('product_active').checked = p.is_active == 1; }
    </script>
</body>
</html>