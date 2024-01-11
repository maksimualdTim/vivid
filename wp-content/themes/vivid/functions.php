<?php
add_theme_support( 'woocommerce' );
add_action( 'wp_enqueue_scripts', 'load_vivid_scripts' );
add_action( 'init', 'vivid_custom_post_type' );
add_action( 'customize_register', 'vivid_customize_register' );

function vivid_customize_register($wp_customize) {
    $wp_customize->add_section(
        'vivid_section',
        array(
            'title'       => 'Vivid Тема',
            'priority'    => 1,
            'description' => 'Тут вы можете заполнить контактную информацию',
        )
        );
    
    //address
    $wp_customize->add_setting( 'address_ru',
        [
            'default' => '', // Optional.
            'transport' => 'refresh', // Optional. 'refresh' or 'postMessage'. Default: 'refresh'
            'type' => 'theme_mod', // Optional. 'theme_mod' or 'option'. Default: 'theme_mod'
            'capability' => 'edit_theme_options', // Optional. Default: 'edit_theme_options'
            'theme_supports' => '', // Optional. Rarely needed
            'validate_callback' => '', // Optional. The name of the function that will be called to validate Customizer settings
            'sanitize_callback' => '', // Optional. The name of the function that will be called to sanitize the input data before saving it to the database
            'sanitize_js_callback' => '', // Optional. The name of the function that will be called to sanitize the data before outputting to javascript code. Basically to_json.
            'dirty' => false, // Optional. Rarely needed. Whether or not the setting is initially dirty when created. Default: False
        ]
        );
    
    $wp_customize->add_control('address_ru', [
        'label' => __( 'Адрес' ),
        'description' => esc_html__( 'Адрес компании (RU)' ),
        'section' => 'vivid_section',
        'priority' => 10, // Optional. Order priority to load the control. Default: 10
        'type' => 'text', // Can be either text, email, url, number, hidden, or date
        'capability' => 'edit_theme_options', // Optional. Default: 'edit_theme_options'
        'input_attrs' => array( // Optional.
            'class' => 'my-custom-class',
            'style' => 'border: 1px solid rebeccapurple',
            'placeholder' => __( 'Введите адрес...' ),
        ),
    ]);
    
    $wp_customize->add_setting( 'address_uz',
        [
            'default' => '', // Optional.
            'transport' => 'refresh', // Optional. 'refresh' or 'postMessage'. Default: 'refresh'
            'type' => 'theme_mod', // Optional. 'theme_mod' or 'option'. Default: 'theme_mod'
            'capability' => 'edit_theme_options', // Optional. Default: 'edit_theme_options'
            'theme_supports' => '', // Optional. Rarely needed
            'validate_callback' => '', // Optional. The name of the function that will be called to validate Customizer settings
            'sanitize_callback' => '', // Optional. The name of the function that will be called to sanitize the input data before saving it to the database
            'sanitize_js_callback' => '', // Optional. The name of the function that will be called to sanitize the data before outputting to javascript code. Basically to_json.
            'dirty' => false, // Optional. Rarely needed. Whether or not the setting is initially dirty when created. Default: False
        ]
        );
    
    $wp_customize->add_control('address_uz', [
        'label' => __( 'Адрес' ),
        'description' => esc_html__( 'Адрес компании (UZ)' ),
        'section' => 'vivid_section',
        'priority' => 10, // Optional. Order priority to load the control. Default: 10
        'type' => 'text', // Can be either text, email, url, number, hidden, or date
        'capability' => 'edit_theme_options', // Optional. Default: 'edit_theme_options'
        'input_attrs' => array( // Optional.
            'class' => 'my-custom-class',
            'style' => 'border: 1px solid rebeccapurple',
            'placeholder' => __( 'Введите адрес...' ),
        ),
    ]);
    
    
    $wp_customize->add_setting( 'telegram',
        [
            'default' => '', // Optional.
            'transport' => 'refresh', // Optional. 'refresh' or 'postMessage'. Default: 'refresh'
            'type' => 'theme_mod', // Optional. 'theme_mod' or 'option'. Default: 'theme_mod'
            'capability' => 'edit_theme_options', // Optional. Default: 'edit_theme_options'
            'theme_supports' => '', // Optional. Rarely needed
            'validate_callback' => '', // Optional. The name of the function that will be called to validate Customizer settings
            'sanitize_callback' => '', // Optional. The name of the function that will be called to sanitize the input data before saving it to the database
            'sanitize_js_callback' => '', // Optional. The name of the function that will be called to sanitize the data before outputting to javascript code. Basically to_json.
            'dirty' => false, // Optional. Rarely needed. Whether or not the setting is initially dirty when created. Default: False
        ]
        );
    
    $wp_customize->add_control('telegram', [
        'label' => __( 'Телеграм' ),
        'description' => esc_html__( 'Telegram' ),
        'section' => 'vivid_section',
        'priority' => 10, // Optional. Order priority to load the control. Default: 10
        'type' => 'text', // Can be either text, email, url, number, hidden, or date
        'capability' => 'edit_theme_options', // Optional. Default: 'edit_theme_options'
        'input_attrs' => array( // Optional.
            'class' => 'my-custom-class',
            'style' => 'border: 1px solid rebeccapurple',
            'placeholder' => __( 'Введите ссылку телеграм...' ),
        ),
    ]);
    
    $wp_customize->add_setting( 'instagram',
        [
            'default' => '', // Optional.
            'transport' => 'refresh', // Optional. 'refresh' or 'postMessage'. Default: 'refresh'
            'type' => 'theme_mod', // Optional. 'theme_mod' or 'option'. Default: 'theme_mod'
            'capability' => 'edit_theme_options', // Optional. Default: 'edit_theme_options'
            'theme_supports' => '', // Optional. Rarely needed
            'validate_callback' => '', // Optional. The name of the function that will be called to validate Customizer settings
            'sanitize_callback' => '', // Optional. The name of the function that will be called to sanitize the input data before saving it to the database
            'sanitize_js_callback' => '', // Optional. The name of the function that will be called to sanitize the data before outputting to javascript code. Basically to_json.
            'dirty' => false, // Optional. Rarely needed. Whether or not the setting is initially dirty when created. Default: False
        ]
        );
    
    $wp_customize->add_control('instagram', [
        'label' => __( 'Instagram' ),
        'description' => esc_html__( 'Instagram' ),
        'section' => 'vivid_section',
        'priority' => 10, // Optional. Order priority to load the control. Default: 10
        'type' => 'text', // Can be either text, email, url, number, hidden, or date
        'capability' => 'edit_theme_options', // Optional. Default: 'edit_theme_options'
        'input_attrs' => array( // Optional.
            'class' => 'my-custom-class',
            'style' => 'border: 1px solid rebeccapurple',
            'placeholder' => __( 'Введите ссылку инстаграм...' ),
        ),
    ]);
    
    $wp_customize->add_setting( 'instagram',
        [
            'default' => '', // Optional.
            'transport' => 'refresh', // Optional. 'refresh' or 'postMessage'. Default: 'refresh'
            'type' => 'theme_mod', // Optional. 'theme_mod' or 'option'. Default: 'theme_mod'
            'capability' => 'edit_theme_options', // Optional. Default: 'edit_theme_options'
            'theme_supports' => '', // Optional. Rarely needed
            'validate_callback' => '', // Optional. The name of the function that will be called to validate Customizer settings
            'sanitize_callback' => '', // Optional. The name of the function that will be called to sanitize the input data before saving it to the database
            'sanitize_js_callback' => '', // Optional. The name of the function that will be called to sanitize the data before outputting to javascript code. Basically to_json.
            'dirty' => false, // Optional. Rarely needed. Whether or not the setting is initially dirty when created. Default: False
        ]
        );
    
    $wp_customize->add_control('instagram', [
        'label' => __( 'Instagram' ),
        'description' => esc_html__( 'Instagram' ),
        'section' => 'vivid_section',
        'priority' => 10, // Optional. Order priority to load the control. Default: 10
        'type' => 'text', // Can be either text, email, url, number, hidden, or date
        'capability' => 'edit_theme_options', // Optional. Default: 'edit_theme_options'
        'input_attrs' => array( // Optional.
            'class' => 'my-custom-class',
            'style' => 'border: 1px solid rebeccapurple',
            'placeholder' => __( 'Введите ссылку инстаграм...' ),
        ),
    ]);
}

function load_vivid_scripts() {
    
    wp_deregister_script('jquery');
    wp_enqueue_script('jquery', get_template_directory_uri() . '/assets/js/libs/jquery.js');
    wp_enqueue_script('inputmask', get_template_directory_uri() . '/assets/js/libs/inputmask.js', ['jquery']);
    wp_enqueue_script('slick', get_template_directory_uri() . '/assets/js/libs/slick.js', ['jquery']);
    wp_enqueue_script('popup', get_template_directory_uri() . '/assets/js/popup.js', ['jquery']);
    wp_enqueue_script('main', get_template_directory_uri() . '/assets/js/script.js', ['jquery', 'slick', 'inputmask']);
    
    wp_enqueue_style('slick', get_template_directory_uri() . '/assets/css/libs/slick.css');
    wp_enqueue_style('popup', get_template_directory_uri() . '/assets/css/popup.css');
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
    
    
    register_post_type( 'advanteges', [
        'label'  => null,
        'labels' => [
            'name'               => 'Преимущества', // основное название для типа записи
            'singular_name'      => 'Преимущество', // название для одной записи этого типа
            'add_new'            => 'Добавить преимущество', // для добавления новой записи
            'add_new_item'       => 'Добавление преимущества', // заголовка у вновь создаваемой записи в админ-панели.
            'edit_item'          => 'Редактирование преимущества', // для редактирования типа записи
            'new_item'           => 'Новое преимущество', // текст новой записи
            'view_item'          => 'Смотреть преимущество', // для просмотра записи этого типа.
            'search_items'       => 'Искать преимущество', // для поиска по этим типам записи
            'not_found'          => 'Не найдено', // если в результате поиска ничего не было найдено
            'not_found_in_trash' => 'Не найдено в корзине', // если не было найдено в корзине
            'parent_item_colon'  => '', // для родителей (у древовидных типов)
            'menu_name'          => 'Преимущества', // название меню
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
        'supports'            => ['title', 'thumbnail', 'editor'], // 'title','editor','author','thumbnail','excerpt','trackbacks','custom-fields','comments','revisions','page-attributes','post-formats'
        'taxonomies'          => [],
        'has_archive'         => true,
        'rewrite'             => true,
        'query_var'           => true,
    ] );
}

add_shortcode('advantages-cards', function () {
    $advantages = get_posts([
        'post_type' => 'advanteges',
        'numberposts' => -1
    ]);
    ob_start();
   ?>
    <div class="advantages_columns">
        <?php foreach ($advantages as $advantage):?>
            <div class="advantage_column">
                <img src="<?=get_the_post_thumbnail_url($advantage)?>" alt="">
                <h3><?=$advantage->post_title?></h3>
                <p><?=$advantage->post_content?></p>
            </div>
        <?php endforeach;?>
    </div>
   <?php
   return ob_get_clean();
});


add_shortcode('clients-cards', function () {
    $clients = $clients = get_posts([
        'post_type' => 'our_clients',
        'numberposts' => -1
    ]);
   
   ob_start();
   ?>
    <div class="clients_logos">
        <?php foreach($clients as $client):?>
            <div class="client_logo">
                <img src="<?=get_the_post_thumbnail_url($client)?>" alt="">
            </div>
        <?php endforeach;?>
    </div>
   <?php
   return ob_get_clean();
});