<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Employee_DB {

    private static $table_name;

    /**
    * Initialize table name
    */
    private static function init() {
        global $wpdb;
        self::$table_name = $wpdb->prefix . 'employees';
    }

    /**
    * Create table on plugin activation
    */
    public static function create_table() {
        global $wpdb;

        self::init();

        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE IF NOT EXISTS " . self::$table_name . " (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            name varchar(255) NOT NULL,
            email varchar(100) NOT NULL,
            phone varchar(50),
            designation varchar(100),
            image VARCHAR(255),
            description TEXT,
            created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            PRIMARY KEY (id)
        ) $charset_collate;";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta( $sql );
    }

    /**
    * INSERT employee
    */
    public static function insert( $data ) {
        global $wpdb;
        self::init();
        $wpdb->insert(
            self::$table_name,
            [
                'name'        => sanitize_text_field( $data['name'] ),
                'email'       => sanitize_email( $data['email'] ),
                'phone'       => $data['phone'],
                'designation' => sanitize_text_field( $data['designation'] ),
                'image'       => esc_url_raw( $data['image'] ),
                'description' => sanitize_textarea_field( $data['description'] ),
            ],
            [ '%s', '%s', '%s', '%s', '%s', '%s' ]
        );
        return $wpdb->insert_id;
    }

    /**
    * GET all employees
    */
    public static function get_all() {
        global $wpdb;

        self::init();

        return $wpdb->get_results(
            "SELECT * FROM " . self::$table_name . " ORDER BY id DESC",
            ARRAY_A
        );
    }

    /**
    * Get single employee by ID
    */
    public static function get_by_id( $id ) {
        global $wpdb;

        self::init();

        return $wpdb->get_row(
            $wpdb->prepare(
                "SELECT * FROM " . self::$table_name . " WHERE id = %d",
                $id
            ),
            ARRAY_A
        );
    }

    /**
    * UPDATE employee
    */
    public static function update($id, $data){
        global $wpdb;
        self::init();
    //     echo '<pre>';
    // echo 'ID: ';
    // print_r( $id );
    // echo "\nDATA:\n";
    // print_r( $data );
    // print_r( $data['image'] );
    // echo '</pre>';
    // die;
        return $wpdb->update(
            self::$table_name,
            [
                'name'        => $data['name'],
                'image'       => esc_url_raw( $data['image'] ),
                'email'       => $data['email'],
                'phone'       => $data['phone'],
                'designation' => $data['designation'],
                'description' => sanitize_textarea_field( $data['description'] ),
            ],
            [ 'id' => $id ],
            [ '%s', '%s', '%s', '%s', '%s', '%s', ],
            [ '%d' ]
        );
    }

    /**
    * Get total employees count
    */
    public static function count_all() {
        global $wpdb;

        self::init();

        return (int) $wpdb->get_var(
            "SELECT COUNT(*) FROM " . self::$table_name
        );
    }

    /**
    * Get employees with pagination
    */
    public static function get_paginated( $per_page, $offset, $search = '' ) {
        global $wpdb;

        self::init();

        if ( ! empty( $search ) ) {

            $like = '%' . $wpdb->esc_like( $search ) . '%';

            return $wpdb->get_results(
                $wpdb->prepare(
                    "SELECT * FROM " . self::$table_name . "
                    WHERE name LIKE %s OR email LIKE %s OR designation LIKE %s
                    ORDER BY id DESC
                    LIMIT %d OFFSET %d",
                    $like, $like, $like, $per_page, $offset
                ),
                ARRAY_A
            );
        }

        return $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM " . self::$table_name . "
                ORDER BY id DESC
                LIMIT %d OFFSET %d",
                $per_page,
                $offset
            ),
            ARRAY_A
        );
    }
    /**
    * Count employees with search
    */
    public static function count_search( $search ) {
        global $wpdb;

        self::init();

        $like = '%' . $wpdb->esc_like( $search ) . '%';

        return (int) $wpdb->get_var(
            $wpdb->prepare(
                "SELECT COUNT(*) FROM " . self::$table_name . "
                WHERE name LIKE %s OR email LIKE %s OR designation LIKE %s",
                $like, $like, $like
            )
        );
    }

    /**
    * DELETE employee
    */
    public static function delete( $id ) {
        global $wpdb;

        self::init();

        return $wpdb->delete(
            self::$table_name,
            [ 'id' => $id ],
            [ '%d' ]
        );
    }
}


