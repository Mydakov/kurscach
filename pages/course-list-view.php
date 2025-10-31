<?php
// Параметры фильтрации
$category_filter = $_GET['category'] ?? '';
$level_filter = $_GET['level'] ?? '';
$sort_by = $_GET['sort'] ?? 'newest';
$price_range_filter = $_GET['price_range'] ?? '';

// Базовый запрос
$query = "
    SELECT c.*, cat.name as category_name, 
           t.full_name as teacher_name,
           t.photo as photo,
           (SELECT ROUND(AVG(r.rating), 1) FROM reviews r WHERE r.course_id = c.id) as rating,
           (SELECT COUNT(*) FROM reviews r WHERE r.course_id = c.id) as reviews_count
    FROM courses c
    LEFT JOIN categories cat ON c.category_id = cat.id
    LEFT JOIN teachers t ON c.id IN (SELECT course_id FROM schedule WHERE teacher_id = t.id)
    WHERE 1=1
";

// Применяем фильтры
if ($category_filter) {
    $query .= " AND cat.name = '" . mysqli_real_escape_string($link, $category_filter) . "'";
}

if ($level_filter) {
    $query .= " AND c.level = '" . mysqli_real_escape_string($link, $level_filter) . "'";
}
if ($price_range_filter) {
    if ($price_range_filter === '0-10000') {
        $query .= " AND c.price BETWEEN 0 AND 10000";
    } elseif ($price_range_filter === '10000-20000') {
        $query .= " AND c.price BETWEEN 10000 AND 20000";
    } elseif ($price_range_filter === '20000-30000') {
        $query .= " AND c.price BETWEEN 20000 AND 30000";
    } elseif ($price_range_filter === '30000-') {
        $query .= " AND c.price >= 30000";
    }
}
// Применяем сортировку
switch ($sort_by) {
    case 'price-low':
        $query .= " ORDER BY c.price ASC";
        break;
    case 'price-high':
        $query .= " ORDER BY c.price DESC";
        break;
    case 'popular':
        $query .= " ORDER BY reviews_count DESC";
        break;
    case 'duration':
        $query .= " ORDER BY c.duration DESC";
        break;
    default:
        $query .= " ORDER BY c.id DESC";
        break;
}

$result = mysqli_query($link, $query);
$courses = $result ? mysqli_fetch_all($result, MYSQLI_ASSOC) : [];

// Получаем категории для фильтров
$categories_query = "SELECT DISTINCT name FROM categories ORDER BY name";
$categories_result = mysqli_query($link, $categories_query);
$categories = $categories_result ? mysqli_fetch_all($categories_result, MYSQLI_ASSOC) : [];

// Получаем уровни для фильтров
$levels_query = "SELECT DISTINCT level FROM courses ORDER BY level";
$levels_result = mysqli_query($link, $levels_query);
$levels = $levels_result ? mysqli_fetch_all($levels_result, MYSQLI_ASSOC) : [];

// Функция для получения иконки категории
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

// Функция для получения текста уровня
function getLevelText($level)
{
    $levels = [
        'новичок' => 'Начинающий',
        'профи' => 'Средний',
        'мастер' => 'Продвинутый'
    ];
    return $levels[$level] ?? $level;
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
                    <h1 class="breadcrumb__title display-4 fw-semibold text-center">Каталог курсов</h1>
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
                            <span class="text-main-two-600">Курсы</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ==================== Breadcrumb End Here ==================== -->
<section class="course-list-view py-120">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="sidebar rounded-12 bg-main-25 p-32 border border-neutral-30">
                    <form method="GET" action="index.php">
                        <input type="hidden" name="page" value="course-list-view">
                        <div class="flex-between mb-24">
                            <h4 class="mb-0">Фильтры</h4>
                            <button type="button"
                                class="sidebar-close text-xl text-neutral-500 d-lg-none hover-text-main-600">
                                <i class="ph-bold ph-x"></i>
                            </button>
                        </div>
                        <span class="d-block border border-neutral-30 border-dashed my-24"></span>

                        <!-- Параметр 1: Инструменты -->
                        <div class="mb-32">
                            <h6 class="text-lg mb-16 fw-medium">Инструмент</h6>
                            <select name="category" class="form-select" onchange="this.form.submit()">
                                <option value="">Все инструменты</option>
                                <?php foreach ($categories as $cat):
                                    $count_query = "SELECT COUNT(*) as count FROM courses c 
                                      JOIN categories cat ON c.category_id = cat.id 
                                      WHERE cat.name = '" . mysqli_real_escape_string($link, $cat['name']) . "'";
                                    $count_result = mysqli_query($link, $count_query);
                                    $count = $count_result ? mysqli_fetch_assoc($count_result)['count'] : 0;
                                    ?>
                                    <option value="<?php echo $cat['name']; ?>" <?php echo $category_filter === $cat['name'] ? 'selected' : ''; ?>>
                                        <?php echo $cat['name']; ?> (<?php echo $count; ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Параметр 2: Уровень подготовки -->
                        <div class="mb-32">
                            <h6 class="text-lg mb-16 fw-medium">Уровень</h6>
                            <select name="level" class="form-select" onchange="this.form.submit()">
                                <option value="">Все уровни</option>
                                <?php foreach ($levels as $lvl):
                                    $count_query = "SELECT COUNT(*) as count FROM courses WHERE level = '" . mysqli_real_escape_string($link, $lvl['level']) . "'";
                                    $count_result = mysqli_query($link, $count_query);
                                    $count = $count_result ? mysqli_fetch_assoc($count_result)['count'] : 0;
                                    ?>
                                    <option value="<?php echo $lvl['level']; ?>" <?php echo $level_filter === $lvl['level'] ? 'selected' : ''; ?>>
                                        <?php echo getLevelText($lvl['level']); ?> (<?php echo $count; ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Параметр 3: Цена -->
                        <div class="mb-32">
                            <h6 class="text-lg mb-16 fw-medium">Цена</h6>
                            <select name="price_range" class="form-select" onchange="this.form.submit()">
                                <option value="">Любая цена</option>
                                <option value="0-10000" <?php echo ($_GET['price_range'] ?? '') === '0-10000' ? 'selected' : ''; ?>>До 10 000 ₽</option>
                                <option value="10000-20000" <?php echo ($_GET['price_range'] ?? '') === '10000-20000' ? 'selected' : ''; ?>>10 000 - 20 000 ₽</option>
                                <option value="20000-30000" <?php echo ($_GET['price_range'] ?? '') === '20000-30000' ? 'selected' : ''; ?>>20 000 - 30 000 ₽</option>
                                <option value="30000-" <?php echo ($_GET['price_range'] ?? '') === '30000-' ? 'selected' : ''; ?>>От 30 000 ₽</option>
                            </select>
                        </div>

                        <span class="d-block border border-neutral-30 border-dashed my-24"></span>

                        <div class="d-flex gap-12">
                            <button type="submit" class="btn btn-main rounded-pill flex-center gap-8 flex-grow-1">
                                <i class="ph-bold ph-funnel"></i>
                                Применить
                            </button>
                            <a href="index.php?page=course-list-view"
                                class="btn btn-outline-main rounded-pill flex-center gap-8">
                                <i class="ph-bold ph-arrow-clockwise"></i>
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="course-list-wrapper">
                    <div class="flex-between gap-16 flex-wrap mb-40">
                        <span class="text-neutral-500">
                            Показано <?php echo count($courses); ?> из <?php echo count($courses); ?> результатов
                        </span>
                        <div class="flex-align gap-16">
                            <div class="flex-align gap-8">
                                <span class="text-neutral-500 flex-shrink-0">Сортировка:</span>
                                <form method="GET" class="d-inline">
                                    <input type="hidden" name="page" value="course-list-view">
                                    <input type="hidden" name="category" value="<?php echo $category_filter; ?>">
                                    <input type="hidden" name="level" value="<?php echo $level_filter; ?>">
                                    <select name="sort"
                                        class="form-select ps-20 pe-28 py-8 fw-medium rounded-pill bg-main-25 border border-neutral-30 text-neutral-700"
                                        onchange="this.form.submit()">
                                        <option value="newest" <?php echo $sort_by === 'newest' ? 'selected' : ''; ?>>
                                            Сначала новые</option>
                                        <option value="popular" <?php echo $sort_by === 'popular' ? 'selected' : ''; ?>>По
                                            популярности</option>
                                        <option value="price-low" <?php echo $sort_by === 'price-low' ? 'selected' : ''; ?>>Цена: по возрастанию</option>
                                        <option value="price-high" <?php echo $sort_by === 'price-high' ? 'selected' : ''; ?>>Цена: по убыванию</option>
                                        <option value="duration" <?php echo $sort_by === 'duration' ? 'selected' : ''; ?>>
                                            По длительности</option>
                                    </select>
                                </form>
                            </div>
                            <button type="button"
                                class="list-bar-btn text-xl w-40 h-40 bg-main-600 text-white rounded-8 flex-center d-lg-none">
                                <i class="ph-bold ph-funnel"></i>
                            </button>
                        </div>
                    </div>
                    <div class="row gy-4">
                        <?php if (!empty($courses)): ?>
                            <?php foreach ($courses as $course):
                                $image = $course['image'] ?: 'course-default.jpg';
                                $duration = $course['duration'] ?: '3 месяца';
                                $rating = $course['rating'] ?: '4.8';
                                $reviews_count = $course['reviews_count'] ?: rand(10, 100);
                                ?>
                                <div class="col-12">
                                    <div
                                        class="course-item bg-main-25 rounded-16 p-12 h-100 border border-neutral-30 list-view">
                                        <div class="course-item__thumb rounded-12 overflow-hidden position-relative">
                                            <a href="index.php?page=course-details&id=<?php echo $course['id']; ?>"
                                                class="w-100 h-100">
                                                <img src="assets/images/thumbs/<?php echo $image; ?>"
                                                    alt="<?php echo $course['name']; ?>"
                                                    class="course-item__img rounded-12 cover-img transition-2">
                                            </a>
                                            <div
                                                class="flex-align gap-8 bg-main-600 rounded-pill px-24 py-12 text-white position-absolute inset-block-start-0 inset-inline-start-0 mt-20 ms-20 z-1">
                                                <span class="text-2xl d-flex"><i class="ph ph-clock"></i></span>
                                                <span class="text-lg fw-medium"><?php echo $duration; ?></span>
                                            </div>
                                            <button type="button"
                                                class="wishlist-btn w-48 h-48 bg-white text-main-two-600 flex-center position-absolute inset-block-start-0 inset-inline-end-0 mt-20 me-20 z-1 text-2xl rounded-circle transition-2">
                                                <i class="ph ph-heart"></i>
                                            </button>
                                        </div>
                                        <div class="course-item__content flex-grow-1">
                                            <div class="">
                                                <h4 class="mb-28">
                                                    <a href="index.php?page=course-details&id=<?php echo $course['id']; ?>"
                                                        class="link text-line-2">
                                                        <?php echo $course['name']; ?>
                                                    </a>
                                                </h4>
                                                <div class="flex-between gap-8 flex-wrap mb-16">
                                                    <div class="flex-align gap-8">
                                                        <span class="text-neutral-700 text-2xl d-flex">
                                                            <i
                                                                class="ph-bold ph-<?php echo getCategoryIcon($course['category_name']); ?>"></i>
                                                        </span>
                                                        <span class="text-neutral-700 text-lg fw-medium">
                                                            <?php echo $course['category_name'] ?? 'Музыка'; ?>
                                                        </span>
                                                    </div>
                                                    <div class="flex-align gap-8">
                                                        <span class="text-neutral-700 text-2xl d-flex">
                                                            <i class="ph-bold ph-chart-bar"></i>
                                                        </span>
                                                        <span class="text-neutral-700 text-lg fw-medium">
                                                            <?php echo getLevelText($course['level']); ?>
                                                        </span>
                                                    </div>
                                                    <div class="flex-align gap-8">
                                                        <span class="text-neutral-700 text-2xl d-flex">
                                                            <i class="ph-bold ph-user"></i>
                                                        </span>
                                                        <span class="text-neutral-700 text-lg fw-medium">7+ лет</span>
                                                    </div>
                                                </div>
                                                <div class="flex-between gap-8 flex-wrap">
                                                    <div class="flex-align gap-4">
                                                        <span class="text-2xl fw-medium text-warning-600 d-flex">
                                                            <i class="ph-fill ph-star"></i>
                                                        </span>
                                                        <span class="text-lg text-neutral-700">
                                                            <?php echo $rating; ?>
                                                            <span
                                                                class="text-neutral-100">(<?php echo $reviews_count; ?>)</span>
                                                        </span>
                                                    </div>
                                                    <div class="flex-align gap-8">
                                                        <span class="text-neutral-700 text-2xl d-flex">
                                                            <img src="<?php echo $course['photo'] ? 'assets/images/thumbs/' . $course['photo'] : 'assets/images/thumbs/teacher' . ($index + 1) . '.jpg'; ?>"
                                                                alt="<?php echo $course['teacher_name']; ?>"
                                                                class="w-32 h-32 object-fit-cover rounded-circle">
                                                        </span>
                                                        <span class="text-neutral-700 text-lg fw-medium">
                                                            <?php echo $course['teacher_name'] ?? 'Преподаватель'; ?>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div
                                                class="flex-between gap-8 pt-24 border-top border-neutral-50 mt-28 border-dashed border-0">
                                                <h4 class="mb-0 text-main-two-600">
                                                    <?php echo number_format($course['price'], 0, ',', ' '); ?> ₽
                                                </h4>
                                                <a href="index.php?page=course-details&id=<?php echo $course['id']; ?>"
                                                    class="btn btn-outline-main rounded-pill flex-center gap-8 fw-semibold py-12 px-24 hover-bg-main-600 hover-text-white transition-2"
                                                    tabindex="0">
                                                    Подробнее
                                                    <i class="ph ph-arrow-right text-lg"></i>
                                                </a>
                                                <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'student'): ?>
                                                    <a href="event_cart/add_cart.php?course_id=<?php echo $course['id']; ?>"
                                                        class="flex-align gap-8 text-main-600 hover-text-decoration-underline transition-1 fw-semibold"
                                                        tabindex="0">
                                                        Записаться
                                                        <i class="ph ph-arrow-right"></i>
                                                    </a>
                                                <?php elseif (isset($_SESSION['user'])): ?>
                                                    <span class="flex-align gap-8 text-neutral-400 fw-semibold"
                                                        title="Корзина доступна только ученикам">
                                                        Запись недоступна
                                                        <i class="ph ph-lock"></i>
                                                    </span>
                                                <?php else: ?>
                                                    <a href="index.php?page=sign-in"
                                                        class="flex-align gap-8 text-main-600 hover-text-decoration-underline transition-1 fw-semibold"
                                                        tabindex="0">
                                                        Войти для записи
                                                        <i class="ph ph-arrow-right"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="col-12">
                                <div class="text-center py-60">
                                    <i class="ph ph-magnifying-glass text-5xl text-neutral-300 mb-16"></i>
                                    <h4 class="text-neutral-500 mb-8">Курсы не найдены</h4>
                                    <p class="text-neutral-400 mb-24">Попробуйте изменить параметры фильтрации</p>
                                    <a href="index.php?page=course-list-view" class="btn btn-main rounded-pill">
                                        Сбросить фильтры
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>