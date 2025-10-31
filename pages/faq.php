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
                    <h1 class="breadcrumb__title display-4 fw-semibold text-center">Частые вопросы</h1>
                    <ul class="breadcrumb__list d-flex align-items-center justify-content-center gap-4">
                        <li class="breadcrumb__item">
                            <a href="index.php?page=main" class="breadcrumb__link text-neutral-500 hover-text-main-600 fw-medium"> 
                                <i class="text-lg d-inline-flex ph-bold ph-house"></i> Главная</a>
                         </li>
                        <li class="breadcrumb__item">
                            <i class="text-neutral-500 d-flex ph-bold ph-caret-right"></i>
                        </li>
                        <li class="breadcrumb__item"> 
                            <span class="text-main-two-600">Частые вопросы</span> 
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ==================== Breadcrumb End Here ==================== -->

    <!-- =============================== FAQ Page Section Start ================================== -->
     <section class="faq-page py-120">
        <div class="container">
            <div class="section-heading text-center">
                <div class="flex-align d-inline-flex gap-8 mb-16">
                    <span class="text-main-600 text-2xl d-flex"><i class="ph-bold ph-microphone-stage"></i></span>
                    <h5 class="text-main-600 mb-0">FAQ</h5>
                </div>
                <h2 class="mb-24">Ответы на ваши вопросы</h2>
                <p class="">Здесь мы собрали ответы на самые частые вопросы о нашей музыкальной школе и обучении</p>
            </div>

            <div class="text-center mb-40">
                <ul class="nav nav-pills common-tab d-inline-flex gap-16 bg-white p-12 border border-neutral-30 rounded-pill" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill bg-main-25 text-md fw-medium text-neutral-500 flex-center w-100 gap-8 active" id="pills-learning-tab" data-bs-toggle="pill" data-bs-target="#pills-learning" type="button" role="tab" aria-controls="pills-learning" aria-selected="true">
                            <i class="text-xl text-main-600 d-flex ph-bold ph-music-notes"></i>
                            Обучение
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill bg-main-25 text-md fw-medium text-neutral-500 flex-center w-100 gap-8" id="pills-payment-tab" data-bs-toggle="pill" data-bs-target="#pills-payment" type="button" role="tab" aria-controls="pills-payment" aria-selected="false">
                            <i class="text-xl text-main-600 d-flex ph-bold ph-currency-rub"></i>
                            Оплата
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill bg-main-25 text-md fw-medium text-neutral-500 flex-center w-100 gap-8" id="pills-admission-tab" data-bs-toggle="pill" data-bs-target="#pills-admission" type="button" role="tab" aria-controls="pills-admission" aria-selected="false">
                            <i class="text-xl text-main-600 d-flex ph-bold ph-user-plus"></i>
                            Поступление
                        </button>
                    </li>
                </ul>
            </div>

            <div class="tab-content" id="pills-tabContent">
                <!-- Вкладка Обучение -->
                <div class="tab-pane fade show active" id="pills-learning" role="tabpanel" aria-labelledby="pills-learning-tab" tabindex="0">
                     <div class="row gy-4">
                        <div class="col-lg-6">
                            <div class="accordion common-accordion" id="accordionLearningOne">
                                <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseLearningOne" aria-expanded="true" aria-controls="collapseLearningOne">
                                        С какого возраста можно начинать обучение?
                                    </button>
                                </h2>
                                <div id="collapseLearningOne" class="accordion-collapse collapse show" data-bs-parent="#accordionLearningOne">
                                    <div class="accordion-body">
                                        <p class="accordion-body__desc">Мы принимаем детей от 5 лет на программы раннего музыкального развития. Для взрослых ограничений по возрасту нет - учиться музыке можно в любом возрасте!</p>
                                    </div>
                                </div>
                                </div>
                                <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseLearningTwo" aria-expanded="false" aria-controls="collapseLearningTwo">
                                        Нужно ли иметь музыкальное образование?
                                    </button>
                                </h2>
                                <div id="collapseLearningTwo" class="accordion-collapse collapse" data-bs-parent="#accordionLearningOne">
                                    <div class="accordion-body">
                                        <p class="accordion-body__desc">Нет, не нужно. 80% наших учеников начинают с нуля. Мы разработали специальные программы для начинающих, которые помогут вам освоить инструмент с самых основ.</p>
                                    </div>
                                </div>
                                </div>
                                <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseLearningThree" aria-expanded="false" aria-controls="collapseLearningThree">
                                        Как часто проходят занятия?
                                    </button>
                                </h2>
                                <div id="collapseLearningThree" class="accordion-collapse collapse" data-bs-parent="#accordionLearningOne">
                                    <div class="accordion-body">
                                        <p class="accordion-body__desc">Стандартный график - 2 раза в неделю по 60 минут. Для детей младшего возраста возможны занятия по 45 минут. Также есть интенсивные курсы с более частыми занятиями.</p>
                                    </div>
                                </div>
                                </div>
                                <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseLearningFour" aria-expanded="false" aria-controls="collapseLearningFour">
                                        Нужно ли покупать инструмент для занятий?
                                    </button>
                                </h2>
                                <div id="collapseLearningFour" class="accordion-collapse collapse" data-bs-parent="#accordionLearningOne">
                                    <div class="accordion-body">
                                        <p class="accordion-body__desc">Для первых занятий инструмент не требуется - вы можете заниматься на школьных инструментах. Когда будете уверены в своем выборе, мы поможем подобрать подходящий инструмент.</p>
                                    </div>
                                </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="accordion common-accordion" id="accordionLearningTwo">
                                <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseLearningFive" aria-expanded="true" aria-controls="collapseLearningFive">
                                        Можно ли поменять преподавателя?
                                    </button>
                                </h2>
                                <div id="collapseLearningFive" class="accordion-collapse collapse show" data-bs-parent="#accordionLearningTwo">
                                    <div class="accordion-body">
                                        <p class="accordion-body__desc">Да, конечно. Если по каким-то причинам вам не подходит стиль преподавания, вы можете бесплатно перейти к другому преподавателю по тому же инструменту.</p>
                                    </div>
                                </div>
                                </div>
                                <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseLearningSix" aria-expanded="false" aria-controls="collapseLearningSix">
                                        Есть ли домашние задания?
                                    </button>
                                </h2>
                                <div id="collapseLearningSix" class="accordion-collapse collapse" data-bs-parent="#accordionLearningTwo">
                                    <div class="accordion-body">
                                        <p class="accordion-body__desc">Да, регулярные домашние занятия - важная часть обучения. Преподаватель подбирает задания индивидуально, учитывая ваши возможности и темп обучения.</p>
                                    </div>
                                </div>
                                </div>
                                <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseLearningSeven" aria-expanded="false" aria-controls="collapseLearningSeven">
                                        Проводятся ли концерты для учеников?
                                    </button>
                                </h2>
                                <div id="collapseLearningSeven" class="accordion-collapse collapse" data-bs-parent="#accordionLearningTwo">
                                    <div class="accordion-body">
                                        <p class="accordion-body__desc">Да, мы регулярно организуем отчетные концерты, где каждый ученик может продемонстрировать свои достижения. Также участвуем в городских конкурсах и фестивалях.</p>
                                    </div>
                                </div>
                                </div>
                                <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseLearningEight" aria-expanded="false" aria-controls="collapseLearningEight">
                                        Выдаются ли сертификаты?
                                    </button>
                                </h2>
                                <div id="collapseLearningEight" class="accordion-collapse collapse" data-bs-parent="#accordionLearningTwo">
                                    <div class="accordion-body">
                                        <p class="accordion-body__desc">По окончании каждого курса вы получаете сертификат. После полного курса обучения (3 года) выдается диплом установленного образца.</p>
                                    </div>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Вкладка Оплата -->
                <div class="tab-pane fade" id="pills-payment" role="tabpanel" aria-labelledby="pills-payment-tab" tabindex="0">
                     <div class="row gy-4">
                        <div class="col-lg-6">
                            <div class="accordion common-accordion" id="accordionPaymentOne">
                                <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePaymentOne" aria-expanded="true" aria-controls="collapsePaymentOne">
                                        Какие способы оплаты доступны?
                                    </button>
                                </h2>
                                <div id="collapsePaymentOne" class="accordion-collapse collapse show" data-bs-parent="#accordionPaymentOne">
                                    <div class="accordion-body">
                                        <p class="accordion-body__desc">Мы принимаем наличные в школе, банковские карты (Visa, Mastercard, Мир), онлайн-переводы через СБП, а также оплату через интернет-банкинг.</p>
                                    </div>
                                </div>
                                </div>
                                <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePaymentTwo" aria-expanded="false" aria-controls="collapsePaymentTwo">
                                        Можно ли оплачивать помесячно?
                                    </button>
                                </h2>
                                <div id="collapsePaymentTwo" class="accordion-collapse collapse" data-bs-parent="#accordionPaymentOne">
                                    <div class="accordion-body">
                                        <p class="accordion-body__desc">Да, оплата происходит помесячно. Счет выставляется в начале каждого месяца за все запланированные занятия.</p>
                                    </div>
                                </div>
                                </div>
                                <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePaymentThree" aria-expanded="false" aria-controls="collapsePaymentThree">
                                        Есть ли скидки?
                                    </button>
                                </h2>
                                <div id="collapsePaymentThree" class="accordion-collapse collapse" data-bs-parent="#accordionPaymentOne">
                                    <div class="accordion-body">
                                        <p class="accordion-body__desc">Да, мы предоставляем скидки: 10% при оплате за 3 месяца, 15% для членов одной семьи, 20% для студентов и пенсионеров.</p>
                                    </div>
                                </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="accordion common-accordion" id="accordionPaymentTwo">
                                <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePaymentFour" aria-expanded="true" aria-controls="collapsePaymentFour">
                                        Что делать, если пропустил занятие?
                                    </button>
                                </h2>
                                <div id="collapsePaymentFour" class="accordion-collapse collapse show" data-bs-parent="#accordionPaymentTwo">
                                    <div class="accordion-body">
                                        <p class="accordion-body__desc">При предупреждении за 24 часа мы переносим занятие. При болезни (со справкой) - возвращаем оплату. В остальных случаях оплата не возвращается.</p>
                                    </div>
                                </div>
                                </div>
                                <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePaymentFive" aria-expanded="false" aria-controls="collapsePaymentFive">
                                        Можно ли получить налоговый вычет?
                                    </button>
                                </h2>
                                <div id="collapsePaymentFive" class="accordion-collapse collapse" data-bs-parent="#accordionPaymentTwo">
                                    <div class="accordion-body">
                                        <p class="accordion-body__desc">Да, наша школа имеет лицензию, поэтому вы можете получить налоговый вычет 13% от суммы оплаты за обучение.</p>
                                    </div>
                                </div>
                                </div>
                                <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePaymentSix" aria-expanded="false" aria-controls="collapsePaymentSix">
                                        Есть ли пробный урок?
                                    </button>
                                </h2>
                                <div id="collapsePaymentSix" class="accordion-collapse collapse" data-bs-parent="#accordionPaymentTwo">
                                    <div class="accordion-body">
                                        <p class="accordion-body__desc">Да, первый пробный урок стоит 500 рублей. Если вы продолжаете обучение, эта сумма идет в счет оплаты первого месяца.</p>
                                    </div>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Вкладка Поступление -->
                <div class="tab-pane fade" id="pills-admission" role="tabpanel" aria-labelledby="pills-admission-tab" tabindex="0">
                     <div class="row gy-4">
                        <div class="col-lg-6">
                            <div class="accordion common-accordion" id="accordionAdmissionOne">
                                <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAdmissionOne" aria-expanded="true" aria-controls="collapseAdmissionOne">
                                        Как записаться на пробный урок?
                                    </button>
                                </h2>
                                <div id="collapseAdmissionOne" class="accordion-collapse collapse show" data-bs-parent="#accordionAdmissionOne">
                                    <div class="accordion-body">
                                        <p class="accordion-body__desc">Вы можете записаться через сайт, по телефону или при личном визите в школу. Мы подберем удобное время и познакомим с преподавателем.</p>
                                    </div>
                                </div>
                                </div>
                                <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAdmissionTwo" aria-expanded="false" aria-controls="collapseAdmissionTwo">
                                        Нужна ли какая-то подготовка?
                                    </button>
                                </h2>
                                <div id="collapseAdmissionTwo" class="accordion-collapse collapse" data-bs-parent="#accordionAdmissionOne">
                                    <div class="accordion-body">
                                        <p class="accordion-body__desc">Нет, специальная подготовка не требуется. На пробном уроке преподаватель оценит ваши способности и порекомендует подходящую программу.</p>
                                    </div>
                                </div>
                                </div>
                                <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAdmissionThree" aria-expanded="false" aria-controls="collapseAdmissionThree">
                                        Можно ли обучаться на нескольких инструментах?
                                    </button>
                                </h2>
                                <div id="collapseAdmissionThree" class="accordion-collapse collapse" data-bs-parent="#accordionAdmissionOne">
                                    <div class="accordion-body">
                                        <p class="accordion-body__desc">Да, мы предлагаем комбинированные программы. При одновременном обучении на двух инструментах предоставляем скидку 15% на второй курс.</p>
                                    </div>
                                </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="accordion common-accordion" id="accordionAdmissionTwo">
                                <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAdmissionFour" aria-expanded="true" aria-controls="collapseAdmissionFour">
                                        Как выбрать подходящий инструмент?
                                    </button>
                                </h2>
                                <div id="collapseAdmissionFour" class="accordion-collapse collapse show" data-bs-parent="#accordionAdmissionTwo">
                                    <div class="accordion-body">
                                        <p class="accordion-body__desc">Мы рекомендуем посетить несколько пробных уроков на разных инструментах. Также учитываем ваши физические данные, музыкальные предпочтения и цели обучения.</p>
                                    </div>
                                </div>
                                </div>
                                <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAdmissionFive" aria-expanded="false" aria-controls="collapseAdmissionFive">
                                        Есть ли группы для взрослых?
                                    </button>
                                </h2>
                                <div id="collapseAdmissionFive" class="accordion-collapse collapse" data-bs-parent="#accordionAdmissionTwo">
                                    <div class="accordion-body">
                                        <p class="accordion-body__desc">Да, у нас есть специальные программы для взрослых с гибким графиком. Многие наши ученики начинают обучение после 30, 40 и даже 50 лет.</p>
                                    </div>
                                </div>
                                </div>
                                <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAdmissionSix" aria-expanded="false" aria-controls="collapseAdmissionSix">
                                        Когда можно начать обучение?
                                    </button>
                                </h2>
                                <div id="collapseAdmissionSix" class="accordion-collapse collapse" data-bs-parent="#accordionAdmissionTwo">
                                    <div class="accordion-body">
                                        <p class="accordion-body__desc">Набор ведется круглый год. Вы можете начать обучение в любое удобное время, как только определитесь с инструментом и графиком занятий.</p>
                                    </div>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Дополнительная помощь -->
            <div class="text-center mt-60">
                <div class="help-card bg-main-25 rounded-16 p-40 max-w-800 mx-auto">
                    <h4 class="mb-16">Не нашли ответ на свой вопрос?</h4>
                    <p class="text-neutral-500 mb-24">Свяжитесь с нами - мы с радостью ответим на все ваши вопросы и поможем подобрать подходящую программу обучения</p>
                    <div class="d-flex gap-16 justify-content-center flex-wrap">
                        <a href="tel:+74951234567" class="btn btn-main rounded-pill flex-center gap-8">
                            <i class="ph ph-phone"></i>
                            Позвонить
                        </a>
                        <a href="index.php?page=contact" class="btn btn-outline-main rounded-pill flex-center gap-8">
                            <i class="ph ph-envelope"></i>
                            Написать
                        </a>
                    </div>
                </div>
            </div>
        </div>
     </section>
    <!-- =============================== FAQ Page Section End ================================== -->