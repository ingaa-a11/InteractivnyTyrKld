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

if(!isset($_POST['page'])){
    die("Нет page");
}

$page = mysqli_real_escape_string(
    $conn,
    $_POST['page']
);

$time = intval($_POST['time']);

mysqli_query($conn,

"INSERT INTO page_time

(page_name, seconds_spent)

VALUES

('$page', '$time')");

echo "ok";

?>