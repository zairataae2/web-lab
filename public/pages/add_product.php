<?php
// Обработка POST-запроса
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['prod_title']);
    $price = floatval($_POST['prod_price']);

    if (!empty($title) && $price > 0) {
        $stmt = $pdo->prepare("INSERT INTO products (title, price) VALUES (?, ?)");
        if ($stmt->execute([$title, $price])) {
            echo "<div style='background: #e8f5e9; color: #2e7d32; padding: 15px; border-left: 5px solid #4caf50; border-radius: 4px; margin-bottom: 20px;'>
                    Товар успешно добавлен! <a href='index.php?page=catalog'>Перейти в каталог</a>
                  </div>";
        } else {
            echo "<div class='error-box'>Ошибка при добавлении.</div>";
        }
    } else {
        echo "<div class='error-box'>Заполните все поля корректно!</div>";
    }
}
?>

<h2>Добавление нового товара</h2>
<a href="index.php?page=catalog">← Назад в каталог</a>
<hr>

<form class="review-form" action="index.php?page=add_product" method="POST">
    <label>Название товара:</label>
    <input type="text" name="prod_title" required maxlength="100"><br><br>
    
    <label>Цена (руб.):</label>
    <input type="number" step="0.01" name="prod_price" required><br><br>
    
    <button type="submit">Сохранить товар</button>
</form>