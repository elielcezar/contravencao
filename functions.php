<?php
/**
 * Bootstrap do tema (identidade da loja em inc/brand.php).
 */

defined( 'ABSPATH' ) || exit;

define( 'CV_VERSION', '0.1.0' );
define( 'CV_DIR', get_template_directory() );
define( 'CV_URI', get_template_directory_uri() );

require CV_DIR . '/inc/helpers.php';
require CV_DIR . '/inc/setup.php';
require CV_DIR . '/inc/enqueue.php';
require CV_DIR . '/inc/menus.php';
require CV_DIR . '/inc/acf.php';
require CV_DIR . '/inc/brand.php';
require CV_DIR . '/inc/dashboard.php';

if ( class_exists( 'WooCommerce' ) ) {
	require CV_DIR . '/inc/woocommerce.php';
	require CV_DIR . '/inc/wishlist.php';
	require CV_DIR . '/inc/product-video.php';
	require CV_DIR . '/inc/share.php';
	require CV_DIR . '/inc/free-shipping.php';
}
