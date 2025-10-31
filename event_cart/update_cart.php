<?php
session_start();
require('../connect.php');

// Проверяем авторизацию и роль
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    header('Location: ../index.php?page=sign-in');
    exit;
}

// Проверяем наличие данных
if (!isset($_POST['course_id']) || !isset($_POST['quantity'])) {
    header('Location: ../index.php?page=cart');
    exit;
}

$course_id = intval($_POST['course_id']);
$quantity = intval($_POST['quantity']);

// Обновляем количество
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    if ($quantity <= 0) {
        // Удаляем товар
        $_SESSION['cart'] = array_filter($_SESSION['cart'], function($item) use ($course_id) {
            return $item != $course_id;
        });
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    } else {
        // Обновляем количество
        $_SESSION['cart'] = array_filter($_SESSION['cart'], function($item) use ($course_id) {
            return $item != $course_id;
        });
        
        for ($i = 0; $i < $quantity; $i++) {
            $_SESSION['cart'][] = $course_id;
        }
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
    
    $_SESSION['cart_message'] = 'Корзина обновлена';
}

header('Location: ../index.php?page=cart');
exit;
?>