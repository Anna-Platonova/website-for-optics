<?php 
include "config/db.php";
require_once "functions.php";

//добавляем страницу в историю
if(isset($_GET['id_news'])) {
    $id = $_GET['id_news'];
    $query = mysqli_query($db, "SELECT * FROM news WHERE id_news = $id");
    $newsItem = mysqli_fetch_assoc($query);
    $pageName = "Новость: " . ($newsItem ? $newsItem['name_News'] : "Детальная новость");
    addToHistory($pageName, 'news.php?id_news=' . $id);
} else {
    //addToHistory('Список новостей', 'news.php');
}

include "top/head.php";
?>

<main class="content-wrapper">
    <section class="info-section" style="width: 100%; background: white; padding: 20px; border-radius: 10px;">
        
        <?php
        // ПРОВЕРКА: Если в адресе есть ?id_news=...
        if(isset($_GET['id_news'])) {
            $id = $_GET['id_news'];
            $query = mysqli_query($db, "SELECT * FROM news WHERE id_news = $id");
            $news = mysqli_fetch_assoc($query);

            echo "<a href='news.php' style='color: #FB3034;'>← Назад к списку</a>";
            echo "<h2>" . htmlspecialchars($news['name_News']) . "</h2>";
            
            if ($news['pic_news'] != '') {
                echo "<img src='images/" . htmlspecialchars($news['pic_news']) . "' style='max-width:300px; float:left; margin: 0 20px 20px 0;'>";
            }
            
            echo "<p>" . nl2br(htmlspecialchars($news['long_News'])) . "</p>";
            echo "<div style='clear:both;'></div>";

        } else {
            echo "<h2>Наши акции и новости</h2><br>";
            
            $result = mysqli_query($db, "SELECT * FROM news");
            
            while($row = mysqli_fetch_assoc($result)) {
                echo "<div class='news-item' style='border-bottom: 1px solid #ccc; padding-bottom: 20px; margin-bottom: 20px;'>";
                echo "<h4>" . htmlspecialchars($row['name_News']) . "</h4>";
                echo "<p>" . htmlspecialchars($row['short_News']) . "</p>";
                echo "<a href='news.php?id_news=" . $row['id_news'] . "' style='color: #FB3034; font-weight: bold;'>Подробнее...</a>";
                echo "</div>";
            }
        }
        ?>

    </section>
</main>

<?php include "top/foot.php"; ?>