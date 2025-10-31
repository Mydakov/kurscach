<?php
// Обработка формы обратной связи
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    $errors = [];
    
    // Валидация
    if (empty($name)) {
        $errors[] = "Имя обязательно для заполнения";
    }
    
    if (empty($email)) {
        $errors[] = "Email обязателен для заполнения";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Некорректный формат email";
    }
    
    if (empty($message)) {
        $errors[] = "Сообщение обязательно для заполнения";
    } elseif (strlen($message) < 10) {
        $errors[] = "Сообщение должно содержать минимум 10 символов";
    }
    
    if (!isset($_POST['agreePolicy'])) {
        $errors[] = "Необходимо согласие с политикой конфиденциальности";
    }
    
    // Если нет ошибок - сохраняем
    if (empty($errors)) {
        // Сохраняем в базу данных
        $query = "INSERT INTO contact_requests (name, email, message, created_at) 
                  VALUES (?, ?, ?, NOW())";
        $stmt = mysqli_prepare($link, $query);
        mysqli_stmt_bind_param($stmt, 'sss', $name, $email, $message);
        
        if (mysqli_stmt_execute($stmt)) {
            $success_message = "Сообщение успешно отправлено! Мы свяжемся с вами в ближайшее время.";
        } else {
            $errors[] = "Ошибка при отправке сообщения. Попробуйте позже.";
        }
        mysqli_stmt_close($stmt);
    }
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
                    <h1 class="breadcrumb__title display-4 fw-semibold text-center">Контакты</h1>
                    <ul class="breadcrumb__list d-flex align-items-center justify-content-center gap-4">
                        <li class="breadcrumb__item">
                            <a href="index.php?page=main" class="breadcrumb__link text-neutral-500 hover-text-main-600 fw-medium"> 
                                <i class="text-lg d-inline-flex ph-bold ph-house"></i> Главная</a>
                         </li>
                        <li class="breadcrumb__item">
                            <i class="text-neutral-500 d-flex ph-bold ph-caret-right"></i>
                        </li>
                        <li class="breadcrumb__item"> 
                            <span class="text-main-two-600">Контакты</span> 
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ==================== Breadcrumb End Here ==================== -->

<!-- =============================== Contact Section Start ================================== -->
<section class="contact py-120">
    <div class="container">
        <div class="section-heading text-center">
            <div class="flex-align d-inline-flex gap-8 mb-16">
                <span class="text-main-600 text-2xl d-flex"><i class="ph-bold ph-microphone-stage"></i></span>
                <h5 class="text-main-600 mb-0">Свяжитесь с нами</h5>
            </div>
            <h2 class="mb-24">Мы поможем вам начать музыкальное путешествие</h2>
            <p class="">Наша музыкальная школа предлагает профессиональное обучение для всех возрастов и уровней подготовки</p>
        </div>
        
        <!-- Сообщения об ошибках -->
        <?php if (!empty($errors)): ?>
            <div class="row justify-content-center mb-40">
                <div class="col-lg-8">
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="ph ph-warning-circle me-2"></i>
                        <?php foreach ($errors as $error): ?>
                            <div><?php echo htmlspecialchars($error); ?></div>
                        <?php endforeach; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Сообщение об успехе -->
        <?php if (isset($success_message)): ?>
            <div class="row justify-content-center mb-40">
                <div class="col-lg-8">
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="ph ph-check-circle me-2"></i>
                        <?php echo htmlspecialchars($success_message); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <div class="row gy-4">
            <div class="col-xl-4 col-md-6">
                <div class="contact-item bg-main-25 border border-neutral-30 rounded-12 px-32 py-40 d-flex align-items-start gap-24 hover-bg-main-600 transition-2 hover-border-main-600">
                    <span class="contact-item__icon w-60 h-60 text-32 flex-center rounded-circle bg-main-600 text-white flex-shrink-0">
                        <i class="ph ph-map-pin-line"></i>
                    </span>
                    <div class="flex-grow-1">
                        <h4 class="mb-12">Наш адрес</h4>
                        <p class="text-neutral-500">г. Нижний Новгород, ул. Музыкальная, д. 15</p>
                        <p class="text-neutral-500">Метро: Пролетарская </p>
                        <a href="javascript:void(0)" class="text-main-600 fw-semibold text-decoration-underline mt-16">Посмотреть на карте</a>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-6">
                <div class="contact-item bg-main-25 border border-neutral-30 rounded-12 px-32 py-40 d-flex align-items-start gap-24 hover-bg-main-600 transition-2 hover-border-main-600">
                    <span class="contact-item__icon w-60 h-60 text-32 flex-center rounded-circle bg-main-600 text-white flex-shrink-0">
                        <i class="ph ph-envelope-open"></i>
                    </span>
                    <div class="flex-grow-1">
                        <h4 class="mb-12">Электронная почта</h4>
                        <p class="text-neutral-500">info@virtuoz-school.ru</p>
                        <p class="text-neutral-500">zayavka@virtuoz-school.ru</p>
                        <a href="mailto:info@music-school.ru" class="text-main-600 fw-semibold text-decoration-underline mt-16">Написать нам</a>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-6">
                <div class="contact-item bg-main-25 border border-neutral-30 rounded-12 px-32 py-40 d-flex align-items-start gap-24 hover-bg-main-600 transition-2 hover-border-main-600">
                    <span class="contact-item__icon w-60 h-60 text-32 flex-center rounded-circle bg-main-600 text-white flex-shrink-0">
                        <i class="ph ph-phone-call"></i>
                    </span>
                    <div class="flex-grow-1">
                        <h4 class="mb-12">Телефоны</h4>
                        <p class="text-neutral-500">+7 (495) 123-45-67</p>
                        <p class="text-neutral-500">+7 (495) 765-43-21</p>
                        <a href="tel:+74951234567" class="text-main-600 fw-semibold text-decoration-underline mt-16">Позвонить сейчас</a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Форма обратной связи -->
        <div class="row mt-80">
            <div class="col-lg-8 mx-auto">
                <div class="contact-form bg-white rounded-16 p-48 border border-neutral-30 box-shadow-lg">
                    <div class="text-center mb-40">
                        <h3 class="mb-16">Остались вопросы?</h3>
                        <p class="text-neutral-500">Заполните форму и мы свяжемся с вами в ближайшее время</p>
                    </div>
                    
                    <form method="POST" action="">
                        <input type="hidden" name="contact_submit" value="1">
                        <div class="row gy-24">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name" class="form-label">Имя *</label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="name" 
                                           name="name" 
                                           placeholder="Введите ваше имя"
                                           value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                                           required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email" class="form-label">Email *</label>
                                    <input type="email" 
                                           class="form-control" 
                                           id="email" 
                                           name="email" 
                                           placeholder="your@email.com"
                                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                                           required>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="message" class="form-label">Сообщение *</label>
                                    <textarea class="form-control" 
                                              id="message" 
                                              name="message" 
                                              rows="6" 
                                              placeholder="Расскажите о вашем вопросе или пожелании..."
                                              required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" 
                                           type="checkbox" 
                                           id="agreePolicy" 
                                           name="agreePolicy"
                                           <?php echo isset($_POST['agreePolicy']) ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="agreePolicy">
                                        Я согласен с <a href="#" class="text-main-600">политикой конфиденциальности</a> *
                                    </label>
                                </div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-main rounded-pill w-100 py-16 mt-16">
                                    Отправить сообщение
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- =============================== Contact Section End ================================== -->

<style>
.form-group {
    margin-bottom: 1.5rem;
}

.form-label {
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: var(--neutral-700);
}

.form-control {
    border: 2px solid var(--neutral-30);
    border-radius: 8px;
    padding: 12px 16px;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: var(--main-600);
    box-shadow: 0 0 0 3px rgba(var(--main-600-rgb), 0.1);
}

.form-check-input {
    margin-top: 0.2em;
}

.form-check-input:checked {
    background-color: var(--main-600);
    border-color: var(--main-600);
}

.alert {
    border-radius: 8px;
    padding: 16px;
    margin-bottom: 0;
}
</style>