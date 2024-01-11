<?php
get_header();

// Get the product ID for the current post
$product_id = get_the_ID();

// Get the WooCommerce product object
$product = wc_get_product($product_id);
$term = get_the_terms($product->ID, 'product_cat')[0];

$attachment_ids = $product->get_gallery_image_ids();

$imgUrl = wp_get_attachment_url($product->get_image_id());
if (! $imgUrl)
    $imgUrl = wc_placeholder_img_src();
?>

<?php if(count($attachment_ids) < 6):?>
<style>
.product_view__slider_preview>.slick-list>.slick-track {
	transform: none !important;
}
</style>
<?php endif;?>

<!-- Bread Crumbs -->

<div class="product_bread_crumbs bread_crumbs__wrapper mw_container">
	<div class="bread_crumbs wrapper_padding">
		<a href="<?=home_url()?>">Главная</a> <img
			src="<?=get_template_directory_uri()?>/assets/img/crumbs.svg"
			alt="arrow-right"> <a href="<?=get_page_link(60)?>">Каталог</a> <img
			src="<?=get_template_directory_uri()?>/assets/img/crumbs.svg"
			alt="arrow-right"> <a href="<?=get_term_link($term, 'product_cat')?>"><?=$term->name?></a>
		<img src="<?=get_template_directory_uri()?>/assets/img/crumbs.svg"
			alt="arrow-right"> <span><?=$product->get_name()?></span>
	</div>
</div>

<!-- Bread Crumbs end -->


<!-- Product Card -->

<div class="product_view__wrapper mw_container">
	<div class="product_view wrapper_padding">
		<div class="product_view__slider_wrapper">
			<div class="product_view__slider_img">
				<div class="product_view__slider_item" style="background-image: url('<?=$imgUrl?>');"></div>
            <?php foreach ($attachment_ids as $attachment_id):?>
				<div class="product_view__slider_item" style="background-image: url('<?=wp_get_attachment_url($attachment_id)?>');"></div>
            <?php endforeach;?>
            </div>
			<div class="product_view__slider_preview">
				<div class="slider__preview_item" style="background-image: url('<?=$imgUrl?>');"></div>
                <?php foreach ($attachment_ids as $attachment_id):?>
    				<div class="slider__preview_item" style="background-image: url('<?=wp_get_attachment_url($attachment_id)?>');"></div>
                <?php endforeach;?>
            </div>
		</div>
		<div class="product_view__desc">
			<h1><?=$product->get_name()?></h1>
			<p class="product_view__cat"><?=$term->name?></p>
			<p class="product_view__short_desc"><?=$product->get_short_description()?></p>
			<a class="product_view__get_btn">Узнать цену</a>

			<div class="product_view__full_desc">
            	<?=$product->get_description()?>
            </div>
		</div>
	</div>
</div>


<!-- Product Card end -->


<!-- Recommendations -->

<div class="mw_container">
	<div class="recommendations_title wrapper_padding">
		<h2>Рекомендации</h2>
	</div>
</div>

<div class="slider_content recommendations_slider">
	<div class="slider multiple-items">
    <?php

$recomendations = get_posts([
        'post_type' => 'product',
        'posts_per_page' => 20, // Retrieve all posts, you can adjust this as needed
        'exclude' => [
            $product->get_id()
        ],
        'tax_query' => array(
            array(
                'taxonomy' => 'product_cat',
                'field' => 'id',
                'terms' => $term->term_id
            )
        )
    ]);
    ?>
    	<?php

foreach ($recomendations as $product) :
        // $product = wc_get_product($product->ID);
        ?>
            <div class="slide">
				<?php require 'templates/product_card.php';?>
            </div>
    	<?php endforeach;?>
    </div>
</div>

<!-- Recommendations end -->
<?php
get_footer();