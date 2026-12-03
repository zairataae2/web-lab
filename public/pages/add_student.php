<h2>Добавление нового студента</h2>
<a href="index.php?page=students">← Назад к списку</a>
<hr>

<?php
// Обработка POST-запроса
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['student_name']);
    $email = trim($_POST['student_email']);

    if (!empty($name) && !empty($email)) {
        // Безопасный INSERT через PDO
        $stmt = $pdo->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
        if ($stmt->execute([$name, $email])) {
            echo "<div class='review' style='border-left-color: green; background: #e8f5e9;'>Студент успешно добавлен! <a href='index.php?page=students'>Посмотреть список</a></div>";
        } else {
            echo "<div class='error-box'>Ошибка при добавлении.</div>";
        }
    } else {
        echo "<div class='error-box'>Заполните все поля!</div>";
    }
}
?>

<!-- HTML-форма отправки POST-запроса -->
<form class="review-form" action="index.php?page=add_student" method="POST">
    <label>Имя студента:</label>
    <input type="text" name="student_name" required><br><br>
    
    <label>Email:</label>
    <input type="email" name="student_email" required><br><br>
    
    <button type="submit">Сохранить в БД</button>
</form>