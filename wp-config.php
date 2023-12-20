<?php
/**
 * Основные параметры WordPress.
 *
 * Скрипт для создания wp-config.php использует этот файл в процессе установки.
 * Необязательно использовать веб-интерфейс, можно скопировать файл в "wp-config.php"
 * и заполнить значения вручную.
 *
 * Этот файл содержит следующие параметры:
 *
 * * Настройки базы данных
 * * Секретные ключи
 * * Префикс таблиц базы данных
 * * ABSPATH
 *
 * @link https://ru.wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Параметры базы данных: Эту информацию можно получить у вашего хостинг-провайдера ** //
/** Имя базы данных для WordPress */
define( 'DB_NAME', 'vivid' );

/** Имя пользователя базы данных */
define( 'DB_USER', 'myuser' );

/** Пароль к базе данных */
define( 'DB_PASSWORD', 'mypass' );

/** Имя сервера базы данных */
define( 'DB_HOST', 'localhost' );

/** Кодировка базы данных для создания таблиц. */
define( 'DB_CHARSET', 'utf8mb4' );

/** Схема сопоставления. Не меняйте, если не уверены. */
define( 'DB_COLLATE', '' );

/**#@+
 * Уникальные ключи и соли для аутентификации.
 *
 * Смените значение каждой константы на уникальную фразу. Можно сгенерировать их с помощью
 * {@link https://api.wordpress.org/secret-key/1.1/salt/ сервиса ключей на WordPress.org}.
 *
 * Можно изменить их, чтобы сделать существующие файлы cookies недействительными.
 * Пользователям потребуется авторизоваться снова.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         '$!hGITy2qWH$)M%6^%M`,0diWhD>o~UZL1<1!Pk(kK}M3EgG|SGW,] )#+^G{i-L' );
define( 'SECURE_AUTH_KEY',  '3Hb*nC%V%08|6kx9*1YEsTtU%7CC);x;?R_0=W|m@/)?&Q)TbwKU6|mPw3,={0[~' );
define( 'LOGGED_IN_KEY',    'eVuHz#I;8lob@@[wA=5ft^X]q5!9nwdg]vn7c|A9y|bE:pc/yg(8;#8LAxCyUK~%' );
define( 'NONCE_KEY',        'gZ>:+FUE,y?wWP<nBR;Pioj281uE}oe]$@FMhRuU^ mCw`DDgt7sqqDlj7J;(kV1' );
define( 'AUTH_SALT',        'fLI/#H#pV]fU3=(oA02F!d>E?,fSMV`Wn,)0y=&Y7B-?ugRfc$VI-yI4!3)ChhNq' );
define( 'SECURE_AUTH_SALT', 'o-/|<?vX&V3DxF5=2_[yRSdzevb?J,Q^L!T+S;v>tAj3]jW`nJAl@txm{O:<Ff,^' );
define( 'LOGGED_IN_SALT',   ';vsVmE/n3^C$B)WY4%ka&fNqTaY,{lz:n*1@A$t:1t&{~z{CtX6qD2?E0VMX9=M,' );
define( 'NONCE_SALT',       '4Fk_4}~E!YZ$bV#P{[$Bys(Y4q5*.@l,~INlaa68@H>oz}T2x0<g GeX.M2MS2&m' );

/**#@-*/

/**
 * Префикс таблиц в базе данных WordPress.
 *
 * Можно установить несколько сайтов в одну базу данных, если использовать
 * разные префиксы. Пожалуйста, указывайте только цифры, буквы и знак подчеркивания.
 */
$table_prefix = 'wp_';

/**
 * Для разработчиков: Режим отладки WordPress.
 *
 * Измените это значение на true, чтобы включить отображение уведомлений при разработке.
 * Разработчикам плагинов и тем настоятельно рекомендуется использовать WP_DEBUG
 * в своём рабочем окружении.
 *
 * Информацию о других отладочных константах можно найти в документации.
 *
 * @link https://ru.wordpress.org/support/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false );

/* Произвольные значения добавляйте между этой строкой и надписью "дальше не редактируем". */



/* Это всё, дальше не редактируем. Успехов! */

/** Абсолютный путь к директории WordPress. */
if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', __DIR__ . '/' );
}

/** Инициализирует переменные WordPress и подключает файлы. */
require_once ABSPATH . 'wp-settings.php';
