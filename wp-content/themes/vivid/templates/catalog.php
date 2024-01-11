<?php
/**
 * Template Name: Каталог
 *
 */
get_header();
$hide_empty = false;
$args = array(
    'taxonomy' => 'product_cat',
    'hide_empty' => $hide_empty,
    'parent' => 0,
    'exclude' => [39]
);
$isSubCatalog = false;
$currentTerm = null;

if (isset ($_GET['child_category']) && !empty($_GET['child_category'])) {
    $args = [
        'parent' => $_GET['child_category'],
        'taxonomy' => 'product_cat',
        'hide_empty' => $hide_empty
    ];
    $currentTerm = get_term($_GET['child_category']);
    $isSubCatalog = true;
}

$categories = get_terms( $args );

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
        	<?php
        	if($isSubCatalog):
        	?>
                <a href="<?=home_url()?>">Главная</a>
                <img src="<?=get_template_directory_uri()?>/assets/img/crumbs.svg" alt="arrow-right">
                <a href="<?=get_page_link(60)?>">Каталог</a>
                <img src="<?=get_template_directory_uri()?>/assets/img/crumbs.svg" alt="arrow-right">
                <span><?=$currentTerm->name?></span>
        	<?php else:?>
                <a href="<?=home_url()?>">Главная</a>
                <img src="<?=get_template_directory_uri()?>/assets/img/crumbs.svg" alt="arrow-right">
                <span>Каталог</span>
            <?php endif;?>
        </div>
    </div>

    <!-- Bread Crumbs end -->

<?php if(!$isSubCatalog):?>
    <!-- Catalog block -->
        <div class="mw_container">
            <div class="catalog_wrapper wrapper_padding">
                <div class="catalog_cards">
					<?php
 					   foreach ($categories as $category):
 					   $children_terms = get_terms([
 					       'parent' => $category->term_id,
 					       'taxonomy' => 'product_cat',
 					       'hide_empty' => $hide_empty
 					   ]);
 					   $term_link = get_term_link( $category ); // получаем URL категории
 					   if (!empty($children_terms)) {
 					       $term_link = get_permalink();
 					       
 					       if(strpos($term_link, '?') !== false) {
 					           $term_link .= "&child_category=" . $category->term_id;
 					       } else {
 					           $term_link .= "?child_category=" . $category->term_id;
 					       }
 					   }
					   $category_image = get_term_meta($category->term_id, 'thumbnail_id', true);

					   $imageUrl = esc_url(wp_get_attachment_url($category_image, 'full'));
					?>
                        <a href="<?=$term_link?>" class="catalog_card">
                            <div class="catalog_card__img" style="background-image: url('<?=$imageUrl?>');"></div>
                            <p class="catalog_card__title"><?=$category->name?></p>
                        </a>
					<?php endforeach;?>

                </div>
            </div>
        </div>
    <!-- Catalog block end -->
<?php else:?>
    <!-- Catalog block -->
        <div class="mw_container">
            <div class="sub-catalog_wrapper wrapper_padding">
                <div class="sub-catalog_cards">
					<?php foreach ($categories as $category):
					$term_link = get_term_link( $category );
					
					$category_image = get_term_meta($category->term_id, 'thumbnail_id', true);
					
					$imageUrl = esc_url(wp_get_attachment_url($category_image, 'full'));
					?>
                        <a href="<?=$term_link?>" class="sub-catalog_card">
                            <div class="sub-catalog_card__image_zoom">
                                <div class="sub-catalog_card__image" style="background-image: url('<?=$imageUrl?>');"></div>
                            </div>
                            <p class="sub-catalog_card__title"><?=$category->name?></p>
                        </a>
                    <?php endforeach;?>
                </div>
            </div>
        </div>
    <!-- Catalog block end -->
<?php endif;?>

<?php
get_footer();