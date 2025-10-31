<?php
session_start();

// Проверяем авторизацию и роль
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    header('Location: ../index.php?page=sign-in');
    exit;
}

// Очищаем корзину
$_SESSION['cart'] = [];
$_SESSION['cart_message'] = 'Корзина очищена';

header('Location: ../index.php?page=cart');
exit;
?>