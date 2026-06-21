<?php
$host = 'localhost';
$db = 'diplom';
$user = 'root';
$pass = '';

$conn = mysqli_connect($host, $user, $pass, $db);
mysqli_set_charset($conn, "utf8");

// Статистика
mysqli_query($conn, "INSERT INTO site_stats (page_name, visits) VALUES ('page5',1) ON DUPLICATE KEY UPDATE visits = visits + 1");

// Загружаем викторины из базы
$quizzes = [];
$res = mysqli_query($conn, "SELECT * FROM quiz_questions WHERE page = 'page5'");
while ($row = mysqli_fetch_assoc($res)) {
    $quizzes[$row['item_name']] = $row;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Шедевры Третьяковской галереи в Калининграде</title>
  <link rel="stylesheet" href="style3.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fugaz+One&family=Italiana&family=Kings&family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300..700;1,300..700&family=Fugaz+One&family=Italiana&family=Kings&family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
</head>
<body>
  <video class="bg-video" autoplay loop muted playsinline>
    <source src="img3/video.mp4" type="video/mp4">
  </video>

  <section class="gallery-section">
    <div class="container">
      <div class="header">
        <p class="eyebrow">Третьяковская галерея в Калининграде</p>
        <h2>Шедевры русской живописи</h2>
        <p class="subtitle">Нажмите на картину, чтобы узнать её историю и пройти викторину</p>
      </div>

      <div class="art-grid">
        <div class="art-card" data-name="Чёрный квадрат">
          <img src="img3/image-13-05-26-04-32-2.jpeg" class="art-image" alt="Чёрный квадрат">
          <div class="art-info">
            <h3>Чёрный квадрат</h3>
            <p>Казимир Малевич, 1929</p>
          </div>
        </div>

        <div class="art-card" data-name="Дети, бегущие от грозы">
          <img src="img3/image-13-05-26-04-32-1.jpeg" class="art-image" alt="Дети, бегущие от грозы">
          <div class="art-info">
            <h3>Дети, бегущие от грозы</h3>
            <p>Константин Маковский, 1872</p>
          </div>
        </div>

        <div class="art-card" data-name="Буря">
          <img src="img3/image-13-05-26-04-32.jpeg" class="art-image" alt="Буря">
          <div class="art-info">
            <h3>Буря</h3>
            <p>Иван Айвазовский, 1857</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Модальное окно -->
  <div class="modal" id="modal">
    <div class="modal-content">
      <button class="close-btn" id="close-modal">×</button>
      <img id="modal-image" class="modal-image" src="" alt="">
      <div class="modal-body">
        <h2 id="modal-name"></h2>
        <div class="fact-list" id="modal-facts"></div>
        <div id="modal-game"></div>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const modal = document.getElementById('modal');
      const modalImage = document.getElementById('modal-image');
      const modalName = document.getElementById('modal-name');
      const modalFacts = document.getElementById('modal-facts');
      const modalGame = document.getElementById('modal-game');
      const closeBtn = document.getElementById('close-modal');

      const artworks = {
        "Чёрный квадрат": {
          image: "https://upload.wikimedia.org/wikipedia/commons/thumb/8/8d/Malevich.Black_Square.1915.jpg/800px-Malevich.Black_Square.1915.jpg",
          facts: `
            <div class="fact"><p><strong>Год:</strong> 1929</p></div>
            <div class="fact"><p>Один из самых известных и спорных шедевров XX века.</p></div>
            <div class="fact"><p>Символ супрематизма и «нуль форм» в искусстве.</p></div>
          `,
          game: `<?php 
            $q = $quizzes['Чёрный квадрат'] ?? null;
            if ($q): ?>
              <div class="game-container">
                <p><strong><?=htmlspecialchars($q['question'])?></strong></p>
                <div class="quiz-buttons">
                  <button class="quiz-answer correct"><?=htmlspecialchars($q['correct_answer'])?></button>
                  <?php foreach(json_decode($q['wrong_answers'] ?? '[]', true) as $wrong): ?>
                    <button class="quiz-answer"><?=htmlspecialchars($wrong)?></button>
                  <?php endforeach; ?>
                </div>
                <div class="result"></div>
              </div>
            <?php endif; ?>`
        },
        "Дети, бегущие от грозы": {
          image: "https://upload.wikimedia.org/wikipedia/commons/thumb/0/0f/Makovsky_Children_running_from_a_storm.jpg/800px-Makovsky_Children_running_from_a_storm.jpg",
          facts: `
            <div class="fact"><p><strong>Год:</strong> 1872</p></div>
            <div class="fact"><p>Одна из самых эмоциональных картин Константина Маковского.</p></div>
            <div class="fact"><p>Прекрасно переданы движение и тревога.</p></div>
          `,
          game: `<?php 
            $q = $quizzes['Дети, бегущие от грозы'] ?? null;
            if ($q): ?>
              <div class="game-container">
                <p><strong><?=htmlspecialchars($q['question'])?></strong></p>
                <div class="quiz-buttons">
                  <button class="quiz-answer correct"><?=htmlspecialchars($q['correct_answer'])?></button>
                  <?php foreach(json_decode($q['wrong_answers'] ?? '[]', true) as $wrong): ?>
                    <button class="quiz-answer"><?=htmlspecialchars($wrong)?></button>
                  <?php endforeach; ?>
                </div>
                <div class="result"></div>
              </div>
            <?php endif; ?>`
        },
        "Буря": {
          image: "https://upload.wikimedia.org/wikipedia/commons/thumb/1/1f/Aivazovsky_The_Storm.jpg/800px-Aivazovsky_The_Storm.jpg",
          facts: `
            <div class="fact"><p><strong>Год:</strong> 1857</p></div>
            <div class="fact"><p>Классический морской пейзаж Ивана Айвазовского.</p></div>
            <div class="fact"><p>Мастерски показана сила морской стихии.</p></div>
          `,
          game: `<?php 
            $q = $quizzes['Буря'] ?? null;
            if ($q): ?>
              <div class="game-container">
                <p><strong><?=htmlspecialchars($q['question'])?></strong></p>
                <div class="quiz-buttons">
                  <button class="quiz-answer correct"><?=htmlspecialchars($q['correct_answer'])?></button>
                  <?php foreach(json_decode($q['wrong_answers'] ?? '[]', true) as $wrong): ?>
                    <button class="quiz-answer"><?=htmlspecialchars($wrong)?></button>
                  <?php endforeach; ?>
                </div>
                <div class="result"></div>
              </div>
            <?php endif; ?>`
        }
      };

      // Открытие модального окна
      document.querySelectorAll('.art-card').forEach(card => {
        card.addEventListener('click', () => {
          const name = card.dataset.name;
          fetch('save_creature.php?name=' + encodeURIComponent(name));

          const data = artworks[name];
          if (data) {
            modalImage.src = data.image;
            modalName.textContent = name;
            modalFacts.innerHTML = data.facts;
            modalGame.innerHTML = data.game;

            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
          }
        });
      });

      // Закрытие модального окна
      function closeModal() {
        modal.classList.remove('active');
        document.body.style.overflow = 'auto';
      }

      closeBtn.addEventListener('click', closeModal);
      modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
      document.addEventListener('keydown', (e) => { if (e.key === "Escape") closeModal(); });

      // Обработка ответов
      document.addEventListener('click', (e) => {
        if (e.target.classList.contains('quiz-answer')) {
          const resultDiv = e.target.closest('.game-container').querySelector('.result');
          if (e.target.classList.contains('correct')) {
            resultDiv.innerHTML = ' Правильно!';
            resultDiv.style.color = '#a67c00';
          } else {
            resultDiv.innerHTML = '❌ Неправильно';
            resultDiv.style.color = '#c44';
          }
        }
      });
    });
  </script>

  <!-- Аудиоплеер (без изменений) -->
  <div style="position: fixed; bottom: 25px; right: 25px; z-index: 2000; background: rgba(26, 20, 15, 0.087); border: 1px solid #d4af37; border-radius: 50px; padding: 12px 24px; display: flex; align-items: center; gap: 14px; box-shadow: 0 10px 35px rgba(0,0,0,0.6); backdrop-filter: blur(8px);">
    <button id="play-btn" style="background: none; border: none; color: #d4af37; font-size: 26px; cursor: pointer;">▶</button>
    <span style="color: #d4af37; font-size: 15px; white-space: nowrap;">Музыка живописи</span>
    <audio id="gallery-audio" loop>
      <source src="img2/Mozart_Concerto_20.mp3" type="audio/mpeg">
    </audio>
  </div>

  <script>
    const audio = document.getElementById('gallery-audio');
    const playBtn = document.getElementById('play-btn');
    let isPlaying = false;
    audio.volume = 0.35;

    playBtn.addEventListener('click', () => {
      if (isPlaying) {
        audio.pause();
        playBtn.textContent = '▶';
      } else {
        audio.play();
        playBtn.textContent = '❚❚';
      }
      isPlaying = !isPlaying;
    });
  </script>

  <script>
    let startTime = Date.now();
    window.onbeforeunload = function () {
      let seconds = Math.floor((Date.now() - startTime) / 1000);
      fetch('save_time.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'page=page5&time=' + seconds
      });
    };
  </script>
</body>
</html>


