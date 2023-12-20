<?php
add_theme_support( 'woocommerce' );
add_action( 'wp_enqueue_scripts', 'load_vivid_scripts' );
add_action( 'init', 'vivid_custom_post_type' );

function load_vivid_scripts() {
    
    wp_deregister_script('jquery');
    wp_enqueue_script('jquery', get_template_directory_uri() . '/assets/js/libs/jquery.js');
    wp_enqueue_script('inputmask', get_template_directory_uri() . '/assets/js/libs/inputmask.js', ['jquery']);
    wp_enqueue_script('slick', get_template_directory_uri() . '/assets/js/libs/slick.js', ['jquery']);
    wp_enqueue_script('main', get_template_directory_uri() . '/assets/js/script.js', ['jquery', 'slick', 'inputmask']);
    
    wp_enqueue_style('slick', get_template_directory_uri() . '/assets/css/libs/slick.css');
    wp_enqueue_style('slick-theme', get_template_directory_uri() . '/assets/css/libs/slick-theme.css');
    
    wp_enqueue_style('lightbox', get_template_directory_uri() . '/assets/css/libs/lightbox.min.css');
    wp_enqueue_style('vivid-style', get_stylesheet_uri());
    wp_enqueue_style('vivid-media', get_template_directory_uri() . '/assets/css/media.css');
}

function vivid_custom_post_type() {
    // Set the labels. This variable is used in the $args array
    $labels = array(
        'name'               => __( 'Наши клиенты' ),
        'singular_name'      => __( 'Клиент' ),
        'add_new'            => __( 'Добавить клиента' ),
        'add_new_item'       => __( 'Добавить клиента' ),
        'edit_item'          => __( 'Редактировать клиента' ),
        'new_item'           => __( 'Новый клиент' ),
        'all_items'          => __( 'Все клиенты' ),
        'view_item'          => __( 'Посмотреть клиента' ),
        'search_items'       => __( 'Поиск клиента' ),
        'featured_image'     => 'Логотип',
        'set_featured_image' => 'Добавить логотип'
    );
    // The arguments for our post type, to be entered as parameter 2 of register_post_type()
    $args = array(
        'labels'            => $labels,
        'description'       => 'Наши клиенты',
        'public'            => true,
        'menu_position'     => 5,
        'supports'          => array('thumbnail', 'title'),
        'has_archive'       => true,
        'show_in_admin_bar' => true,
        'show_in_nav_menus' => true,
        'query_var'         => true,
        'menu_icon' => 'dashicons-businessperson'
    );
    // Call the actual WordPress function
    // Parameter 1 is a name for the post type
    // Parameter 2 is the $args array
    register_post_type('our_clients', $args);
    
    
    register_post_type( 'certificates', [
        'label'  => null,
        'labels' => [
            'name'               => 'Сертификаты', // основное название для типа записи
            'singular_name'      => 'Сертификат', // название для одной записи этого типа
            'add_new'            => 'Добавить сертификат', // для добавления новой записи
            'add_new_item'       => 'Добавление сертификата', // заголовка у вновь создаваемой записи в админ-панели.
            'edit_item'          => 'Редактирование сертификата', // для редактирования типа записи
            'new_item'           => 'Новый сертификат', // текст новой записи
            'view_item'          => 'Смотреть сертификат', // для просмотра записи этого типа.
            'search_items'       => 'Искать сертификат', // для поиска по этим типам записи
            'not_found'          => 'Не найдено', // если в результате поиска ничего не было найдено
            'not_found_in_trash' => 'Не найдено в корзине', // если не было найдено в корзине
            'parent_item_colon'  => '', // для родителей (у древовидных типов)
            'menu_name'          => 'Сертификаты', // название меню
        ],
        'description'            => '',
        'public'                 => true,
        // 'publicly_queryable'  => null, // зависит от public
        // 'exclude_from_search' => null, // зависит от public
        // 'show_ui'             => null, // зависит от public
        // 'show_in_nav_menus'   => null, // зависит от public
        'show_in_menu'           => null, // показывать ли в меню админки
        // 'show_in_admin_bar'   => null, // зависит от show_in_menu
        'show_in_rest'        => null, // добавить в REST API. C WP 4.7
        'rest_base'           => null, // $post_type. C WP 4.7
        'menu_position'       => 7,
        'menu_icon'           => 'dashicons-text-page',
        //'capability_type'   => 'post',
        //'capabilities'      => 'post', // массив дополнительных прав для этого типа записи
        //'map_meta_cap'      => null, // Ставим true чтобы включить дефолтный обработчик специальных прав
        'hierarchical'        => false,
        'supports'            => ['title', 'thumbnail'], // 'title','editor','author','thumbnail','excerpt','trackbacks','custom-fields','comments','revisions','page-attributes','post-formats'
        'taxonomies'          => [],
        'has_archive'         => true,
        'rewrite'             => true,
        'query_var'           => true,
    ] );
}