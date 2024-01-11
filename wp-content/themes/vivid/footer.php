<!-- Contacts block -->
<div class="mw_container" id="contacts">
    <div class="contacts_wrapper">
        <div class="contacts wrapper_padding">
            <div class="contacts_column contacts_column1">
                <h2 class="red_text">Контакты</h2>
                <div class="contacts_desc">Если у вас возникли какие-либо вопросы или вам нужна дополнительная информация, мы всегда на связи. Оставьте заявку, и наши специалисты свяжутся с вами в кратчайшие сроки.</div>
                <div class="phone_title">Телефон</div>
                <div class="phone_number"><a href="tel:+998944124284">+998 (94) 412-42-84</a></div>
                <div class="phone_number"><a href="tel:+998944124284">+998 (94) 412-42-84</a></div>
                <div class="phone_number"><a href="tel:+998944124284">+998 (94) 412-42-84</a></div>

                <div class="adress_title">Адрес</div>
                <div class="adress_text"><?=get_theme_mod('address_' . pll_current_language())?></div>
                <div class="contacts_socials">
                	<?php
                	   $telegram = get_theme_mod('telegram');
                	   if(!empty($telegram)):
                	?>
                    	<a href="<?=$telegram?>"><img src="<?=get_template_directory_uri()?>/assets/img/telegram.svg" alt=""></a>
                    <?php endif;?>
                    <?php
                        $instagram = get_theme_mod('instagram');
                        if(!empty($instagram)):
                    ?>
                    	<a href="<?=$instagram?>"><img src="<?=get_template_directory_uri()?>/assets/img/Instagram.svg" alt=""></a>
                    <?php endif;?>
                    
                   <!-- <a href=""><img src="<?=get_template_directory_uri()?>/assets/img/whatsup.svg" alt=""></a>-->
                </div>
            </div>
            <div class="contacts_column contacts_column2">
                <div class="contact_form__wrapper">
                    <form class="contact_form">
                        <p>Форма обратной связи</p>
                        <input placeholder="Ваше имя" type="text" id="name" name="name" required>
                        <input placeholder="Номер телефона" type="tel" id="phone" name="phone" required>
                        <textarea placeholder="Комментарий (не обязательно)" id="comment" name="comment" rows="4"></textarea>
                        <button type="submit">Оставить заявку</button>
                        <div class="contact_form__agr">Отправляя данную форму, вы соглашаетесь на обработку персональных данных.</div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Contacts block end -->
<!-- Footer block -->
<footer class="mw_container">
    <div class="footer_wrapper wrapper_padding">
        <div class="footer">
            <div class="footer_nav">
                <p>Навигация</p>
                <ul>
                    <li><a href="<?=home_url()?>">Главная</a></li>
                    <li><a href="<?=get_page_link(75)?>">О компании</a></li>
                    <li><a href="<?php if(is_home()) echo '#advantages'; else echo home_url() . '#advantages';?>">Преимущества</a></li>
                    <li><a href="<?php if(is_home()) echo '#clients'; else echo home_url() . '#clients';?>">Наши клиенты</a></li>
                    <li><a href="<?=get_page_link(60)?>">Продукты</a></li>
                </ul>
            </div>
            <div class="footer_location">
                <p>Локация</p>
                <div class="footer_map">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4618.284765347129!2d69.23796242476669!3d41.36132317910232!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x38ae8d7ce01c172f%3A0x9cdcaaa5a97d3228!2z0J7QntCeICJWaXZpZCBtZWF0IHByb2Nlc3Npbmci!5e0!3m2!1sru!2s!4v1702544379458!5m2!1sru!2s" width="100%" height="200px" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>
            </div>
        </div>
        <div class="footer_credits">
            <div class="footer_credits__column footer_credits__column1">
                <p class="footer_rights">© 2023 OOO «Vivid Meat Processing». Все права защищены.</p>
                <p class="footer_development">
                <?php if(pll_current_language() === 'ru'):?>
                    <a href="https://icorp.uz/web">⚡ Разработано iCORP</a>
                <?php elseif (pll_current_language() === 'uz'):?>
                    <a href="https://icorp.uz/web">⚡ iCORP tomonidan ishlab chiqilgan</a>
                <?php endif;?>
                </p>
            </div>
            <div class="footer_credits__column footer_credits__column2">
                <p class="footer_rights_desc">За 5 летний период наша компания успела себя зарекомендовать, как надежный партнер с прозрачной деловой репутацией, клиентоориентированностью, гибкой ценовой политикой и отлаженным сервисом.</p>
            </div>
            <div class="footer_credits__logo">
                <a href="<?=home_url()?>" target="_blank"><img src="<?=get_template_directory_uri()?>/assets/img/logo.png" alt="logo"></a>
            </div>
        </div>
    </div>
</footer>
<!-- Footer block end -->
</body>
</html>
<?php
wp_footer();