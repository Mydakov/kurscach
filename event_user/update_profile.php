<?php
session_start();
require('../connect.php');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    header('Location: ../index.php?page=sign-in');
    exit;
}

$user_id = $_SESSION['user']['id'];
$full_name = mysqli_real_escape_string($link, $_POST['full_name']);
$email = mysqli_real_escape_string($link, $_POST['email']);
$about = mysqli_real_escape_string($link, $_POST['about'] ?? '');


// Обработка пароля
$password_update = '';
if (!empty($_POST['new_password'])) {
    if ($_POST['new_password'] === $_POST['confirm_password']) {
        $hashed_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
        $password_update = ", password = '$hashed_password'";
    } else {
        $_SESSION['profile_error'] = 'Пароли не совпадают!';
        header('Location: ../index.php?page=edit-profile');
        exit;
    }
}

// Обновление данных
$update_query = "UPDATE users SET 
                 full_name = '$full_name',
                 email = '$email'
                 $password_update
                 WHERE id = $user_id";

if (mysqli_query($link, $update_query)) {
    // Обновляем сессию
    $user_query = "SELECT * FROM users WHERE id = $user_id";
    $user_result = mysqli_query($link, $user_query);
    $_SESSION['user'] = mysqli_fetch_assoc($user_result);
    
    $_SESSION['profile_message'] = 'Профиль успешно обновлен!';
} else {
    $_SESSION['profile_error'] = 'Ошибка при обновлении профиля: ' . mysqli_error($link);
}

header('Location: ../index.php?page=edit-profile');
exit;
?>