<?php
// 1. ОБРАБОТЧИК ФОРМЫ: сработает, только если данные пришли методом POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username    = trim($_POST['username'] ?? '');
    $review_text = trim($_POST['review_text'] ?? '');

    // Записываем, только если оба поля заполнены
    if ($username !== '' && $review_text !== '') {
        // Подготовленный запрос PDO: защита от SQL-инъекций
        $stmt = $pdo->prepare(
            "INSERT INTO reviews (username, review_text) VALUES (:username, :review_text)"
        );
        $stmt->execute([
            ':username'    => $username,
            ':review_text' => $review_text,
        ]);

        // Паттерн POST/Redirect/GET: защита от повторной отправки при обновлении
        header('Location: index.php?page=reviews');
        exit;
    }
}

// 2. ВЫВОД СПИСКА: свежие отзывы сверху
$stmt = $pdo->query("SELECT id, username, review_text, dt_created FROM reviews ORDER BY dt_created DESC");
$reviews = $stmt->fetchAll();
?>

<h2>Отзывы клиентов</h2>

<?php if (empty($reviews)) { ?>
    <p>Отзывов пока нет. Будьте первым!</p>
<?php } else { ?>
    <?php foreach ($reviews as $review) { ?>
        <div style="border:1px solid #ddd; border-radius:4px; padding:12px 15px; margin-bottom:12px; background:#fff;">
            <strong><?php echo htmlspecialchars($review['username']); ?></strong>
            <span style="color:#777; font-size:13px;">&nbsp;<?php echo htmlspecialchars($review['dt_created']); ?></span>
            <p style="margin:8px 0 0;"><?php echo htmlspecialchars($review['review_text']); ?></p>
        </div>
    <?php } ?>
<?php } ?>

<h3>Оставить отзыв</h3>
<form method="post" action="index.php?page=reviews">
    <p>
        <label>Ваше имя:<br>
            <input type="text" name="username" maxlength="50" required style="width:300px; padding:6px;">
        </label>
    </p>
    <p>
        <label>Текст отзыва:<br>
            <textarea name="review_text" rows="4" required style="width:400px; padding:6px;"></textarea>
        </label>
    </p>
    <p><button type="submit">Отправить отзыв</button></p>
</form>