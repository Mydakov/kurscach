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
                    <h1 class="breadcrumb__title display-4 fw-semibold text-center">Регистрация</h1>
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
                            <a href="course.html"
                                class="breadcrumb__link text-neutral-500 hover-text-main-600 fw-medium"> </a>
                        </li>
                        <li class="breadcrumb__item d-none">
                            <i class="text-neutral-500 d-flex ph-bold ph-caret-right"></i>
                        </li>
                        <li class="breadcrumb__item">
                            <span class="text-main-two-600"> Регистрация </span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ==================== Breadcrumb End Here ==================== -->

<!-- ============================== Tutor Details Section Start ============================== -->
<div class="account py-120 position-relative">
    <div class="container">
        <div class="row gy-4 align-items-center">
            <div class="col-lg-6 mx-auto">
                <div class="bg-main-25 border border-neutral-30 rounded-8 p-32">
                    <div class="mb-40">
                        <h3 class="mb-16 text-neutral-500">Давайте начнём!</h3>
                        <p class="text-neutral-500">Введите свои данные для регистрации</p>
                    </div>
                    <form action="event_user/sign-up.php" method="post">
                        <div class="row gy-4">
                            <div class="col-sm-12">
                                <label for="fname" class="fw-medium text-lg text-neutral-500 mb-16">Фамилия Имя
                                    Отчество</label>
                                <input type="text" class="common-input rounded-pill" name="fio"
                                    placeholder="Введите ваш логин">
                            </div>
                            <div class="col-sm-12">
                                <label for="email" class="fw-medium text-lg text-neutral-500 mb-16">Почта</label>
                                <input type="email" class="common-input rounded-pill" name="email"
                                    placeholder="Введите вашу почту">
                            </div>
                             <div class="text-primary">
                                    <?php
                                    if (isset($_SESSION['error_email'])) {
                                        echo $_SESSION['error_email'];
                                        unset($_SESSION['error_email']);
                                    }
                                    ?>
                                    <?php
                                    if (isset($_SESSION['error_password'])) {
                                        echo $_SESSION['error_password'];
                                        unset($_SESSION['error_password']);
                                    }
                                    ?>
                                </div>
                            <div class="col-sm-12">
                                <label for="password" class="fw-medium text-lg text-neutral-500 mb-16">Пароль</label>
                                <div class="position-relative">
                                    <input type="password" class="common-input rounded-pill" name="password1"
                                        placeholder="">
                                    <span
                                        class="toggle-password position-absolute top-50 inset-inline-end-0 me-16 translate-middle-y ph-bold ph-eye-closed"
                                        id="#password"></span>
                                </div>
                                <label for="password" class="fw-medium text-lg text-neutral-500 mt-9 mb-16">Повторите
                                    пароль</label>
                                <div class="position-relative">
                                    <input type="password" class="common-input rounded-pill" name="password2"
                                        placeholder="">
                                    <span
                                        class="toggle-password position-absolute top-50 inset-inline-end-0 me-16 translate-middle-y ph-bold ph-eye-closed"
                                        id="#password"></span>
                                </div>
                                <div class="text-primary">
                                    <?php
                                    if (isset($_SESSION['error_agree'])) {
                                        echo $_SESSION['error_agree'];
                                        unset($_SESSION['error_agree']);
                                    }
                                    ?>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="common-check my-2">
                                    <input class="form-check-input" type="checkbox" name="agree">
                                    <label class="form-check-label mb-0 fw-400 font-16 text-body" for="agree">Политика
                                        Конфеденциальности</label>
                                </div>
                                <div class="text-primary">
                                    <?php
                                    if (isset($_SESSION['error_agree'])) {
                                        echo $_SESSION['error_agree'];
                                        unset($_SESSION['error_agree']);
                                    }
                                    ?>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <p class="text-neutral-500 mt-8">У вас уже есть аккаунт?
                                    <a href="index.php?page=sign-in"
                                        class="fw-semibold text-main-600 hover-text-decoration-underline">Войти</a>
                                </p>
                            </div>
                            <div class="col-sm-12">
                                <div class="mt-20">
                                    <button type="submit" class="btn btn-main rounded-pill flex-center gap-8">
                                        Зарегистрироваться
                                        <i class="ph-bold ph-arrow-up-right d-flex text-lg"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- ============================== Tutor Details Section End ============================== -->