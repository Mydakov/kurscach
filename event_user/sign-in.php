<?php
session_start();
require('../connect.php');

$email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$password = trim($_POST['password'] ?? '');

if (empty($email) || empty($password)) {
    $_SESSION['error_sign-in'] = 'Заполните все поля';
    header('Location: ../index.php?page=sign-in');
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error_sign-in'] = 'Некорректный формат email';
    header('Location: ../index.php?page=sign-in');
    exit();
}
$stmt = $link->prepare("SELECT * FROM `users` WHERE `email` = ?");
if (!$stmt) {
    $_SESSION['error_sign-in'] = 'Ошибка системы. Попробуйте позже.';
    header('Location: ../index.php?page=sign-in');
    exit();
}

$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    if (password_verify($password, $user['password'])) {
        $_SESSION['user'] = [
            'id' => $user['id'],
            'full_name' => $user['full_name'],
            'email' => $user['email'],
            'role' => $user['role']
        ];
        switch ($user['role']) {
            case "student":
                header('Location: ../index.php?page=student');
                break;
            case "teacher":
                header('Location: ../index.php?page=teacher');
                break;
            case "admin":
                header('Location: ../index.php?page=admin');
                break;
            default:
                header('Location: ../index.php?page=main');
                break;
        }
        exit();
    } else {
        $_SESSION['error_sign-in'] = 'Неверный email или пароль';
        header('Location: ../index.php?page=sign-in');
        exit();
    }
}
?>