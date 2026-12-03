<h2>Список студентов</h2>
<a href="index.php?page=add_student"><b>Добавить нового студента</b></a>
<hr>
<ul>
    <?php
    // Переменная $pdo уже подключена в главном index.php
    $stmt = $pdo->query("SELECT * FROM users ORDER BY id ASC");
    $users = $stmt->fetchAll();

    if (!empty($users)) {
        foreach ($users as $row) {
            // Генерируем GET-запрос: передаем id в ссылке
            echo "<li>";
            echo "<a href='index.php?page=user&id=" . htmlspecialchars($row['id']) . "'>" 
                 . htmlspecialchars($row['name']) . "</a>";
            echo "</li>";
        }
    } else {
        echo "<li>Студентов пока нет.</li>";
    }
    ?>
</ul>