<?php
get_header();

$products = get_posts([
    'post_type' => 'product',
    'meta_key' => 'show_on_main_page',
    'meta_value' => true
]);

$certificates = get_posts([
    'post_type' => 'certificates',
    'numberposts' => -1
]);

$clients = get_posts([
    'post_type' => 'our_clients',
    'numberposts' => -1
]);
?>
    <!-- Header Main Content-->
    <div class="mw_container">
        <div class="header_container">
            <div class="header_desc_wrapper">
                <div class="header_desc">
                    <p class="supertitle">Для ценителей вкуса</p>
                    <h1>Мясная продукция<br><span>первоклассного</span><br>качества</h1>
                    <div class="header_desc__line"></div>
                    <p class="header_desc__subtitle">Производство и переработка мясных полуфабрикатов, соотвествующих мировым стандартам.</p>
                </div>
            </div>
            <div class="header_details_wrapper">
                <div class="header_details">
                    <div class="header_detail years_details">
                        <div class="year_number">
                            7+
                        </div>
                        <div class="year_text">Лет на<br> рынке</div>
                    </div>
                </div>
                <div class="other_details">
                    <div class="header_detail other_detail_1">
                        <div class="detail_img">
                            <img src="img/delivery.svg" alt="delivery">
                        </div>
                        <div>Быстрая<br>доставка</div>
                    </div>
                    <div class="header_detail other_detail_2">
                        <div class="detail_img">
                            <img src="img/warranty.svg" alt="warramty">
                        </div>
                        <div>Гарантия<br>качества</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Header Main Content end-->

    <!-- Submittions block -->
    <div class="mw_container">
        <div class="submittion_desc__container wrapper_padding">
            <div class="submittion_desc">
                <h2>Мы <span class="red_text">предлагаем</span></h2>
                <p><span>Наши продукты</span> — это результат многолетнего опыта и строгого контроля качества.</p>
            </div>
            <div class="submittion_img">
                <img src="<?=get_template_directory_uri()?>/assets/img/submittion.svg" alt="">
            </div>
        </div>
    </div>

    <div class="slider_content">
        <div class="slider multiple-items">
        <?php foreach ($products as $product):?>
            <div class="slide">
                <a href="<?=get_post_permalink($product)?>">
                    <div class="slide_image" style="background-image: url('<?=get_the_post_thumbnail_url($product);?>');"></div>
                    <div class="slide_desc" style="background-image: url('<?=get_template_directory_uri()?>/assets/img/cards.svg');">
                        <p class="slide_supertitle">Продукт</p>
                        <p class="slide_title"><?=$product->post_title?></p>
                        <p class="slide_subtitle"><?=$product->post_excerpt?></p>
                        <div class="slide_btns">
                            <a class="slide_btn" href="">Заказать</a>
                            <a class="slide_btn2" href=""><img src="<?=get_template_directory_uri()?>/assets/img/details_arrow.svg" alt=""></a>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach;?>
        </div>
        <div class="slider_catalog__btn">
            <a href="">Перейти к полному каталогу →</a>
        </div>
    </div>

    <!-- Submittions block end -->

    <!-- About block -->
    
    <div class="about_us mw_container">
        <div class="about_us__img" style="background-image: url('<?=get_template_directory_uri()?>/assets/img/aboutus.png');">
        </div>
        <div class="about_us__img_mobile" style="background-image: url('<?=get_template_directory_uri()?>/assets/img/about_mobile.png');">
        </div>
        <div class="about_us__wrapper wrapper_padding">
            <div class="about_us__title">
                <h2>О компании</h2>
            </div>
            <div class="about_us__desc">
                <div class="about_us__desc_columns">
                    <div class="about_us__desc_column1">
                        Компания ООО «VIVID MEAT PROCESSING» была основана в 2016 году. С 2018 года компания начала производство мясных полуфабрикатов на новой фабрике, построенной в соответствии с международными нормами строительства для пищевых производств. 
                        <br><br>
                        На данный момент — это фабрика, оборудованная современными линиями для переработки мяса и производства мясных полуфабрикатов. Качество и безопасность продукта является одним из основных приоритетов нашей Компании. В нашей деятельности мы строго придерживаемся требований, как местного законодательства, так и международных стандартов ИСО. 
                    </div>
                    <div class="about_us__desc_column2">
                        Мы ценим наших потребителей/клентов и стремимся создавать продукцию, отвечающую их вкусам и пожеланиям. С каждым годом увеличивается число наших клиентов и соответственно объем выпускаемой нами продукции. В настоящее время нашими клиентами являются известные производители сетей быстрого питания (fast food), такие как: EVOS, WOK, MAXWAY, STREET 77, Belissimo pizza, FeedUp, SARIQ BOLA PIZZA.
                        <br><br>
                        В 2022 году наша  фабрика успешно прошла сертификацию по международным стандартам ИСО 22000:2018 и Халяль  OIC/SMIIC-1:2019. 
                    </div>
                </div>
                <div>
                    Мы активно внедряем новые технологии на нашем производстве: современные камеры шоковой заморозки, автоматизированные линии производства мясных полуфабрикатов позволяют нам гарантировать стабильно высокое качество нашей продукции.
                </div>
            </div>
            <div class="about_us__details_wrapper">
                <div class="about_us__details">
                    <div class="about_us__details_year">
                        На рынке с <br><span>2016</span>
                    </div>
                    <div class="about_us__sertification">
                        <div class="about_us__sertification_img">
                            <img src="<?=get_template_directory_uri()?>/assets/img/sertificate.svg" alt="">
                        </div>
                        <div class="about_us__sertification_desc">
                            Сертификация по международным стандартам ИСО 22000:2018 и Халяль OIC/SMIIC-1:2019
                        </div>
                    </div>
                </div>
            </div>
            <div class="about_us__end">
                <div class="logo"><img src="<?=get_template_directory_uri()?>/assets/img/logo.png" alt="logo"></div>
                <div class="about_us__btn"><a href=""> <span>o</span> Подробнее о нас</a></div>
            </div>
        </div>
    </div>

    <!-- About block end -->


    <!-- Advantages block -->
    <div id="advantages" class="mw_container">
        <div class="advantages_wrapper wrapper_padding">
            <div class="advantages_desc">
                <div class="advantages_desc__text">
                    <h2>Наши <span class="red_text">преимущества</span></h2>
                    <p>Мы активно внедряем новые технологии на нашем производстве: современные камеры шоковой заморозки, автоматизированные линии производства мясных полуфабрикатов позволяют нам гарантировать стабильно высокое качество нашей продукции.</p>
                </div>
                <div class="advantages_desc__img">
                    <img src="<?=get_template_directory_uri()?>/assets/img/advantages.png" alt="meat">
                </div>
            </div>
            <div class="advantages_columns">
                <div class="advantage_column">
                    <img src="<?=get_template_directory_uri()?>/assets/img/check.svg" alt="">
                    <h3>Высшие стандарты безопасности</h3>
                    <p>Мы строго придерживаемся международных стандартов безопасности пищевых продуктов, гарантируя вам продукцию, которую можно доверять.</p>
                </div>
                <div class="advantage_column">
                    <img src="<?=get_template_directory_uri()?>/assets/img/production.svg" alt="">
                    <h3>Собственное производство</h3>
                    <p>Наше собственное производство позволяет нам контролировать каждый этап производства, обеспечивая стабильное качество.</p>
                </div>
                <div class="advantage_column">
                    <img src="<?=get_template_directory_uri()?>/assets/img/halal.png" alt="">
                    <h3>Халяль сертификация</h3>
                    <p>Мы прошли успешную сертификацию по стандартам Халяль OIC/SMIIC-1:2019, что делает нашу продукцию доступной для всех, следящих за диетическими ограничениями.</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Advantages block end -->


    <!-- Catalog Banner block -->
    <div class="mw_container">
        <div class="catalog_banner__wrapper">
            <div class="catalog_banner wrapper_padding">
                <div class="catalog_banner_desc">
                    <p class="catalog_banner__supertitle">VIVID MEAT PROCESSING</p>
                    <h2 class="catalog_banner__title">Каталог продукции</h2>
                    <p class="catalog_banner__subtitle">Мы ценим наших потребителей и клиентов, поэтому стремимся создавать продукцию, отвечающую их вкусам и пожеланиям.</p>
                </div>
                <div class="catalog_banner_btn">
                    <img src="<?=get_template_directory_uri()?>/assets/img/cart.svg" alt="">
                    <a href="">Перейти в каталог</a>
                </div>
            </div>
            <img class="catalog_banner__bg" src="<?=get_template_directory_uri()?>/assets/img/Catalog Banner.png" alt="">
            <img class="catalog_banner__bg_mobile" style="display: none;" src="<?=get_template_directory_uri()?>/assets/img/katalog_mobile.png" alt="">
        </div>
    </div>
    <!-- Catalog Banner block end -->


    <!-- Clients block -->
    <div id="clients" class="mw_container">
        <div class="clients_wrapper wrapper_padding">
            <div class="clients">
                <div class="clients_desc">
                    <h2>Наши <span class="red_text">клиенты</span></h2>
                    <p>
                        Мы ценим наших потребителей/клиентов и стремимся создавать продукцию, отвечающую их вкусам и пожеланиям. С каждым годом увеличивается число наших клиентов и соответственно объем выпускаемой нами продукции. 
                        <br><br>
                        В настоящее время нашими клиентами являются известные производители сетей быстрого питания (Fast Food), такие как: EVOS, WOK, MAXWAY, STREET 77, Belissimo pizza, FeedUp, SARIQ BOLA PIZZA.
                    </p>
                </div>
                <div class="clients_img"><img src="<?=get_template_directory_uri()?>/assets/img/clients.png" alt=""></div>
            </div>
            <div class="clients_logos">
                <?php foreach($clients as $client):?>
                    <div class="client_logo">
                        <img src="<?=get_the_post_thumbnail_url($client)?>" alt="">
                    </div>
                <?php endforeach;?>
            </div>
        </div>
    </div>
    <!-- Clients block end -->


    <!-- Partners block -->
    <div class="mw_container">
        <div class="partners_wrapper wrapper_padding">
            <div class="partners">
                <h2>Качество и доверие <span class="red_text">партнеров</span></h2>
                <div class="partners_slider">
                    <div class="multiple-items__partners">
                        <?php foreach ($certificates as $n => $certificate):?>
                            <div class="certificate_slide">
                                <a href="<?=get_the_post_thumbnail_url($certificate)?>" data-lightbox="image-<?=$n?>"><img src="<?=get_the_post_thumbnail_url($certificate)?>" alt="certificate1"></a>
                            </div>
                        <?php endforeach;?>
                        <?php foreach ($certificates as $n => $certificate):?>
                            <div class="certificate_slide">
                                <a href="<?=get_the_post_thumbnail_url($certificate)?>" data-lightbox="image-<?=$n?>"><img src="<?=get_the_post_thumbnail_url($certificate)?>" alt="certificate1"></a>
                            </div>
                        <?php endforeach;?>
                    </div>
                </div>
                <div class="partners_line"></div>
            </div>
        </div>
    </div>
    <!-- Partners block end -->
<?php
get_footer();