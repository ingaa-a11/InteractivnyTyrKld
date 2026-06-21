<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: auth.php");
    exit;
}

$host="localhost";
$db="diplom";
$user="root";
$pass="";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Ошибка подключения: ".$conn->connect_error);

$submit_message = "";

// ---------------------- Добавление отзыва ----------------------
if(isset($_POST['submit_review'])){
    $username = $_SESSION['user'];
    $review = trim($_POST['review']);

    if($review !== ""){
        $stmt = $conn->prepare("INSERT INTO reviews (username, review) VALUES (?, ?)");
        $stmt->bind_param("ss", $username, $review);
        if($stmt->execute()){
            $submit_message = "Спасибо за ваш отзыв!";
        } else {
            $submit_message = "Ошибка при добавлении отзыва.";
        }
    }
}

// ---------------------- Получение отзывов ----------------------
$reviews = $conn->query("SELECT * FROM reviews ORDER BY created_at DESC");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style_review.css">
    <title>Document</title>
    
</head>
<body>
    <!-- ======== Блок отзывов ======== -->
<div class="review-block" style="background:#333333a8 ;">
    <h2>Отзывы <br> <a href="admin.php">вернуться</a></h2>
    

   

    <!-- Список отзывов -->
    <?php while($row = $reviews->fetch_assoc()): ?>
    <div class="review">
        <strong><?= htmlspecialchars($row['username']) ?>:</strong>
        <p><?= htmlspecialchars($row['review']) ?></p>
        <?php if($_SESSION['role']=='admin'): ?>
        <form method="POST" action="delete_review.php" style="display:inline;">
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <button class="delete-btn">Удалить</button>
        </form>
        <?php endif; ?>
    </div>
    <?php endwhile; ?>
    
</div>

</body>
</html>
