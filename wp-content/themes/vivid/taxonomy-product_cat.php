<?php get_header(); ?>
<?php
global $wp_query;
$cat = $wp_query->get_queried_object();
$paged = (get_query_var('page')) ? get_query_var('page') : 1;
$args = array(
    'post_type' => 'product',
    'post_status' => 'publish',
    'posts_per_page' => -1,
    'tax_query' => array(
        array(
            'taxonomy' => 'product_cat',
            'field' => 'id',
            'terms' => $cat->term_id,
        ),
    ),
);

?>
    <!-- Catalog Title block -->
    <div class="page_title_wrapper catalog_page__bg_img" style="background-image: url('<?=get_the_post_thumbnail_url(60);?>');">
        <div class="mw_container">
            <div class="wrapper_padding page_title ">
                <div class="page_title__text">
                    <p>Раздел</p>
                    <h1>Каталог продукции</h1>
                </div>
                <div class="page_title__img catalog_icon">
                    <img src="<?=get_template_directory_uri()?>/assets/img/Catalog_icon.svg" alt="Vivid Meat Processing">
                </div>
            </div>
        </div>
    </div>
    <!-- Catalog Title block end -->
    
    <!-- Bread Crumbs -->

    <div class="bread_crumbs__wrapper mw_container">
        <div class="bread_crumbs wrapper_padding">
            <a href="<?=home_url()?>">Главная</a>
            <img src="<?=get_template_directory_uri()?>/assets/img/crumbs.svg" alt="arrow-right">
            <a href="<?=get_page_link(60)?>">Каталог</a>
            <img src="<?=get_template_directory_uri()?>/assets/img/crumbs.svg" alt="arrow-right">
            <span><?=$cat->name?></span>
        </div>
    </div>

    <!-- Bread Crumbs end -->
    
    <!-- Catalog block -->
    <div class="products_wrapper mw_container">
        <div class="products wrapper_padding">
            <div class="products_cards">
                <?php
                $products = get_posts($args);
                foreach ($products as $product):
                        ?>
                        <div class="products_cards__item">
        					<?php require 'templates/product_card.php';?>
                        </div>
                    <?php
                    endforeach;
                ?>
            </div>
        </div>
    </div>
    <!-- Catalog block end -->
<?php get_footer(); ?>