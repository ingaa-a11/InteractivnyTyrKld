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
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="style_review.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fugaz+One&family=Italiana&family=Kings&family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300..700;1,300..700&family=Fugaz+One&family=Italiana&family=Kings&family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <title>Document</title>

</head>
<body>
 
</div>
   <div class="upMain1">
    <h1 class="first">KALININGRAD</h1>
    
    <div class="upMain2">
    <a class="ferst" href="#main3">▸МЕСТА◂</a>
    <a href="#about">▸О НАС◂</a>
    <a href="#contacts">▸КОНТАКТЫ◂</a>
    <a href="index.php">▸ВЫХОД◂</a>
</div>
 
   </div> 
   <div class="main1">
    <img class="mainimg" src="img/Фон2.png" alt="" id="mainImage" >
    
    <button class="change-btn" onclick="changeImage()">
        <img src="img/ca468febae21a21657825847fb27db6c-Photoroom.png" alt="" width="100px">
      </button>
    
    
    <div class="text-overlay">ИНТЕРАКТИВНЫЙ ТУР</div>




   
   

   </div>
   
   <div class="main2" id="about">
   <img class="box slide active" src="img/7d718df486f60a8e8c2fc19cc0b58964 1.png" alt="">
    <div class="box two">
        <h1>больше о <br> Калининграде без <br> покупки билетов.
        </h1>
        <p>Наш интерактивный тур поможет вам познакомиться с экспозициями города через  виртуальные экскурсии</p>
        <div class="circle-button" id="circleButton"  >
            
          <a href="#main3"><img src="img/i-Photoroom.png" alt="" width="150px">
            </a> 
            <div class="tooltip wave-text"><span>о</span> <span>з</span> <span>н</span> <span>а</span> <span>к</span> <span>о</span> <span>м</span> <span>и</span> <span>т</span> <span>ь</span> <span>с</span> <span>я</span> </div>

        </div>
    </div>
    <img class="box slide" src="img/image 1.png" alt="">
</div>

<div class="main3" id="main3">
    <div class="boxx1 ">
        <img src="img/ff1e6b5aec5ecc0860c9bbffeade16fa 1.png" alt="" height="600px">

        <div class="boxx1-bottom">
            <img src="img/девка персик.png" alt="Левая нижняя картинка" height="200px">
        </div>
      
    
    </div>
    <div class="boxx2">
        <h1 class="h3">Познакомьтесь с музеями в <br>новом формате! </h1>
        <p class="p3">Исследуйте экспозиции Третьяковской галереи и Музея Мирового Океана,  просмотрите виртуальные выставки и взаимодействуйте с экспонатами, чтобы получить уникальный опыт.</p>
</div>
    <div class="boxx3"><img src="img/ff1e6b5aec5ecc0860c9bbffeade16fa 2.png" alt="" height="600px">
       
        
        <button class="animated-button">
            <a href="#main4"></a>
        </button> 
        
        <div class="boxx3-bottom">
       <div class="img-boxx3-bottom">    
        <img src="img/КАРТИНА2.png" alt="правая нижняя картинка" height="300px">
    </div></div> </div>
</div>
<div class="main4" id="main4">
    <div class="boxx4"><img class="vodrosli" src="img/водросли1.png" alt="" height="500px">
        <div class="text-overlay2 tower" id="text">Единственный в стране комплексный морской музей –   Сейчас в музейный комплекс входят 18 объектов, и практически все можно обозначить прилагательными в превосходной степени.
        </div>
    </div>
    <div class="boxx5" id="boxx5">
        <div class="video-circle">
            <video autoplay muted loop>
                <source src="img/video_media_block - Trim.mp4" type="video/mp4">
               
            </video>
          
            </div>
            <div class="text-below">
                Ежегодно в Музее Мирового океана открываются около 100 выставок и проводится более 150 мероприятий.
            </div>
    </div>
    <div class="boxx6"><img class="vodrosli" src="img/водросли2.png" alt="" height="500px">
        <button class="animated2-button" onclick="window.location.href='page4.php'">
            <div class="wave-button">
             <div class="wave-text wave-textTWO ">
              
                <span>о</span>
                <span>з</span>
                <span>н</span>
                <span>а</span>
                <span>к</span>
                <span>о</span>
                <span>м</span>
                <span>и</span>
                <span>т</span>
                <span>ь</span>
                <span>с</span>
                <span>я</span>
            </div></div>
            <img class="button-image-skat" src="img/скат.png" alt="">
           
        </button>
        
    </div>
</div>
<div class="main5">
    <div class="boxx7">
        <img src="img/🤍✨-Photoroom 1.png" alt="" height="700px" class="skulptura">
        <div class="text-overlay2  " id="text2">История, культура, многообразие большого народа, станут ядром выставочных проектов музея. Жители и гости могут,прочувствовать высокий уровень  художественного богатства России.
        </div>

    </div>
    <div class="boxx8">
    <div class="Hild-boxx8">
        <div class="videoRamka">
            <video autoplay muted loop class="video">
                <source src="img/TGK[видео].mp4" type="video/mp4">
            </video>
        </div>
        <img src="img/Рамка-Photoroom.png" alt="" class="overlay-img">
    </div>
   
    <p class="text-below numTwo">Миссия музея направлена на то, чтобы показывать лучшие образцы российского искусства.</p>
</div>
    
    
    
    <div class="boxx9">
        <img src="img/🤍✨-Photoroom 2.png" alt="" height="700px" class="skulptura2">
        <button class="animated3-button" onclick="window.location.href='page5.php'">
            <div class="wave-buttonTWO">
                <div class="wave-text wave-textTHREE ">
                   <span>о</span>
                   <span>з</span>
                   <span>н</span>
                   <span>а</span>
                   <span>к</span>
                   <span>о</span>
                   <span>м</span>
                   <span>и</span>
                   <span>т</span>
                   <span>ь</span>
                   <span>с</span>
                   <span>я</span>
               </div></div>
            <img class="button-image-kisti" src="img/kistiotsilka1.png" alt=""></button>
</div>
</div>
<!-- ======== Блок отзывов ======== -->
<div class="review-block  " style="padding-bottom:20px;" >
    <h2 style="border:1px solid black" >Отзывы</h2>

    <!-- Форма добавления отзыва -->
   
    <form method="POST" class="review-form">
        <textarea name="review" placeholder="Ваш отзыв" required></textarea>
        <br>
        
        <button name="submit_review" class="submit_review" >Отправить</button>
    </form>

    <div class="reviews-container"> <!-- Список отзывов -->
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
    <?php endwhile; ?></div>
</div>



<footer class="site-footer" id="contacts">
    <div class="footer-content" id="foot">
        <div class="footer-section contact">
            <h2>Контакты</h2>
            <p> <a class="Abottom" href="mailto:info@example.com">info@example.com</a></p>
            <p> <a class="Abottom" href="tel:+7985654318">+7985654318</a></p>
        </div>
        <div class="footer-section social">
            <h2>Социальные сети</h2>
            <ul>
                <li><a class="Abottom" href="#">MAX</a></li>
                <li><a  class="Abottom" href="#">VK</a></li>
                
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; 2026 Ваша Компания. Все права защищены.</p>
    </div>
</footer>
<button id="floatingStartBtn" class="floating-start-btn">
   <h2>НАЧАТЬ!</h2> 
</button>

<script>
    document.getElementById('circleButton').addEventListener('click', function() {
    // Добавляем эффект "прыжка"
    this.classList.add('jump');

    // Убираем класс через 300 мс, чтобы анимация повторялась
    setTimeout(() => {
        this.classList.remove('jump');
    }, 300);
});






let currentIndex = 0;
const slides = document.querySelectorAll('.box.slide');

function showNextSlide() {
    slides[currentIndex].classList.remove('active'); // Убираем активный класс у текущего изображения
    currentIndex = (currentIndex + 1) % slides.length; // Переход к следующему изображению
    slides[currentIndex].classList.add('active'); // Добавляем активный класс к следующему изображению
}

// Запускаем смену изображений каждые 3 секунды
setInterval(showNextSlide, 3000);





   
    let isLightOn = false;

function changeImage() {
  const img = document.getElementById('mainImage');

  if (!isLightOn) {
    img.src = "img/IMG_6293 — копия.PNG"; // картинка со светом
    img.classList.add('light-on'); // добавляем класс для изменения размера
  } else {
    img.src = "img/Фон2.png"; // обычная картинка
    img.classList.remove('light-on'); // возвращаем обычный размер
  }

  isLightOn = !isLightOn;
}

</script>


<script>
    function toggleForms(event) {
        event.preventDefault(); // Предотвращаем переход по ссылке

        const registrationForm = document.getElementById('registration-form');
        const loginForm = document.getElementById('login-form');
        const formTitle = document.getElementById('form-title');

        if (registrationForm.style.display === "none") {
            registrationForm.style.display = "block";
            loginForm.style.display = "none";
            formTitle.textContent = "Регистрация";
        } else {
            registrationForm.style.display = "none";
            loginForm.style.display = "block";
            formTitle.textContent = "Вход";
        }
    }
</script>
<script>
document.getElementById('floatingStartBtn').addEventListener('click', function() {
    document.getElementById('boxx5').scrollIntoView({
        behavior: "smooth"
    });
});
</script>
   

</body>
</html>
