<?php
// Переменная $user будет хранить данные, если студент найден
$user = null;

// Проверяем, передан ли GET-параметр id в ссылке (например, index.php?page=user&id=1)
if (isset($_GET['id'])) {
    // Безопасно приводим id к целому числу (защита от SQL-инъекций)
    $id = intval($_GET['id']);
    
    // Используем подготовленный запрос PDO для выборки студента
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch();
}
?>

<h2>Карточка студента</h2>
<a href="index.php?page=students">← Назад к списку</a>
<hr>

<?php if ($user): ?>
    <!-- Если студент найден, выводим его данные -->
    <div style="background: #f5f0e6; padding: 20px; border-radius: 4px; border-left: 4px solid #8d6e63; margin-top: 20px;">
        <p><b>ID:</b> <?= htmlspecialchars($user['id']) ?></p>
        <p><b>Имя:</b> <?= htmlspecialchars($user['name']) ?></p>
        <p><b>Email:</b> <?= htmlspecialchars($user['email']) ?></p>
    </div>
<?php else: ?>
    <!-- Если id не передан или студент не найден -->
    <div class="error-box">
        <p>Студент не найден! Убедитесь, что вы перешли по правильной ссылке.</p>
    </div>
<?php endif; ?>