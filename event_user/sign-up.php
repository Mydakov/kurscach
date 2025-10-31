<?php
session_start();
require('../connect.php');

// получение данных из формы
$login = $_POST['fio'];
$email = $_POST['email'];
$password1 = $_POST['password1'];
$password2 = $_POST['password2'];
$agree = isset($_POST['agree']) ? $_POST['agree'] : '';

// Очистка предыдущих ошибок
unset($_SESSION['error_email'], $_SESSION['error_password'], $_SESSION['error_agree']);

// проверка почты
$sql_user_email = $link->query("SELECT * FROM `users` WHERE `email` = '$email'");
if (mysqli_num_rows($sql_user_email) > 0) {
    $_SESSION['error_email'] = 'Пользователь с таким email уже существует';
    header("Location: ../index.php?page=sign-up");
    exit();
}
// проверка паролей
if ($password1 !== $password2) {
    $_SESSION['error_password'] = 'Пароли не совпадают';
    header("Location: ../index.php?page=sign-up");
    exit();
}
// проверка согласия
if (empty($agree)) {
    $_SESSION['error_agree'] = "Необходимо согласие на обработку персональных данных";
    header("Location: ../index.php?page=sign-up");
    exit();
}

// Если все проверки пройдены - регистрируем пользователя
$password1hs = password_hash($password1, PASSWORD_DEFAULT);
mysqli_query($link, "INSERT INTO `users`(`full_name`, `email`, `password`) 
VALUES ('$login','$email','$password1hs')");

$_SESSION['message'] = 'Регистрация прошла успешно';
header('Location: ../index.php?page=sign-in');
exit();
?>