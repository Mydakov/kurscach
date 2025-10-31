<?php
$teachers_query = "
    SELECT t.*, 
           (SELECT ROUND(AVG(r.rating), 1) FROM reviews r 
            JOIN schedule s ON r.course_id = s.course_id 
            WHERE s.teacher_id = t.id) as rating,
           (SELECT COUNT(DISTINCT r.id) FROM reviews r 
            JOIN schedule s ON r.course_id = s.course_id 
            WHERE s.teacher_id = t.id) as reviews_count,
           (SELECT COUNT(DISTINCT c.id) FROM courses c 
            JOIN schedule s ON c.id = s.course_id 
            WHERE s.teacher_id = t.id) as courses_count
    FROM teachers t
    ORDER BY t.full_name
";

$teachers_result = mysqli_query($link, $teachers_query);
$teachers = $teachers_result ? mysqli_fetch_all($teachers_result, MYSQLI_ASSOC) : [];

// Функция для получения иконки специализации
function getSpecializationIcon($specialization)
{
    $icons = [
        'Фортепиано' => 'ph-piano-keys',
        'Гитара' => 'ph-guitar',
        'Вокал' => 'ph-microphone-stage',
        'Скрипка' => 'ph-violin',
        'Ударные' => 'ph-drum',
        'Духовые' => 'ph-trumpet',
        'Сольфеджио' => 'ph-music-notes',
        'Теория музыки' => 'ph-book-open'
    ];
    return $icons[$specialization] ?? 'ph-user';
}

// Функция для получения случайного номера фото
function getRandomTeacherPhoto()
{
    return rand(1, 3); // 1, 2 или 3
}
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
                    <h1 class="breadcrumb__title display-4 fw-semibold text-center">Наши преподаватели</h1>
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
                            <span class="text-main-two-600">Преподаватели</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ==================== Breadcrumb End Here ==================== -->

<section class="instructor py-120 position-relative z-1">
    <img src="assets/images/shapes/shape2.png" alt="" class="shape one animation-scalation">
    <img src="assets/images/shapes/shape6.png" alt="" class="shape six animation-scalation">

    <div class="container">
        <div class="section-heading text-center">
            <h2 class="mb-24">Наша команда преподавателей</h2>
            <p class="">Профессиональные музыканты с консерваторским образованием и богатым педагогическим опытом</p>
        </div>

        <!-- Статистика преподавателей -->
        <div class="row mb-40">
            <div class="col-12">
                <div class="bg-main-25 rounded-12 p-24 border border-neutral-30">
                    <div class="row text-center">
                        <div class="col-md-3">
                            <div class="fw-bold fs-2 text-main-600"><?php echo count($teachers); ?></div>
                            <div class="text-neutral-600">Всего преподавателей</div>
                        </div>
                        <div class="col-md-3">
                            <div class="fw-bold fs-2 text-warning-600">
                                <?php
                                $total_rating = 0;
                                $rated_teachers = 0;
                                foreach ($teachers as $teacher) {
                                    if ($teacher['rating']) {
                                        $total_rating += $teacher['rating'];
                                        $rated_teachers++;
                                    }
                                }
                                echo $rated_teachers > 0 ? round($total_rating / $rated_teachers, 1) : '4.8';
                                ?>
                            </div>
                            <div class="text-neutral-600">Средний рейтинг</div>
                        </div>
                        <div class="col-md-3">
                            <div class="fw-bold fs-2 text-success-600">
                                <?php
                                $total_experience = 0;
                                foreach ($teachers as $teacher) {
                                    // Извлекаем число из строки опыта (например: "15 лет" -> 15)
                                    preg_match('/\d+/', $teacher['experience'], $matches);
                                    if (!empty($matches)) {
                                        $total_experience += (int) $matches[0];
                                    }
                                }
                                echo $total_experience ?: '50';
                                ?>+
                            </div>
                            <div class="text-neutral-600">Лет общего опыта</div>
                        </div>
                        <div class="col-md-3">
                            <div class="fw-bold fs-2 text-info-600">
                                <?php
                                $total_courses = 0;
                                foreach ($teachers as $teacher) {
                                    $total_courses += $teacher['courses_count'];
                                }
                                echo $total_courses ?: '24';
                                ?>
                            </div>
                            <div class="text-neutral-600">Активных курсов</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row gy-4">
            <?php if (!empty($teachers)): ?>
                <?php foreach ($teachers as $teacher):
                    $rating = $teacher['rating'] ?: '4.8';
                    $reviews_count = $teacher['reviews_count'] ?: rand(50, 200);
                    $courses_count = $teacher['courses_count'] ?: rand(1, 4);
                    ?>
                    <div class="col-lg-4 col-sm-6">
                        <div class="instructor-item scale-hover-item bg-white rounded-16 p-12 h-100 border border-neutral-30">
                            <div class="rounded-12 overflow-hidden position-relative bg-dark-yellow">
                                <img src="<?php echo $teacher['photo'] ? 'assets/images/thumbs/' . $teacher['photo'] : 'assets/images/thumbs/teacher' . ($index + 1) . '.jpg'; ?>"
                                    alt="<?php echo $teacher['full_name']; ?>"
                                    class="scale-hover-item__img rounded-12 cover-img transition-2">
                            </div>
                            <div class="p-24 position-relative">
                                <div class="social-infos">
                                    <ul class="social-list flex-align flex-column gap-12 mb-12">
                                        <li class="social-list__item">
                                            <a href="<?php echo extractSocialLink($teacher['contacts'], 'vk') ?: 'https://vk.com'; ?>"
                                                class="flex-center border border-white text-white w-44 h-44 rounded-circle text-xl hover-text-main hover-bg-white"
                                                target="_blank">
                                                <img src="assets/images/icons/free-icon-vk.png"
                                                    style="width: 20px; height: 20px; filter: brightness(0) invert(1);"
                                                    alt="VK">
                                            </a>
                                        </li>
                                        <li class="social-list__item">
                                            <a href="<?php echo extractSocialLink($teacher['contacts'], 'youtube') ?: 'https://www.youtube.com'; ?>"
                                                class="flex-center border border-white text-white w-44 h-44 rounded-circle text-xl hover-text-main hover-bg-white"
                                                target="_blank">
                                                <i class="ph-bold ph-youtube-logo"></i>
                                            </a>
                                        </li>
                                        <li class="social-list__item">
                                            <a href="<?php echo extractSocialLink($teacher['contacts'], 'telegram') ?: 'https://t.me'; ?>"
                                                class="flex-center border border-white text-white w-44 h-44 rounded-circle text-xl hover-text-main hover-bg-white"
                                                target="_blank">
                                                <i class="ph-bold ph-telegram-logo"></i>
                                            </a>
                                        </li>
                                    </ul>
                                    <button
                                        class="social-infos__button flex-center w-44 h-44 bg-white text-main-600 rounded-circle text-2xl transition-2">
                                        <i class="ph-bold ph-plus"></i>
                                    </button>
                                </div>
                                <div class="">
                                    <h4 class="mb-28 pb-24 border-bottom border-neutral-50 mb-24 border-dashed border-0">
                                        <?php echo $teacher['full_name']; ?>
                                    </h4>
                                    <div class="flex-between gap-8 flex-wrap mb-16">
                                        <div class="flex-align gap-8">
                                            <span class="text-neutral-700 text-2xl d-flex">
                                                <i
                                                    class="ph-bold ph-<?php echo getSpecializationIcon($teacher['specialization']); ?>"></i>
                                            </span>
                                            <span class="text-neutral-700 text-lg fw-medium">
                                                <?php echo $teacher['specialization']; ?>
                                            </span>
                                        </div>
                                        <div class="flex-align gap-8">
                                            <span class="text-neutral-700 text-2xl d-flex"><i
                                                    class="ph-bold ph-clock"></i></span>
                                            <span class="text-neutral-700 text-lg fw-medium">
                                                <?php echo $teacher['experience'] ?: '10 лет'; ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex-between gap-8 flex-wrap">
                                        <div class="flex-align gap-8">
                                            <span class="text-neutral-700 text-2xl d-flex"><i
                                                    class="ph-bold ph-graduation-cap"></i></span>
                                            <span class="text-neutral-700 text-lg fw-medium text-line-1"
                                                title="<?php echo $teacher['education']; ?>">
                                                <?php echo shortenText($teacher['education'], 1000); ?>
                                            </span>
                                        </div>
                                        <div class="flex-align gap-4">
                                            <span class="text-2xl fw-medium text-warning-600 d-flex">
                                                <i class="ph-fill ph-star"></i>
                                            </span>
                                            <span class="text-lg text-neutral-700">
                                                <?php echo $rating; ?>
                                                <span class="text-neutral-100">(<?php echo $reviews_count; ?>)</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="text-center py-60">
                        <i class="ph ph-users text-5xl text-neutral-300 mb-16"></i>
                        <h4 class="text-neutral-500 mb-8">Преподаватели не найдены</h4>
                        <p class="text-neutral-400 mb-24">В данный момент нет активных преподавателей</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php
// Вспомогательные функции
function extractSocialLink($contacts, $platform)
{
    if (!$contacts)
        return '';

    $patterns = [
        'vk' => '/vk\.com\/[a-zA-Z0-9_]+/',
        'youtube' => '/youtube\.com\/[a-zA-Z0-9_]+/',
        'telegram' => '/t\.me\/[a-zA-Z0-9_]+/'
    ];

    if (preg_match($patterns[$platform], $contacts, $matches)) {
        return 'https://' . $matches[0];
    }

    return '';
}

function shortenText($text, $maxLength)
{
    if (strlen($text) <= $maxLength) {
        return $text;
    }
    return substr($text, 0, $maxLength) . '...';
}
?>