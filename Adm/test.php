<?php
echo "Путь к текущему файлу: " . __DIR__ . "<br>";
echo "Путь к functions.php: " . __DIR__ . '/../functions.php' . "<br>";

if (file_exists(__DIR__ . '/../functions.php')) {
    echo "✅ functions.php найден!<br>";
    require_once __DIR__ . '/../functions.php';
    echo "✅ functions.php загружен!<br>";
} else {
    echo "❌ functions.php НЕ найден!<br>";
}