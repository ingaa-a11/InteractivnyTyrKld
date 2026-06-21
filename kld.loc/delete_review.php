<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['role']!=='admin'){
    die("Нет доступа");
}

$host="localhost"; $db="diplom"; $user="root"; $pass="";
$conn = new mysqli($host,$user,$pass,$db);
if($conn->connect_error) die("Ошибка подключения: ".$conn->connect_error);

if(isset($_POST['id']) && is_numeric($_POST['id'])){
    $id=intval($_POST['id']);
    $stmt=$conn->prepare("DELETE FROM reviews WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
}

header("Location: admin_review_delete.php");
exit;
