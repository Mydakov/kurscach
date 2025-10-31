<?php
session_start();
require('../connect.php');

// Проверяем авторизацию и роль
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    header('Location: ../index.php?page=sign-in');
    exit;
}

// Проверяем наличие course_id
if (!isset($_GET['course_id']) || empty($_GET['course_id'])) {
    header('Location: ../index.php?page=course-list-view');
    exit;
}

$course_id = intval($_GET['course_id']);

// Проверяем существование курса
$query = "SELECT id FROM courses WHERE id = ?";
$stmt = mysqli_prepare($link, $query);
mysqli_stmt_bind_param($stmt, 'i', $course_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!mysqli_fetch_assoc($result)) {
    header('Location: ../index.php?page=course-list-view&error=course_not_found');
    exit;
}

// Инициализируем корзину если не существует
if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Добавляем курс в корзину (если его там еще нет)
if (!in_array($course_id, $_SESSION['cart'])) {
    $_SESSION['cart'][] = $course_id;
    $_SESSION['cart_message'] = 'Курс успешно добавлен в корзину';
} else {
    $_SESSION['cart_message'] = 'Курс уже находится в корзине';
}

// Редирект обратно на предыдущую страницу
$redirect_url = $_SERVER['HTTP_REFERER'] ?? '../index.php?page=course-list-view';
header('Location: ' . $redirect_url);
exit;
?>