<?php 
if ( ! defined( 'WPINC' ) ) { die('Restricted Area!'); }

// Define Theme Constants... 
const THEME_NAME = 'vshoward_marketing';

// Add/Remove functionality baked into theme
const MOBILEDETECT = true;
const WEBFONTLOADER = true; //https://github.com/typekit/webfontloader
const AOS = false;
const SLICK = false;
const FONTAWESOME = false;
    const FONTAWSOMEKIT = 'kit number here';
const GUTTENBERG = true; // disable Guttenberg == true
const WOOSUPPORT = false; // enable for WooComemrce == true

// Define array of usernames that have access to hidden menu items within wp-admin
const VSHADMINS = array('VSHoward');

// Functions file
// -------------------------------------------------------------------------------------------------------------
require_once(get_template_directory() . '/_assets/inc/acf.php');

// Debug -> Check Safari support on iPad.
if (MOBILEDETECT === true) :
    require_once(get_template_directory() . '/_assets/inc/Mobile_Detect.php');
    $detect = new \Detection\MobileDetect;
    $deviceType = ($detect->isMobile() ? ($detect->isTablet() ? 'tablet' : 'phone') : 'computer');
    define ('DEVICE_TYPE', $deviceType);
endif;
// Can also use built in function is_mobile(); 

require_once(get_template_directory() . '/_assets/inc/enqueue.php');
require_once(get_template_directory() . '/_assets/inc/theme-functions.php');
require_once(get_template_directory() . '/_assets/inc/woocommerce.php');
require_once(get_template_directory() . '/_assets/inc/header-scripts.php');
require_once(get_template_directory() . '/_assets/inc/menus.php');
require_once(get_template_directory() . '/_assets/inc/wordpress-overrides.php');
require_once(get_template_directory() . '/_assets/inc/guttenberg.php');
require_once(get_template_directory() . '/_assets/inc/media.php');
require_once(get_template_directory() . '/_assets/template-parts/banner-builder.php');
require_once(get_template_directory() . '/_assets/template-parts/page-builder.php');
//require_once(get_template_directory() . '/_assets/inc/sidebars.php');
//require_once(get_template_directory() . '/_assets/inc/custom-widgets.php');
require_once(get_template_directory() . '/_assets/inc/aos.php');
require_once(get_template_directory() . '/_assets/inc/footer-scripts.php');
require_once(get_template_directory() . '/_assets/inc/branding.php');
require_once(get_template_directory() . '/_assets/inc/default-user.php');

// Custom comment walker.
//require_once(get_template_directory() . '/_assets/inc/class-nw-walker-comment.php');