<?php
$booler = 0;
if (isset($_SESSION['user'])) {
    $booler = 1;
    if ($_SESSION['user']['role'] !== 'student') {
        $booler = 0;
        ?>
        <section class="py-120">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-6">
                        <div class="text-center">
                            <div
                                class="access-denied-icon bg-danger-100 text-danger-600 rounded-circle w-80 h-80 flex-center mx-auto mb-24">
                                <i class="ph ph-lock-key text-3xl"></i>
                            </div>
                            <h1 class="text-danger-600 mb-16">Доступ запрещен</h1>
                            <p class="text-neutral-500 mb-24">
                                Корзина доступна только для учеников.
                                <?php if ($_SESSION['user']['role'] === 'teacher'): ?>
                                    Как преподаватель, вы можете просматривать курсы, но не можете их приобретать.
                                <?php elseif ($_SESSION['user']['role'] === 'admin'): ?>
                                    Как администратор, вы управляете курсами, но не можете их приобретать.
                                <?php endif; ?>
                            </p>
                            <div class="d-flex gap-16 justify-content-center">
                                <a href="index.php?page=course-list-view" class="btn btn-main rounded-pill">К курсам</a>
                                <a href="index.php?page=main" class="btn btn-outline-main rounded-pill">На главную</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }
} else {
    $booler = 0;
    ?>
    <section class="py-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="text-center">
                        <div
                            class="access-denied-icon bg-danger-100 text-danger-600 rounded-circle w-80 h-80 flex-center mx-auto mb-24">
                            <i class="ph ph-lock-key text-3xl"></i>
                        </div>
                        <h1 class="text-danger-600 mb-16">Доступ запрещен</h1>
                        <p class="text-neutral-500 mb-24">
                            Корзина доступна только для учеников.
                        </p>
                        <div class="d-flex gap-16 justify-content-center">
                            <a href="index.php?page=course-list-view" class="btn btn-main rounded-pill">К курсам</a>
                            <a href="index.php?page=main" class="btn btn-outline-main rounded-pill">На главную</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php
}

// Получаем данные о курсах в корзине (только для учеников)
$cart_items = [];
$total_price = 0;
$total_items = 0;
$discount = 0;

if ($booler && isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $cart_ids = array_map('intval', $_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($cart_ids), '?'));

    $query = "
        SELECT c.*, cat.name as category_name,
               (SELECT ROUND(AVG(r.rating), 1) FROM reviews r WHERE r.course_id = c.id) as rating
        FROM courses c
        LEFT JOIN categories cat ON c.category_id = cat.id
        WHERE c.id IN ($placeholders)
    ";

    $stmt = mysqli_prepare($link, $query);
    $types = str_repeat('i', count($cart_ids));
    mysqli_stmt_bind_param($stmt, $types, ...$cart_ids);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $cart_items_raw = mysqli_fetch_all($result, MYSQLI_ASSOC);

    // Группируем товары и считаем количество
    $item_counts = array_count_values($_SESSION['cart']);

    foreach ($cart_items_raw as $item) {
        $item_id = $item['id'];
        $quantity = $item_counts[$item_id];
        $item_total = $item['price'] * $quantity;

        $cart_items[] = [
            'id' => $item['id'],
            'name' => $item['name'],
            'price' => $item['price'],
            'image' => $item['image'],
            'duration' => $item['duration'],
            'category_name' => $item['category_name'],
            'rating' => $item['rating'],
            'quantity' => $quantity,
            'total' => $item_total
        ];

        $total_price += $item_total;
        $total_items += $quantity;
    }

    if ($total_items >= 2) {
        $discount = $total_price * 0.1;
    }
}

$final_price = $total_price - $discount;
?>

<?php if ($booler): ?>
    <!-- Сообщения о действиях с корзиной -->
    <?php if (isset($_SESSION['cart_message'])): ?>
        <div class="container mt-24">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="ph ph-check-circle me-2"></i>
                <?php echo $_SESSION['cart_message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
        <?php unset($_SESSION['cart_message']); ?>
    <?php endif; ?>

    <!-- ==================== Breadcrumb Start Here ==================== -->
    <section class="breadcrumb py-120 bg-main-25 position-relative z-1 overflow-hidden mb-0">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="breadcrumb__wrapper">
                        <h1 class="breadcrumb__title display-4 fw-semibold text-center">Корзина</h1>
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
                                <span class="text-main-two-600">Корзина</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================== Cart Section Start ============================== -->
    <section class="cart py-120">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-8">
                    <div class="cart-items border border-neutral-30 rounded-12 bg-white p-24">
                        <div class="flex-between align-items-center mb-24">
                            <h5 class="mb-0">Выбранные курсы</h5>
                            <?php if (!empty($cart_items)): ?>
                                <a href="event_cart/clear_cart.php" class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Вы уверены, что хотите очистить корзину?')">
                                    <i class="ph ph-trash"></i>
                                    Очистить корзину
                                </a>
                            <?php endif; ?>
                        </div>
                        <span class="d-block border border-neutral-30 my-24 border-dashed"></span>

                        <?php if (!empty($cart_items)): ?>
                            <?php foreach ($cart_items as $item): ?>
                                <div class="cart-item border border-neutral-30 rounded-12 bg-main-25 p-16 mb-16">
                                    <div class="row align-items-center">
                                        <div class="col-md-2">
                                            <img src="assets/images/thumbs/<?php echo htmlspecialchars($item['image'] ?: 'course-default.jpg'); ?>"
                                                alt="<?php echo htmlspecialchars($item['name']); ?>"
                                                class="rounded-8 cover-img w-100">
                                        </div>
                                        <div class="col-md-4">
                                            <h6 class="mb-8"><?php echo htmlspecialchars($item['name']); ?></h6>
                                            <span class="text-neutral-500 text-sm">
                                                <?php echo htmlspecialchars($item['duration'] ?: '3 месяца'); ?> •
                                                <?php echo htmlspecialchars($item['category_name'] ?? 'Курс'); ?>
                                            </span>
                                        </div>
                                        <div class="col-md-2">
                                            <span class="text-main-two-600 fw-semibold">
                                                <?php echo number_format($item['price'], 0, ',', ' '); ?> ₽
                                            </span>
                                        </div>
                                        <div class="col-md-2">
                                            <form method="POST" action="event_cart/update_cart.php" class="d-inline">
                                                <input type="hidden" name="course_id" value="<?php echo $item['id']; ?>">
                                                <div class="quantity-selector d-flex align-items-center gap-12">
                                                    <button type="submit" name="quantity"
                                                        value="<?php echo $item['quantity'] - 1; ?>"
                                                        class="btn btn-sm btn-outline-main quantity-minus">-</button>
                                                    <span class="quantity-value fw-semibold"><?php echo $item['quantity']; ?></span>
                                                    <button type="submit" name="quantity"
                                                        value="<?php echo $item['quantity'] + 1; ?>"
                                                        class="btn btn-sm btn-outline-main quantity-plus">+</button>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="col-md-2">
                                            <a href="event_cart/remove_cart.php?course_id=<?php echo $item['id']; ?>"
                                                class="btn btn-sm btn-outline-danger w-100 remove-item"
                                                onclick="return confirm('Удалить курс из корзины?')">
                                                <i class="ph ph-trash"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="empty-cart text-center py-40">
                                <i class="ph ph-shopping-cart text-neutral-300 text-6xl mb-16 d-block"></i>
                                <h5 class="text-neutral-500 mb-16">Корзина пуста</h5>
                                <a href="index.php?page=course-list-view" class="btn btn-main rounded-pill">Выбрать курсы</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if (!empty($cart_items)): ?>
                    <div class="col-lg-4 position-relative">
                        <div class="cart-summary border border-neutral-30 rounded-12 bg-white p-24 sticky-top"
                            style="top: 120px;">
                            <h5 class="mb-0">Итог заказа</h5>
                            <span class="d-block border border-neutral-30 my-24 border-dashed"></span>

                            <div class="summary-details mb-24">
                                <div class="d-flex justify-content-between mb-12">
                                    <span class="text-neutral-500">Стоимость курсов:</span>
                                    <span class="fw-semibold"><?php echo number_format($total_price, 0, ',', ' '); ?> ₽</span>
                                </div>
                                <?php if ($discount > 0): ?>
                                    <div class="d-flex justify-content-between mb-12">
                                        <span class="text-neutral-500">Скидка:</span>
                                        <span
                                            class="text-success-600 fw-semibold">-<?php echo number_format($discount, 0, ',', ' '); ?>
                                            ₽</span>
                                    </div>
                                <?php endif; ?>
                                <div class="d-flex justify-content-between mb-16">
                                    <span class="text-neutral-500">Количество:</span>
                                    <span class="fw-semibold"><?php echo $total_items; ?>
                                        <?php echo $total_items == 1 ? 'курс' : ($total_items < 5 ? 'курса' : 'курсов'); ?></span>
                                </div>
                                <div class="d-flex justify-content-between border-top border-neutral-30 pt-16">
                                    <span class="text-neutral-700 fw-semibold">Итого:</span>
                                    <span
                                        class="text-main-two-600 fw-bold fs-5"><?php echo number_format($final_price, 0, ',', ' '); ?>
                                        ₽</span>
                                </div>
                            </div>

                            <a href="#orderForm" class="btn btn-main rounded-pill w-100 py-16 mb-16 checkout-btn">
                                Перейти к оформлению
                            </a>
                            <a href="index.php?page=course-list-view" class="btn btn-outline-main rounded-pill w-100 py-16">
                                Продолжить выбор
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <?php if (!empty($cart_items)): ?>
                <div class="container">
                    <!-- Форма оформления заказа -->
                    <div class="checkout-form border border-neutral-30 rounded-12 bg-white p-24 mt-24" id="orderForm">
                        <h5 class="mb-0">Оформление заказа</h5>
                        <span class="d-block border border-neutral-30 my-24 border-dashed"></span>

                        <form method="POST" action="event_cart/checkout.php">
                            <div class="row gy-4">
                                <div class="col-md-6">
                                    <label class="form-label">Фамилия *</label>
                                    <input type="text" name="last_name" class="form-control" placeholder="Иванов"
                                        value="<?php echo isset($_SESSION['user']) ? htmlspecialchars(explode(' ', $_SESSION['user']['full_name'])[0] ?? '') : ''; ?>"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Имя *</label>
                                    <input type="text" name="first_name" class="form-control" placeholder="Иван"
                                        value="<?php echo isset($_SESSION['user']) ? htmlspecialchars(explode(' ', $_SESSION['user']['full_name'])[1] ?? '') : ''; ?>"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email *</label>
                                    <input type="email" name="email" class="form-control" placeholder="ivan@example.com"
                                        value="<?php echo isset($_SESSION['user']) ? htmlspecialchars($_SESSION['user']['email']) : ''; ?>"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Телефон *</label>
                                    <input type="tel" name="phone" class="form-control" placeholder="+7 (999) 999-99-99"
                                        required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Комментарий к заказу</label>
                                    <textarea name="comment" class="form-control" rows="3"
                                        placeholder="Дополнительные пожелания..."></textarea>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="agreeTerms" name="agree_terms"
                                            required>
                                        <label class="form-check-label" for="agreeTerms">
                                            Я согласен с <a href="#" class="text-main-600">условиями обработки персональных
                                                данных</a>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-main rounded-pill py-16 px-32">
                                        Подтвердить заказ
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>
<!-- ============================== Cart Section End ============================== -->