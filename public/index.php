<?php
/**
 * ГЛАВНЫЙ КОНТРОЛЛЕР (FRONT CONTROLLER)
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

// 1. Инициализация конфигурации и подключения к БД
require_once __DIR__ . '/config/db.php';

// 2. Обработка GET-параметра маршрутизации
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// 3. БЕЗОПАСНОСТЬ: защита от Path Traversal
$page = basename($page);

// 4. Формирование пути к файлу страницы
$page_file = __DIR__ . "/pages/{$page}.php";

// 5. Подключение шапки сайта
include_once __DIR__ . '/includes/header.php';

// 6. Динамическая маршрутизация контента
if (file_exists($page_file)) {
    include $page_file;
} else {
    header("HTTP/1.0 404 Not Found");
    echo '<div class="error-box">';
    echo '<h2>Ошибка 404: Страница не найдена</h2>';
    echo '<p>Запрошенный вами раздел меню или внутренний модуль отсутствует на данном сервере.</p>';
    echo '</div>';
}

// 7. Подключение подвала сайта
include_once __DIR__ . '/includes/footer.php';
?>