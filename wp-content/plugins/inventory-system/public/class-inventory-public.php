<?php


class Inventory_Public {

    public function init() {
        add_shortcode('inventory_list', [$this, 'render_inventory_list']);
        add_shortcode('inventory_form', [$this, 'render_inventory_form']);
    }

    public function render_inventory_list() {
        global $wpdb;
        $table_name = $wpdb->prefix . "inventory_items";

        ob_start();

        // Display success/error messages
        if (isset($_GET['inventory_msg'])) {
            $msg = sanitize_text_field($_GET['inventory_msg']);
            if ($msg === 'updated') {
                echo "<p style='color: green; padding: 10px; background: #d4edda; border: 1px solid #c3e6cb; border-radius: 4px;'><b>✓ Item updated successfully!</b></p>";
            } elseif ($msg === 'deleted') {
                echo "<p style='color: green; padding: 10px; background: #d4edda; border: 1px solid #c3e6cb; border-radius: 4px;'><b>✓ Item deleted successfully!</b></p>";
            }
        }

        echo "<h2>Inventory List</h2>";
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>ID</th><th>Name</th><th>Quantity</th><th>Price</th><th>Created</th><th>Actions</th></tr>";

        $items = $wpdb->get_results("SELECT * FROM $table_name");

        foreach ($items as $item) {
            echo "<tr>";
            echo "<td>{$item->id}</td>";
            echo "<td>{$item->name}</td>";
            echo "<td>{$item->quantity}</td>";
            echo "<td>\${$item->price}</td>";
            echo "<td>{$item->created_at}</td>";
            echo "<td>
                <!-- Edit -->
                <a href='" . esc_url(add_query_arg('edit_id', $item->id)) . "'>Edit</a> |

                <!-- Delete -->
                <form method='POST' action='" . esc_url(admin_url('admin-post.php')) . "' style='display:inline;'>
                    " . wp_nonce_field('inventory_delete_action', 'inventory_delete_nonce', true, false) . "
                    <input type='hidden' name='action' value='inventory_delete'>
                    <input type='hidden' name='delete_id' value='" . esc_attr($item->id) . "'>
                    <button type='submit' onclick=\"return confirm('Are you sure?')\">Delete</button>
                </form>
            </td>";
            echo "</tr>";
        }

        echo "</table>";

        // Show edit form if requested
        if (isset($_GET['edit_id'])) {
            $edit_id = intval($_GET['edit_id']);
            $item = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $edit_id));

            if ($item) {
                ?>
                <h3>Edit Item</h3>
                <form method="POST" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                    <?php wp_nonce_field('inventory_update_action', 'inventory_update_nonce'); ?>
                    <input type="hidden" name="action" value="inventory_update">
                    <input type="hidden" name="inventory_id" value="<?php echo esc_attr($item->id); ?>">

                    <p>
                        <label>Item Name:</label><br>
                        <input type="text" name="inventory_name" value="<?php echo esc_attr($item->name); ?>" required>
                    </p>
                    <p>
                        <label>Quantity:</label><br>
                        <input type="number" name="inventory_quantity" value="<?php echo esc_attr($item->quantity); ?>" required>
                    </p>
                    <p>
                        <label>Price:</label><br>
                        <input type="number" step="0.01" name="inventory_price" value="<?php echo esc_attr($item->price); ?>" required>
                    </p>
                    <p>
                        <input type="submit" value="Update Item">
                    </p>
                </form>
                <?php
            }
        }

        return ob_get_clean();
    }

    public function render_inventory_form() {
        ob_start();

        // Handle form submission with nonce verification
        if ($_POST && isset($_POST['inventory_name']) && isset($_POST['inventory_add_nonce'])) {
            if (wp_verify_nonce($_POST['inventory_add_nonce'], 'inventory_add_action')) {
                global $wpdb;
                $table_name = $wpdb->prefix . "inventory_items";

                $result = $wpdb->insert(
                    $table_name,
                    [
                        'name' => sanitize_text_field($_POST['inventory_name']),
                        'quantity' => intval($_POST['inventory_quantity']),
                        'price' => floatval($_POST['inventory_price']),
                    ]
                );

                if ($result) {
                    echo "<p style='color: green;'><b>✓ Item added successfully!</b></p>";
                } else {
                    echo "<p style='color: red;'><b>✗ Error adding item. Please try again.</b></p>";
                }
            } else {
                echo "<p style='color: red;'><b>✗ Security verification failed.</b></p>";
            }
        }

        ?>

        <h3>Add New Item</h3>
        <form method="POST">
            <?php wp_nonce_field('inventory_add_action', 'inventory_add_nonce'); ?>
            <p>
                <label>Item Name:</label><br>
                <input type="text" name="inventory_name" required style="width: 300px; padding: 5px;">
            </p>
            <p>
                <label>Quantity:</label><br>
                <input type="number" name="inventory_quantity" required style="width: 300px; padding: 5px;" min="0">
            </p>
            <p>
                <label>Price:</label><br>
                <input type="number" step="0.01" name="inventory_price" required style="width: 300px; padding: 5px;" min="0">
            </p>
            <p>
                <input type="submit" value="Add Item" style="padding: 8px 20px; background: #0073aa; color: white; border: none; cursor: pointer; border-radius: 3px;">
            </p>
        </form>

        <?php
        return ob_get_clean();
    }
}
