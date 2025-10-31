<?php
session_start();
require('pages/header.php');
require('connect.php');
$routes = [
    'main' => 'pages/main.php',
    'instructor' => 'pages/instructor.php',
    'contact' => 'pages/contact.php',
    'cart' => 'pages/cart.php',
    'sign-up' => 'pages/sign-up.php',
    'product-details' => 'pages/product-details.php',
    'sign-in' => 'pages/sign-in.php',
    'admin' => 'pages/admin-panel.php',
    'teacher' => 'pages/account-teacher.php',
    'student' => 'pages/account-student.php',
    'course-list-view' => 'pages/course-list-view.php',
    'course-details' => 'pages/course-details.php',
    'about' => 'pages/about.php',
    'faq' => 'pages/faq.php',
    'order_success' => 'pages/order_success.php',
    'edit-profile' => 'pages/edit-profile.php'
];

if (isset($_SESSION['user']) && isset($_GET['page']) && $_GET['page'] == "sign-in") {
    switch ($_SESSION['user']['role']) {
        case "student":
            require('pages/account-student.php');
            break;
        case "teacher":
            require('pages/account-teacher.php');
            break;
        case "admin":
            require('pages/admin-panel.php');
            break;
        default:
            require('pages/main.php');
            break;
    }
} else {
    if (!isset($_GET['page'])) {
        require('pages/main.php');
    } else {
        $page = $_GET['page'];
        if (isset($routes[$page])) {
            require($routes[$page]);
        } else {
            http_response_code(404);
            echo 'Страница не найдена';
        }
    }
}

require('pages/footer.php');
?>