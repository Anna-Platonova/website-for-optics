<?php
require_once "functions.php";

// Временно отключаем проверку авторизации для теста
// if (!check_user()) {
//     header("Location: login.php");
//     exit;
// }

$history = getHistory();
include "top/head.php";
?>


<main class="content-wrapper">
    <?php if (empty($login1)): ?>
        <!-- Если пользователь не авторизован -->
        <div class="history-container">
            <div class="history-header">
                <h2>История посещений</h2>
            </div>
            <div class="empty-history">
                <p>История доступна только авторизованным пользователям</p>
                <p style="font-size: 14px;">Пожалуйста, <a href="index.php" style="color: #FB3034;">войдите в систему</a> для просмотра истории</p>
            </div>
        </div>
    <?php elseif (empty($history)): ?>
        <!-- Пользователь авторизован, но история пуста -->
        <div class="history-container">
            <div class="history-header">
                <h2>История посещений</h2>
            </div>
            <div class="empty-history">
                <p>История посещений пуста</p>
                <p style="font-size: 14px;">Перейдите на <a href="index.php" style="color: #FB3034;">главную страницу</a> или в раздел <a href="news.php" style="color: #FB3034;">новостей</a></p>
            </div>
        </div>
    <?php else: ?>
        <!-- Показываем историю -->
        <div class="history-container">
            <div class="history-header">
                <h2>История посещенных страниц</h2>
                <a href="clear_history.php" class="clear-btn" onclick="return confirm('Очистить историю посещений?')">Очистить историю</a>
            </div>
            
            <table class="history-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Название страницы</th>
                        <th>Ссылка</th>
                        <th>Время посещения</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $counter = 1; ?>
                    <?php foreach ($history as $item): ?>
                        <tr>
                            <td class="history-number"><?php echo $counter++; ?></td>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td>
                                <a href="<?php echo htmlspecialchars($item['url']); ?>" class="page-link">
                                    Перейти →
                                </a>
                            </td>
                            <td class="time-col"><?php echo $item['time']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>

<?php include "top/foot.php"; ?>