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

if(!isset($_GET['page'])){
    die("Нет page");
}

$page = mysqli_real_escape_string($conn, $_GET['page']);

// Проверка записи
$check = mysqli_query($conn,

"SELECT * FROM site_stats
WHERE page_name='$page'");

// Если нет записи
if(mysqli_num_rows($check) == 0){

    mysqli_query($conn,

    "INSERT INTO site_stats
    (page_name, visits)

    VALUES

    ('$page', 0)");
}

// Увеличиваем посещения
mysqli_query($conn,

"UPDATE site_stats

SET visits = visits + 1

WHERE page_name='$page'");

echo "OK";

?>