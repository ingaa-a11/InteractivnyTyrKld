<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role']!=='admin') die("Нет доступа");

$conn = new mysqli("localhost","root","","diplom");
if ($conn->connect_error) die("Ошибка подключения: ".$conn->connect_error);

if(isset($_POST['id']) && is_numeric($_POST['id'])){
    $id=intval($_POST['id']);
    if($id==$_SESSION['user_id']) die("Нельзя удалить себя");

    $stmt=$conn->prepare("DELETE FROM users WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
}

header("Location: admin.php");
exit;

?>
