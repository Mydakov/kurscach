<!-- ==================== Footer Start Here ==================== -->
<footer class="footer bg-main-25 position-relative z-1">
    <img src="assets/images/shapes/shape2.png" alt="" class="shape five animation-scalation">
    <img src="assets/images/shapes/shape6.png" alt="" class="shape one animation-scalation">

    <div class="py-120 ">
        <div class="container container-two">
            <div class="row row-cols-xxl-4 row-cols-lg-3 row-cols-sm-2 row-cols-1 gy-5">
                <div class="col" data-aos="fade-up" data-aos-duration="300">
                    <div class="footer-item">
                        <div class="footer-item__logo">
                            <a href="index.php?page=main"> <img src="assets/images/logo/logo.png" alt="Музыкальная школа"></a>
                        </div>
                        <p class="my-32">Музыкальная школа - раскрываем таланты с 2010 года. Профессиональное обучение
                            для детей и взрослых.</p>
                        <ul class="social-list flex-align gap-24">
                            <li class="social-list__item">
                                <a href="https://www.vk.com"
                                    class="text-main-600 text-2xl hover-text-main-two-600 d-flex align-items-center">
                                    <img src="assets/images/icons/free-icon-vk.png"
                                        style="width: 24px; height: 24px; object-fit: contain; transform: translateY(1px);"
                                        alt="VK">
                                </a>
                            </li>
                            <li class="social-list__item">
                                <a href="https://www.youtube.com"
                                    class="text-main-600 text-2xl hover-text-main-two-600">
                                    <i class="ph-bold ph-youtube-logo"></i>
                                </a>
                            </li>
                            <li class="social-list__item">
                                <a href="https://t.me" class="text-main-600 text-2xl hover-text-main-two-600">
                                    <i class="ph-bold ph-telegram-logo"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col" data-aos="fade-up" data-aos-duration="400">
                    <div class="footer-item">
                        <h4 class="footer-item__title mb-32">Навигация</h4>
                        <ul class="footer-menu">
                            <li class="mb-16">
                                <a href="index.php?page=about"
                                    class="text-neutral-500 hover-text-main-600 hover-text-decoration-underline">О
                                    школе</a>
                            </li>
                            <li class="mb-16">
                                <a href="index.php?page=course-list-view"
                                    class="text-neutral-500 hover-text-main-600 hover-text-decoration-underline">Курсы</a>
                            </li>
                            <li class="mb-16">
                                <a href="index.php?page=instructor"
                                    class="text-neutral-500 hover-text-main-600 hover-text-decoration-underline">Преподаватели</a>
                            </li>
                            <li class="mb-16">
                                <a href="index.php?page=contact"
                                    class="text-neutral-500 hover-text-main-600 hover-text-decoration-underline">Контакты</a>
                            </li>
                            <li class="mb-16">
                                <a href="index.php?page=faq"
                                    class="text-neutral-500 hover-text-main-600 hover-text-decoration-underline">FAQ</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col" data-aos="fade-up" data-aos-duration="600">
                    <div class="footer-item">
                        <h4 class="footer-item__title mb-32">Аккаунт</h4>
                        <ul class="footer-menu">
                            <?php if (isset($_SESSION['user'])): ?>
                                <?php if ($_SESSION['user']['role'] == 'student'): ?>
                                    <li class="mb-16">
                                        <a href="index.php?page=student"
                                            class="text-neutral-500 hover-text-main-600 hover-text-decoration-underline">Личный кабинет</a>
                                    </li>
                                <?php elseif ($_SESSION['user']['role'] == 'teacher'): ?>
                                    <li class="mb-16">
                                        <a href="index.php?page=teacher"
                                            class="text-neutral-500 hover-text-main-600 hover-text-decoration-underline">Личный кабинет</a>
                                    </li>
                                <?php elseif ($_SESSION['user']['role'] == 'admin'): ?>
                                    <li class="mb-16">
                                        <a href="index.php?page=admin"
                                            class="text-neutral-500 hover-text-main-600 hover-text-decoration-underline">Панель управления</a>
                                    </li>
                                <?php endif; ?>
                                <li class="mb-16">
                                    <a href="logout.php"
                                        class="text-neutral-500 hover-text-main-600 hover-text-decoration-underline">Выйти</a>
                                </li>
                            <?php else: ?>
                                <li class="mb-16">
                                    <a href="index.php?page=sign-in"
                                        class="text-neutral-500 hover-text-main-600 hover-text-decoration-underline">Войти</a>
                                </li>
                                <li class="mb-16">
                                    <a href="index.php?page=sign-up"
                                        class="text-neutral-500 hover-text-main-600 hover-text-decoration-underline">Регистрация</a>
                                </li>
                            <?php endif; ?>
                            <li class="mb-16">
                                <a href="index.php?page=cart"
                                    class="text-neutral-500 hover-text-main-600 hover-text-decoration-underline">Корзина</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col" data-aos="fade-up" data-aos-duration="800">
                    <div class="footer-item">
                        <h4 class="footer-item__title mb-32">Контакты</h4>
                        <div class="flex-align gap-20 mb-24">
                            <span class="icon d-flex text-32 text-main-600"><i class="ph ph-phone"></i></span>
                            <div class="">
                                <a href="tel:+74951234567" class="text-neutral-500 d-block hover-text-main-600 mb-4">+7
                                    (495) 123-45-67</a>
                                <a href="tel:+74957654321" class="text-neutral-500 d-block hover-text-main-600 mb-0">+7
                                    (495) 765-43-21</a>
                            </div>
                        </div>
                        <div class="flex-align gap-20 mb-24">
                            <span class="icon d-flex text-32 text-main-600"><i class="ph ph-envelope-open"></i></span>
                            <div class="">
                                <a href="mailto:info@virtuoz-school.ru"
                                    class="text-neutral-500 d-block hover-text-main-600 mb-4">info@virtuoz-school.ru</a>
                                <a href="mailto:zayavka@virtuoz-school.ru"
                                    class="text-neutral-500 d-block hover-text-main-600 mb-0">zayavka@virtuoz-school.ru</a>
                            </div>
                        </div>
                        <div class="flex-align gap-20 mb-24">
                            <span class="icon d-flex text-32 text-main-600"><i class="ph ph-map-trifold"></i></span>
                            <div class="">
                                <span class="text-neutral-500 d-block mb-4">г. Нижний Новгород, ул. Музыкальная, д.
                                    15</span>
                                <span class="text-neutral-500 d-block mb-0">м. Пролетарская</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <!-- bottom Footer -->
        <div class="bottom-footer bg-main-25 border-top border-dashed border-main-100 border-0 py-32">
            <div class="container container-two">
                <div class="bottom-footer__inner flex-between gap-3 flex-wrap">
                    <p class="bottom-footer__text" data-aos="fade-right" data-aos-duration="1000"> &copy; 2025 <span
                            class="fw-semibold">Музыкальная школа </span>. Все права защищены.</p>
                    <div class="footer-links" data-aos="fade-left" data-aos-duration="1000">
                        <a href="#"
                            class="text-neutral-500 hover-text-main-600 hover-text-decoration-underline">Политика
                            конфиденциальности</a>
                        <a href="#"
                            class="text-neutral-500 hover-text-main-600 hover-text-decoration-underline">Пользовательское
                            соглашение</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- ==================== Footer End Here ==================== -->

<!-- Jquery js -->
<script src="assets/js/jquery-3.7.1.min.js"></script>
<!-- Bootstrap Bundle Js -->
<script src="assets/js/boostrap.bundle.min.js"></script>
<!-- select2 Js -->
<script src="assets/js/select2.min.js"></script>
<!-- Phosphor Icon Js -->
<script src="assets/js/phosphor-icon.js"></script>
<!-- Slick js -->
<script src="assets/js/slick.min.js"></script>
<!-- Slick js -->
<script src="assets/js/counter.min.js"></script>
<!-- magnific popup -->
<script src="assets/js/magnific-popup.min.js"></script>
<!-- Jquery Ui js -->
<script src="assets/js/jquery-ui.js"></script>
<!-- plyr Js -->
<script src="assets/js/plyr.js"></script>
<!-- vanilla Tilt -->
<script src="assets/js/vanilla-tilt.min.js"></script>
<!-- wow -->
<script src="assets/js/wow.min.js"></script>

<script src="assets/js/aos.js"></script>

<!-- main js -->
<script src="assets/js/main.js"></script>


</body>

</html>