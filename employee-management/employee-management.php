<?php
/* 
 Plugin Name:   Employee Management
 Plugin Uri:    https://employee-management.Plugin
 Description:   lorem ipsum
 Version:       1.0.0.0
 Author:        Dev
 Author URI:    #
 Text Domain:   employee-management
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit; 
}

define( 'EM_VERSION', '1.0.0' );
define( 'EM_PLUGIN_FILE', __FILE__ );
define( 'EM_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'EM_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once EM_PLUGIN_DIR . 'includes/class-employee-db.php';
require_once EM_PLUGIN_DIR . 'includes/class-employee-admin.php';
require_once EM_PLUGIN_DIR . 'includes/class-employee-list-table.php';
require_once EM_PLUGIN_DIR . 'includes/functions.php';


final class Employee_Management {

    private static $instance = null;

    public static function instance() {
        if ( self::$instance === null ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->init_hooks();
    }

    private function init_hooks() {
        // Load admin only
        if ( is_admin() ) {
            new Employee_Admin();
        }
    }
}


Employee_Management::instance();

register_activation_hook( __FILE__, function () {
    require_once EM_PLUGIN_DIR . 'includes/class-employee-db.php';
    Employee_DB::create_table();
});


add_action( 'admin_enqueue_scripts', function () {
    wp_enqueue_media();
    wp_enqueue_script(
        'employee-admin-js',
        EM_PLUGIN_URL . 'assets/js/admin-script.js',
        ['jquery'],
        null,
        true
    );

    wp_enqueue_style(
        'employee-admin-css',
        EM_PLUGIN_URL . 'assets/css/admin-style.css',
        array(),
        '1.0.0'
    );
});


