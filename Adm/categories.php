<?php
session_start();
require_once __DIR__ . '/functions.php';

if (!isset($_SESSION['my_inside']) || !isAdmin()) {
    header("Location: admin_login.php");
    exit;
}

global $db;

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($db, "DELETE FROM categories WHERE id = $id");
    header("Location: categories.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_category'])) {
    $id = (int)$_POST['id'];
    $name = mysqli_real_escape_string($db, $_POST['name']);
    $description = mysqli_real_escape_string($db, $_POST['description']);
    $sort_order = (int)$_POST['sort_order'];
    
    if ($id > 0) {
        mysqli_query($db, "UPDATE categories SET name='$name', description='$description', sort_order=$sort_order WHERE id=$id");
    } else {
        mysqli_query($db, "INSERT INTO categories (name, description, sort_order) VALUES ('$name', '$description', $sort_order)");
    }
    header("Location: categories.php");
    exit;
}

$categories = mysqli_query($db, "SELECT * FROM categories ORDER BY sort_order");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Категории - Админ-панель</title>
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
        .form-group input, .form-group textarea { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px; }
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
                <a href="products.php">Товары</a>
                <a href="categories.php" class="active">Категории</a>
                <a href="orders.php">Заказы</a>
                <a href="admin_register.php">Новый админ</a>
                <a href="../index.php">На сайт</a>
                <a href="../logout.php">Выйти</a>
            </nav>
        </div>
        <div class="admin-main">
            <div class="admin-topbar"><div class="admin-user">Привет, <?php echo htmlspecialchars($_SESSION['current_user']); ?>!</div></div>
            <div class="admin-content">
                <h1>Управление категориями</h1>
                <button class="btn-add" onclick="showForm()">+ Добавить категорию</button>
                <table>
                    <thead><tr><th>ID</th><th>Название</th><th>Описание</th><th>Порядок</th><th>Действия</th></tr></thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($categories)): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['description']); ?></td>
                                <td><?php echo $row['sort_order']; ?></td>
                                <td>
                                    <a href="#" class="btn-edit" onclick="editCategory(<?php echo htmlspecialchars(json_encode($row)); ?>)">✏️</a>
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
    <div class="form-popup" id="categoryForm">
        <h3 id="formTitle">Добавить категорию</h3>
        <form method="POST">
            <input type="hidden" name="id" id="cat_id" value="0">
            <div class="form-group"><label>Название</label><input type="text" name="name" id="cat_name" required></div>
            <div class="form-group"><label>Описание</label><textarea name="description" id="cat_description" rows="3"></textarea></div>
            <div class="form-group"><label>Порядок сортировки</label><input type="number" name="sort_order" id="cat_sort_order" value="0"></div>
            <button type="submit" name="save_category" class="btn-save">Сохранить</button>
            <button type="button" class="btn-cancel" onclick="hideForm()">Отмена</button>
        </form>
    </div>
    
    <script>
        function showForm() { document.getElementById('categoryForm').style.display = 'block'; document.getElementById('overlay').style.display = 'block'; document.getElementById('formTitle').innerText = 'Добавить категорию'; document.getElementById('cat_id').value = '0'; document.getElementById('cat_name').value = ''; document.getElementById('cat_description').value = ''; document.getElementById('cat_sort_order').value = '0'; }
        function hideForm() { document.getElementById('categoryForm').style.display = 'none'; document.getElementById('overlay').style.display = 'none'; }
        function editCategory(c) { showForm(); document.getElementById('formTitle').innerText = 'Редактировать категорию'; document.getElementById('cat_id').value = c.id; document.getElementById('cat_name').value = c.name; document.getElementById('cat_description').value = c.description || ''; document.getElementById('cat_sort_order').value = c.sort_order; }
    </script>
</body>
</html>