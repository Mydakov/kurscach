<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Title -->
    <title>Музыкальная Школа</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="assets/images/logo/favicon.png">

    <!-- Bootstrap -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <!-- select2 -->
    <link rel="stylesheet" href="assets/css/select2.min.css">
    <!-- Slick -->
    <link rel="stylesheet" href="assets/css/slick.css">
    <!-- Slick -->
    <link rel="stylesheet" href="assets/css/magnific-popup.css">
    <!-- jquery-ui -->
    <link rel="stylesheet" href="assets/css/jquery-ui.css">
    <!-- plyr Css -->
    <link rel="stylesheet" href="assets/css/plyr.css">
    <!-- animate -->
    <link rel="stylesheet" href="assets/css/animate.css">

    <link rel="stylesheet" href="assets/css/aos.css">
    <!-- Main css -->
    <link rel="stylesheet" href="assets/css/main.css">
</head>

<body>

    <!-- ==================== Preloader Start ====================-->
    <div class="preloader">
        <img src="assets/images/icons/preloader.gif" alt="">
    </div>
    <!--==================== Preloader End ====================-->

    <!--==================== Overlay Start ====================-->
    <div class="overlay"></div>
    <!--==================== Overlay End ====================-->

    <!--==================== Sidebar Overlay End ====================-->
    <div class="side-overlay"></div>
    <!--==================== Sidebar Overlay End ==================== -->
    <!-- ==================== Scroll to Top End Here ==================== -->
    <div class="progress-wrap">
        <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
        </svg>
    </div>
    <!-- ==================== Scroll to Top End Here ==================== -->

    <!-- ==================== Mobile Menu Start Here ==================== -->
    <div class="mobile-menu scroll-sm d-lg-none d-block">
        <button type="button" class="close-button"><i class="ph ph-x"></i> </button>
        <div class="mobile-menu__inner">
            <a href="index.html" class="mobile-menu__logo">
                <img src="assets/images/logo/logo.png" alt="Музыкальная школа">
            </a>
            <div class="mobile-menu__menu">

                <ul class="nav-menu flex-align nav-menu--mobile">
                    <li class="nav-menu__item activePage">
                        <a href="index.html" class="nav-menu__link">Главная</a>
                    </li>
                    <li class="nav-menu__item has-submenu">
                        <a href="javascript:void(0)" class="nav-menu__link">Курсы</a>
                        <ul class="nav-submenu scroll-sm">
                            <li class="nav-submenu__item">
                                <a href="courses.html" class="nav-submenu__link hover-bg-neutral-30">Все курсы</a>
                            </li>
                            <li class="nav-submenu__item">
                                <a href="courses-piano.html"
                                    class="nav-submenu__link hover-bg-neutral-30">Фортепиано</a>
                            </li>
                            <li class="nav-submenu__item">
                                <a href="courses-guitar.html" class="nav-submenu__link hover-bg-neutral-30">Гитара</a>
                            </li>
                            <li class="nav-submenu__item">
                                <a href="courses-vocal.html" class="nav-submenu__link hover-bg-neutral-30">Вокал</a>
                            </li>
                            <li class="nav-submenu__item">
                                <a href="courses-strings.html"
                                    class="nav-submenu__link hover-bg-neutral-30">Струнные</a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-menu__item has-submenu">
                        <a href="javascript:void(0)" class="nav-menu__link">Преподаватели</a>
                        <ul class="nav-submenu scroll-sm">
                            <li class="nav-submenu__item">
                                <a href="teachers.html" class="nav-submenu__link hover-bg-neutral-30">Все
                                    преподаватели</a>
                            </li>
                            <li class="nav-submenu__item">
                                <a href="teachers-piano.html"
                                    class="nav-submenu__link hover-bg-neutral-30">Фортепиано</a>
                            </li>
                            <li class="nav-submenu__item">
                                <a href="teachers-guitar.html" class="nav-submenu__link hover-bg-neutral-30">Гитара</a>
                            </li>
                            <li class="nav-submenu__item">
                                <a href="teachers-vocal.html" class="nav-submenu__link hover-bg-neutral-30">Вокал</a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-menu__item">
                        <a href="schedule.html" class="nav-menu__link">Расписание</a>
                    </li>
                    <li class="nav-menu__item has-submenu">
                        <a href="javascript:void(0)" class="nav-menu__link">О школе</a>
                        <ul class="nav-submenu scroll-sm">
                            <li class="nav-submenu__item">
                                <a href="about.html" class="nav-submenu__link hover-bg-neutral-30">О нас</a>
                            </li>
                            <li class="nav-submenu__item">
                                <a href="gallery.html" class="nav-submenu__link hover-bg-neutral-30">Галерея</a>
                            </li>
                            <li class="nav-submenu__item">
                                <a href="reviews.html" class="nav-submenu__link hover-bg-neutral-30">Отзывы</a>
                            </li>
                            <li class="nav-submenu__item">
                                <a href="faq.html" class="nav-submenu__link hover-bg-neutral-30">Вопросы</a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-menu__item">
                        <a href="contact.html" class="nav-menu__link">Контакты</a>
                    </li>
                </ul>

                <div class="d-sm-none d-block mt-24">
                    <div class="header-select border border-neutral-30 bg-main-25 rounded-pill position-relative">
                        <span
                            class="select-icon position-absolute top-50 translate-middle-y inset-inline-start-0 z-1 ms-lg-4 ms-12 text-xl pointer-event-none d-flex">
                            <i class="ph-bold ph-squares-four"></i>
                        </span>
                        <select class="js-example-basic-single border-0" name="state">
                            <option value="1" selected disabled>Направления</option>
                            <option value="1">Фортепиано</option>
                            <option value="1">Гитара</option>
                            <option value="1">Скрипка</option>
                            <option value="1">Вокал</option>
                            <option value="1">Ударные</option>
                            <option value="1">Духовые</option>
                        </select>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- ==================== Mobile Menu End Here ==================== -->


    <!-- ==================== Header Start Here ==================== -->
    <header class="header">
        <div class="container container--xl">
            <nav class="header-inner flex-between gap-8 py-16">

                <!-- Logo Start -->
                <div class="logo w-50">
                    <a href="index.php?page=main" class="link">
                        <img src="assets/images/logo/logo.png" alt="Музыкальная школа" class="logo-img"
                            style="max-height: 50px;">
                    </a>
                </div>
                <!-- Logo End  -->

                <!-- Menu Start  -->
                <div class="header-menu d-lg-block d-none">
                    <ul class="nav-menu flex-align">
                        <li class="nav-menu__item activePage">
                            <a href="index.php?page=main" class="nav-menu__link hover-text-main-600 transition-2">
                                <span class="nav-menu__icon"><i class="ph ph-house"></i></span>
                                Главная
                            </a>
                        </li>
                        <li class="nav-menu__item has-submenu">
                            <a href="javascript:void(0)" class="nav-menu__link hover-text-main-600 transition-2">
                                <span class="nav-menu__icon"><i class="ph ph-book-open"></i></span>
                                Курсы
                            </a>
                            <ul class="nav-submenu scroll-sm">
                                <li class="nav-submenu__item">
                                    <a href="index.php?page=course-list-view"
                                        class="nav-submenu__link hover-bg-main-25 transition-2">
                                        <i class="ph ph-list-bullets"></i>
                                        Все курсы
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-menu__item has-submenu">
                            <a href="javascript:void(0)" class="nav-menu__link hover-text-main-600 transition-2">
                                <span class="nav-menu__icon"><i class="ph ph-user-list"></i></span>
                                Преподаватели
                            </a>
                            <ul class="nav-submenu scroll-sm">
                                <li class="nav-submenu__item">
                                    <a href="index.php?page=instructor"
                                        class="nav-submenu__link hover-bg-main-25 transition-2">
                                        <i class="ph ph-users-three"></i>
                                        Все преподаватели
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-menu__item has-submenu">
                            <a href="javascript:void(0)" class="nav-menu__link hover-text-main-600 transition-2">
                                <span class="nav-menu__icon"><i class="ph ph-info"></i></span>
                                О школе
                            </a>
                            <ul class="nav-submenu scroll-sm">
                                <li class="nav-submenu__item">
                                    <a href="index.php?page=about"
                                        class="nav-submenu__link hover-bg-main-25 transition-2">
                                        О нас
                                    </a>
                                </li>
                                <li class="nav-submenu__item">
                                    <a href="index.php?page=main"
                                        class="nav-submenu__link hover-bg-main-25 transition-2">
                                        Отзывы
                                    </a>
                                </li>
                                <li class="nav-submenu__item">
                                    <a href="index.php?page=faq"
                                        class="nav-submenu__link hover-bg-main-25 transition-2">
                                        <i class="ph ph-question"></i>
                                        Вопросы
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-menu__item">
                            <a href="index.php?page=contact" class="nav-menu__link hover-text-main-600 transition-2">
                                <span class="nav-menu__icon"><i class="ph ph-phone"></i></span>
                                Контакты
                            </a>
                        </li>
                    </ul>
                </div>
                <!-- Menu End  -->

                <!-- Header Right start -->
                <div class="header-right flex-align gap-12">

                    <!-- Action Buttons -->
                    <div class="flex-align gap-8">
                        <a href="index.php?page=cart"
                            class="info-action w-48 h-48 bg-main-25 hover-bg-main-600 border border-neutral-30 rounded-circle flex-center text-xl text-neutral-500 hover-text-white hover-border-main-600 position-relative transition-2">
                            <i class="ph ph-shopping-cart"></i>
                            <span
                                class="cart-count position-absolute top-0 inset-inline-end-0 w-18 h-18 bg-red-500 text-white rounded-circle flex-center text-xs font-semibold">0</span>
                        </a>
                        <a href="index.php?page=sign-in"
                            class="info-action w-48 h-48 bg-main-25 hover-bg-main-600 border border-neutral-30 rounded-circle flex-center text-xl text-neutral-500 hover-text-white hover-border-main-600 transition-2">
                            <i class="ph ph-user-circle"></i>
                        </a>
                    </div>

                    <!-- Mobile Menu Toggle -->
                    <button type="button"
                        class="toggle-mobileMenu d-lg-none text-neutral-500 hover-text-main-600 flex-center transition-2">
                        <i class="ph ph-list text-2xl"></i>
                    </button>
                </div>
                <!-- Header Right End  -->
            </nav>
        </div>
    </header>
    <!-- ==================== Header End Here ==================== -->