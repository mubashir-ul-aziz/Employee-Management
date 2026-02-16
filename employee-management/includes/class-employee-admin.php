<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Employee_Admin {

    private static $instance = null;

    public static function init() {
        if ( self::$instance === null ) {
            self::$instance = new self();
        }
    }

    public function __construct() {
        add_action( 'admin_menu', [ $this, 'register_menu' ] );
        add_action( 'admin_post_save_employee', [ $this, 'save_employee' ] );
        add_action( 'admin_post_update_employee', [$this, 'update_employee'] );
        add_action( 'admin_init', [ $this, 'handle_delete' ] );
    }

    public function register_menu() {
        add_menu_page(
            'Employees',
            'Employees',
            'manage_options',
            'employees',
            [ $this, 'employee_page' ],
            'dashicons-groups'
        );
        error_log( 'Employee menu registered' );
    }

    public function employee_page() {
        if(isset($_GET['action']) && $_GET['action'] === 'add'){
            include EM_PLUGIN_DIR . 'templates/employee-form.php';
            return;
        }

        if(isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])){
            require_once EM_PLUGIN_DIR . 'includes/class-employee-db.php';
            $employee = Employee_DB::get_by_id(intval($_GET['id']));
            include EM_PLUGIN_DIR . 'templates/employee-form.php';
            return;
        }

        if(isset($_GET['action']) && $_GET['action'] === 'view' && isset($_GET['id'])){
            require_once EM_PLUGIN_DIR . 'includes/class-employee-db.php';
            $employee = Employee_DB::get_by_id( intval($_GET['id']));
            include EM_PLUGIN_DIR . 'templates/employee-view.php';
            return;
        }

        // if(isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])){
        //     $id = intval($_GET['id']);
        //     if (
        //         ! isset($_GET['_wpnonce']) ||
        //         ! wp_verify_nonce( $_GET['_wpnonce'], 'delete_employee_' . $id )
        //     ) {
        //         wp_die( 'Security check failed' );
        //     }
        //     require_once EM_PLUGIN_DIR . 'includes/class-employee-db.php';
        //     Employee_DB::delete( $id);
        //     wp_redirect( admin_url('admin.php?page=employees&deleted=1'));
        //     exit;
        // }

        // if(isset($_GET['deleted'])){
        //     echo '<div class="notice notice-success"><p>Employee deleted successfully.</p></div>';
        // }

        require_once EM_PLUGIN_DIR . 'includes/class-employee-list-table.php';

        $list_table = new Employee_List_Table();
        // $list_table->process_bulk_action();
        $list_table->prepare_items();

        echo '<div class="wrap">';
        echo '<h1 class="wp-heading-inline">Employees</h1>';

        echo '<a href="' . admin_url('admin.php?page=employees&action=add') . '" class="page-title-action">Add New</a>';

        echo '<hr class="wp-header-end">';

            // REQUIRED FORM (without this search will not work)
        echo '<form method="get">';

        // REQUIRED hidden fields
        echo '<input type="hidden" name="page" value="' . esc_attr($_REQUEST['page']) . '" />';

        // SEARCH BOX (THIS IS WHAT YOU ARE MISSING)
        $list_table->search_box( 'Search Employees', 'employee-search' );

        // TABLE
        $list_table->display();

        echo '</form>';
        echo '</div>';

        // echo '<hr class="wp-header-end">';
        // echo '<form method="post">';
        // $list_table->display();
        // echo '</form>';
        // echo '</div>';

    }

    public function save_employee() {

        if ( ! isset( $_POST['_wpnonce'] ) ||
             ! wp_verify_nonce( $_POST['_wpnonce'], 'save_employee' ) ) {
            wp_die( 'Security check failed' );
        }

        $data = [
            'description' => sanitize_textarea_field( $_POST['description'] ),
            'designation' => sanitize_text_field( $_POST['designation'] ),
            'phone'       => sanitize_text_field( $_POST['phone'] ),
            'name'        => sanitize_text_field( $_POST['name'] ),
            'email'       => sanitize_email( $_POST['email'] ),
            'image'       => esc_url_raw( $_POST['image'] ),
        ];
//  echo '<pre>';
//     print_r( $_POST );
//     die;
        require_once EM_PLUGIN_DIR . 'includes/class-employee-db.php';
        Employee_DB::insert( $data );

        wp_redirect( admin_url( 'admin.php?page=employees&success=1' ) );
        exit;
    }

    public function update_employee() {

        if (
            ! isset($_POST['_wpnonce']) ||
            ! wp_verify_nonce( $_POST['_wpnonce'], 'update_employee' )
        ) {
            wp_die('Security check failed');
        }

        $id = intval( $_POST['id'] );

        $data = [
            'name'        => sanitize_text_field($_POST['name']),
            'email'       => sanitize_email($_POST['email']),
            'phone'       => sanitize_text_field($_POST['phone']),
            'designation' => sanitize_text_field($_POST['designation']),
            'image'       => esc_url_raw( $_POST['image'] ),
            'description' => sanitize_textarea_field( $_POST['description'] ),
        ];

        require_once EM_PLUGIN_DIR . 'includes/class-employee-db.php';

        Employee_DB::update( $id, $data );

        wp_redirect( admin_url('admin.php?page=employees&updated=1') );
        exit;
    }

    public function handle_delete(){
        if(
            ! isset( $_GET['page'], $_GET['action'], $_GET['id']) ||
            $_GET['page'] !== 'employees' ||
            $_GET['action'] !== 'delete'
        ){
            return;
        }

        $id = intval( $_GET['id']);
        if(
            ! isset($_GET['_wpnonce']) ||
            ! wp_verify_nonce($_GET['_wpnonce'], 'delete_employee_' . $id)
        ){
            wp_die('Security check failed');
        }
        require_once EM_PLUGIN_DIR . 'includes/class-employee-db.php';
        Employee_DB::delete($id);
        wp_redirect(admin_url('admin.php?page=employees&deleted=1'));
        exit;
    }
}
