<?php
/**
 * Od reči do reči theme bootstrap.
 *
 * @package odrecidoreci
 */

defined( 'ABSPATH' ) || exit;

define( 'ODR_VERSION', '1.0.0' );
define( 'ODR_DIR', get_template_directory() );
define( 'ODR_URI', get_template_directory_uri() );

require ODR_DIR . '/inc/helpers.php';
require ODR_DIR . '/inc/setup.php';
require ODR_DIR . '/inc/assets.php';
require ODR_DIR . '/inc/acf-fields.php';
require ODR_DIR . '/inc/seo.php';
require ODR_DIR . '/inc/google.php';
require ODR_DIR . '/inc/crawl.php';
require ODR_DIR . '/inc/yoast.php';
require ODR_DIR . '/inc/cf7.php';
require ODR_DIR . '/inc/privacy.php';
