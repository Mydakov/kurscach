<?php
$student_id = $_SESSION['user']['id'];

// Получаем статистику студента
$stats_query = "
    SELECT 
        (SELECT COUNT(DISTINCT p.course_id) FROM payments p 
         WHERE p.user_id = $student_id AND p.status = 1) as total_courses,
        
        (SELECT COUNT(*) FROM schedule s 
         JOIN payments p ON s.course_id = p.course_id 
         WHERE p.user_id = $student_id AND p.status = 1 
         AND MONTH(s.date) = MONTH(CURDATE())) as monthly_lessons,
        
        (SELECT COUNT(*) FROM schedule s 
         JOIN payments p ON s.course_id = p.course_id 
         WHERE p.user_id = $student_id AND p.status = 1 
         AND s.date = CURDATE()) as today_lessons,
        
        (SELECT ROUND(AVG(progress), 1) FROM (
            SELECT (COUNT(DISTINCT s.id) / c.duration * 100) as progress 
            FROM payments p 
            JOIN courses c ON p.course_id = c.id 
            LEFT JOIN schedule s ON p.course_id = s.course_id 
            WHERE p.user_id = $student_id AND p.status = 1 
            GROUP BY p.course_id
        ) as progress_table) as avg_progress
";

$stats_result = mysqli_query($link, $stats_query);
$stats = $stats_result ? mysqli_fetch_assoc($stats_result) : [
    'total_courses' => 0,
    'monthly_lessons' => 0,
    'today_lessons' => 0,
    'avg_progress' => '0.0'
];

// Получаем курсы студента
$courses_query = "
    SELECT c.id, c.name, c.price, c.duration, c.image,
           t.full_name as teacher_name,
           COUNT(DISTINCT s.id) as completed_lessons,
           ROUND((COUNT(DISTINCT s.id) / c.duration * 100), 0) as progress,
           CASE 
               WHEN COUNT(DISTINCT s.id) >= c.duration THEN 'completed'
               ELSE 'active'
           END as status
    FROM payments p 
    JOIN courses c ON p.course_id = c.id 
    JOIN teachers t ON c.id IN (SELECT course_id FROM schedule WHERE teacher_id = t.id)
    LEFT JOIN schedule s ON p.course_id = s.course_id AND s.date < CURDATE()
    WHERE p.user_id = $student_id AND p.status = 1
    GROUP BY c.id, c.name, c.price, c.duration, c.image, t.full_name
    ORDER BY status, c.name
";

$courses_result = mysqli_query($link, $courses_query);
$student_courses = $courses_result ? mysqli_fetch_all($courses_result, MYSQLI_ASSOC) : [];

// Получаем ближайшие занятия
$upcoming_lessons_query = "
    SELECT s.*, c.name as course_name, t.full_name as teacher_name,
           s.classroom, s.date, s.time
    FROM schedule s 
    JOIN courses c ON s.course_id = c.id 
    JOIN teachers t ON s.teacher_id = t.id 
    JOIN payments p ON s.course_id = p.course_id 
    WHERE p.user_id = $student_id AND p.status = 1 
    AND (s.date > CURDATE() OR (s.date = CURDATE() AND s.time > CURTIME()))
    ORDER BY s.date, s.time 
    LIMIT 5
";

$upcoming_lessons_result = mysqli_query($link, $upcoming_lessons_query);
$upcoming_lessons = $upcoming_lessons_result ? mysqli_fetch_all($upcoming_lessons_result, MYSQLI_ASSOC) : [];

// Получаем расписание на неделю
$weekly_schedule_query = "
    SELECT s.*, c.name as course_name, t.full_name as teacher_name,
           DAYOFWEEK(s.date) as day_of_week
    FROM schedule s 
    JOIN courses c ON s.course_id = c.id 
    JOIN teachers t ON s.teacher_id = t.id 
    JOIN payments p ON s.course_id = p.course_id 
    WHERE p.user_id = $student_id AND p.status = 1 
    AND s.date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
    ORDER BY s.date, s.time
";

$weekly_schedule_result = mysqli_query($link, $weekly_schedule_query);
$weekly_schedule = [];

if ($weekly_schedule_result) {
    while ($row = mysqli_fetch_assoc($weekly_schedule_result)) {
        $day = date('N', strtotime($row['date']));
        $weekly_schedule[$day][] = $row;
    }
}

// Получаем преподавателей студента
$teachers_query = "
    SELECT DISTINCT t.id, t.full_name, t.specialization, t.experience,
           (SELECT ROUND(AVG(r.rating), 1) FROM reviews r 
            JOIN schedule s ON r.course_id = s.course_id 
            WHERE s.teacher_id = t.id) as rating
    FROM teachers t 
    JOIN schedule s ON t.id = s.teacher_id 
    JOIN payments p ON s.course_id = p.course_id 
    WHERE p.user_id = $student_id AND p.status = 1
    ORDER BY t.full_name
";

$teachers_result = mysqli_query($link, $teachers_query);
$student_teachers = $teachers_result ? mysqli_fetch_all($teachers_result, MYSQLI_ASSOC) : [];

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
                            <span class="text-main-two-600">Личный кабинет</span>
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
<!-- ==================== Breadcrumb End Here ==================== -->

<!-- ================================ Student Dashboard Section Start =================================== -->
<section class="py-120">
    <div class="container">
        <!-- Приветствие и кнопка редактирования -->
        <div class="row mb-40">
            <div class="col-12">
                <div
                    class="alert alert-main bg-main-25 border-main-200 rounded-12 p-24 d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="text-main-800 mb-8">Добро пожаловать, <?php echo $_SESSION['user']['full_name']; ?>!
                        </h4>
                        <p class="text-main-600 mb-0">Ученик музыкальной школы</p>
                    </div>
                    <a href="index.php?page=edit-profile" class="btn btn-outline-main rounded-pill">
                        <i class="ph ph-user-circle me-2"></i>Редактировать профиль
                    </a>
                </div>
            </div>
        </div>

        <!-- Статистика ученика -->
        <div class="row gy-4 mb-40">
            <div class="col-xl-3 col-sm-6">
                <div class="stats-card bg-main-25 border border-neutral-30 rounded-12 p-24 text-center">
                    <div class="stats-card__icon w-60 h-60 bg-main-600 rounded-circle flex-center mx-auto mb-16">
                        <i class="ph ph-book-open text-white text-2xl"></i>
                    </div>
                    <h3 class="mb-8"><?php echo $stats['total_courses'] ?? 0; ?></h3>
                    <p class="text-neutral-500 mb-0">Мои курсы</p>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="stats-card bg-main-25 border border-neutral-30 rounded-12 p-24 text-center">
                    <div class="stats-card__icon w-60 h-60 bg-main-600 rounded-circle flex-center mx-auto mb-16">
                        <i class="ph ph-calendar text-white text-2xl"></i>
                    </div>
                    <h3 class="mb-8"><?php echo $stats['monthly_lessons'] ?? 0; ?></h3>
                    <p class="text-neutral-500 mb-0">Занятий в месяц</p>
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
                    <h3 class="mb-8"><?php echo $stats['avg_progress'] ?? '0.0'; ?></h3>
                    <p class="text-neutral-500 mb-0">Мой прогресс</p>
                </div>
            </div>
        </div>

        <div class="row gy-4">
            <!-- Блок моих курсов -->
            <div class="col-lg-6">
                <div class="border border-neutral-30 rounded-12 bg-white p-24 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-24">
                        <h5 class="mb-0">Мои курсы</h5>
                        <a href="index.php?page=course-list-view"
                            class="btn btn-outline-main btn-sm rounded-pill">Записаться на курс</a>
                    </div>

                    <div class="courses-list">
                        <?php if (!empty($student_courses)): ?>
                            <?php foreach ($student_courses as $course):
                                $badge_class = $course['status'] == 'completed' ? 'bg-neutral-100 text-neutral-600' : 'bg-success-100 text-success-600';
                                $badge_text = $course['status'] == 'completed' ? 'Завершен' : 'Активен';
                                $progress_color = $course['status'] == 'completed' ? 'bg-success-600' : 'bg-main-600';
                                ?>
                                <div class="course-card border rounded-12 p-16 mb-16">
                                    <div class="d-flex align-items-start gap-12">
                                        <img src="assets/images/thumbs/<?php echo $course['image'] ?? 'course-default.jpg'; ?>"
                                            alt="<?php echo $course['name']; ?>" class="w-60 h-60 rounded-8 object-fit-cover">
                                        <div class="flex-grow-1">
                                            <div class="d-flex justify-content-between align-items-start mb-8">
                                                <h6 class="mb-0"><?php echo $course['name']; ?></h6>
                                                <span
                                                    class="badge <?php echo $badge_class; ?>"><?php echo $badge_text; ?></span>
                                            </div>
                                            <div class="text-sm text-neutral-500 mb-8">
                                                <div class="d-flex gap-16">
                                                    <span><?php echo $course['teacher_name']; ?></span>
                                                    <span><?php echo $course['duration']; ?> занятий</span>
                                                </div>
                                            </div>
                                            <div class="progress mb-8" style="height: 6px;">
                                                <div class="progress-bar <?php echo $progress_color; ?>"
                                                    style="width: <?php echo $course['progress']; ?>%"></div>
                                            </div>
                                            <div class="d-flex justify-content-between text-sm">
                                                <span class="text-neutral-500">Прогресс:
                                                    <?php echo $course['progress']; ?>%</span>
                                                <span class="text-main-600">
                                                    <?php echo $course['completed_lessons']; ?> из
                                                    <?php echo $course['duration']; ?> занятий
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center text-neutral-500 py-20">
                                У вас пока нет активных курсов
                                <div class="mt-16">
                                    <a href="index.php?page=course-list-view" class="btn btn-main btn-sm rounded-pill">
                                        Выбрать курс
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Блок расписания -->
            <div class="col-lg-6">
                <div class="border border-neutral-30 rounded-12 bg-white p-24 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-24">
                        <h5 class="mb-0">Мое расписание</h5>
                        <div class="d-flex gap-8">
                            <button class="btn btn-outline-main btn-sm rounded-pill">Неделя</button>
                        </div>
                    </div>

                    <!-- Ближайшие занятия -->
                    <h6 class="mb-16">Ближайшие занятия</h6>
                    <div class="upcoming-lessons mb-24">
                        <?php if (!empty($upcoming_lessons)): ?>
                            <?php foreach ($upcoming_lessons as $lesson):
                                $is_today = date('Y-m-d', strtotime($lesson['date'])) == date('Y-m-d');
                                $badge_class = $is_today ? 'bg-main-100 text-main-600' : 'bg-main-25 text-neutral-600';
                                $badge_text = $is_today ? 'Сегодня' : date('d.m', strtotime($lesson['date']));
                                ?>
                                <div class="lesson-card border rounded-12 p-16 mb-12">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="fw-medium">
                                                <?php echo $lesson['course_name']; ?> с <?php echo $lesson['teacher_name']; ?>
                                            </div>
                                            <div class="text-sm text-neutral-500">
                                                <?php echo date('H:i', strtotime($lesson['time'])); ?> ·
                                                <?php echo $lesson['classroom']; ?>
                                            </div>
                                        </div>
                                        <span class="badge <?php echo $badge_class; ?>"><?php echo $badge_text; ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center text-neutral-500 py-12">
                                Ближайших занятий нет
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Расписание на неделю -->
                    <h6 class="mb-16">Расписание на неделю</h6>
                    <div class="weekly-schedule">
                        <?php for ($i = 1; $i <= 7; $i++): ?>
                            <div class="schedule-day d-flex justify-content-between align-items-center py-12 border-bottom">
                                <div class="fw-medium"><?php echo $days[$i]; ?></div>
                                <div class="text-sm text-neutral-500">
                                    <?php if (isset($weekly_schedule[$i])): ?>
                                        <?php foreach ($weekly_schedule[$i] as $lesson): ?>
                                            <?php echo date('H:i', strtotime($lesson['time'])); ?> -
                                            <?php echo $lesson['course_name']; ?><br>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        —
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Мои преподаватели -->
        <?php if (!empty($student_teachers)): ?>
            <div class="row mt-40">
                <div class="col-md-8 mx-auto">
                    <div class="border border-neutral-30 rounded-12 bg-white p-24">
                        <h6 class="mb-16">Мои преподаватели</h6>
                        <div class="teachers-list">
                            <?php foreach ($student_teachers as $teacher): ?>
                                <div class="teacher-item d-flex align-items-center gap-12 py-12 border-bottom">
                                    <img src="assets/images/thumbs/teacher<?php echo ($teacher['id'] % 3) + 1; ?>.jpg" alt=""
                                        class="w-40 h-40 rounded-circle object-fit-cover">
                                    <div class="flex-grow-1">
                                        <div class="fw-medium"><?php echo $teacher['full_name']; ?></div>
                                        <div class="text-sm text-neutral-500">
                                            <?php echo $teacher['specialization']; ?> · <?php echo $teacher['experience']; ?>
                                        </div>
                                    </div>
                                    <span class="badge bg-main-100 text-main-600"><?php echo $teacher['rating'] ?? '4.8'; ?>
                                        ★</span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
<!-- ================================ Student Dashboard Section End =================================== -->