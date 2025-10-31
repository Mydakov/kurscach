<?php
 require(__DIR__ . "/../logic/admin-actions.php");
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
                    <h1 class="breadcrumb__title display-4 fw-semibold text-center">Панель администратора</h1>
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
                            <span class="text-main-two-600">Админ-панель</span>
                        </li>
                    </ul>
                </div>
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
</section>
<!-- ==================== Breadcrumb End Here ==================== -->


<!-- ================================ Admin Panel Section Start =================================== -->
<section class="py-120">
    <div class="container">
        <!-- Уведомления -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Шапка админ-панели -->
        <div class="d-flex justify-content-between align-items-center mb-40">
            <h2 class="mb-0">Управление школой</h2>
            <div class="d-flex gap-8">
                <span class="text-neutral-500">Администратор: <?php echo $_SESSION['user']['full_name']; ?></span>
            </div>
        </div>

        <!-- Статистика -->
        <div class="row gy-4 mb-40">
            <div class="col-xl-3 col-sm-6">
                <div class="stats-card bg-main-25 border border-neutral-30 rounded-12 p-24 text-center">
                    <div class="stats-card__icon w-60 h-60 bg-main-600 rounded-circle flex-center mx-auto mb-16">
                        <i class="ph ph-users text-white text-2xl"></i>
                    </div>
                    <h3 class="mb-8"><?php echo $stats['total_students']; ?></h3>
                    <p class="text-neutral-500 mb-0">Всего учеников</p>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="stats-card bg-main-25 border border-neutral-30 rounded-12 p-24 text-center">
                    <div class="stats-card__icon w-60 h-60 bg-main-600 rounded-circle flex-center mx-auto mb-16">
                        <i class="ph ph-user-list text-white text-2xl"></i>
                    </div>
                    <h3 class="mb-8"><?php echo $stats['total_teachers']; ?></h3>
                    <p class="text-neutral-500 mb-0">Преподавателей</p>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="stats-card bg-main-25 border border-neutral-30 rounded-12 p-24 text-center">
                    <div class="stats-card__icon w-60 h-60 bg-main-600 rounded-circle flex-center mx-auto mb-16">
                        <i class="ph ph-book-open text-white text-2xl"></i>
                    </div>
                    <h3 class="mb-8"><?php echo $stats['total_courses']; ?></h3>
                    <p class="text-neutral-500 mb-0">Активных курсов</p>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="stats-card bg-main-25 border border-neutral-30 rounded-12 p-24 text-center">
                    <div class="stats-card__icon w-60 h-60 bg-main-600 rounded-circle flex-center mx-auto mb-16">
                        <i class="ph ph-currency-rub text-white text-2xl"></i>
                    </div>
                    <h3 class="mb-8"><?php echo number_format($stats['monthly_income'] ?? 0, 0, ',', ' '); ?> ₽</h3>
                    <p class="text-neutral-500 mb-0">Доход за месяц</p>
                </div>
            </div>
        </div>

        <!-- Раздел заказов с фильтрацией -->
        <div class="border border-neutral-30 rounded-12 bg-white p-24 mb-24">
            <h5 class="mb-0">Управление заказами</h5>
            <span class="d-block border border-main-25 my-24 border-dashed"></span>

            <!-- Фильтры заказов -->
            <form method="GET" class="row g-3 mb-24">
                <input type="hidden" name="page" value="admin">
                <div class="col-md-4">
                    <label class="form-label">Пользователь</label>
                    <select name="order_user" class="form-select">
                        <option value="">Все пользователи</option>
                        <?php foreach ($all_users as $user): ?>
                            <option value="<?php echo $user['id']; ?>" <?php echo (isset($_GET['order_user']) && $_GET['order_user'] == $user['id']) ? 'selected' : ''; ?>>
                                <?php echo $user['full_name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Дата с</label>
                    <input type="date" name="order_date_from" class="form-control" value="<?php echo $_GET['order_date_from'] ?? ''; ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Дата по</label>
                    <input type="date" name="order_date_to" class="form-control" value="<?php echo $_GET['order_date_to'] ?? ''; ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Статус</label>
                    <select name="order_status" class="form-select">
                        <option value="">Все статусы</option>
                        <option value="0" <?php echo (isset($_GET['order_status']) && $_GET['order_status'] === '0') ? 'selected' : ''; ?>>Ожидание</option>
                        <option value="1" <?php echo (isset($_GET['order_status']) && $_GET['order_status'] === '1') ? 'selected' : ''; ?>>Оплачен</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-main w-100">Фильтровать</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID заказа</th>
                            <th>Пользователь</th>
                            <th>Курс</th>
                            <th>Сумма</th>
                            <th>Дата</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($orders)): ?>
                            <?php foreach ($orders as $order): 
                                $status = getStatusBadge($order['status']);
                            ?>
                                <tr>
                                    <td>#<?php echo $order['id']; ?></td>
                                    <td><?php echo $order['user_name']; ?></td>
                                    <td><?php echo $order['course_name']; ?></td>
                                    <td><?php echo number_format($order['price'], 0, ',', ' '); ?> ₽</td>
                                    <td><?php echo date('d.m.Y H:i', strtotime($order['payment_date'])); ?></td>
                                    <td>
                                        <span class="badge <?php echo $status['class']; ?>">
                                            <?php echo $status['text']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="action" value="update_order_status">
                                            <input type="hidden" name="id" value="<?php echo $order['id']; ?>">
                                            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                                <option value="0" <?php echo $order['status'] == 0 ? 'selected' : ''; ?>>Ожидание</option>
                                                <option value="1" <?php echo $order['status'] == 1 ? 'selected' : ''; ?>>Оплачен</option>
                                            </select>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-neutral-500 py-20">
                                    Заказов не найдено
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Управление пользователями -->
        <div class="border border-neutral-30 rounded-12 bg-white p-24 mb-24">
            <div class="d-flex justify-content-between align-items-center mb-24">
                <h5 class="mb-0">Управление пользователями</h5>
                <a href="index.php?page=admin&show_user_form=1" class="btn btn-main rounded-pill flex-center gap-8">
                    <i class="ph ph-plus"></i> Добавить пользователя
                </a>
            </div>
            <span class="d-block border border-main-25 my-24 border-dashed"></span>

            <!-- Форма добавления пользователя -->
            <?php if ($show_user_form): ?>
            <div class="border border-main-25 rounded-12 bg-main-10 p-24 mb-24">
                <h6 class="mb-16">Добавить нового пользователя</h6>
                <form method="POST" class="row g-3">
                    <input type="hidden" name="action" value="add_user">
                    <div class="col-md-6">
                        <label class="form-label">ФИО *</label>
                        <input type="text" name="full_name" class="form-control" placeholder="Иванов Иван Иванович" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control" placeholder="user@example.com" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Пароль *</label>
                        <input type="password" name="password" class="form-control" placeholder="Введите пароль" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Роль *</label>
                        <select name="role" class="form-select" required>
                            <option value="student">Ученик</option>
                            <option value="teacher">Преподаватель</option>
                            <option value="admin">Администратор</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-success">Добавить пользователя</button>
                        <a href="index.php?page=admin" class="btn btn-secondary">Отмена</a>
                    </div>
                </form>
            </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ФИО</th>
                            <th>Email</th>
                            <th>Роль</th>
                            <th>Дата регистрации</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($users_list)): ?>
                            <?php foreach ($users_list as $user): 
                                $role = getRoleBadge($user['role']);
                            ?>
                                <tr>
                                    <td><?php echo $user['full_name']; ?></td>
                                    <td><?php echo $user['email']; ?></td>
                                    <td>
                                        <span class="badge <?php echo $role['class']; ?>">
                                            <?php echo $role['text']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d.m.Y', strtotime($user['created_at'])); ?></td>
                                    <td>
                                        <span class="badge <?php echo ($user['status'] ?? 1) ? 'bg-success-100 text-success-600' : 'bg-danger-100 text-danger-600'; ?>">
                                            <?php echo ($user['status'] ?? 1) ? 'Активен' : 'Заблокирован'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-8">
                                            <?php if ($user['role'] != 'admin'): ?>
                                                <form method="POST" class="d-inline">
                                                    <input type="hidden" name="action" value="update_user_status">
                                                    <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                                                    <input type="hidden" name="status" value="<?php echo ($user['status'] ?? 1) ? 0 : 1; ?>">
                                                    <button type="submit" class="btn btn-sm <?php echo ($user['status'] ?? 1) ? 'btn-outline-warning' : 'btn-outline-success'; ?>">
                                                        <?php echo ($user['status'] ?? 1) ? 'Блок.' : 'Разблок.'; ?>
                                                    </button>
                                                </form>
                                                <form method="POST" class="d-inline" onsubmit="return confirm('Удалить пользователя?')">
                                                    <input type="hidden" name="action" value="delete_user">
                                                    <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">Удалить</button>
                                                </form>
                                            <?php else: ?>
                                                <span class="text-muted">Системный</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-neutral-500 py-20">
                                    Пользователей нет
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Управление каталогом курсов -->
        <div class="border border-neutral-30 rounded-12 bg-white p-24 mb-24">
            <div class="d-flex justify-content-between align-items-center mb-24">
                <h5 class="mb-0">Управление каталогом курсов</h5>
                <a href="index.php?page=admin&show_course_form=1" class="btn btn-main rounded-pill flex-center gap-8">
                    <i class="ph ph-plus"></i> Добавить курс
                </a>
            </div>
            <span class="d-block border border-main-25 my-24 border-dashed"></span>

            <!-- Форма добавления/редактирования курса -->
            <?php if ($show_course_form || $edit_course_id): ?>
            <div class="border border-main-25 rounded-12 bg-main-10 p-24 mb-24">
                <h6 class="mb-16"><?php echo $edit_course_id ? 'Редактировать курс' : 'Добавить новый курс'; ?></h6>
                <form method="POST" class="row g-3">
                    <input type="hidden" name="action" value="<?php echo $edit_course_id ? 'update_course' : 'add_course'; ?>">
                    <?php if ($edit_course_id): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_course_id; ?>">
                    <?php endif; ?>
                    <div class="col-12">
                        <label class="form-label">Название курса *</label>
                        <input type="text" name="name" class="form-control" 
                               value="<?php echo $edit_course_id ? ($courses_list[array_search($edit_course_id, array_column($courses_list, 'id'))]['name'] ?? '') : ''; ?>" 
                               placeholder="Введите название курса" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Описание курса</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Опишите программу курса..."><?php echo $edit_course_id ? ($courses_list[array_search($edit_course_id, array_column($courses_list, 'id'))]['description'] ?? '') : ''; ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Категория *</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Выберите категорию</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>" 
                                    <?php if ($edit_course_id): ?>
                                        <?php echo (($courses_list[array_search($edit_course_id, array_column($courses_list, 'id'))]['category_id'] ?? '') == $category['id']) ? 'selected' : ''; ?>
                                    <?php endif; ?>>
                                    <?php echo $category['name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Уровень *</label>
                        <select name="level" class="form-select" required>
                            <option value="новичок" <?php echo $edit_course_id ? (($courses_list[array_search($edit_course_id, array_column($courses_list, 'id'))]['level'] ?? '') == 'новичок' ? 'selected' : '') : ''; ?>>Новичок</option>
                            <option value="профи" <?php echo $edit_course_id ? (($courses_list[array_search($edit_course_id, array_column($courses_list, 'id'))]['level'] ?? '') == 'профи' ? 'selected' : '') : ''; ?>>Профи</option>
                            <option value="мастер" <?php echo $edit_course_id ? (($courses_list[array_search($edit_course_id, array_column($courses_list, 'id'))]['level'] ?? '') == 'мастер' ? 'selected' : '') : ''; ?>>Мастер</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Цена (₽) *</label>
                        <input type="number" name="price" class="form-control" 
                               value="<?php echo $edit_course_id ? ($courses_list[array_search($edit_course_id, array_column($courses_list, 'id'))]['price'] ?? '') : ''; ?>" 
                               placeholder="12000" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Длительность</label>
                        <input type="text" name="duration" class="form-control" 
                               value="<?php echo $edit_course_id ? ($courses_list[array_search($edit_course_id, array_column($courses_list, 'id'))]['duration'] ?? '') : ''; ?>" 
                               placeholder="3 месяца">
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-success"><?php echo $edit_course_id ? 'Обновить курс' : 'Добавить курс'; ?></button>
                        <a href="index.php?page=admin" class="btn btn-secondary">Отмена</a>
                    </div>
                </form>
            </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Название</th>
                            <th>Категория</th>
                            <th>Уровень</th>
                            <th>Цена</th>
                            <th>Длительность</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($courses_list)): ?>
                            <?php foreach ($courses_list as $course): ?>
                                <tr>
                                    <td><?php echo $course['name']; ?></td>
                                    <td><?php echo $course['category_name'] ?? 'Без категории'; ?></td>
                                    <td>
                                        <span class="badge bg-main-100 text-main-600">
                                            <?php echo $course['level']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo number_format($course['price'], 0, ',', ' '); ?> ₽</td>
                                    <td><?php echo $course['duration']; ?></td>
                                    <td>
                                        <div class="d-flex gap-8">
                                            <a href="index.php?page=admin&edit_course=<?php echo $course['id']; ?>" class="btn btn-sm btn-outline-main">Редакт.</a>
                                            <form method="POST" class="d-inline" onsubmit="return confirm('Удалить курс?')">
                                                <input type="hidden" name="action" value="delete_course">
                                                <input type="hidden" name="id" value="<?php echo $course['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Удалить</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-neutral-500 py-20">
                                    Курсов нет
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Управление преподавателями -->
        <div class="border border-neutral-30 rounded-12 bg-white p-24">
            <div class="d-flex justify-content-between align-items-center mb-24">
                <h5 class="mb-0">Управление преподавателями</h5>
                <a href="index.php?page=admin&show_teacher_form=1" class="btn btn-main rounded-pill flex-center gap-8">
                    <i class="ph ph-plus"></i> Добавить преподавателя
                </a>
            </div>
            <span class="d-block border border-main-25 my-24 border-dashed"></span>

            <!-- Форма добавления/редактирования преподавателя -->
            <?php if ($show_teacher_form || $edit_teacher_id): ?>
            <div class="border border-main-25 rounded-12 bg-main-10 p-24 mb-24">
                <h6 class="mb-16"><?php echo $edit_teacher_id ? 'Редактировать преподавателя' : 'Добавить нового преподавателя'; ?></h6>
                <form method="POST" class="row g-3">
                    <input type="hidden" name="action" value="<?php echo $edit_teacher_id ? 'update_teacher' : 'add_teacher'; ?>">
                    <?php if ($edit_teacher_id): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_teacher_id; ?>">
                    <?php endif; ?>
                    <div class="col-12">
                        <label class="form-label">ФИО *</label>
                        <input type="text" name="full_name" class="form-control" 
                               value="<?php echo $edit_teacher_id ? ($teachers_list[array_search($edit_teacher_id, array_column($teachers_list, 'id'))]['full_name'] ?? '') : ''; ?>" 
                               placeholder="Иванова Мария Петровна" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Специализация *</label>
                        <input type="text" name="specialization" class="form-control" 
                               value="<?php echo $edit_teacher_id ? ($teachers_list[array_search($edit_teacher_id, array_column($teachers_list, 'id'))]['specialization'] ?? '') : ''; ?>" 
                               placeholder="Фортепиано" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Опыт работы *</label>
                        <input type="text" name="experience" class="form-control" 
                               value="<?php echo $edit_teacher_id ? ($teachers_list[array_search($edit_teacher_id, array_column($teachers_list, 'id'))]['experience'] ?? '') : ''; ?>" 
                               placeholder="15 лет" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Образование *</label>
                        <input type="text" name="education" class="form-control" 
                               value="<?php echo $edit_teacher_id ? ($teachers_list[array_search($edit_teacher_id, array_column($teachers_list, 'id'))]['education'] ?? '') : ''; ?>" 
                               placeholder="Московская консерватория" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Контакты *</label>
                        <input type="text" name="contacts" class="form-control" 
                               value="<?php echo $edit_teacher_id ? ($teachers_list[array_search($edit_teacher_id, array_column($teachers_list, 'id'))]['contacts'] ?? '') : ''; ?>" 
                               placeholder="+7 (999) 123-45-67" required>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-success"><?php echo $edit_teacher_id ? 'Обновить преподавателя' : 'Добавить преподавателя'; ?></button>
                        <a href="index.php?page=admin" class="btn btn-secondary">Отмена</a>
                    </div>
                </form>
            </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ФИО</th>
                            <th>Специализация</th>
                            <th>Опыт</th>
                            <th>Образование</th>
                            <th>Контакты</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($teachers_list)): ?>
                            <?php foreach ($teachers_list as $teacher): ?>
                                <tr>
                                    <td><?php echo $teacher['full_name']; ?></td>
                                    <td><?php echo $teacher['specialization']; ?></td>
                                    <td><?php echo $teacher['experience']; ?></td>
                                    <td><?php echo $teacher['education']; ?></td>
                                    <td><?php echo $teacher['contacts']; ?></td>
                                    <td>
                                        <div class="d-flex gap-8">
                                            <a href="index.php?page=admin&edit_teacher=<?php echo $teacher['id']; ?>" class="btn btn-sm btn-outline-main">Редакт.</a>
                                            <form method="POST" class="d-inline" onsubmit="return confirm('Удалить преподавателя?')">
                                                <input type="hidden" name="action" value="delete_teacher">
                                                <input type="hidden" name="id" value="<?php echo $teacher['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Удалить</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-neutral-500 py-20">
                                    Преподавателей нет
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
         <div class="border border-neutral-30 rounded-12 bg-white p-24 mb-24">
            <div class="d-flex justify-content-between align-items-center mb-24">
                <h5 class="mb-0">Управление расписанием</h5>
                <a href="index.php?page=admin&show_schedule_form=1" class="btn btn-main rounded-pill flex-center gap-8">
                    <i class="ph ph-plus"></i> Добавить занятие
                </a>
            </div>
            <span class="d-block border border-main-25 my-24 border-dashed"></span>

            <!-- Фильтры расписания -->
            <form method="GET" class="row g-3 mb-24">
                <input type="hidden" name="page" value="admin">
                <div class="col-md-3">
                    <label class="form-label">Преподаватель</label>
                    <select name="schedule_teacher" class="form-select">
                        <option value="">Все преподаватели</option>
                        <?php foreach ($teachers_list as $teacher): ?>
                            <option value="<?php echo $teacher['id']; ?>" <?php echo (isset($_GET['schedule_teacher']) && $_GET['schedule_teacher'] == $teacher['id']) ? 'selected' : ''; ?>>
                                <?php echo $teacher['full_name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Курс</label>
                    <select name="schedule_course" class="form-select">
                        <option value="">Все курсы</option>
                        <?php foreach ($courses_list as $course): ?>
                            <option value="<?php echo $course['id']; ?>" <?php echo (isset($_GET['schedule_course']) && $_GET['schedule_course'] == $course['id']) ? 'selected' : ''; ?>>
                                <?php echo $course['name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Дата с</label>
                    <input type="date" name="schedule_date_from" class="form-control" value="<?php echo $_GET['schedule_date_from'] ?? ''; ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Дата по</label>
                    <input type="date" name="schedule_date_to" class="form-control" value="<?php echo $_GET['schedule_date_to'] ?? ''; ?>">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-main w-100">Фильтровать</button>
                </div>
            </form>

            <!-- Форма добавления/редактирования занятия -->
            <?php if ($show_schedule_form || $edit_schedule_id): ?>
            <div class="border border-main-25 rounded-12 bg-main-10 p-24 mb-24">
                <h6 class="mb-16"><?php echo $edit_schedule_id ? 'Редактировать занятие' : 'Добавить новое занятие'; ?></h6>
                <form method="POST" class="row g-3">
                    <input type="hidden" name="action" value="<?php echo $edit_schedule_id ? 'update_schedule' : 'add_schedule'; ?>">
                    <?php if ($edit_schedule_id): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_schedule_id; ?>">
                    <?php endif; ?>
                    <div class="col-md-6">
                        <label class="form-label">Курс *</label>
                        <select name="course_id" class="form-select" required>
                            <option value="">Выберите курс</option>
                            <?php foreach ($courses_list as $course): ?>
                                <option value="<?php echo $course['id']; ?>" 
                                    <?php if ($edit_schedule_id): ?>
                                        <?php echo (($schedule_list[array_search($edit_schedule_id, array_column($schedule_list, 'id'))]['course_id'] ?? '') == $course['id']) ? 'selected' : ''; ?>
                                    <?php endif; ?>>
                                    <?php echo $course['name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Преподаватель *</label>
                        <select name="teacher_id" class="form-select" required>
                            <option value="">Выберите преподавателя</option>
                            <?php foreach ($teachers_list as $teacher): ?>
                                <option value="<?php echo $teacher['id']; ?>" 
                                    <?php if ($edit_schedule_id): ?>
                                        <?php echo (($schedule_list[array_search($edit_schedule_id, array_column($schedule_list, 'id'))]['teacher_id'] ?? '') == $teacher['id']) ? 'selected' : ''; ?>
                                    <?php endif; ?>>
                                    <?php echo $teacher['full_name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Дата занятия *</label>
                        <input type="date" name="date" class="form-control" 
                               value="<?php echo $edit_schedule_id ? ($schedule_list[array_search($edit_schedule_id, array_column($schedule_list, 'id'))]['date'] ?? '') : ''; ?>" 
                               required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Время занятия *</label>
                        <input type="time" name="time" class="form-control" 
                               value="<?php echo $edit_schedule_id ? ($schedule_list[array_search($edit_schedule_id, array_column($schedule_list, 'id'))]['time'] ?? '') : ''; ?>" 
                               required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Аудитория *</label>
                        <input type="text" name="classroom" class="form-control" 
                               value="<?php echo $edit_schedule_id ? ($schedule_list[array_search($edit_schedule_id, array_column($schedule_list, 'id'))]['classroom'] ?? '') : ''; ?>" 
                               placeholder="Аудитория 101" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Продолжительность (минут) *</label>
                        <input type="number" name="duration" class="form-control" 
                               value="<?php echo $edit_schedule_id ? ($schedule_list[array_search($edit_schedule_id, array_column($schedule_list, 'id'))]['duration'] ?? '60') : '60'; ?>" 
                               min="30" max="180" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Тема занятия</label>
                        <textarea name="topic" class="form-control" rows="2" placeholder="Тема сегодняшнего занятия..."><?php echo $edit_schedule_id ? ($schedule_list[array_search($edit_schedule_id, array_column($schedule_list, 'id'))]['topic'] ?? '') : ''; ?></textarea>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-success"><?php echo $edit_schedule_id ? 'Обновить занятие' : 'Добавить занятие'; ?></button>
                        <a href="index.php?page=admin" class="btn btn-secondary">Отмена</a>
                    </div>
                </form>
            </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Дата</th>
                            <th>Время</th>
                            <th>Курс</th>
                            <th>Преподаватель</th>
                            <th>Аудитория</th>
                            <th>Тема</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($schedule_list)): ?>
                            <?php foreach ($schedule_list as $schedule): 
                                $is_past = strtotime($schedule['date'] . ' ' . $schedule['time']) < time();
                                $row_class = $is_past ? 'table-secondary' : '';
                            ?>
                                <tr class="<?php echo $row_class; ?>">
                                    <td>
                                        <?php echo date('d.m.Y', strtotime($schedule['date'])); ?>
                                        <?php if (date('Y-m-d') == $schedule['date']): ?>
                                            <span class="badge bg-main-100 text-main-600">Сегодня</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('H:i', strtotime($schedule['time'])); ?></td>
                                    <td><?php echo $schedule['course_name']; ?></td>
                                    <td><?php echo $schedule['teacher_name']; ?></td>
                                    <td><?php echo $schedule['classroom']; ?></td>
                                    <td>
                                        <div class="d-flex gap-8">
                                            <a href="index.php?page=admin&edit_schedule=<?php echo $schedule['id']; ?>" class="btn btn-sm btn-outline-main">Редакт.</a>
                                            <form method="POST" class="d-inline" onsubmit="return confirm('Удалить занятие?')">
                                                <input type="hidden" name="action" value="delete_schedule">
                                                <input type="hidden" name="id" value="<?php echo $schedule['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Удалить</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-neutral-500 py-20">
                                    Занятий не найдено
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
<!-- ================================ Admin Panel Section End =================================== -->