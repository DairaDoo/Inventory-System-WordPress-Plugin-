<?php

class Inventory_Admin {

    public function init() {
        add_action('admin_menu', [$this, 'add_admin_menu']);
    }

    public function add_admin_menu() {
        add_menu_page(
            'Inventory System',
            'Inventory',
            'manage_options',
            'inventory-system',
            [$this, 'render_admin_page'],
            'dashicons-archive',
            6
        );
    }

    public function render_admin_page() {
        echo '<div class="wrap"><h1>Inventory System</h1>';
        echo '<p>Here you can manage your inventory.</p></div>';
    }
}
