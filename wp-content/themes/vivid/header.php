<!DOCTYPE html>
<html lang="<?=pll_current_language();?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vivid Meat Processing — Производство и переработка мясных полуфабрикатов, соотвествующих мировым стандартам</title>

    <!-- Подключение шрифта Manrope -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;700&display=swap" rel="stylesheet">
    
</head>
<body id="body">
<style>
    .mobile_burger::before {
        background: url('<?=get_template_directory_uri()?>/assets/img/burger.svg');
    }
</style>
    <!-- Header Nav-->
    <header class="mw_container">
      <nav>
        <ul>
          <li><a class="nav_active" href="<?=home_url()?>">Главная</a></li>
          <li><a href="<?=get_page_link(75)?>">О компании</a></li>
          <li><a href="<?php if(is_home()) echo '#advantages'; else echo home_url() . '#advantages';?>">Преимущества</a></li>
        </ul>
        <div class="nav_logo">
            <a href="<?=home_url()?>"><img src="<?=get_template_directory_uri()?>/assets/img/logo.png" alt="logo"></a>
        </div>
        <ul class="nav_right">
          <li><a href="<?php if(is_home()) echo '#clients'; else echo home_url() . '#clients';?>">Наши клиенты</a></li>
          <li><a href="<?=get_page_link(60)?>">Каталог</a></li>
          <li><a class="lang_switcher" href="#">RU <img src="<?=get_template_directory_uri()?>/assets/img/lang_switcher.svg" alt=""></a></li>
          <li><a class="nav_contacts" href="<?php if(is_home()) echo '#contacts'; else echo home_url() . '#contacts';?>">Контакты</a></li>
        </ul>
      </nav>
      <div id="mobile_menu__btn" class="mobile_burger_wrapper">
        <div class="mobile_burger">
            <a href="/"><img src="<?=get_template_directory_uri()?>/assets/img/logo.png" alt=""></a>
        </div>
      </div>
    </header>
    <!-- Header Nav End-->

    <!-- Mobile Menu-->
    <div id="mobile_menu" class="hidden">
        <img class="mobile_menu__close_btn" src="<?=get_template_directory_uri()?>/assets/img/Close.svg" alt="">
        <div class="mobile_menu__wrapper">
            <a class="mobile_logo_btn" href="<?=home_url()?>"><img src="<?=get_template_directory_uri()?>/assets/img/logo.png" alt="Лого"></a>
            <div class="mobile_nav">
                <ul>
                    <li><a class="nav_active" href="<?=home_url()?>">Главная</a></li>
                    <li><a href="<?=get_page_link(75)?>">О компании</a></li>
                    <li><a href="<?php if(is_home()) echo '#advantages'; else echo home_url() . '#advantages';?>">Преимущества</a></li>
                    <li><a href="<?php if(is_home()) echo '#clients'; else echo home_url() . '#clients';?>">Наши клиенты</a></li>
                    <li><a href="<?=get_page_link(60)?>">Каталог</a></li>
                    <li><a href="<?php if(is_home()) echo '#contacts'; else echo home_url() . '#contacts';?>">Контакты</a></li>
                    <li>
                        <ul class="mobile_nav__lang_switcher">
                            <li><a class="lang_active" href="#">RU</a></li>
                            <li><a href="#">UZ</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
            <div class="mobile_menu__contacts">
                <a href="">+998 (94) 412-42-84</a>
                <a href="">+998 (94) 412-42-84</a>
                <a href="">+998 (94) 412-42-84</a>
            </div>
            <div class="mobile_menu__socials">
                <a href=""><img src="<?=get_template_directory_uri()?>/assets/img/telegram.svg" alt=""></a>
                <a href=""><img src="<?=get_template_directory_uri()?>/assets/img/Instagram.svg" alt=""></a>
                <a href=""><img src="<?=get_template_directory_uri()?>/assets/img/whatsup.svg" alt=""></a>
            </div>
        </div>
    </div>
    <!-- Mobile menu End-->
<?php
wp_head();
