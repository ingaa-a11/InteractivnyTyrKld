<?php

$host = 'localhost';
$db = 'diplom';
$user = 'root';
$pass = '';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Ошибка подключения");
}

mysqli_set_charset($conn, "utf8");

$name = mysqli_real_escape_string(
    $conn,
    $_GET['name']
);

mysqli_query($conn,

"INSERT INTO creature_views
(creature_name, views)

VALUES

('$name', 1)

ON DUPLICATE KEY UPDATE

views = views + 1");

echo "ok";

?>