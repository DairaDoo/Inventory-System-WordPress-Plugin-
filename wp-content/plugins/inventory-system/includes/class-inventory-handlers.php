<?php

class Inventory_Handlers {

    public static function handle_update() {
        if (!isset($_POST['inventory_update_nonce']) || !wp_verify_nonce($_POST['inventory_update_nonce'], 'inventory_update_action')) {
            wp_die('Security check failed (update).');
        }

        global $wpdb;
        $table_name = $wpdb->prefix . "inventory_items";

        $id = intval($_POST['inventory_id']);
        $wpdb->update(
            $table_name,
            [
                'name' => sanitize_text_field($_POST['inventory_name']),
                'quantity' => intval($_POST['inventory_quantity']),
                'price' => floatval($_POST['inventory_price']),
            ],
            ['id' => $id],
            ['%s', '%d', '%f'],
            ['%d']
        );

        wp_safe_redirect(add_query_arg('inventory_msg', 'updated', wp_get_referer()));
        exit;
    }

    public static function handle_delete() {
        if (!isset($_POST['inventory_delete_nonce']) || !wp_verify_nonce($_POST['inventory_delete_nonce'], 'inventory_delete_action')) {
            wp_die('Security check failed (delete).');
        }

        global $wpdb;
        $table_name = $wpdb->prefix . "inventory_items";

        $id = intval($_POST['delete_id']);
        if ($id > 0) {
            $wpdb->delete($table_name, ['id' => $id], ['%d']);
        }

        wp_safe_redirect(add_query_arg('inventory_msg', 'deleted', wp_get_referer()));
        exit;
    }
}
