<nav>
    <li><a href="index.php">Главная</a></li>
    <li><a href="news.php">Новости</a></li>
    <li><a href="index_shop.php">Магазин</a></li>
    <?php if (!empty($username)): ?>
        <li><a href="history.php">История</a></li>
        <li><a href="profile.php">Личный кабинет</a></li>
        <li><a href="callback.php">Обратный звонок</a></li>
        <li><a href="orders.php">Мои заказы</a></li>
        <li><a href="favorites.php">Избранное</a></li>
    <?php if (isAdmin()): ?>
        <li><a href="Adm/index.php" style="background: #FB3034;">Админ-панель</a></li>
    <?php endif; ?>
    <?php endif; ?>
</nav>
