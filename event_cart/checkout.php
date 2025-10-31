<?php
session_start();
require('../connect.php');

// Проверяем авторизацию и роль
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    header('Location: ../index.php?page=sign-in');
    exit();
}

// Проверяем, что корзина не пуста
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    $_SESSION['error'] = 'Корзина пуста';
    header('Location: ../index.php?page=cart');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Проверяем согласие с условиями
    if (!isset($_POST['agree_terms'])) {
        $_SESSION['error'] = 'Необходимо согласие с условиями обработки персональных данных';
        header('Location: ../index.php?page=cart');
        exit();
    }

    // Получаем и валидируем данные из формы
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $comment = trim($_POST['comment'] ?? '');

    // Валидация обязательных полей
    if (empty($first_name) || empty($last_name) || empty($email) || empty($phone)) {
        $_SESSION['error'] = 'Все обязательные поля должны быть заполнены';
        header('Location: ../index.php?page=cart');
        exit();
    }

    // Валидация email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = 'Некорректный формат email';
        header('Location: ../index.php?page=cart');
        exit();
    }

    $user_id = $_SESSION['user']['id'];

    // Начинаем транзакцию для безопасности
    mysqli_begin_transaction($link);

    try {
        // Создаем записи о платежах для каждого курса в корзине
        foreach ($_SESSION['cart'] as $course_id) {
            $course_id = intval($course_id);
            
            // Проверяем существование курса
            $check_course_query = "SELECT id FROM courses WHERE id = ?";
            $check_stmt = mysqli_prepare($link, $check_course_query);
            mysqli_stmt_bind_param($check_stmt, 'i', $course_id);
            mysqli_stmt_execute($check_stmt);
            $course_exists = mysqli_stmt_get_result($check_stmt);
            
            if (mysqli_num_rows($course_exists) === 0) {
                throw new Exception("Курс с ID $course_id не найден");
            }

            // Создаем запись о платеже
            $query = "INSERT INTO payments (user_id, course_id, status, payment_date) VALUES (?, ?, 0, NOW())";
            $stmt = mysqli_prepare($link, $query);
            
            if (!$stmt) {
                throw new Exception("Ошибка подготовки запроса: " . mysqli_error($link));
            }
            
            mysqli_stmt_bind_param($stmt, 'ii', $user_id, $course_id);
            
            if (!mysqli_stmt_execute($stmt)) {
                throw new Exception("Ошибка выполнения запроса: " . mysqli_stmt_error($stmt));
            }
            
            mysqli_stmt_close($stmt);
        }

        // Сохраняем данные заказа для страницы успеха
        $_SESSION['last_order'] = [
            'first_name' => $first_name,
            'last_name' => $last_name,
            'email' => $email,
            'phone' => $phone,
            'comment' => $comment,
            'courses_count' => count($_SESSION['cart'])
        ];

        // Очищаем корзину
        $_SESSION['cart'] = [];

        // Подтверждаем транзакцию
        mysqli_commit($link);

        // Редирект на страницу успеха
        header('Location: ../index.php?page=order_success');
        exit();

    } catch (Exception $e) {
        // Откатываем транзакцию в случае ошибки
        mysqli_rollback($link);
        
        error_log("Checkout error: " . $e->getMessage());
        $_SESSION['error'] = 'Произошла ошибка при оформлении заказа. Попробуйте позже.';
        header('Location: ../index.php?page=cart');
        exit();
    }
}

// Если метод не POST - редирект в корзину
header('Location: ../index.php?page=cart');
exit();
?>