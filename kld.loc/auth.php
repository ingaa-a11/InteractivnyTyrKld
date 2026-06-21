<?php
session_start();

// ----------------------
// ПОДКЛЮЧЕНИЕ К БД
// ----------------------
$host = "localhost";
$db = "diplom";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Ошибка подключения: " . $conn->connect_error);

// ----------------------
// ИНИЦИАЛИЗАЦИЯ
// ----------------------
$register_message = '';
$login_message = '';
$show_login = false;

// ----------------------
// РЕГИСТРАЦИЯ
// ----------------------

if (isset($_POST['register'])) {

    $username = trim($_POST['reg_username']);
    $password = trim($_POST['reg_password']);
    $confirm  = trim($_POST['reg_confirm_password']);

    // Проверка согласия
    if (!isset($_POST['personal_data'])) {
        $register_message = "Необходимо согласиться на обработку персональных данных!";
    }

    // Проверка логина
    elseif (empty($username)) {
        $register_message = "Введите логин!";
    }

    elseif (strlen($username) < 3) {
        $register_message = "Логин должен содержать минимум 3 символа!";
    }

    elseif (!preg_match('/^[a-zA-Zа-яА-Я0-9_]+$/u', $username)) {
        $register_message = "Логин может содержать только буквы, цифры и символ _";
    }

    // Проверка пароля
    elseif (strlen($password) < 6) {
        $register_message = "Пароль должен содержать минимум 6 символов!";
    }

    elseif (!preg_match('/^(?=.*[A-Za-zА-Яа-я])(?=.*\d).{6,}$/u', $password)) {
        $register_message = "Пароль должен содержать минимум одну букву и одну цифру!";
    }

    elseif ($password !== $confirm) {
        $register_message = "Пароли не совпадают!";
    }

    else {

        $check = $conn->prepare("SELECT id FROM users WHERE username=?");
        $check->bind_param("s", $username);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $register_message = "Пользователь уже существует!";
        } else {

            $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'user')");
            $stmt->bind_param("ss", $username, $password);

            if ($stmt->execute()) {
                $register_message = "Регистрация успешна! Теперь войдите.";
                $show_login = true;
            } else {
                $register_message = "Ошибка регистрации!";
            }
        }
    }
}

// ----------------------
// ВХОД
// ----------------------
if (isset($_POST['login'])) {

    $username = trim($_POST['login_username']);
    $password = trim($_POST['login_password']);

    if (empty($username) || empty($password)) {
        $login_message = "Заполните все поля!";
    } else {

        $stmt = $conn->prepare("SELECT id, password, role FROM users WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        $stmt->bind_result($uid, $db_password, $role);

        if ($stmt->num_rows > 0) {

            $stmt->fetch();

            if ($password === $db_password) {

                $_SESSION['user'] = $username;
                $_SESSION['role'] = $role;
                $_SESSION['user_id'] = $uid;

                if ($role === 'admin') {
                    header("Location: admin.php");
                } else {
                    header("Location: page2.php");
                }
                exit;

            } else {
                $login_message = "Неверный пароль!";
            }

        } else {
            $login_message = "Пользователь не найден!";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Вход / Регистрация</title>
<style>

body {
             background-image: url('img/Фон.png'); /* Укажите путь к вашей картинке */
    background-size: cover; /* Подгоняет изображение по размеру экрана */
    background-position: center; /* Центрирует изображение */
    background-repeat: no-repeat; /* Запрещает повторение изображения */
     overflow-x: hidden;
    font-family: "Cormorant Garamond", serif
        }
        .container {
            font-size: 20px;
            height: 400px;
            width: 300px;
            margin: 80px auto;
            background: #fff;
            padding: 25px 30px;
            border-radius: 40px;
            box-shadow: -20px 11px 7px 9px rgba(0, 0, 0, 0.54);
            border: 1px solid rgba(0, 0, 0, 0.54)

        }
        h2 { text-align: center; margin-bottom: 20px; color: #333; }
        .form-group { margin-bottom: 15px; }
        input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; margin-top: 10px; }
        button {
            width: 100%; padding: 10px;
            background: #000000; color: white;
            border: none; border-radius: 5px;
            cursor: pointer;
            font-size: 20px;
            margin-top: 20px;

        }
        a{
            text-decoration: none;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: black;
            margin-left: 120px;
            font-size: 16px;
          
        }
        button:hover { background: #45a049; }
        .toggle { text-align: center; margin-top: 15px; cursor: pointer;}
        .toggle a { color: #000000; cursor: pointer; text-decoration: none; text-alagin: center; justify-content: center; font-size: 30px; margin-right: -110px; }
        .toggle a:hover { text-decoration: underline; }
        .message { text-align: center; margin-top: -10px; color: red; font-size: 13px;}
        .success { color: green; }
        .hidden { display: none; }
</style>
<script>
function toggleForms(){
    document.getElementById('register').classList.toggle('hidden');
    document.getElementById('login').classList.toggle('hidden');
}
</script>
</head>
<body>
<div class="container">

<!-- REGISTER -->
<div id="register" class="form <?= $show_login ? 'hidden' : '' ?>">
<h2>Регистрация</h2>
<?php if ($register_message): ?>
<div class="message <?= ($register_message==="Регистрация успешна! Теперь войдите.")?'success':'' ?>"><?= $register_message ?></div>
<?php endif; ?>
<form method="POST">
<input name="reg_username" placeholder="Логин" required>
<input type="password" name="reg_password" placeholder="Пароль" required>
<input type="password" name="reg_confirm_password" placeholder="Повтор пароля" required>
<label style="font-size: 18px;" >
    <input type="checkbox" name="personal_data" required style="width:auto;"  >
    Я согласен(а) на обработку персональных данных
</label>

<button name="register">Зарегистрироваться</button>
</form>

<div class="toggle" onclick="toggleForms()">Уже есть аккаунт? Войти </div>
<br>
<div style="margin-top:-20px;"><a href="index.php">отмена</a></div>
</div>

<!-- LOGIN -->
<div id="login" class="form <?= $show_login ? '' : 'hidden' ?>">
<h2>Вход</h2>
<?php if ($login_message): ?><div class="message"><?= $login_message ?></div><?php endif; ?>
<form method="POST">
<input name="login_username" placeholder="Логин" required>
<input type="password" name="login_password" placeholder="Пароль" required>
<button name="login">Войти</button>
</form>
<div class="toggle" onclick="toggleForms()">Нет аккаунта? Регистрация</div>
</div>

</div>
</body>
</html>