<?php
/**
 * Template Name: О нас
 *
 */

get_header();

$clientsPost = get_post(88);
?>
<!-- About us Title block -->
    <div class="page_title_wrapper about_page__bg_img" style="background-image: url('<?=get_the_post_thumbnail_url($post)?>');">
        <div class="mw_container">
            <div class="wrapper_padding page_title " style="padding-top: 0;">
                <div class="page_title__text">
                    <p>Раздел</p>
                    <h1><?=$post->post_title?></h1>
                </div>
                <div class="page_title__img circle_anim">
                    <img src="<?=get_template_directory_uri()?>/assets/img/Vivid Meat Round.svg" alt="Vivid Meat Processing">
                </div>
            </div>
        </div>
    </div>
    <!-- About us Title block end -->

    <!-- Description 1 -->
    <div class="about_us__description_wrapper mw_container" style="padding-bottom: 100px;">
        <div class="about_us__description wrapper_padding">
			<?=do_shortcode($post->post_content)?>
        </div>
    </div>

    <!-- Description 1 end -->
<?php
get_footer();