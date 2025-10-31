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
    header('Location: ../index.php?page=cart');
    exit;
}

$course_id = intval($_GET['course_id']);

if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    // Создаем новый массив без этого курса
    $new_cart = [];
    foreach ($_SESSION['cart'] as $item) {
        if ($item != $course_id) {
            $new_cart[] = $item;
        }
    }
    $_SESSION['cart'] = $new_cart;
    
    $_SESSION['cart_message'] = 'Курс удален из корзины';
}

header('Location: ../index.php?page=cart');
exit;
?>