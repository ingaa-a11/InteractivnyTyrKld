<?php
$host = 'localhost';
$db = 'diplom';
$user = 'root';
$pass = '';

$conn = mysqli_connect($host, $user, $pass, $db);
mysqli_set_charset($conn, "utf8");

// Статистика
mysqli_query($conn, "INSERT INTO site_stats (page_name, visits) VALUES ('page4',1) ON DUPLICATE KEY UPDATE visits = visits + 1");

// Загружаем викторины из базы
$quizzes = [];
$res = mysqli_query($conn, "SELECT * FROM quiz_questions WHERE page = 'page4'");
while ($row = mysqli_fetch_assoc($res)) {
    $quizzes[$row['item_name']] = $row;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style2.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fugaz+One&family=Italiana&family=Kings&family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300..700;1,300..700&family=Fugaz+One&family=Italiana&family=Kings&family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
  <title>Кто прячется в глубинах? — Музей Мирового океана</title>
</head>
<body>
  <video class="bg-video" autoplay loop muted playsinline>
    <source src="img2/RPR.mp4" type="video/mp4">
  </video>

  <section class="ocean-game">
    <div class="bubbles"></div>
    <div class="container">
      <div class="header">
        <p class="eyebrow">Интерактивная экспозиция</p>
        <h2>Кто прячется в глубинах?</h2>
        <p class="subtitle">Нажмите на морское существо и узнайте интересные факты + сыграйте в мини-игру</p>
      </div>

      <div class="creatures-grid">
        <div class="creature-card" data-name="Пиранья">
          <div class="card-glow"></div> 
          <img src="img2/пиранья-Photoroom.png" alt="" width="290px">
          <h3>Пиранья</h3>
          <p class="short-text">Хищница Амазонки</p>
        </div>

        <div class="creature-card" data-name="Арапайма">
          <div class="card-glow"></div> 
          <img src="img2/Каптоптер-Photoroom.png" alt="" width="290px">
          <h3>Арапайма</h3>
          <p class="short-text">Рыба, которая дышит воздухом</p>
        </div>

        <div class="creature-card" data-name="Принцесса Бурунди">
          <div class="card-glow"></div> 
          <img src="img2/Принцесса-Photoroom.png" alt="" width="160px">
          <h3>Принцесса Бурунди</h3>
          <p class="short-text">Эндемик северной части озера Танганьика</p>
        </div>

        <div class="creature-card" data-name="Королевский ложнохромис">
          <div class="card-glow"></div> 
          <img src="img2/королевский-Photoroom.png" alt="" width="200px">
          <h3>Королевский ложнохромис</h3>
          <p class="short-text">Эндемик Красного моря</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Модальное окно -->
  <div class="modal" id="modal">
    <div class="modal-content">
      <div class="modal-emoji" id="modal-emoji"></div>
      <h2 id="modal-name"></h2>
      <div class="fact-list" id="modal-facts"></div>
      <div id="modal-game"></div>
    </div>
    <button class="close-btn" id="close-modal">×</button>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const modal = document.getElementById('modal');
      const modalEmoji = document.getElementById('modal-emoji');
      const modalName = document.getElementById('modal-name');
      const modalFacts = document.getElementById('modal-facts');
      const modalGame = document.getElementById('modal-game');
      const closeBtn = document.getElementById('close-modal');

      const creaturesData = {
        "Пиранья": {
          facts: `<div class=""><div class="fact"><p>Острые зубы как бритва</p></div><div class="fact"><p>Mогут упасть в обморок от громкого звука</p></div><div class="fact"><p>Невероятная сила укуса</p></div><div class="fact"><p>Живёт в реках Амазонии</p></div></div>`,
          game: `<?php 
            $q = $quizzes['Пиранья'] ?? null;
            if ($q): ?>
              <div class="game-container">
                <p><strong><?=htmlspecialchars($q['question'])?></strong></p>
                <div class="quiz-buttons">
                  <button class="quiz-answer correct"><?=htmlspecialchars($q['correct_answer'])?></button>
                  <?php foreach(json_decode($q['wrong_answers'] ?? '[]', true) as $wrong): ?>
                    <button class="quiz-answer"><?=htmlspecialchars($wrong)?></button>
                  <?php endforeach; ?>
                </div>
                <div class="result game-result"></div>
              </div>
            <?php else: ?>
              <div class="game-container">
                <p><strong>Где пиранья?</strong></p>
                <div class="targets">
                  <span class="target"><img src="img2/image-13-05-26-12-42-1.jpeg" alt="" width="150px"></span>
                  <span class="target correct-target"><img src="img2/Piranha_suma.jpg" width="150px"></span>
                  <span class="target"><img src="img2/image-13-05-26-12-42.jpeg" alt="" width="150px"></span>
                  <span class="target"><img src="img2/image-13-05-26-12-59.jpeg" alt="" width="150px"></span>
                </div>
                <div class="result game-result"></div>
              </div>
            <?php endif; ?>`
        },

        "Арапайма": {
          facts: `<div class=""><div class="fact"><p>Дышит атмосферным воздухом</p></div><div class="fact"><p>Броня от пираний</p></div><div class="fact"><p>Достигают длины 2–3 метров и веса более 200 килограммов</p></div></div>`,
          game: `<?php 
            $q = $quizzes['Арапайма'] ?? null;
            if ($q): ?>
              <div class="game-container">
                <p><strong><?=htmlspecialchars($q['question'])?></strong></p>
                <div class="quiz-buttons">
                  <button class="quiz-answer correct"><?=htmlspecialchars($q['correct_answer'])?></button>
                  <?php foreach(json_decode($q['wrong_answers'] ?? '[]', true) as $wrong): ?>
                    <button class="quiz-answer"><?=htmlspecialchars($wrong)?></button>
                  <?php endforeach; ?>
                </div>
                <div class="result air-result"></div>
              </div>
            <?php else: ?>
              <div class="game-container"><p><strong>Помогите арапайме пережить засуху</strong></p><div class="air-zone"> Нажмите, чтобы вдохнуть воздух</div><div class="result air-result"></div></div>
            <?php endif; ?>`
        },

        "Принцесса Бурунди": {
          facts: `<div class=""><div class="fact"><p>Взрослые пары моногамны</p></div><div class="fact"><p>Защищает свою семью</p></div><div class="fact"><p>Эндемик озера Танганьика</p></div></div>`,
          game: `<?php 
            $q = $quizzes['Принцесса Бурунди'] ?? null;
            if ($q): ?>
              <div class="game-container">
                <p><strong><?=htmlspecialchars($q['question'])?></strong></p>
                <div class="quiz-buttons">
                  <button class="quiz-answer correct"><?=htmlspecialchars($q['correct_answer'])?></button>
                  <?php foreach(json_decode($q['wrong_answers'] ?? '[]', true) as $wrong): ?>
                    <button class="quiz-answer"><?=htmlspecialchars($wrong)?></button>
                  <?php endforeach; ?>
                </div>
                <div class="result territory-result"></div>
              </div>
            <?php else: ?>
              <div class="game-container">
                <p><strong>Выберите территорию Принцессы</strong></p>
                <div class="targets">
                  <span class="target"><img src="img2/image-13-05-26-01-24-1.jpeg" alt="" width="150px"></span>
                  <span class="target correct-target"><img src="img2/image-13-05-26-01-24-2.jpeg" alt="" width="150px"></span>
                  <span class="target"><img src="img2/image-13-05-26-01-24.jpeg" alt="" width="150px"></span>
                  <span class="target"><img src="img2/image-13-05-26-03-37.jpeg" alt="" width="150px"></span>
                </div>
                <div class="result territory-result"></div>
              </div>
            <?php endif; ?>`
        },

        "Королевский ложнохромис": {
          facts: `<div class=""><div class="fact"><p>Очень любопытный, активный, но территориальный и задиристый вид </p></div><div class="fact"><p>Тропические прибрежные воды</p></div><div class="fact"><p>Предпочитает селиться в коралловых рифах </p></div></div>`,
          game: `<?php 
            $q = $quizzes['Королевский ложнохромис'] ?? null;
            if ($q): ?>
              <div class="game-container">
                <p><strong><?=htmlspecialchars($q['question'])?></strong></p>
                <div class="quiz-buttons">
                  <button class="quiz-answer correct"><?=htmlspecialchars($q['correct_answer'])?></button>
                  <?php foreach(json_decode($q['wrong_answers'] ?? '[]', true) as $wrong): ?>
                    <button class="quiz-answer"><?=htmlspecialchars($wrong)?></button>
                  <?php endforeach; ?>
                </div>
                <div class="result reef-result"></div>
              </div>
            <?php else: ?>
              <div class="game-container">
                <p><strong>Найдите Ложнохромиса</strong></p>
                <div class="reef-items">
                  <span><img src="img2/image-13-05-26-03-43-3.jpeg" alt="" width="150px"></span>
                  <span class="hidden-fish"><img src="img2/image-13-05-26-03-43-2.jpeg" alt="" width="150px"></span>
                  <span><img src="img2/image-13-05-26-03-43.jpeg" alt="" width="150px"></span>
                  <span><img src="img2/image-13-05-26-03-43-1.jpeg" alt="" width="150px"></span>
                </div>
                <div class="result reef-result"></div>
              </div>
            <?php endif; ?>`
        }
      };

      // Открытие модалки
      document.querySelectorAll('.creature-card').forEach(card => {
        card.addEventListener('click', () => {
          const name = card.dataset.name;
          fetch('save_creature.php?name=' + encodeURIComponent(name));

          const data = creaturesData[name];
          if (data) {
            modalName.textContent = name;
            modalFacts.innerHTML = data.facts;
            modalGame.innerHTML = data.game;

            modal.classList.add('active');
            document.body.style.overflow = 'hidden';

            initMiniGames();
          }
        });
      });

      function closeModal() {
        modal.classList.remove('active');
        document.body.style.overflow = 'auto';
      }

      closeBtn.addEventListener('click', closeModal);
      modal.addEventListener('click', e => { if (e.target === modal) closeModal(); });
      document.addEventListener('keydown', e => { if (e.key === "Escape") closeModal(); });

      // Динамическое свечение
      document.querySelectorAll('.creature-card').forEach(card => {
        const glow = card.querySelector('.card-glow');
        card.addEventListener('mousemove', (e) => {
          const rect = card.getBoundingClientRect();
          const x = ((e.clientX - rect.left) / rect.width) * 100;
          const y = ((e.clientY - rect.top) / rect.height) * 100;
          glow.style.background = `radial-gradient(circle at ${x}% ${y}%, rgba(0,180,255,0.38), transparent 70%)`;
        });
      });

      // Инициализация мини-игр
      function initMiniGames() {
        document.querySelectorAll('.quiz-answer').forEach(btn => {
          btn.addEventListener('click', () => {
            const result = btn.closest('.game-container').querySelector('.result');
            result.style.color = btn.classList.contains('correct') ? '#22ff88' : '#ff6666';
            result.textContent = btn.classList.contains('correct') ? ' Правильно!' : '❌ Неправильно';
          });
        });

        // Старые игры (targets, air-zone, hidden-fish) — оставлены для совместимости
        document.querySelectorAll('.target').forEach(target => {
          target.addEventListener('click', () => {
            const result = target.closest('.game-container').querySelector('.result');
            const isCorrect = target.classList.contains('correct-target');
            result.innerHTML = isCorrect ? ' Отлично! Правильный выбор!' : '❌ Неверно';
            result.style.color = isCorrect ? '#22ff88' : '#ffaa66';
          });
        });

        document.querySelectorAll('.air-zone').forEach(zone => {
          let count = 0;
          zone.addEventListener('click', () => {
            count++;
            zone.textContent = '֎';
            const result = zone.closest('.game-container').querySelector('.result');
            if (count >= 3) {
              result.innerHTML = ' Арапайма успешно пережила засуху!';
              result.style.color = '#22ff88';
            } else {
              result.innerHTML = ` Вдох ${count}/3...`;
            }
          });
        });

        document.querySelectorAll('.hidden-fish').forEach(fish => {
          fish.addEventListener('click', () => {
            const result = fish.closest('.game-container').querySelector('.result');
            result.innerHTML = ' Вы нашли рыбку! Молодец!';
            result.style.color = '#22ff88';
            fish.style.transform = 'scale(1.2)';
          });
        });
      }
    });
  </script>

  <!-- Аудиоплеер -->
  <div style="position: fixed; bottom: 20px; right: 20px; z-index: 2000; background: rgba(26,20,15,0.9); border: 1px solid #1877ae; border-radius: 50px; padding: 10px 20px; display: flex; align-items: center; gap: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.5);">
    <button id="play-btn" style="background: none; border: none; color: #1877ae; font-size: 24px; cursor: pointer;">▶</button>
    <span style="color: #1877ae; font-size: 20px; white-space: nowrap;">Музыка глубины</span>
    <audio id="gallery-audio" loop>
      <source src="img2/Meditaciya_zvukakh_kitov_.mp3" type="audio/mpeg">
    </audio>
  </div>

  <script>
    const audio = document.getElementById('gallery-audio');
    const playBtn = document.getElementById('play-btn');
    let isPlaying = false;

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
        body: 'page=page4&time=' + seconds
      });
    };
  </script>
</body>
</html>

