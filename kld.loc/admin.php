<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    die("Доступ запрещён");
}

// Подключение к БД
$conn = new mysqli("localhost", "root", "", "diplom");
if ($conn->connect_error) {
    die("Ошибка подключения: " . $conn->connect_error);
}

// Получить всех пользователей
$result = $conn->query("SELECT id, username, role FROM users");
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель</title>
    <style>
        body {
            background-image: url('img/Фон.png');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            overflow-x: hidden;
            font-family: "Cormorant Garamond", serif;
            margin: 0;
            padding: 20px;
        }

        h2 {
            color: rgb(0, 0, 0);
            text-align: center;
            padding: 15px;
            background-color: white;
            border-radius: 20px;
            box-shadow: #333333a8 -12px 8px 5px 0px;
            font-size: 26px;
            margin-bottom: 25px;
        }

        .box {
          
            width: 60%;
            margin: 100px auto;
            background-image: url("img/admin.png");
            background-size: cover;
           background:#333333a8 ;
            background-repeat: no-repeat;
            border: 1px solid black;
            border-radius: 50px;
            padding: 20px;
            border-radius: 10px;
            box-shadow: #333333ce -9px 5px 9px 5px;
            text-align: center;
            justify-content: center;
 
        }
        

        /* Полупрозрачный фон */
       
        .box > * {
            position: relative;
            z-index: 1;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            overflow: hidden;
            margin-top: 20px;
        }

        th, td {
            padding: 12px 10px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #333;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .btn {
            background: red;
            border: none;
            padding: 8px 12px;
            color: white;
            cursor: pointer;
            border-radius: 5px;
        }

        a {
            color: black;
            text-decoration: none;
            margin: 0 10px;
          
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Админ-панель<br>
        <a href="auth.php">Выход</a> | 
        <a href="admin_review_delete.php">Отзывы</a> | 
        <a href="admin_analitik.php">Аналитика</a>|  <a href="admin_quiz_edit.php">Викторины</a>
    </h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Логин</th>
            <th>Роль</th>
            <th>Действие</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td><?= $row['role'] ?></td>
                <td>
                    <?php if ($row['id'] != $_SESSION['user_id']): ?>
                        <form method="POST" action="delete_user.php" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button class="btn" onclick="return confirm('Удалить пользователя?')">Удалить</button>
                        </form>
                    <?php else: ?>
                        <strong>Это вы</strong>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>