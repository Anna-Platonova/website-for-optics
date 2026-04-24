<?php
require_once 'functions.php';
$category_id = (int)($_GET['category'] ?? 0);
$search = $_GET['search'] ?? '';
$sort = $_GET['sort'] ?? 'price_asc';
$page = (int)($_GET['page'] ?? 1);
$perPage = 8;

$products = getAllProducts();
$categories = getAllCategories();

// Фильтр по категории
if ($category_id > 0) {
    $products = array_filter($products, fn($p) => $p['category_id'] == $category_id);
}

// Поиск
if ($search) {
    $products = array_filter($products, fn($p) => stripos($p['name'], $search) !== false || stripos($p['description'], $search) !== false);
}

// Сортировка
if ($sort === 'price_asc') {
    usort($products, fn($a, $b) => $a['price'] <=> $b['price']);
} elseif ($sort === 'price_desc') {
    usort($products, fn($a, $b) => $b['price'] <=> $a['price']);
}

// Пагинация
$total = count($products);
$totalPages = ceil($total / $perPage);
$offset = ($page - 1) * $perPage;
$paginated = array_slice($products, $offset, $perPage);

include 'header.php';
?>
<main class="container">
    <h1>📦 Каталог товаров</h1>
    
    <!-- Поиск -->
    <form method="GET" class="search-form">
        <input type="text" name="search" placeholder="Поиск товаров..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit">🔍 Найти</button>
    </form>
    
    <!-- Фильтр по категориям -->
    <div class="categories">
        <a href="?<?= http_build_query(array_filter(['search' => $search, 'sort' => $sort])) ?>" class="cat-btn">Все</a>
        <?php foreach ($categories as $cat): ?>
            <a href="?<?= http_build_query(array_filter(['category' => $cat['id'], 'search' => $search, 'sort' => $sort])) ?>" class="cat-btn"><?= htmlspecialchars($cat['name']) ?></a>
        <?php endforeach; ?>
    </div>
    
    <!-- Сортировка -->
    <div class="sort">
        <span>Сортировать:</span>
        <a href="?<?= http_build_query(array_filter(['category' => $category_id, 'search' => $search, 'sort' => 'price_asc'])) ?>">По возрастанию цены ↑</a>
        <a href="?<?= http_build_query(array_filter(['category' => $category_id, 'search' => $search, 'sort' => 'price_desc'])) ?>">По убыванию цены ↓</a>
    </div>
    
    <!-- Товары -->
    <div class="products-grid">
        <?php foreach ($paginated as $product): ?>
            <div class="product-card">
                <img src="images/<?= $product['image'] ?>" alt="<?= $product['name'] ?>">
                <h3><?= htmlspecialchars($product['name']) ?></h3>
                <p class="price"><?= number_format($product['price'], 0, '.', ' ') ?> ₽</p>
                <p class="stock <?= $product['stock'] > 0 ? 'in-stock' : 'out-stock' ?>"><?= $product['stock'] > 0 ? "✅ В наличии" : "❌ Нет" ?></p>
                <a href="product.php?id=<?= $product['id'] ?>" class="btn btn-primary">Подробнее</a>
            </div>
        <?php endforeach; ?>
    </div>
    
    <!-- Пагинация -->
    <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?<?= http_build_query(array_filter(['category' => $category_id, 'search' => $search, 'sort' => $sort, 'page' => $i])) ?>" class="page-link <?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
</main>
<?php include 'footer.php'; ?>