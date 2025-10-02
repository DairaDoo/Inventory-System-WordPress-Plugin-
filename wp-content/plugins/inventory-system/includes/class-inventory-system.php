<?php

class Inventory_System {

    public function run() {
        // Load admin functionality
        if ( is_admin() ) {
            require_once plugin_dir_path(__FILE__) . '../admin/class-inventory-admin.php';
            $admin = new Inventory_Admin();
            $admin->init();
        }

        // Always load public functionality (for shortcodes on frontend)
        require_once plugin_dir_path(__FILE__) . '../public/class-inventory-public.php';
        add_action('init', array($this, 'init_public'));
    }

    public function init_public() {
        // Load handlers
        require_once plugin_dir_path(__FILE__) . 'class-inventory-handlers.php';

        $public = new Inventory_Public();
        $public->init();

        // Hooks for logged-in users
        add_action('admin_post_inventory_update', ['Inventory_Handlers', 'handle_update']);
        add_action('admin_post_inventory_delete', ['Inventory_Handlers', 'handle_delete']);

        // Hooks for non-logged-in users (if you want to allow public access)
        add_action('admin_post_nopriv_inventory_update', ['Inventory_Handlers', 'handle_update']);
        add_action('admin_post_nopriv_inventory_delete', ['Inventory_Handlers', 'handle_delete']);
    }
}
