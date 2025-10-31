<?php
$teacher_id = $_SESSION['user']['id'];

// Получаем данные преподавателя
$teacher_query = "SELECT t.* FROM teachers t 
                  JOIN users u ON t.id = u.id 
                  WHERE u.id = $teacher_id";
$teacher_result = mysqli_query($link, $teacher_query);
$teacher = $teacher_result ? mysqli_fetch_assoc($teacher_result) : null;

// Получаем статистику преподавателя
$stats_query = "
    SELECT 
        (SELECT COUNT(DISTINCT p.user_id) FROM payments p 
         JOIN schedule s ON p.course_id = s.course_id 
         WHERE s.teacher_id = $teacher_id AND p.status = 1) as total_students,
        
        (SELECT COUNT(*) FROM schedule 
         WHERE teacher_id = $teacher_id AND DATE(date) >= CURDATE() 
         AND DATE(date) <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)) as weekly_lessons,
        
        (SELECT COUNT(*) FROM schedule 
         WHERE teacher_id = $teacher_id AND DATE(date) = CURDATE()) as today_lessons,
        
        (SELECT ROUND(AVG(r.rating), 1) FROM reviews r 
         JOIN schedule s ON r.course_id = s.course_id 
         WHERE s.teacher_id = $teacher_id) as avg_rating
";

$stats_result = mysqli_query($link, $stats_query);
$stats = $stats_result ? mysqli_fetch_assoc($stats_result) : [
    'total_students' => 0,
    'weekly_lessons' => 0,
    'today_lessons' => 0,
    'avg_rating' => '4.9'
];

// Получаем расписание на неделю
$schedule_query = "
    SELECT s.*, c.name as course_name, u.full_name as student_name 
    FROM schedule s 
    JOIN courses c ON s.course_id = c.id 
    LEFT JOIN payments p ON (p.course_id = s.course_id AND p.status = 1) 
    LEFT JOIN users u ON p.user_id = u.id 
    WHERE s.teacher_id = $teacher_id 
    AND s.date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
    ORDER BY s.date, s.time
";

$schedule_result = mysqli_query($link, $schedule_query);
$weekly_schedule = [];

if ($schedule_result) {
    while ($row = mysqli_fetch_assoc($schedule_result)) {
        $day = date('N', strtotime($row['date']));
        $weekly_schedule[$day][] = $row;
    }
}

// Получаем ближайшие занятия (сегодня)
$today_schedule_query = "
    SELECT s.*, c.name as course_name, u.full_name as student_name, 
           u.id as student_id, c.id as course_id
    FROM schedule s 
    JOIN courses c ON s.course_id = c.id 
    LEFT JOIN payments p ON (p.course_id = s.course_id AND p.status = 1) 
    LEFT JOIN users u ON p.user_id = u.id 
    WHERE s.teacher_id = $teacher_id 
    AND s.date = CURDATE() 
    AND s.time >= CURTIME()
    ORDER BY s.time
    LIMIT 5
";

$today_schedule_result = mysqli_query($link, $today_schedule_query);
$today_lessons = $today_schedule_result ? mysqli_fetch_all($today_schedule_result, MYSQLI_ASSOC) : [];

// Получаем список учеников
$students_query = "
    SELECT DISTINCT u.id, u.full_name, c.name as course_name, 
           MIN(p.payment_date) as start_date,
           (SELECT COUNT(*) FROM schedule s2 
            JOIN payments p2 ON s2.course_id = p2.course_id 
            WHERE p2.user_id = u.id AND p2.status = 1) as active_courses
    FROM users u 
    JOIN payments p ON u.id = p.user_id 
    JOIN schedule s ON p.course_id = s.course_id 
    JOIN courses c ON p.course_id = c.id 
    WHERE s.teacher_id = $teacher_id 
    AND p.status = 1
    GROUP BY u.id, u.full_name, c.name
    ORDER BY u.full_name
";

$students_result = mysqli_query($link, $students_query);
$students = $students_result ? mysqli_fetch_all($students_result, MYSQLI_ASSOC) : [];

// Получаем курсы преподавателя
$courses_query = "
    SELECT DISTINCT c.id, c.name, c.price,
           (SELECT COUNT(DISTINCT p.user_id) FROM payments p 
            WHERE p.course_id = c.id AND p.status = 1) as student_count
    FROM courses c 
    JOIN schedule s ON c.id = s.course_id 
    WHERE s.teacher_id = $teacher_id
    ORDER BY c.name
";

$courses_result = mysqli_query($link, $courses_query);
$teacher_courses = $courses_result ? mysqli_fetch_all($courses_result, MYSQLI_ASSOC) : [];

// Вспомогательная функция для правильного склонения месяцев
function getMonthText($months) {
    if ($months % 10 == 1 && $months % 100 != 11) {
        return 'месяц';
    } elseif (in_array($months % 10, [2, 3, 4]) && !in_array($months % 100, [12, 13, 14])) {
        return 'месяца';
    } else {
        return 'месяцев';
    }
}

// Данные для дней недели
$days = [
    1 => 'Понедельник',
    2 => 'Вторник', 
    3 => 'Среда',
    4 => 'Четверг',
    5 => 'Пятница',
    6 => 'Суббота',
    7 => 'Воскресенье'
];
?>

<!-- ==================== Breadcrumb Start Here ==================== -->
<section class="breadcrumb py-120 bg-main-25 position-relative z-1 overflow-hidden mb-0">
    <img src="assets/images/shapes/shape1.png" alt="" class="shape one animation-rotation d-md-block d-none">
    <img src="assets/images/shapes/shape2.png" alt="" class="shape two animation-scalation d-md-block d-none">
    <img src="assets/images/shapes/shape3.png" alt="" class="shape eight animation-walking d-md-block d-none">
    <img src="assets/images/shapes/shape5.png" alt="" class="shape six animation-walking d-md-block d-none">
    <img src="assets/images/shapes/shape4.png" alt="" class="shape four animation-scalation">
    <img src="assets/images/shapes/shape4.png" alt="" class="shape nine animation-scalation">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="breadcrumb__wrapper">
                    <h1 class="breadcrumb__title display-4 fw-semibold text-center">Личный кабинет</h1>
                    <ul class="breadcrumb__list d-flex align-items-center justify-content-center gap-4">
                        <li class="breadcrumb__item">
                            <a href="index.php?page=main"
                                class="breadcrumb__link text-neutral-500 hover-text-main-600 fw-medium">
                                <i class="text-lg d-inline-flex ph-bold ph-house"></i> Главная</a>
                        </li>
                        <li class="breadcrumb__item">
                            <i class="text-neutral-500 d-flex ph-bold ph-caret-right"></i>
                        </li>
                        <li class="breadcrumb__item">
                            <span class="text-main-two-600">Кабинет преподавателя</span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="row justify-content-center mt-50">
                <div class="col-lg-4">
                    <a href="event_user/sing-out.php" class="btn btn-main rounded-pill flex-center gap-8">
                        Выйти из аккаунта
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================================ Teacher Dashboard Section Start =================================== -->
<section class="py-120">
    <div class="container">
        <!-- Приветствие -->
        <div class="row mb-40">
            <div class="col-12">
                <div class="alert alert-main bg-main-25 border-main-200 rounded-12 p-24">
                    <h4 class="text-main-800 mb-8">Добро пожаловать, <?php echo $_SESSION['user']['full_name']; ?>!</h4>
                    <p class="text-main-600 mb-0">
                        <?php echo $teacher['specialization'] ?? 'Преподаватель музыкальной школы'; ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Статистика преподавателя -->
        <div class="row gy-4 mb-40">
            <div class="col-xl-3 col-sm-6">
                <div class="stats-card bg-main-25 border border-neutral-30 rounded-12 p-24 text-center">
                    <div class="stats-card__icon w-60 h-60 bg-main-600 rounded-circle flex-center mx-auto mb-16">
                        <i class="ph ph-users text-white text-2xl"></i>
                    </div>
                    <h3 class="mb-8"><?php echo $stats['total_students'] ?? 0; ?></h3>
                    <p class="text-neutral-500 mb-0">Мои ученики</p>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="stats-card bg-main-25 border border-neutral-30 rounded-12 p-24 text-center">
                    <div class="stats-card__icon w-60 h-60 bg-main-600 rounded-circle flex-center mx-auto mb-16">
                        <i class="ph ph-calendar text-white text-2xl"></i>
                    </div>
                    <h3 class="mb-8"><?php echo $stats['weekly_lessons'] ?? 0; ?></h3>
                    <p class="text-neutral-500 mb-0">Занятий в неделю</p>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="stats-card bg-main-25 border border-neutral-30 rounded-12 p-24 text-center">
                    <div class="stats-card__icon w-60 h-60 bg-main-600 rounded-circle flex-center mx-auto mb-16">
                        <i class="ph ph-clock text-white text-2xl"></i>
                    </div>
                    <h3 class="mb-8"><?php echo $stats['today_lessons'] ?? 0; ?></h3>
                    <p class="text-neutral-500 mb-0">Занятия сегодня</p>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="stats-card bg-main-25 border border-neutral-30 rounded-12 p-24 text-center">
                    <div class="stats-card__icon w-60 h-60 bg-main-600 rounded-circle flex-center mx-auto mb-16">
                        <i class="ph ph-star text-white text-2xl"></i>
                    </div>
                    <h3 class="mb-8"><?php echo $stats['avg_rating'] ?? '4.9'; ?></h3>
                    <p class="text-neutral-500 mb-0">Мой рейтинг</p>
                </div>
            </div>
        </div>

        <div class="row gy-4">
            <!-- Блок расписания -->
            <div class="col-lg-8">
                <div class="border border-neutral-30 rounded-12 bg-white p-24 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-24">
                        <h5 class="mb-0">Мое расписание</h5>
                        <div class="d-flex gap-8">
                            <button class="btn btn-outline-main btn-sm rounded-pill">Неделя</button>
                        </div>
                    </div>

                    <!-- Расписание на неделю -->
                    <div class="schedule-week">
                        <div class="row g-0 text-center border rounded-12 overflow-hidden">
                            <?php for ($i = 1; $i <= 7; $i++): 
                                $day_date = date('d.m', strtotime("+".($i-1)." days"));
                            ?>
                            <div class="col schedule-day">
                                <div class="py-16 bg-main-25">
                                    <strong><?php echo $days[$i]; ?></strong>
                                    <div class="text-sm text-neutral-500"><?php echo $day_date; ?></div>
                                </div>
                                <div class="schedule-lessons py-16" style="min-height: 120px;">
                                    <?php if (isset($weekly_schedule[$i])): ?>
                                        <?php foreach ($weekly_schedule[$i] as $lesson): ?>
                                            <div class="lesson-item mb-12">
                                                <div class="text-sm text-neutral-500">
                                                    <?php echo date('H:i', strtotime($lesson['time'])); ?>
                                                </div>
                                                <div class="fw-medium">
                                                    <?php echo $lesson['student_name'] ?? 'Групповое занятие'; ?>
                                                </div>
                                                <div class="text-sm text-neutral-500">
                                                    <?php echo $lesson['course_name']; ?>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="text-sm text-neutral-500">Нет занятий</div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endfor; ?>
                        </div>
                    </div>

                    <!-- Ближайшие занятия -->
                    <h6 class="mt-40 mb-16">Ближайшие занятия</h6>
                    <div class="upcoming-lessons">
                        <?php if (!empty($today_lessons)): ?>
                            <?php foreach ($today_lessons as $lesson): ?>
                                <div class="lesson-card border rounded-12 p-16 mb-12">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="fw-medium">
                                                <?php echo $lesson['student_name'] ?? 'Групповое занятие'; ?> - <?php echo $lesson['course_name']; ?>
                                            </div>
                                            <div class="text-sm text-neutral-500">
                                                Сегодня, <?php echo date('H:i', strtotime($lesson['time'])); ?> · <?php echo $lesson['classroom']; ?>
                                            </div>
                                        </div>
                                        <button class="btn btn-outline-main btn-sm rounded-pill">Отметить</button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center text-neutral-500 py-20">
                                На сегодня занятий не запланировано
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Блок моих учеников -->
            <div class="col-lg-4">
                <div class="border border-neutral-30 rounded-12 bg-white p-24 h-100">
                    <h5 class="mb-24">Мои ученики</h5>

                    <!-- Поиск учеников -->
                    <div class="mb-24">
                        <input type="text" class="form-control rounded-pill" placeholder="Поиск ученика...">
                    </div>

                    <!-- Список учеников -->
                    <div class="students-list" style="max-height: 400px; overflow-y: auto;">
                        <?php if (!empty($students)): ?>
                            <?php foreach ($students as $student): 
                                $months_diff = round((time() - strtotime($student['start_date'])) / (30 * 24 * 60 * 60));
                                $duration_text = $months_diff == 0 ? 'менее месяца' : ($months_diff . ' ' . getMonthText($months_diff));
                            ?>
                                <div class="student-item d-flex align-items-center gap-12 py-12 border-bottom">
                                    <img src="assets/images/thumbs/student<?php echo ($student['id'] % 5) + 1; ?>.jpg" alt=""
                                        class="w-40 h-40 rounded-circle object-fit-cover">
                                    <div class="flex-grow-1">
                                        <div class="fw-medium"><?php echo $student['full_name']; ?></div>
                                        <div class="text-sm text-neutral-500">
                                            <?php echo $student['course_name']; ?> · <?php echo $duration_text; ?>
                                        </div>
                                    </div>
                                    <span class="badge bg-success-100 text-success-600">Активен</span>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center text-neutral-500 py-20">
                                У вас пока нет учеников
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Статистика по ученикам -->
                    <div class="mt-24 pt-24 border-top">
                        <h6 class="mb-16">Статистика</h6>
                        <div class="row text-center">
                            <div class="col-4">
                                <div class="fw-medium text-main-600"><?php echo count($students); ?></div>
                                <div class="text-sm text-neutral-500">Всего</div>
                            </div>
                            <div class="col-4">
                                <div class="fw-medium text-warning-600">0</div>
                                <div class="text-sm text-neutral-500">На паузе</div>
                            </div>
                            <div class="col-4">
                                <div class="fw-medium text-neutral-500"><?php echo count(array_filter($students, function($s) { 
                                    return strtotime($s['start_date']) > time() - (30 * 24 * 60 * 60); 
                                })); ?></div>
                                <div class="text-sm text-neutral-500">Новых</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Мои курсы -->
        <div class="row mt-40">
            <div class="col-md-8 mx-auto">
                <div class="border border-neutral-30 rounded-12 bg-white p-24">
                    <h6 class="mb-16">Мои курсы</h6>
                    <div class="courses-list">
                        <?php if (!empty($teacher_courses)): ?>
                            <?php foreach ($teacher_courses as $course): ?>
                                <div class="course-item d-flex justify-content-between align-items-center py-12 border-bottom">
                                    <div>
                                        <div class="fw-medium"><?php echo $course['name']; ?></div>
                                        <div class="text-sm text-neutral-500">
                                            <?php echo $course['student_count']; ?> учеников · <?php echo number_format($course['price'], 0, ',', ' '); ?> ₽/мес
                                        </div>
                                    </div>
                                    <span class="badge bg-main-100 text-main-600">Активен</span>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center text-neutral-500 py-20">
                                У вас пока нет активных курсов
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ================================ Teacher Dashboard Section End =================================== -->