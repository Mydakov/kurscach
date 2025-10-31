<!-- ==================== Breadcrumb Start Here ==================== -->
<section class="breadcrumb py-120 bg-main-25 position-relative z-1 overflow-hidden mb-0">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="breadcrumb__wrapper">
                    <h1 class="breadcrumb__title display-4 fw-semibold text-center">Редактирование профиля</h1>
                    <ul class="breadcrumb__list d-flex align-items-center justify-content-center gap-4">
                        <li class="breadcrumb__item">
                            <a href="index.php?page=main" class="breadcrumb__link text-neutral-500 hover-text-main-600 fw-medium">
                                <i class="text-lg d-inline-flex ph-bold ph-house"></i> Главная</a>
                        </li>
                        <li class="breadcrumb__item">
                            <i class="text-neutral-500 d-flex ph-bold ph-caret-right"></i>
                        </li>
                        <li class="breadcrumb__item">
                            <a href="index.php?page=student" class="breadcrumb__link text-neutral-500 hover-text-main-600 fw-medium">Личный кабинет</a>
                        </li>
                        <li class="breadcrumb__item">
                            <i class="text-neutral-500 d-flex ph-bold ph-caret-right"></i>
                        </li>
                        <li class="breadcrumb__item">
                            <span class="text-main-two-600">Редактирование профиля</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ==================== Breadcrumb End Here ==================== -->

<!-- ================================ Edit Profile Section Start =================================== -->
<section class="py-80">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Сообщения об успехе/ошибке -->
                <?php if (isset($_SESSION['profile_message'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo $_SESSION['profile_message']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php unset($_SESSION['profile_message']); ?>
                <?php endif; ?>

                <?php if (isset($_SESSION['profile_error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo $_SESSION['profile_error']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php unset($_SESSION['profile_error']); ?>
                <?php endif; ?>

                <div class="card border-0 shadow-medium">
                    <div class="card-body p-40">
                        <form action="event_user/update_profile.php" method="POST" enctype="multipart/form-data">
                            <div class="row">
                                
                                <!-- Основная информация -->
                                <div class="col-md-8">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-medium">ФИО *</label>
                                            <input type="text" class="form-control" name="full_name" 
                                                   value="<?php echo $_SESSION['user']['full_name']; ?>" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-medium">Email *</label>
                                            <input type="email" class="form-control" name="email" 
                                                   value="<?php echo $_SESSION['user']['email']; ?>" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-medium">Дата рождения</label>
                                            <input type="date" class="form-control" name="birth_date" 
                                                   value="<?php echo $_SESSION['user']['birth_date'] ?? ''; ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- Музыкальная информация -->
                            <h5 class="mb-3 text-main-600">Музыкальная информация</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-medium">Основной инструмент</label>
                                    <select class="form-select" name="instrument">
                                        <option value="">Выберите инструмент</option>
                                        <option value="piano" <?php echo ($_SESSION['user']['instrument'] ?? '') == 'piano' ? 'selected' : ''; ?>>Фортепиано</option>
                                        <option value="guitar" <?php echo ($_SESSION['user']['instrument'] ?? '') == 'guitar' ? 'selected' : ''; ?>>Гитара</option>
                                        <option value="violin" <?php echo ($_SESSION['user']['instrument'] ?? '') == 'violin' ? 'selected' : ''; ?>>Скрипка</option>
                                        <option value="drums" <?php echo ($_SESSION['user']['instrument'] ?? '') == 'drums' ? 'selected' : ''; ?>>Ударные</option>
                                        <option value="vocal" <?php echo ($_SESSION['user']['instrument'] ?? '') == 'vocal' ? 'selected' : ''; ?>>Вокал</option>
                                        <option value="saxophone" <?php echo ($_SESSION['user']['instrument'] ?? '') == 'saxophone' ? 'selected' : ''; ?>>Саксофон</option>
                                        <option value="flute" <?php echo ($_SESSION['user']['instrument'] ?? '') == 'flute' ? 'selected' : ''; ?>>Флейта</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-medium">Уровень подготовки</label>
                                    <select class="form-select" name="skill_level">
                                        <option value="">Выберите уровень</option>
                                        <option value="beginner" <?php echo ($_SESSION['user']['skill_level'] ?? '') == 'beginner' ? 'selected' : ''; ?>>Начинающий</option>
                                        <option value="intermediate" <?php echo ($_SESSION['user']['skill_level'] ?? '') == 'intermediate' ? 'selected' : ''; ?>>Средний</option>
                                        <option value="advanced" <?php echo ($_SESSION['user']['skill_level'] ?? '') == 'advanced' ? 'selected' : ''; ?>>Продвинутый</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-medium">О себе</label>
                                    <textarea class="form-control" name="about" rows="4" 
                                              placeholder="Расскажите о своих музыкальных интересах, целях обучения и опыте"><?php echo $_SESSION['user']['about'] ?? ''; ?></textarea>
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- Смена пароля -->
                            <h5 class="mb-3 text-main-600">Безопасность</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-medium">Новый пароль</label>
                                    <input type="password" class="form-control" name="new_password" 
                                           placeholder="Введите новый пароль">
                                    <div class="form-text">Минимум 6 символов</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-medium">Повторите пароль</label>
                                    <input type="password" class="form-control" name="confirm_password" 
                                           placeholder="Повторите новый пароль">
                                    <div class="form-text">Оставьте пустым, если не хотите менять пароль</div>
                                </div>
                            </div>

                            <div class="row mt-40">
                                <div class="col-12">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <a href="index.php?page=student" class="btn btn-outline-secondary rounded-pill">
                                            <i class="ph ph-arrow-left me-2"></i>Назад
                                        </a>
                                        <div class="d-flex gap-3">
                                            <button type="reset" class="btn btn-outline-danger rounded-pill">
                                                <i class="ph ph-arrow-clockwise me-2"></i>Сбросить
                                            </button>
                                            <button type="submit" class="btn btn-main rounded-pill">
                                                <i class="ph ph-floppy-disk me-2"></i>Сохранить изменения
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ================================ Edit Profile Section End =================================== -->