<?php
require_once 'functions.php';
$bestSellers = getBestSellers(4);
$latestNews = getLatestNews(3);
include 'top/head.php';
?>

<div class="container">
    <h1>Добро пожаловать в оптику доктора Цветкова!</h1>
    <p>Профессиональный подбор очков и контактных линз. Современное оборудование. Опытные специалисты.</p>
    
    <h2>⭐ Хиты продаж</h2>
    <div class="products-grid">
        <?php foreach ($bestSellers as $product): ?>
            <div class="product-card">
                <h3><?= htmlspecialchars($product['name']) ?></h3>
                <p class="price"><?= number_format($product['price'], 0, '.', ' ') ?> ₽</p>
                <a href="product.php?id=<?= $product['id'] ?>" class="btn">Подробнее</a>
            </div>
        <?php endforeach; ?>
    </div>
    
    <h2>📰 Новости и акции</h2>
    <div class="products-grid">
        <?php foreach ($latestNews as $news): ?>
            <div class="product-card">
                <h3><?= htmlspecialchars($news['name_News']) ?></h3>
                <p><?= htmlspecialchars(mb_substr($news['short_News'], 0, 100)) ?>...</p>
                <a href="news_detail.php?id=<?= $news['id_news'] ?>" class="btn">Читать →</a>
            </div>
        <?php endforeach; ?>
    </div>

<?php include 'top/foot.php'; ?>