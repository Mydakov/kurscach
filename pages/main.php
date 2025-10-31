<?php
// Получаем топовые отзывы из базы данных
$reviews_query = "
    SELECT r.*, u.full_name, c.name as course_name 
    FROM reviews r 
    LEFT JOIN users u ON r.user_id = u.id 
    LEFT JOIN courses c ON r.course_id = c.id 
    ORDER BY r.rating DESC, r.created_at DESC 
    LIMIT 6
";
$reviews_result = mysqli_query($link, $reviews_query);
$reviews = $reviews_result ? mysqli_fetch_all($reviews_result, MYSQLI_ASSOC) : [];

// Получаем топовых преподавателей по рейтингу (исправленный запрос)
$teachers_query = "
    SELECT t.*, 
           (SELECT ROUND(AVG(r.rating), 1) FROM reviews r 
            JOIN courses c ON r.course_id = c.id 
            JOIN schedule s ON c.id = s.course_id 
            WHERE s.teacher_id = t.id) as avg_rating
    FROM teachers t 
    ORDER BY avg_rating DESC 
    LIMIT 3
";
$teachers_result = mysqli_query($link, $teachers_query);
$teachers = $teachers_result ? mysqli_fetch_all($teachers_result, MYSQLI_ASSOC) : [];

// Если запрос не сработал, получаем просто всех преподавателей
if (empty($teachers)) {
    $teachers_query = "SELECT * FROM teachers ORDER BY full_name LIMIT 3";
    $teachers_result = mysqli_query($link, $teachers_query);
    $teachers = $teachers_result ? mysqli_fetch_all($teachers_result, MYSQLI_ASSOC) : [];
}

// Получаем статистику школы (исправленные запросы)
$stats = [];

// Количество учеников
$students_query = "SELECT COUNT(*) as total FROM users WHERE role = 'student'";
$students_result = mysqli_query($link, $students_query);
$stats['total_students'] = $students_result ? mysqli_fetch_assoc($students_result)['total'] : 850;

// Количество курсов
$courses_query = "SELECT COUNT(*) as total FROM courses";
$courses_result = mysqli_query($link, $courses_query);
$stats['total_courses'] = $courses_result ? mysqli_fetch_assoc($courses_result)['total'] : 12;

// Количество преподавателей
$teachers_count_query = "SELECT COUNT(*) as total FROM teachers";
$teachers_count_result = mysqli_query($link, $teachers_count_query);
$stats['total_teachers'] = $teachers_count_result ? mysqli_fetch_assoc($teachers_count_result)['total'] : 15;

// Лет опыта (фиксированное значение или из настроек)
$stats['years_experience'] = 10;

// Функция для получения фото ученика
function getStudentPhoto($index)
{
    $photos = ['student1.jpg', 'student2.jpg', 'student3.jpg'];
    return $photos[$index % count($photos)];
}

// Функция для получения иконки специализации
function getSpecializationIcon($specialization)
{
    $icons = [
        'Фортепиано' => 'piano-keys',
        'Гитара' => 'guitar',
        'Вокал' => 'microphone-stage',
        'Скрипка' => 'violin',
        'Ударные' => 'drum',
        'Духовые' => 'trumpet'
    ];
    return $icons[$specialization] ?? 'user';
}

// Функция для получения цвета категории
function getCategoryColor($specialization)
{
    $colors = [
        'Фортепиано' => 'main-two-600',
        'Гитара' => 'success-600',
        'Вокал' => 'main-two-600',
        'Скрипка' => 'warning-600',
        'Ударные' => 'danger-600',
        'Духовые' => 'info-600'
    ];
    return $colors[$specialization] ?? 'main-600';
}
?>

<!-- ========================= Banner Section Start =============================== -->
<section class="banner py-80 position-relative overflow-hidden">

    <img src="assets/images/shapes/shape1.png" alt="" class="shape one animation-rotation">
    <img src="assets/images/shapes/shape2.png" alt="" class="shape two animation-scalation">
    <img src="assets/images/shapes/shape3.png" alt="" class="shape three animation-walking">
    <img src="assets/images/shapes/shape4.png" alt="" class="shape four animation-scalation">
    <img src="assets/images/shapes/shape5.png" alt="" class="shape five animation-walking">

    <div class="container">
        <div class="row gy-5 align-items-center">
            <div class="col-xl-6">
                <div class="banner-content pe-md-4">
                    <div class="flex-align gap-8 mb-16" data-aos="fade-down">
                        <span class="w-8 h-8 bg-main-600 rounded-circle"></span>
                        <h5 class="text-main-600 mb-0">Твое музыкальное будущее начинается здесь</h5>
                    </div>

                    <h1 class="display2 mb-24 wow bounceInLeft">Музыкальная <span
                            class="text-main-two-600 wow bounceInRight" data-wow-duration="2s"
                            data-wow-delay=".5s">Школа</span>
                        <span class="text-main-600 wow bounceInUp" data-wow-duration="1s" data-wow-delay=".5s">Для
                            каждого</span>
                    </h1>
                    <p class="text-neutral-500 text-line-2 wow bounceInUp">Раскрой свой творческий потенциал!
                        Профессиональное обучение игре на музыкальных инструментах и вокалу для всех возрастов и уровней
                        подготовки.</p>
                    <div class="buttons-wrapper flex-align flex-wrap gap-24 mt-40">
                        <a href="index.php?page=course-list-view" class="btn btn-main rounded-pill flex-align gap-8"
                            data-aos="fade-right">
                            Смотреть курсы
                            <i class="ph-bold ph-arrow-up-right d-flex text-lg"></i>
                        </a>
                        <a href="index.php?page=about" class="btn btn-outline-main rounded-pill flex-align gap-8"
                            data-aos="fade-left">
                            О школе
                            <i class="ph-bold ph-arrow-up-right d-flex text-lg"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="banner-thumb position-relative">
                    <img src="assets/images/image/baner-main.png" alt=""
                        class="banner-thumb__img rounded-12 wow bounceIn" data-wow-duration="3s" data-wow-delay=".5s"
                        data-tilt data-tilt-max="12" data-tilt-speed="500" data-tilt-perspective="5000"
                        data-tilt-full-page-listening data-tilt-scale="1.02">

                    <img src="assets/images/shapes/curve-arrow.png" alt="" class="curve-arrow position-absolute">

                    <div class="banner-box one px-24 py-12 rounded-12 bg-white fw-medium box-shadow-lg d-inline-block"
                        data-aos="fade-down">
                        <span class="text-main-600">36m+</span> Зачисленных студентов
                    </div>
                    <div class="banner-box two px-24 py-12 rounded-12 bg-white fw-medium box-shadow-lg flex-align d-inline-flex gap-16"
                        data-aos="fade-up">
                        <span
                            class="banner-box__icon flex-shrink-0 w-48 h-48 bg-purple-400 text-white text-2xl flex-center rounded-circle"><i
                                class="ph ph-watch"></i></span>
                        <div>
                            <h6 class="mb-4">20% Успей!</h6>
                            <span class="">На все курсы</span>
                        </div>
                    </div>
                    <div class="banner-box three px-24 py-12 rounded-12 bg-white fw-medium box-shadow-lg flex-align d-inline-flex gap-16"
                        data-aos="fade-left">
                        <span
                            class="banner-box__icon flex-shrink-0 w-48 h-48 bg-main-50 text-main-600 text-2xl flex-center rounded-circle"><i
                                class="ph ph-phone-call"></i></span>
                        <div>
                            <span class="">Горячая линия</span>
                            <a href="tel:(704)555-0127"
                                class="mt-8 fw-medium text-xl d-block text-main-600 hover-text-main-500">(704)
                                555-0127</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ========================= Banner SEction End =============================== -->
<!-- ================================== Explore Course Section Start =========================== -->
<!-- ============================= Advantages Section Start ============================== -->
<!-- ============================= Advantages Section Start ============================== -->
<section class="features py-120 position-relative overflow-hidden">
    <img src="assets/images/shapes/shape2.png" alt="" class="shape two animation-scalation">
    <img src="assets/images/shapes/shape4.png" alt="" class="shape six animation-walking">

    <div class="container">
        <div class="section-heading text-center">
            <h2 class="mb-24 wow bounceIn">Почему выбирают нашу школу</h2>
            <p class="wow bounceInUp">Мы создаем идеальные условия для раскрытия вашего музыкального таланта</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-duration="400">
                <div
                    class="features-item item-hover animation-item bg-main-25 border border-neutral-30 rounded-16 transition-1 hover-bg-main-600 hover-border-main-600 h-100 d-flex flex-column">
                    <span class="mb-32 w-110 h-110 flex-center bg-white rounded-circle mx-auto">
                        <i class="ph ph-user-circle-gear text-4xl text-main-600"></i>
                    </span>
                    <h4 class="mb-16 transition-1 item-hover__text text-center">Опытные преподаватели</h4>
                    <p class="transition-1 item-hover__text text-line-4 flex-grow-1">Профессиональные музыканты с
                        консерваторским образованием и стажем работы от 5 лет</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-duration="600">
                <div
                    class="features-item item-hover animation-item bg-main-25 border border-neutral-30 rounded-16 transition-1 hover-bg-main-600 hover-border-main-600 h-100 d-flex flex-column">
                    <span class="mb-32 w-110 h-110 flex-center bg-white rounded-circle mx-auto">
                        <i class="ph ph-calendar text-4xl text-main-600"></i>
                    </span>
                    <h4 class="mb-16 transition-1 item-hover__text text-center">Гибкое расписание</h4>
                    <p class="transition-1 item-hover__text text-line-4  flex-grow-1">Занимайтесь в удобное время -
                        утром, днем или вечером. Подберем график под ваш ритм жизни</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-duration="800">
                <div
                    class="features-item item-hover animation-item bg-main-25 border border-neutral-30 rounded-16 transition-1 hover-bg-main-600 hover-border-main-600 h-100 d-flex flex-column">
                    <span class="mb-32 w-110 h-110 flex-center bg-white rounded-circle mx-auto">
                        <i class="ph ph-piano-keys text-4xl text-main-600"></i>
                    </span>
                    <h4 class="mb-16 transition-1 item-hover__text text-center">Качественные инструменты</h4>
                    <p class="transition-1 item-hover__text text-line-4  flex-grow-1">Все занятия проходят на
                        профессиональных инструментах ведущих мировых брендов</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-duration="1000">
                <div
                    class="features-item item-hover animation-item bg-main-25 border border-neutral-30 rounded-16 transition-1 hover-bg-main-600 hover-border-main-600 h-100 d-flex flex-column">
                    <span class="mb-32 w-110 h-110 flex-center bg-white rounded-circle mx-auto">
                        <i class="ph ph-trophy text-4xl text-main-600"></i>
                    </span>
                    <h4 class="mb-16 transition-1 item-hover__text text-center">Быстрые результаты</h4>
                    <p class="transition-1 item-hover__text text-line-4  flex-grow-1">Уже через месяц вы сможете сыграть
                        первые мелодии. 95% учеников достигают поставленных целей</p>
                </div>
            </div>

            <!-- Дополнительные карточки -->
            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-duration="400">
                <div
                    class="features-item item-hover animation-item bg-main-25 border border-neutral-30 rounded-16 transition-1 hover-bg-main-600 hover-border-main-600 h-100 d-flex flex-column">
                    <span class="mb-32 w-110 h-110 flex-center bg-white rounded-circle mx-auto">
                        <i class="ph ph-users-three text-4xl text-main-600"></i>
                    </span>
                    <h4 class="mb-16 transition-1 item-hover__text text-center">Индивидуальный подход</h4>
                    <p class="transition-1 item-hover__text text-line-4  flex-grow-1">Персональная программа для каждого
                        ученика с учетом целей и способностей</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-duration="600">
                <div
                    class="features-item item-hover animation-item bg-main-25 border border-neutral-30 rounded-16 transition-1 hover-bg-main-600 hover-border-main-600 h-100 d-flex flex-column">
                    <span class="mb-32 w-110 h-110 flex-center bg-white rounded-circle mx-auto">
                        <i class="ph ph-medal text-4xl text-main-600"></i>
                    </span>
                    <h4 class="mb-16 transition-1 item-hover__text text-center">Сертификаты</h4>
                    <p class="transition-1 item-hover__text text-line-4  flex-grow-1">По окончании курса вы получаете
                        официальный сертификат о прохождении обучения</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-duration="800">
                <div
                    class="features-item item-hover animation-item bg-main-25 border border-neutral-30 rounded-16 transition-1 hover-bg-main-600 hover-border-main-600 h-100 d-flex flex-column">
                    <span class="mb-32 w-110 h-110 flex-center bg-white rounded-circle mx-auto">
                        <i class="ph ph-music-notes text-4xl text-main-600"></i>
                    </span>
                    <h4 class="mb-16 transition-1 item-hover__text text-center">Концертная практика</h4>
                    <p class="transition-1 item-hover__text text-line-4  flex-grow-1">Регулярные отчетные концерты и
                        выступления для развития сценического опыта</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-duration="1000">
                <div
                    class="features-item item-hover animation-item bg-main-25 border border-neutral-30 rounded-16 transition-1 hover-bg-main-600 hover-border-main-600 h-100 d-flex flex-column">
                    <span class="mb-32 w-110 h-110 flex-center bg-white rounded-circle mx-auto">
                        <i class="ph ph-heart text-4xl text-main-600"></i>
                    </span>
                    <h4 class="mb-16 transition-1 item-hover__text text-center">Удобное расположение</h4>
                    <p class="transition-1 item-hover__text text-line-3 flex-grow-1">Школа в центре города, рядом с
                        метро. Комфортные классы с современным ремонтом</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ============================= Advantages Section End ============================== -->
<!-- ============================= Advantages Section End ============================== -->
<!-- ================================== Explore Course Section End =========================== -->

<section class="counter py-120">
    <div class="container">
        <div class="row gy-4">
            <div class="col-xl-3 col-sm-6 col-xs-6" data-aos="fade-up" data-aos-duration="200">
                <div
                    class="counter-item animation-item h-100 text-center px-16 py-32 rounded-12 bg-main-25 border border-neutral-30">
                    <span
                        class="w-80 h-80 flex-center d-inline-flex bg-white text-main-600 text-40 rounded-circle box-shadow-md mb-24">
                        <i class="animate__wobble ph ph-graduation-cap"></i>
                    </span>
                    <h2 class="display-four mb-16 text-neutral-700 counter">
                        <?php echo $stats['total_students'] ?? '850'; ?>
                    </h2>
                    <span class="text-neutral-500 text-lg">Учеников обучили</span>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6 col-xs-6" data-aos="fade-up" data-aos-duration="400">
                <div
                    class="counter-item animation-item h-100 text-center px-16 py-32 rounded-12 bg-main-two-25 border border-neutral-30">
                    <span
                        class="w-80 h-80 flex-center d-inline-flex bg-white text-main-two-600 text-40 rounded-circle box-shadow-md mb-24">
                        <i class="animate__wobble ph ph-music-notes"></i>
                    </span>
                    <h2 class="display-four mb-16 text-neutral-700 counter">
                        <?php echo $stats['total_courses'] ?? '12'; ?>
                    </h2>
                    <span class="text-neutral-500 text-lg">Направлений обучения</span>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6 col-xs-6" data-aos="fade-up" data-aos-duration="600">
                <div
                    class="counter-item animation-item h-100 text-center px-16 py-32 rounded-12 bg-main-25 border border-neutral-30">
                    <span
                        class="w-80 h-80 flex-center d-inline-flex bg-white text-main-600 text-40 rounded-circle box-shadow-md mb-24">
                        <i class="animate__wobble ph ph-user-circle-gear"></i>
                    </span>
                    <h2 class="display-four mb-16 text-neutral-700 counter">
                        <?php echo $stats['total_teachers'] ?? '15'; ?>
                    </h2>
                    <span class="text-neutral-500 text-lg">Профессиональных преподавателей</span>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6 col-xs-6" data-aos="fade-up" data-aos-duration="800">
                <div
                    class="counter-item animation-item h-100 text-center px-16 py-32 rounded-12 bg-main-two-25 border border-neutral-30">
                    <span
                        class="w-80 h-80 flex-center d-inline-flex bg-white text-main-two-600 text-40 rounded-circle box-shadow-md mb-24">
                        <i class="animate__wobble ph ph-clock-countdown"></i>
                    </span>
                    <h2 class="display-four mb-16 text-neutral-700 counter">
                        <?php echo $stats['years_experience'] ?? '10'; ?>
                    </h2>
                    <span class="text-neutral-500 text-lg">Лет успешной работы</span>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ========================== Counter Section End ============================== -->

<!-- ===================================== Testimonials Section Three Start ================================= -->
<section class="testimonials-three py-120 bg-main-25 position-relative z-1 overflow-hidden">
    <img src="assets/images/shapes/shape2.png" alt="" class="shape two animation-scalation">
    <img src="assets/images/shapes/shape6.png" alt="" class="shape four animation-scalation">
    <img src="assets/images/shapes/shape4.png" alt="" class="shape one animation-scalation">

    <div class="container">
        <div class="row align-items-center">
            <div class="col-xl-7 mb-5 mb-xl-0">
                <div id="reviewsCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <?php if (!empty($reviews)): ?>
                            <?php foreach ($reviews as $index => $review): ?>
                                <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                                    <div class="testimonials-three-item bg-white p-5 rounded-4 shadow-sm mx-2">
                                        <div class="w-100 h-100 rounded-circle position-relative mb-4 mx-auto"
                                            style="max-width: 90px;">
                                            <img src="assets/images/thumbs/<?php echo getStudentPhoto($index); ?>"
                                                alt="<?php echo htmlspecialchars($review['full_name']); ?>"
                                                class="cover-img rounded-circle w-100 h-100">
                                            <span
                                                class="w-10 h-10 bg-main-two-600 flex-center border border-white border-2 rounded-circle position-absolute bottom-0 end-0">
                                                <img src="assets/images/icons/quote-two-icon.png" alt="" class="w-5 h-5">
                                            </span>
                                        </div>
                                        <p class="text-muted my-4 text-center fs-6">
                                            "<?php echo htmlspecialchars($review['comment']); ?>"
                                        </p>
                                        <div class="d-flex justify-content-center gap-2 mb-3">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <span
                                                    class="<?php echo $i <= $review['rating'] ? 'text-warning' : 'text-muted'; ?> fs-5">
                                                    <i class="ph-fill ph-star"></i>
                                                </span>
                                            <?php endfor; ?>
                                        </div>
                                        <h5 class="mb-2 text-center fw-bold">
                                            <?php echo htmlspecialchars($review['full_name']); ?>
                                        </h5>
                                        <p class="text-muted text-center mb-0 small">
                                            <?php echo $review['course_name'] ? htmlspecialchars($review['course_name']) : 'Курс музыки'; ?>
                                        </p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="carousel-item active">
                                <div class="testimonials-three-item bg-white p-5 rounded-4 shadow-sm mx-2">
                                    <div class="w-100 h-100 rounded-circle position-relative mb-4 mx-auto"
                                        style="max-width: 90px;">
                                        <img src="assets/images/thumbs/student1.jpg" alt="Ученик"
                                            class="cover-img rounded-circle w-100 h-100">
                                        <span
                                            class="w-10 h-10 bg-main-two-600 flex-center border border-white border-2 rounded-circle position-absolute bottom-0 end-0">
                                            <img src="assets/images/icons/quote-two-icon.png" alt="" class="w-5 h-5">
                                        </span>
                                    </div>
                                    <p class="text-muted my-4 text-center fs-6">
                                        "Начал учиться играть на гитаре с нуля в 35 лет. За 6 месяцев уже могу играть
                                        любимые песни!"
                                    </p>
                                    <div class="d-flex justify-content-center gap-2 mb-3">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <span class="text-warning fs-5">
                                                <i class="ph-fill ph-star"></i>
                                            </span>
                                        <?php endfor; ?>
                                    </div>
                                    <h5 class="mb-2 text-center fw-bold">Сергей Иванов</h5>
                                    <p class="text-muted text-center mb-0 small">Курс гитары, 6 месяцев</p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex justify-content-center gap-3 mt-4">
                        <button
                            class="btn btn-outline-primary rounded-circle d-flex align-items-center justify-content-center border-3 shadow-sm"
                            style="width: 60px; height: 60px;" data-bs-target=" #reviewsCarousel" data-bs-slide="prev">
                            <i class="ph ph-caret-left fs-6 bg-primary"></i>
                        </button>
                        <button
                             class="btn btn-outline-primary rounded-circle d-flex align-items-center justify-content-center border-3 shadow-sm"
                            style="width: 60px; height: 60px;" data-bs-target="#reviewsCarousel" data-bs-slide="next">
                            <i class="ph ph-caret-right fs-6 bg-primary"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-xl-5 ps-xl-5">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="text-primary fs-4"><i class="ph-bold ph-star"></i></span>
                    <h5 class="text-primary mb-0">Отзывы</h5>
                </div>
                <h2 class="mb-3">Что говорят наши ученики</h2>
                <p class="text-muted mb-4">
                    Более <?php echo $stats['total_students'] ?? '500'; ?> учеников доверили нам свое музыкальное
                    образование.
                    Читайте реальные отзывы о наших курсах и преподавателях.
                </p>

                <div class="row text-center g-4 mt-4">
                    <div class="col-4">
                        <div class="border-end">
                            <h3 class="text-primary mb-1 display-6"><?php echo $stats['total_students'] ?? '500'; ?>+
                            </h3>
                            <p class="text-muted small mb-0">Учеников</p>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="border-end">
                            <h3 class="text-primary mb-1 display-6">
                                <?php
                                if (!empty($reviews)) {
                                    $totalRating = 0;
                                    foreach ($reviews as $review) {
                                        $totalRating += $review['rating'];
                                    }
                                    echo round($totalRating / count($reviews), 1);
                                } else {
                                    echo '4.9';
                                }
                                ?>
                            </h3>
                            <p class="text-muted small mb-0">Средний рейтинг</p>
                        </div>
                    </div>
                    <div class="col-4">
                        <div>
                            <h3 class="text-primary mb-1 display-6"><?php echo $stats['total_teachers'] ?? '12'; ?></h3>
                            <p class="text-muted small mb-0">Преподавателей</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ===================================== Testimonials Section Three End ================================= -->

<!-- ================================= Blog Section Start ========================================= -->
<section class="blog py-120 mash-bg-main mash-bg-main-two position-relative">
    <img src="assets/images/shapes/shape2.png" alt="" class="shape two animation-scalation">
    <img src="assets/images/shapes/shape6.png" alt="" class="shape four animation-scalation">

    <div class="container">
        <div class="section-heading text-center">
            <h2 class="mb-24 wow bounceIn">Наши преподаватели</h2>
            <p class="wow bounceInUp">Профессиональные музыканты с консерваторским образованием и богатым опытом
                преподавания</p>
        </div>
        <div class="row gy-4">
            <?php if (!empty($teachers)): ?>
                <?php foreach ($teachers as $index => $teacher): ?>
                    <div class="col-lg-4 col-sm-6" data-aos="fade-up" data-aos-duration="<?php echo ($index + 1) * 200; ?>">
                        <div
                            class="blog-item scale-hover-item bg-main-25 rounded-16 p-12 h-100 border border-neutral-30 d-flex flex-column">
                            <div class="rounded-12 overflow-hidden position-relative">
                                <a href="index.php?page=instructor-details&id=<?php echo $teacher['id']; ?>"
                                    class="w-100 h-100">
                                    <img src="<?php echo $teacher['photo'] ? 'assets/images/thumbs/' . $teacher['photo'] : 'assets/images/thumbs/teacher' . ($index + 1) . '.jpg'; ?>"
                                        alt="<?php echo htmlspecialchars($teacher['full_name']); ?>"
                                        class="scale-hover-item__img rounded-12 cover-img transition-2">
                                </a>
                            </div>
                            <div class="p-24 pt-32 flex-grow-1 d-flex flex-column">
                                <div class="flex-grow-1">
                                    <span
                                        class="px-20 py-8 bg-<?php echo getCategoryColor($teacher['specialization']); ?> rounded-8 text-white fw-medium mb-20">
                                        <?php echo htmlspecialchars($teacher['specialization']); ?>
                                    </span>
                                    <h4 class="mb-28">
                                        <a href="index.php?page=instructor-details&id=<?php echo $teacher['id']; ?>"
                                            class="link text-line-2">
                                            <?php echo htmlspecialchars($teacher['full_name']); ?>
                                        </a>
                                    </h4>
                                    <div class="flex-align gap-14 flex-wrap my-20">
                                        <div class="flex-align gap-8">
                                            <span class="text-neutral-500 text-2xl d-flex"><i
                                                    class="ph ph-graduation-cap"></i></span>
                                            <span
                                                class="text-neutral-500 text-lg"><?php echo shortenText($teacher['education'] ?? 'Консерватория', 25); ?></span>
                                        </div>
                                        <span class="w-8 h-8 bg-neutral-100 rounded-circle"></span>
                                        <div class="flex-align gap-8">
                                            <span class="text-neutral-500 text-2xl d-flex"><i class="ph ph-clock"></i></span>
                                            <span
                                                class="text-neutral-500 text-lg"><?php echo $teacher['experience'] ?? '10 лет опыта'; ?></span>
                                        </div>
                                    </div>
                                    <p class="text-neutral-500 text-line-2">
                                        <?php echo shortenText($teacher['specialization'] . ' специалист с опытом преподавания', 100); ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Заглушки если нет преподавателей в БД -->
                <?php for ($i = 1; $i <= 3; $i++): ?>
                    <div class="col-lg-4 col-sm-6" data-aos="fade-up" data-aos-duration="<?php echo $i * 200; ?>">
                        <div
                            class="blog-item scale-hover-item bg-main-25 rounded-16 p-12 h-100 border border-neutral-30 d-flex flex-column">
                            <div class="rounded-12 overflow-hidden position-relative">
                                <a href="#" class="w-100 h-100">
                                    <img src="assets/images/thumbs/teacher<?php echo $i; ?>.jpg" alt="Преподаватель"
                                        class="scale-hover-item__img rounded-12 cover-img transition-2">
                                </a>
                            </div>
                            <div class="p-24 pt-32 flex-grow-1 d-flex flex-column">
                                <div class="flex-grow-1">
                                    <span class="px-20 py-8 bg-main-two-600 rounded-8 text-white fw-medium mb-20">
                                        <?php echo $i === 1 ? 'Фортепиано' : ($i === 2 ? 'Гитара' : 'Вокал'); ?>
                                    </span>
                                    <h4 class="mb-28">
                                        <a href="#" class="link text-line-2">
                                            <?php echo $i === 1 ? 'Иванова Мария Петровна' : ($i === 2 ? 'Петров Алексей Владимирович' : 'Сидорова Елена Игоревна'); ?>
                                        </a>
                                    </h4>
                                    <div class="flex-align gap-14 flex-wrap my-20">
                                        <div class="flex-align gap-8">
                                            <span class="text-neutral-500 text-2xl d-flex"><i
                                                    class="ph ph-graduation-cap"></i></span>
                                            <span
                                                class="text-neutral-500 text-lg"><?php echo $i === 1 ? 'Московская консерватория' : ($i === 2 ? 'РАМ им. Гнесиных' : 'ГИТИС'); ?></span>
                                        </div>
                                        <span class="w-8 h-8 bg-neutral-100 rounded-circle"></span>
                                        <div class="flex-align gap-8">
                                            <span class="text-neutral-500 text-2xl d-flex"><i class="ph ph-clock"></i></span>
                                            <span
                                                class="text-neutral-500 text-lg"><?php echo $i === 1 ? '15 лет опыта' : ($i === 2 ? '10 лет опыта' : '12 лет опыта'); ?></span>
                                        </div>
                                    </div>
                                    <p class="text-neutral-500 text-line-2">
                                        <?php echo $i === 1 ? 'Концертмейстер, лауреат международных конкурсов' : ($i === 2 ? 'Участник музыкальных групп, специалист по гитаре' : 'Солистка музыкального театра, специалист по вокалу'); ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endfor; ?>
            <?php endif; ?>
        </div>
        <div class="row gy-4 align-items-center justify-content-center">
            <div class="text-center mt-60 col-lg-4 col-sm-6 ">
                <a href="index.php?page=instructor" class="btn btn-main rounded-pill flex-align gap-8 ">
                    Все преподаватели
                    <i class="ph ph-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>
<?php
// Вспомогательная функция для обрезки текста
function shortenText($text, $maxLength)
{
    if (strlen($text) <= $maxLength) {
        return $text;
    }
    return substr($text, 0, $maxLength) . '...';
}
?>