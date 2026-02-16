<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! class_exists( 'WP_List_Table' ) ) {
    require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';
}

class Employee_List_Table extends WP_List_Table {

    public function __construct() {
        parent::__construct( [
            'singular' => 'employee',
            'plural'   => 'employees',
            'ajax'     => false,
        ] );
    }

    /**
     * Table columns
     */
    public function get_columns() {
        return [
            'cb'            => '<input type="checkbox" />',
            'id'            => 'ID',
            'name'          => 'Name',
            'image'         => 'Image',
            'email'         => 'Email',
            'phone'         => 'Phone',
            'designation'   => 'Designation',
            'description'   => 'Description',
            'created_at'    => 'Created'
        ];
    }

    /**
     * Default column output
     */
    protected function column_name($item){
        $edit_url = admin_url(
            'admin.php?page=employees&action=edit&id=' . $item['id']
        );
        $delete_url = wp_nonce_url(
            admin_url('admin.php?page=employees&action=delete&id=' . $item['id']),
            'delete_employee_' . $item['id']
        );
        $view_url = admin_url('admin.php?page=employees&action=view&id=' . $item['id']);
        $actions = [
            'view'  => '<a href="' . esc_url($view_url) . '">View</a>',
            'edit'  => '<a href="' . esc_url($edit_url) . '">Edit</a>',
            'delete'=> '<a href="' . esc_url($delete_url) . '" 
                        onclick="return confirm(\'Are you sure you want to delete this employee?\')">
                        Delete
                        </a>',
        ];
        return sprintf(
            '%1$s %2$s',
            esc_html( $item['name'] ),
            $this->row_actions( $actions )
        );
    }

    protected function column_image( $item ) {
        if ( empty( $item['image'] ) ) {
            return '—';
        }

        return '<img src="' . esc_url( $item['image'] ) . '" width="80" />';
    }

    protected function column_default( $item, $column_name ) {
        return $item[ $column_name ] ?? '';
    }

    /**
     * Prepare table data
     */
    public function prepare_items() {

        $this->process_bulk_action();

        require_once EM_PLUGIN_DIR . 'includes/class-employee-db.php';
        
        $per_page = (int) get_option( 'posts_per_page' );

        $current_page = $this->get_pagenum();

        $offset = ( $current_page - 1 ) * $per_page;

        $search = isset($_REQUEST['s']) ? sanitize_text_field($_REQUEST['s']) : '';

        $this->items = Employee_DB::get_paginated(
            $per_page,
            $offset,
            $search
        );

        // Get total items count (search aware)
        if ( ! empty( $search ) ) {
            $total_items = Employee_DB::count_search( $search );
        } else {
            $total_items = Employee_DB::count_all();
        }

        $this->set_pagination_args( [
            'total_items' => $total_items,
            'per_page'    => $per_page,
            'total_pages' => ceil( $total_items / $per_page ),
        ] );

        $columns  = $this->get_columns();
        $hidden   = [];
        $sortable = [];

        $this->_column_headers = [ $columns, $hidden, $sortable ];
    }

    /**
     * Add checkbox column
     */
    protected function column_cb($item){
        return sprintf(
            '<input type="checkbox" name="employee[]" value="%s" />',
            $item['id']
        );
    }

    /**
     * Bulk actions
     */
    public function get_bulk_actions(){
        return [
            'delete' => 'Delete'
        ];
    }

    /**
     * Process bulk actions
     */
    public function process_bulk_action(){
        if('delete' === $this->current_action()){
            if( isset($_POST['employee']) && is_array($_POST['employee'])){
                require_once EM_PLUGIN_DIR . 'includes/class-employee-db.php';
                foreach ($_POST['employee'] as $id){
                    Employee_DB::delete(intval($id));
                }
            }
        }
    }
}
