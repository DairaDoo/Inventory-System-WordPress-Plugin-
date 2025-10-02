<?php
/**
 * Plugin Name: Inventory System
 * Description: A custom inventory management system for products.
 * Version: 1.0.0
 * Author: Dairan S. De Jesús
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Prevent direct access
}

// Include plugin core files
require_once plugin_dir_path(__FILE__) . 'includes/class-inventory-system.php';

// Initialize the plugin
function run_inventory_system() {
    $plugin = new Inventory_System();
    $plugin->run();
}
run_inventory_system();

// Hook para crear tabla al activar el plugin
register_activation_hook(__FILE__, 'inventory_system_install');

function inventory_system_install() {
    global $wpdb;

    $table_name = $wpdb->prefix . "inventory_items";
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        name varchar(255) NOT NULL,
        quantity int NOT NULL DEFAULT 0,
        price decimal(10,2) NOT NULL DEFAULT 0.00,
        created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
        PRIMARY KEY  (id)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}
