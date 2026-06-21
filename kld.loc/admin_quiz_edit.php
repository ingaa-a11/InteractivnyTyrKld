<?php
$host = 'localhost';
$db = 'diplom';
$user = 'root';
$pass = '';

$conn = mysqli_connect($host, $user, $pass, $db);
mysqli_set_charset($conn, "utf8mb4");   // ← Важно: utf8mb4

// Создание таблицы (если нет)
mysqli_query($conn, "
CREATE TABLE IF NOT EXISTS quiz_questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    page VARCHAR(50) NOT NULL,
    item_name VARCHAR(255) NOT NULL,
    question TEXT NOT NULL,
    correct_answer TEXT NOT NULL,
    wrong_answers TEXT NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_item (page, item_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
");

$message = '';

if ($_POST) {
    $page = $_POST['page'];
    $item_name = $_POST['item_name'];
    $question = $_POST['question'];
    $correct = $_POST['correct'];
    $wrong_list = array_filter(array_map('trim', explode("\n", $_POST['wrong'])));
    $wrong_json = json_encode($wrong_list, JSON_UNESCAPED_UNICODE);   // ← Ключевой момент

    $sql = "INSERT INTO quiz_questions (page, item_name, question, correct_answer, wrong_answers)
            VALUES (?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE 
            question = VALUES(question),
            correct_answer = VALUES(correct_answer),
            wrong_answers = VALUES(wrong_answers)";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssss", $page, $item_name, $question, $correct, $wrong_json);
    mysqli_stmt_execute($stmt);

    $message = "Сохранено: " . htmlspecialchars($item_name);
}

// Загрузка
$quizzes = [];
$res = mysqli_query($conn, "SELECT * FROM quiz_questions ORDER BY page, item_name");
while ($row = mysqli_fetch_assoc($res)) {
    $quizzes[$row['page']][$row['item_name']] = $row;
}
?>


<!DOCTYPE html>

<html lang="ru">

<head>

    <meta charset="UTF-8">

    <title>Админ — Редактирование викторин</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: white;
          
        }

        .form {
          background: #3333336b;
            padding: 20px;
            margin: 20px 0;
            border: 2px solid #000000;
            border-radius: 8px;
            font-size: 21px;
        }

        input,
        textarea {
            font-size: 18px;
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            box-sizing: border-box;
        }

        button {
            padding: 12px 20px;
            background: #27ae60;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }

        h2 {
            color: black;
        }
        a {
            color: black;
            text-decoration: none;
            margin: 0 10px;
            font-size: 20px;
              font-weight: bold;
        }
    </style>

</head>

<body>

    <div class="container">

        <h1>Редактирование вопросов викторин</h1>| 
        <a href="admin.php">вернуться</a>


        <?php if ($message)
            echo "<p style='color:green;font-weight:bold;'>$message</p>"; ?>



        <h2>Страница 5 — Третьяковская галерея</h2>

        <?php foreach (['Чёрный квадрат', 'Дети, бегущие от грозы', 'Буря'] as $name): ?>

            <div class="form">

                <form method="POST">

                    <input type="hidden" name="page" value="page5">

                    <input type="hidden" name="item_name" value="<?= htmlspecialchars($name) ?>">

                    <h3><?= htmlspecialchars($name) ?></h3>



                    <p>Вопрос:</p>

                    <textarea name="question" rows="2"
                        required><?= htmlspecialchars($quizzes['page5'][$name]['question'] ?? '') ?></textarea>



                    <p>Правильный ответ:</p>

                    <input type="text" name="correct"
                        value="<?= htmlspecialchars($quizzes['page5'][$name]['correct_answer'] ?? '') ?>" required>



                    <p>Неправильный ответ:</p>

                    <textarea name="wrong"
                        rows="4"><?= htmlspecialchars(implode("\n", json_decode($quizzes['page5'][$name]['wrong_answers'] ?? '[]', true))) ?></textarea>



                    <button type="submit">Сохранить</button>

                </form>

            </div>

        <?php endforeach; ?>



        <hr>

        <h2>Страница 4 — Музей Мирового океана</h2>

        <?php foreach (['Пиранья', 'Арапайма', 'Принцесса Бурунди', 'Королевский ложнохромис'] as $name): ?>

            <div class="form">

                <form method="POST">

                    <input type="hidden" name="page" value="page4">

                    <input type="hidden" name="item_name" value="<?= htmlspecialchars($name) ?>">

                    <h3><?= htmlspecialchars($name) ?></h3>



                    <p>Вопрос:</p>

                    <textarea name="question" rows="2"
                        required><?= htmlspecialchars($quizzes['page4'][$name]['question'] ?? '') ?></textarea>



                    <p>Правильный ответ:</p>

                    <input type="text" name="correct"
                        value="<?= htmlspecialchars($quizzes['page4'][$name]['correct_answer'] ?? '') ?>" required>



                    <p>Неправильный ответ:</p>

                    <textarea name="wrong"
                        rows="4"><?= htmlspecialchars(implode("\n", json_decode($quizzes['page4'][$name]['wrong_answers'] ?? '[]', true))) ?></textarea>



                    <button type="submit">Сохранить</button>

                </form>

            </div>

        <?php endforeach; ?>

    </div>

</body>


</html>