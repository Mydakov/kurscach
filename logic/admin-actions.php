<?php
// Обработка действий
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $redirect_needed = false;
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add_course':
                addCourse($link, $_POST);
                $redirect_needed = true;
                break;
            case 'update_course':
                updateCourse($link, $_POST);
                $redirect_needed = true;
                break;
            case 'delete_course':
                deleteCourse($link, $_POST['id']);
                $redirect_needed = true;
                break;
            case 'add_teacher':
                addTeacher($link, $_POST);
                $redirect_needed = true;
                break;
            case 'update_teacher':
                updateTeacher($link, $_POST);
                $redirect_needed = true;
                break;
            case 'delete_teacher':
                deleteTeacher($link, $_POST['id']);
                $redirect_needed = true;
                break;
            case 'update_order_status':
                updateOrderStatus($link, $_POST['id'], $_POST['status']);
                $redirect_needed = true;
                break;
            case 'add_user':
                addUser($link, $_POST);
                $redirect_needed = true;
                break;
            case 'update_user_status':
                updateUserStatus($link, $_POST['id'], $_POST['status']);
                $redirect_needed = true;
                break;
            case 'delete_user':
                deleteUser($link, $_POST['id']);
                $redirect_needed = true;
                break;
            case 'add_schedule':
                addSchedule($link, $_POST);
                $redirect_needed = true;
                break;
            case 'update_schedule':
                updateSchedule($link, $_POST);
                $redirect_needed = true;
                break;
            case 'delete_schedule':
                deleteSchedule($link, $_POST['id']);
                $redirect_needed = true;
                break;
        }
    }
}

// Функции для работы с курсами
function addCourse($link, $data)
{
    $name = mysqli_real_escape_string($link, $data['name']);
    $description = mysqli_real_escape_string($link, $data['description']);
    $category_id = intval($data['category_id']);
    $level = mysqli_real_escape_string($link, $data['level']);
    $price = floatval($data['price']);
    $duration = mysqli_real_escape_string($link, $data['duration']);

    $query = "INSERT INTO courses (name, description, category_id, level, price, duration) 
              VALUES ('$name', '$description', $category_id, '$level', $price, '$duration')";

    if (mysqli_query($link, $query)) {
        $_SESSION['success'] = "Курс успешно добавлен";
    } else {
        $_SESSION['error'] = "Ошибка при добавлении курса: " . mysqli_error($link);
    }
}

function updateCourse($link, $data)
{
    $id = intval($data['id']);
    $name = mysqli_real_escape_string($link, $data['name']);
    $description = mysqli_real_escape_string($link, $data['description']);
    $category_id = intval($data['category_id']);
    $level = mysqli_real_escape_string($link, $data['level']);
    $price = floatval($data['price']);
    $duration = mysqli_real_escape_string($link, $data['duration']);

    $query = "UPDATE courses SET 
              name='$name', description='$description', category_id=$category_id, 
              level='$level', price=$price, duration='$duration' 
              WHERE id=$id";

    if (mysqli_query($link, $query)) {
        $_SESSION['success'] = "Курс успешно обновлен";
    } else {
        $_SESSION['error'] = "Ошибка при обновлении курса: " . mysqli_error($link);
    }
}

function deleteCourse($link, $id)
{
    $id = intval($id);
    $query = "DELETE FROM courses WHERE id=$id";

    if (mysqli_query($link, $query)) {
        $_SESSION['success'] = "Курс успешно удален";
    } else {
        $_SESSION['error'] = "Ошибка при удалении курса: " . mysqli_error($link);
    }
}

// Функции для работы с преподавателями
function addTeacher($link, $data)
{
    $full_name = mysqli_real_escape_string($link, $data['full_name']);
    $specialization = mysqli_real_escape_string($link, $data['specialization']);
    $experience = mysqli_real_escape_string($link, $data['experience']);
    $education = mysqli_real_escape_string($link, $data['education']);
    $contacts = mysqli_real_escape_string($link, $data['contacts']);

    // Генерируем email на основе имени
    $base_email = strtolower(str_replace(' ', '.', $full_name)) . '@music-school.ru';
    $email = $base_email;
    $counter = 1;

    // Проверяем уникальность email, если занят - добавляем цифру
    while (!isEmailUnique($link, $email)) {
        $email = str_replace('@music-school.ru', $counter . '@music-school.ru', $base_email);
        $counter++;

        // Защита от бесконечного цикла
        if ($counter > 100) {
            $_SESSION['error'] = "Не удалось сгенерировать уникальный email";
            return;
        }
    }

    $password = password_hash('123456', PASSWORD_DEFAULT);

    $user_query = "INSERT INTO users (full_name, email, password, role) 
                   VALUES ('$full_name', '$email', '$password', 'teacher')";

    if (mysqli_query($link, $user_query)) {
        $user_id = mysqli_insert_id($link);

        $teacher_query = "INSERT INTO teachers (id, full_name, specialization, experience, education, contacts) 
                         VALUES ($user_id, '$full_name', '$specialization', '$experience', '$education', '$contacts')";

        if (mysqli_query($link, $teacher_query)) {
            $_SESSION['success'] = "Преподаватель успешно добавлен. Логин: $email, Пароль: 123456";
        } else {
            // Откатываем создание пользователя если не удалось создать преподавателя
            mysqli_query($link, "DELETE FROM users WHERE id = $user_id");
            $_SESSION['error'] = "Ошибка при добавлении преподавателя: " . mysqli_error($link);
        }
    } else {
        $_SESSION['error'] = "Ошибка при создании пользователя: " . mysqli_error($link);
    }
}
// Функция проверки уникальности email
function isEmailUnique($link, $email, $exclude_id = null)
{
    $email = mysqli_real_escape_string($link, $email);
    $query = "SELECT id FROM users WHERE email = '$email'";

    if ($exclude_id) {
        $exclude_id = intval($exclude_id);
        $query .= " AND id != $exclude_id";
    }

    $result = mysqli_query($link, $query);
    return mysqli_num_rows($result) === 0;
}

function updateTeacher($link, $data)
{
    $id = intval($data['id']);
    $full_name = mysqli_real_escape_string($link, $data['full_name']);
    $specialization = mysqli_real_escape_string($link, $data['specialization']);
    $experience = mysqli_real_escape_string($link, $data['experience']);
    $education = mysqli_real_escape_string($link, $data['education']);
    $contacts = mysqli_real_escape_string($link, $data['contacts']);

    $query = "UPDATE teachers SET 
              full_name='$full_name', specialization='$specialization', 
              experience='$experience', education='$education', contacts='$contacts' 
              WHERE id=$id";

    if (mysqli_query($link, $query)) {
        // Обновляем также в таблице users
        $user_query = "UPDATE users SET full_name='$full_name' WHERE id=$id";
        mysqli_query($link, $user_query);

        $_SESSION['success'] = "Преподаватель успешно обновлен";
    } else {
        $_SESSION['error'] = "Ошибка при обновлении преподавателя: " . mysqli_error($link);
    }
}

function deleteTeacher($link, $id)
{
    $id = intval($id);

    $teacher_query = "DELETE FROM teachers WHERE id=$id";
    $user_query = "DELETE FROM users WHERE id=$id";

    if (mysqli_query($link, $teacher_query) && mysqli_query($link, $user_query)) {
        $_SESSION['success'] = "Преподаватель успешно удален";
    } else {
        $_SESSION['error'] = "Ошибка при удалении преподавателя: " . mysqli_error($link);
    }
}

// Функции для работы с заказами
function updateOrderStatus($link, $id, $status)
{
    $id = intval($id);
    $status = intval($status);

    $query = "UPDATE payments SET status=$status WHERE id=$id";

    if (mysqli_query($link, $query)) {
        $_SESSION['success'] = "Статус заказа обновлен";
    } else {
        $_SESSION['error'] = "Ошибка при обновлении статуса: " . mysqli_error($link);
    }
}

// Функции для работы с пользователями
function addUser($link, $data)
{
    $full_name = mysqli_real_escape_string($link, $data['full_name']);
    $email = mysqli_real_escape_string($link, $data['email']);
    $password = mysqli_real_escape_string($link, $data['password']);
    $role = mysqli_real_escape_string($link, $data['role']);

    // Валидация email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Некорректный формат email";
        return;
    }

    // Проверка уникальности email
    if (!isEmailUnique($link, $email)) {
        $_SESSION['error'] = "Пользователь с email '$email' уже существует";
        return;
    }

    // Проверка сложности пароля
    if (strlen($password) < 6) {
        $_SESSION['error'] = "Пароль должен содержать минимум 6 символов";
        return;
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO users (full_name, email, password, role) 
              VALUES ('$full_name', '$email', '$hashed_password', '$role')";

    if (mysqli_query($link, $query)) {
        $_SESSION['success'] = "Пользователь успешно добавлен";
    } else {
        $_SESSION['error'] = "Ошибка при добавлении пользователя: " . mysqli_error($link);
    }
}


function updateUserStatus($link, $id, $status)
{
    $id = intval($id);
    $status = intval($status);

    $query = "UPDATE users SET status=$status WHERE id=$id";

    if (mysqli_query($link, $query)) {
        $_SESSION['success'] = "Статус пользователя обновлен";
    } else {
        $_SESSION['error'] = "Ошибка при обновлении статуса: " . mysqli_error($link);
    }
}


function deleteUser($link, $id)
{
    $id = intval($id);

    // Не позволяем удалять самого себя
    if ($id == $_SESSION['user']['id']) {
        $_SESSION['error'] = "Вы не можете удалить свой собственный аккаунт";
        return;
    }

    $query = "DELETE FROM users WHERE id=$id AND role != 'admin'";

    if (mysqli_query($link, $query)) {
        if (mysqli_affected_rows($link) > 0) {
            $_SESSION['success'] = "Пользователь успешно удален";
        } else {
            $_SESSION['error'] = "Нельзя удалить администратора или пользователь не найден";
        }
    } else {
        $_SESSION['error'] = "Ошибка при удалении пользователя: " . mysqli_error($link);
    }
}
// Функции для работы с расписанием
function addSchedule($link, $data)
{
    $course_id = intval($data['course_id']);
    $teacher_id = intval($data['teacher_id']);
    $date = mysqli_real_escape_string($link, $data['date']);
    $time = mysqli_real_escape_string($link, $data['time']);
    $classroom = mysqli_real_escape_string($link, $data['classroom']);

    $query = "INSERT INTO schedule (course_id, teacher_id, date, time, classroom) 
              VALUES ($course_id, $teacher_id, '$date', '$time', '$classroom')";

    if (mysqli_query($link, $query)) {
        $_SESSION['success'] = "Занятие успешно добавлено";
    } else {
        $_SESSION['error'] = "Ошибка при добавлении занятия: " . mysqli_error($link);
    }
}

function updateSchedule($link, $data)
{
    $id = intval($data['id']);
    $course_id = intval($data['course_id']);
    $teacher_id = intval($data['teacher_id']);
    $date = mysqli_real_escape_string($link, $data['date']);
    $time = mysqli_real_escape_string($link, $data['time']);
    $classroom = mysqli_real_escape_string($link, $data['classroom']);

    $query = "UPDATE schedule SET 
              course_id=$course_id, teacher_id=$teacher_id, date='$date', 
              time='$time', classroom='$classroom'
              WHERE id=$id";

    if (mysqli_query($link, $query)) {
        $_SESSION['success'] = "Занятие успешно обновлено";
    } else {
        $_SESSION['error'] = "Ошибка при обновлении занятия: " . mysqli_error($link);
    }
}

function deleteSchedule($link, $id)
{
    $id = intval($id);
    $query = "DELETE FROM schedule WHERE id=$id";

    if (mysqli_query($link, $query)) {
        $_SESSION['success'] = "Занятие успешно удалено";
    } else {
        $_SESSION['error'] = "Ошибка при удалении занятия: " . mysqli_error($link);
    }
}

// Получаем расписание с фильтрами
$schedule_filters = "";
if (isset($_GET['schedule_teacher']) && $_GET['schedule_teacher']) {
    $schedule_filters .= " AND s.teacher_id = " . intval($_GET['schedule_teacher']);
}
if (isset($_GET['schedule_course']) && $_GET['schedule_course']) {
    $schedule_filters .= " AND s.course_id = " . intval($_GET['schedule_course']);
}
if (isset($_GET['schedule_date_from']) && $_GET['schedule_date_from']) {
    $schedule_filters .= " AND s.date >= '" . mysqli_real_escape_string($link, $_GET['schedule_date_from']) . "'";
}
if (isset($_GET['schedule_date_to']) && $_GET['schedule_date_to']) {
    $schedule_filters .= " AND s.date <= '" . mysqli_real_escape_string($link, $_GET['schedule_date_to']) . "'";
}

$schedule_query = "
    SELECT s.*, 
           c.name as course_name,
           t.full_name as teacher_name
    FROM schedule s
    JOIN courses c ON s.course_id = c.id
    JOIN teachers t ON s.teacher_id = t.id
    WHERE 1=1 $schedule_filters
    ORDER BY s.date DESC, s.time DESC
";

$schedule_result = mysqli_query($link, $schedule_query);
$schedule_list = $schedule_result ? mysqli_fetch_all($schedule_result, MYSQLI_ASSOC) : [];

// Проверяем, какую форму показывать (добавляем расписание)
$show_schedule_form = isset($_GET['show_schedule_form']);
$edit_schedule_id = $_GET['edit_schedule'] ?? null;
// Получаем данные для отображения
$stats_query = "
    SELECT 
        (SELECT COUNT(*) FROM users WHERE role = 'student') as total_students,
        (SELECT COUNT(*) FROM users WHERE role = 'teacher') as total_teachers,
        (SELECT COUNT(*) FROM courses) as total_courses,
        (SELECT SUM(c.price) FROM payments p 
         JOIN courses c ON p.course_id = c.id 
         WHERE p.status = 1 AND MONTH(p.payment_date) = MONTH(CURDATE())) as monthly_income
";

$stats_result = mysqli_query($link, $stats_query);
$stats = $stats_result ? mysqli_fetch_assoc($stats_result) : [
    'total_students' => 0,
    'total_teachers' => 0,
    'total_courses' => 0,
    'monthly_income' => 0
];

// Получаем заказы с фильтрами
$order_filters = "";
if (isset($_GET['order_user']) && $_GET['order_user']) {
    $order_filters .= " AND u.id = " . intval($_GET['order_user']);
}
if (isset($_GET['order_date_from']) && $_GET['order_date_from']) {
    $order_filters .= " AND DATE(p.payment_date) >= '" . mysqli_real_escape_string($link, $_GET['order_date_from']) . "'";
}
if (isset($_GET['order_date_to']) && $_GET['order_date_to']) {
    $order_filters .= " AND DATE(p.payment_date) <= '" . mysqli_real_escape_string($link, $_GET['order_date_to']) . "'";
}
if (isset($_GET['order_status']) && $_GET['order_status'] !== '') {
    $order_filters .= " AND p.status = " . intval($_GET['order_status']);
}

$orders_query = "
    SELECT p.id, p.payment_date, p.status, 
           u.full_name as user_name, u.id as user_id,
           c.name as course_name, c.price
    FROM payments p
    JOIN users u ON p.user_id = u.id
    JOIN courses c ON p.course_id = c.id
    WHERE 1=1 $order_filters
    ORDER BY p.payment_date DESC
";

$orders_result = mysqli_query($link, $orders_query);
$orders = $orders_result ? mysqli_fetch_all($orders_result, MYSQLI_ASSOC) : [];

// Получаем пользователей для фильтров
$users_query = "SELECT id, full_name FROM users ORDER BY full_name";
$users_result = mysqli_query($link, $users_query);
$all_users = $users_result ? mysqli_fetch_all($users_result, MYSQLI_ASSOC) : [];

// Получаем всех пользователей для управления
$all_users_query = "SELECT * FROM users ORDER BY created_at DESC";
$all_users_result = mysqli_query($link, $all_users_query);
$users_list = $all_users_result ? mysqli_fetch_all($all_users_result, MYSQLI_ASSOC) : [];

// Получаем курсы
$courses_query = "
    SELECT c.*, cat.name as category_name
    FROM courses c
    LEFT JOIN categories cat ON c.category_id = cat.id
    ORDER BY c.id DESC
";

$courses_result = mysqli_query($link, $courses_query);
$courses_list = $courses_result ? mysqli_fetch_all($courses_result, MYSQLI_ASSOC) : [];

// Получаем преподавателей
$teachers_query = "SELECT * FROM teachers ORDER BY full_name";
$teachers_result = mysqli_query($link, $teachers_query);
$teachers_list = $teachers_result ? mysqli_fetch_all($teachers_result, MYSQLI_ASSOC) : [];

// Получаем категории
$categories_query = "SELECT * FROM categories ORDER BY name";
$categories_result = mysqli_query($link, $categories_query);
$categories = $categories_result ? mysqli_fetch_all($categories_result, MYSQLI_ASSOC) : [];

// Проверяем, какую форму показывать
$show_user_form = isset($_GET['show_user_form']);
$show_course_form = isset($_GET['show_course_form']);
$show_teacher_form = isset($_GET['show_teacher_form']);
$edit_course_id = $_GET['edit_course'] ?? null;
$edit_teacher_id = $_GET['edit_teacher'] ?? null;

// Функции для отображения
function getStatusBadge($status)
{
    $statuses = [
        0 => ['class' => 'bg-warning-100 text-warning-600', 'text' => 'Ожидание'],
        1 => ['class' => 'bg-success-100 text-success-600', 'text' => 'Оплачен']
    ];
    return $statuses[$status] ?? ['class' => 'bg-secondary-100 text-secondary-600', 'text' => 'Неизвестно'];
}

function getRoleBadge($role)
{
    $roles = [
        'student' => ['class' => 'bg-main-100 text-main-600', 'text' => 'Ученик'],
        'teacher' => ['class' => 'bg-warning-100 text-warning-600', 'text' => 'Преподаватель'],
        'admin' => ['class' => 'bg-danger-100 text-danger-600', 'text' => 'Администратор']
    ];
    return $roles[$role] ?? ['class' => 'bg-secondary-100 text-secondary-600', 'text' => 'Неизвестно'];
}
?>