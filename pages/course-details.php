<?php
$course_id = intval($_GET['id']);

// Обработка добавления в корзину
if (isset($_POST['add_to_cart'])) {
    // Добавляем курс в корзину (сессию)
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $_SESSION['cart'][] = $course_id;

}

// Запрос для получения данных курса
$query = "
    SELECT c.*, cat.name as category_name, 
           t.full_name as teacher_name, t.specialization, t.experience, t.education, t.photo as teacher_photo,
           (SELECT ROUND(AVG(r.rating), 1) FROM reviews r WHERE r.course_id = c.id) as rating,
           (SELECT COUNT(*) FROM reviews r WHERE r.course_id = c.id) as reviews_count
    FROM courses c
    LEFT JOIN categories cat ON c.category_id = cat.id
    LEFT JOIN schedule s ON c.id = s.course_id
    LEFT JOIN teachers t ON s.teacher_id = t.id
    WHERE c.id = ?
    GROUP BY c.id
";

$stmt = mysqli_prepare($link, $query);
mysqli_stmt_bind_param($stmt, 'i', $course_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$course = mysqli_fetch_assoc($result);


// Функции для форматирования
function getLevelText($level)
{
    $levels = [
        'новичок' => 'Начинающий',
        'профи' => 'Средний',
        'мастер' => 'Продвинутый'
    ];
    return $levels[$level] ?? $level;
}

function getCategoryIcon($category)
{
    $icons = [
        'Фортепиано' => 'ph-piano-keys',
        'Гитара' => 'ph-guitar',
        'Вокал' => 'ph-microphone-stage',
        'Скрипка' => 'ph-violin',
        'Ударные' => 'ph-drum',
        'Духовые' => 'ph-trumpet'
    ];
    return $icons[$category] ?? 'ph-music-notes';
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
                    <h1 class="breadcrumb__title display-4 fw-semibold text-center">
                        <?php echo htmlspecialchars($course['name']); ?></h1>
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
                            <a href="index.php?page=course-list-view"
                                class="breadcrumb__link text-neutral-500 hover-text-main-600 fw-medium"> Курсы</a>
                        </li>
                        <li class="breadcrumb__item">
                            <i class="text-neutral-500 d-flex ph-bold ph-caret-right"></i>
                        </li>
                        <li class="breadcrumb__item">
                            <span
                                class="text-main-two-600"><?php echo htmlspecialchars($course['category_name'] ?? 'Курс'); ?></span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================== Course Details Section Start ============================== -->
<section class="course-details py-120">
    <div class="container">
        <?php if (isset($_GET['added']) && $_GET['added'] == 1): ?>
            <div class="alert alert-success alert-dismissible fade show mb-24" role="alert">
                <i class="ph ph-check-circle me-2"></i>
                Курс успешно добавлен в корзину!
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row gy-4">
            <div class="col-xl-8">
                <!-- Details Content Start -->
                <div class="course-details__content border border-neutral-30 rounded-12 bg-main-25 p-12">
                    <!-- Галерея изображений -->
                    <div class="course-gallery mb-24">
                        <div class="main-image rounded-8 overflow-hidden">
                            <img src="assets/images/thumbs/<?php echo htmlspecialchars($course['image'] ?: 'course-default.jpg'); ?>"
                                alt="<?php echo htmlspecialchars($course['name']); ?>" class="rounded-8 cover-img w-100"
                                id="mainImage">
                        </div>
                    </div>

                    <div class="p-20">
                        <div class="flex-between align-items-start mb-24">
                            <h2 class="mt-0 mb-0"><?php echo htmlspecialchars($course['name']); ?></h2>
                            <div class="price-section">
                                <span class="text-neutral-500 text-sm">Цена курса</span>
                                <h3 class="text-main-two-600 mb-0">
                                    <?php echo number_format($course['price'], 0, ',', ' '); ?> ₽</h3>
                                <span class="text-neutral-500 text-sm">или
                                    <?php echo number_format($course['price'] / 3, 0, ',', ' '); ?> ₽/мес</span>
                            </div>
                        </div>

                        <!-- Кнопка заказа -->
                        <div class="order-section mb-32">
                            <form method="POST" action="">
                                <button type="submit" name="add_to_cart"
                                    class="btn btn-main rounded-pill flex-center gap-8 w-100 py-16">
                                    <i class="ph-bold ph-shopping-cart-simple d-flex text-lg"></i>
                                    Добавить в корзину
                                </button>
                            </form>
                        </div>

                        <p class="text-neutral-700"><?php echo htmlspecialchars($course['description']); ?></p>

                        <span class="d-block border-bottom border-main-100 my-32"></span>

                        <h3 class="mb-16">Что вы научитесь:</h3>
                        <ul class="list-dotted d-flex flex-column gap-24">
                            <li><strong>Основы нотной грамоты:</strong> Изучите ноты, ключи, длительности и ритм.</li>
                            <li><strong>Правильная постановка рук:</strong> Освоите правильную технику игры.</li>
                            <li><strong>Гаммы и арпеджио:</strong> Изучите основные гаммы и арпеджио.</li>
                            <li><strong>Аккорды и гармония:</strong> Поймете основы гармонии.</li>
                            <li><strong>Развитие слуха:</strong> Научитесь подбирать мелодии на слух.</li>
                            <li><strong>Игра двумя руками:</strong> Освоите координацию правой и левой руки.</li>
                            <li><strong>Репертуар для начинающих:</strong> Разучите популярные мелодии.</li>
                        </ul>

                    </div>
                </div>
                <!-- Details Content End -->

                <!-- Instructor Start -->
                <?php if ($course['teacher_name']): ?>
                    <div class="border border-neutral-30 rounded-12 bg-main-25 p-32 mt-24">
                        <div class="d-flex align-items-start flex-wrap flex-md-nowrap gap-32">
                            <img src="assets/images/thumbs/<?php echo htmlspecialchars($course['teacher_photo'] ?: 'teacher-default.jpg'); ?>"
                                alt="<?php echo htmlspecialchars($course['teacher_name']); ?>"
                                class="rounded-12 cover-img w-120 h-120">
                            <div class="flex-grow-1">
                                <div class="flex-between gap-16">
                                    <h4 class="mb-0"><?php echo htmlspecialchars($course['teacher_name']); ?></h4>
                                </div>
                                <span class="d-block border border-neutral-30 my-20 border-dashed"></span>
                                <div class="d-flex flex-column gap-16 flex-wrap">
                                    <div class="flex-between gap-8">
                                        <div class="flex-align gap-8">
                                            <span class="text-neutral-700 text-2xl d-flex"><i
                                                    class="ph-bold ph-graduation-cap"></i></span>
                                            <span
                                                class="text-neutral-700 text-lg fw-medium"><?php echo htmlspecialchars($course['education'] ?? 'Музыкальное образование'); ?></span>
                                        </div>
                                        <div class="flex-align gap-8">
                                            <span class="text-neutral-700 text-2xl d-flex"><i
                                                    class="ph-bold ph-clock"></i></span>
                                            <span
                                                class="text-neutral-700 text-lg fw-medium"><?php echo htmlspecialchars($course['experience'] ?? 'Опыт преподавания'); ?></span>
                                        </div>
                                    </div>
                                    <div class="flex-between gap-8 flex-wrap">
                                        <div class="flex-align gap-8">
                                            <span class="text-neutral-700 text-2xl d-flex"><i
                                                    class="ph-bold ph-users"></i></span>
                                            <span class="text-neutral-700 text-lg fw-medium">200+ учеников</span>
                                        </div>
                                        <div class="flex-align gap-4">
                                            <span class="text-2xl fw-medium text-warning-600 d-flex"><i
                                                    class="ph-fill ph-star"></i></span>
                                            <span class="text-lg text-neutral-700 fw-semibold">
                                                <?php echo $course['rating'] ?: '4.9'; ?>
                                                <span
                                                    class="text-neutral-100 fw-normal">(<?php echo $course['reviews_count'] ?: '124'; ?>
                                                    отзывов)</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <span class="d-block border border-neutral-30 my-20 border-dashed"></span>
                                <p class="text-neutral-500">
                                    <?php echo htmlspecialchars($course['specialization'] ?? 'Профессиональный педагог с высшим музыкальным образованием.'); ?>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                <!-- Instructor End -->
            </div>

            <div class="col-xl-4">
                <div class="course-details__sidebar border border-neutral-30 rounded-12 bg-white p-8 "
                    style="top: 100px;">
                    <div class="border border-neutral-30 rounded-12 bg-main-25 p-24">
                        <!-- Цена и кнопка заказа -->
                        <div class="price-card text-center mb-24">
                            <span class="text-neutral-700 text-lg mb-8 d-block">Стоимость курса</span>
                            <h2 class="text-main-two-600 mb-8">
                                <?php echo number_format($course['price'], 0, ',', ' '); ?> ₽</h2>
                            <span class="text-neutral-500 text-sm">или
                                <?php echo number_format($course['price'] / 3, 0, ',', ' '); ?> ₽/мес</span>
                        </div>

                        <!-- Основные характеристики -->
                        <div class="course-features">
                            <div class="border-bottom border-neutral-40 pb-16 mb-16 flex-between flex-wrap gap-16">
                                <div class="flex-align gap-12">
                                    <span class="text-neutral-700 text-2xl d-flex"><i class="ph ph-clock"></i></span>
                                    <span class="text-neutral-700 text-lg fw-normal">Продолжительность</span>
                                </div>
                                <span
                                    class="text-lg fw-medium text-neutral-700"><?php echo htmlspecialchars($course['duration'] ?: '3 месяца'); ?></span>
                            </div>
                            <div class="border-bottom border-neutral-40 pb-16 mb-16 flex-between flex-wrap gap-16">
                                <div class="flex-align gap-12">
                                    <span class="text-neutral-700 text-2xl d-flex">
                                        <i
                                            class="ph-bold ph-<?php echo getCategoryIcon($course['category_name']); ?>"></i>
                                    </span>
                                    <span class="text-neutral-700 text-lg fw-normal">Инструмент</span>
                                </div>
                                <span
                                    class="text-lg fw-medium text-neutral-700"><?php echo htmlspecialchars($course['category_name'] ?? 'Фортепиано'); ?></span>
                            </div>
                            <div class="border-bottom border-neutral-40 pb-16 mb-16 flex-between flex-wrap gap-16">
                                <div class="flex-align gap-12">
                                    <span class="text-neutral-700 text-2xl d-flex"><i
                                            class="ph ph-chart-pie"></i></span>
                                    <span class="text-neutral-700 text-lg fw-normal">Уровень</span>
                                </div>
                                <span
                                    class="text-lg fw-medium text-neutral-700"><?php echo getLevelText($course['level']); ?></span>
                            </div>
                            <div class="border-bottom border-neutral-40 pb-16 mb-16 flex-between flex-wrap gap-16">
                                <div class="flex-align gap-12">
                                    <span class="text-neutral-700 text-2xl d-flex"><i class="ph ph-users"></i></span>
                                    <span class="text-neutral-700 text-lg fw-normal">Размер группы</span>
                                </div>
                                <span class="text-lg fw-medium text-neutral-700">до 6 человек</span>
                            </div>
                            <div class="border-bottom border-neutral-40 pb-16 mb-16 flex-between flex-wrap gap-16">
                                <div class="flex-align gap-12">
                                    <span class="text-neutral-700 text-2xl d-flex"><i
                                            class="ph ph-certificate"></i></span>
                                    <span class="text-neutral-700 text-lg fw-normal">Сертификат</span>
                                </div>
                                <span class="text-lg fw-medium text-neutral-700">Да</span>
                            </div>
                        </div>

                        <!-- Кнопки действий -->
                        <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'student'): ?>
                            <form method="GET" action="event_cart/add_cart.php">
                                <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                                <button type="submit" class="btn btn-main rounded-pill flex-center gap-8 w-100 py-16">
                                    <i class="ph-bold ph-shopping-cart-simple d-flex text-lg"></i>
                                    Добавить в корзину
                                </button>
                            </form>
                        <?php elseif (isset($_SESSION['user'])): ?>
                            <div class="alert alert-info mb-0">
                                <i class="ph ph-info me-2"></i>
                                Корзина доступна только ученикам
                            </div>
                        <?php else: ?>
                            <a href="index.php?page=sign-in"
                                class="btn btn-main rounded-pill flex-center gap-8 w-100 py-16">
                                <i class="ph-bold ph-sign-in d-flex text-lg"></i>
                                Войти для записи
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>