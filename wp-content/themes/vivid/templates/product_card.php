<?php /* @var WC_Product $product*/?>
<a href="<?=get_post_permalink($product)?>">
    <div class="slide_image" style="background-image: url('<?=get_the_post_thumbnail_url($product);?>');"></div>
    <div class="slide_desc" style="background-image: url('<?=get_template_directory_uri()?>/assets/img/cards.svg');">
        <p class="slide_supertitle">Продукт</p>
        <p class="slide_title"><?=mb_strimwidth($product->post_title, 0, 60, "...");?></p>
        <p class="slide_subtitle"><?=get_field('weight', $product)?></p>
        <div class="slide_btns">
            <a class="slide_btn" href="">Заказать</a>
            <a class="slide_btn2" href="<?=get_post_permalink($product)?>"><img src="<?=get_template_directory_uri()?>/assets/img/details_arrow.svg" alt=""></a>
        </div>
    </div>
</a>