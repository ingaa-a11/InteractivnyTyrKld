<?php
// Подключение к базе
$host = 'localhost';
$db = 'diplom';
$user = 'root';
$pass = '';


$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Ошибка подключения: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8");

// === ПРОСТАЯ АНАЛИТИКА ===
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM users"))['cnt'];

$today_users = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT COUNT(*) as cnt FROM users WHERE DATE(created_at) = CURDATE()"
))['cnt'];

$week_users = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT COUNT(*) as cnt FROM users WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)"
))['cnt'];

$month_users = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT COUNT(*) as cnt FROM users WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)"
))['cnt'];

// Последние 10 регистраций
$last_reg = mysqli_query($conn, "SELECT id, username, created_at 
                                 FROM users 
                                 ORDER BY created_at DESC LIMIT 10");


$site_stats = mysqli_query(
    $conn,

    "SELECT * FROM site_stats"
);

$time_stats = mysqli_query(
    $conn,

    "SELECT

page_name,

AVG(seconds_spent) as avg_time

FROM page_time

GROUP BY page_name"
);

$creature_stats = mysqli_query(
    $conn,

    "SELECT * FROM creature_views

ORDER BY views DESC"
);

?>


<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Аналитика регистраций</title>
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
            padding-top: 10px;
            padding-bottom: 10px;
            background-color: white;
            border-radius: 20px;
            box-shadow: #333333a8 -12px 8px 5px 0px;
            font-size: 26px;
            margin-bottom: 25px;
        }

        .box {

            width: 90%;
            max-width: 1100px;
            margin: 30px auto;
            background-image: url("img/admin.png");
            background: #333333a8;
            background-size: cover;
            background-repeat: no-repeat;
            border: 1px solid black;
            border-radius: 50px;
            padding: 30px;
            box-shadow: #333333ce -9px 5px 9px 5px;
            text-align: center;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 25px 0;
        }

        .stat-card {
            background-color: rgba(255, 255, 255, 0.95);
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .highlight {
            font-size: 32px;
            font-weight: bold;
            color: #d32f2f;
            display: block;
            margin-top: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            margin-top: 20px;
        }

        th,
        td {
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

        a {
            margin-top: -20px;
            text-decoration: none;
            color: black;
        }
    </style>
</head>

<body>

    <div class="box">
        <h2>Аналитика регистраций <br><a href="admin.php">вернуться</a> </h2>

        <div class="stats-grid">
            <div class="stat-card">
                <strong>Всего пользователей</strong><br>
                <span class="highlight"><?= $total_users ?></span>
            </div>
            <div class="stat-card">
                <strong>За сегодня</strong><br>
                <span class="highlight"><?= $today_users ?></span>
            </div>
            <div class="stat-card">
                <strong>За неделю</strong><br>
                <span class="highlight"><?= $week_users ?></span>
            </div>
            <div class="stat-card">
                <strong>За месяц</strong><br>
                <span class="highlight"><?= $month_users ?></span>
            </div>
        </div>

        <h2 style="font-size: 22px; margin: 40px 0 15px 0;">Последние регистрации</h2>

        <table>
            <tr>
                <th>ID</th>
                <th>Имя пользователя</th>
                <th>Дата регистрации</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($last_reg)): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['username']) ?></td>
                    <td><?= $row['created_at'] ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
        <h2 style="margin-top:40px;">
            Статистика посещений
        </h2>

        <table style="color: black">

            <tr>
                <th>Страница</th>
                <th>Посещения</th>
            </tr>

            <?php while ($stat = mysqli_fetch_assoc($site_stats)): ?>

                <tr>

                    <td>
                        <?= $stat['page_name'] ?>
                    </td>

                    <td style="color:black;">
                        <?= $stat['visits'] ?>
                    </td>

                </tr>

            <?php endwhile; ?>

        </table>
        <h2 style="margin-top:40px;">
            Среднее время на странице
        </h2>

        <table>

            <tr>

                <th>
                    Страница
                </th>

                <th>
                    Среднее время
                </th>

            </tr>

            <?php while ($time = mysqli_fetch_assoc($time_stats)): ?>

                <tr>

                    <td>
                        <?= $time['page_name'] ?>
                    </td>

                    <td style=";color:#black;">

                        <?= round($time['avg_time']) ?> сек

                    </td>

                </tr>

            <?php endwhile; ?>

        </table>
        <h2 style="margin-top:40px;">
            Популярность викторин
        </h2>

        <table>

            <tr>

                <th>
                    Викторина
                </th>

                <th>
                    Открытий
                </th>

            </tr>

            <?php while ($creature = mysqli_fetch_assoc($creature_stats)): ?>

                <tr>

                    <td>
                        <?= htmlspecialchars($creature['creature_name']) ?>
                    </td>

                    <td style="color:black;">

                        <?= $creature['views'] ?>

                    </td>

                </tr>

            <?php endwhile; ?>

        </table>

    </div>

</body>

</html>