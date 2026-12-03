<h2>Каталог продукции</h2>
<p>Ниже представлен перечень номенклатурных позиций, извлеченный динамически из базы данных.</p>

<!-- Ссылка на добавление товара (POST) -->
<p><a href="index.php?page=add_product" style="display: inline-block; padding: 10px 15px; background: #8d6e63; color: white; text-decoration: none; border-radius: 4px; font-weight: bold;">+ Добавить новый товар</a></p>

<?php
try {
    // Получаем товары из БД
    $stmt = $pdo->query("SELECT id, title, price FROM products ORDER BY id ASC");
    $products = $stmt->fetchAll();

    if (!empty($products)) {
        echo '<table>';
        echo '<thead><tr><th>ID</th><th>Наименование товара (нажмите для просмотра)</th><th>Стоимость (руб.)</th></tr></thead>';
        echo '<tbody>';
        foreach ($products as $row) {
            echo '<tr>';
            echo '<td>' . htmlspecialchars($row['id']) . '</td>';
            
            // Делаем название товара ссылкой (GET-запрос)
            echo '<td><a href="index.php?page=product_item&id=' . htmlspecialchars($row['id']) . '" style="color: #8d6e63; font-weight: bold; text-decoration: none;">' 
                 . htmlspecialchars($row['title']) . '</a></td>';
                 
            echo '<td>' . htmlspecialchars($row['price']) . ' руб.</td>';
            echo '</tr>';
        }
        echo '</tbody>';
        echo '</table>';
    } else {
        echo '<p>В таблице "products" пока нет записей. Добавьте их через форму выше.</p>';
    }
} catch (PDOException $e) {
    echo '<div class="error-box"><strong>Ошибка выполнения SQL-запроса:</strong> ' . htmlspecialchars($e->getMessage()) . '</div>';
}
?>