# Inventory System Plugin - Full CRUD Functionality

## Overview
A complete WordPress plugin with full CRUD (Create, Read, Update, Delete) functionality for managing inventory items.

## What Was Fixed

### 1. **Shortcode Registration Issue**
- **Problem**: The public class was only loading when `!is_admin()`, causing shortcodes not to register properly.
- **Solution**: Changed to always load the public class and register shortcodes on the `init` hook.

### 2. **Duplicate Action Hooks**
- **Problem**: Action hooks were registered in multiple places causing conflicts.
- **Solution**: Consolidated all hook registrations in `class-inventory-system.php`.

### 3. **Security Improvements**
- Added WordPress nonce verification to all forms (Create, Update, Delete)
- Proper data sanitization using `sanitize_text_field()`, `intval()`, and `floatval()`
- Added CSRF protection for all operations

### 4. **User Feedback**
- Added success/error messages for all operations
- Visual feedback with color-coded messages (green for success, red for errors)
- Confirmation dialog for delete operations

## Features

### ✅ Create (Add Items)
- Add new inventory items with name, quantity, and price
- Form validation (required fields, min values)
- Security: Nonce verification
- Success/error messages

### ✅ Read (View Items)
- Display all inventory items in a table
- Shows ID, Name, Quantity, Price, and Creation Date
- Clean table layout with proper formatting

### ✅ Update (Edit Items)
- Click "Edit" next to any item to modify it
- Pre-filled form with current values
- Security: Nonce verification
- Success message after update

### ✅ Delete (Remove Items)
- Click "Delete" with confirmation dialog
- Security: Nonce verification
- Success message after deletion

## How to Use

### Installation

There are two common ways to run this plugin locally. Choose one depending on your workflow.

Option A — Manual plugin install (simple)
1. Copy the plugin folder to your WordPress installation: `wp-content/plugins/inventory-system/`.
2. In your browser open the WordPress admin area (usually `http://localhost/wp-admin/` — replace the host/port with your site URL if different).
3. Go to Plugins and activate "Inventory System".
4. The plugin will create its database table automatically on activation.

Option B — Docker (full environment)
1. If you prefer running a full WordPress stack with Docker, start the environment with your `docker-compose.yml`:

```
docker compose up -d
```

2. Open the WordPress site in your browser at the address and port configured in your compose file (for example `http://localhost:8080/`).
   - Do not navigate to `/wp-content/` directly — open the site root (for example `http://localhost:8080/`) and use the admin panel at `/wp-admin/` to activate the plugin.
3. Create or log in to an admin account, then go to Plugins and activate "Inventory System".
4. The plugin will create its database table automatically on activation.

Notes
- If your Docker compose maps a different port than `8080`, use that port instead.
- Either method works; use Manual install for quick testing, and Docker if you want a reproducible environment (database, PHP, web server bundled).

### Using Shortcodes

#### Display Inventory List
```
[inventory_list]
```
This shows:
- All inventory items in a table
- Edit and Delete buttons for each item
- Edit form when clicking Edit
- Success messages for updates/deletes

#### Display Add Item Form
```
[inventory_form]
```
This shows:
- Form to add new inventory items
- Input fields for Name, Quantity, and Price
- Success/error messages after submission

### Example Page Setup
Create a WordPress page with both shortcodes:

```
<h1>Inventory Management</h1>

[inventory_form]

[inventory_list]
```

## File Structure

```
wp-content/plugins/inventory-system/
├── inventory-system.php                 # Main plugin file
├── includes/
│   ├── class-inventory-system.php      # Core system class
│   └── class-inventory-handlers.php    # CRUD handlers (Update/Delete)
├── public/
│   └── class-inventory-public.php      # Frontend functionality & shortcodes
├── admin/
│   └── class-inventory-admin.php       # Admin functionality
└── README.md                           # This file
```

## Database Table

Table name: `wp_inventory_items` (prefix may vary)

Columns:
- `id` - Unique identifier (auto-increment)
- `name` - Item name (varchar 255)
- `quantity` - Stock quantity (integer)
- `price` - Item price (decimal 10,2)
- `created_at` - Creation timestamp (datetime)

## Security Features

1. **Nonce Verification**: All forms use WordPress nonces to prevent CSRF attacks
2. **Data Sanitization**: All user inputs are sanitized before database operations
3. **Prepared Statements**: Using `$wpdb->prepare()` for safe database queries
4. **Capability Checks**: Operations can be restricted to logged-in users if needed

## Troubleshooting

### Shortcodes not working
- Ensure the plugin is activated
- Clear your WordPress cache
- Check that you're using the correct shortcode names

### Database errors
- Verify the table was created during activation
- Check database credentials in `wp-config.php`
- Try deactivating and reactivating the plugin

### IDE Errors (Intelephense)
- The red underlines in VSCode are usually IDE warnings
- They don't affect functionality when running inside WordPress
- Consider adding a `phpstub` or enabling the WordPress stubs for your IDE to reduce warnings

## Notes for Developers

- The plugin uses WordPress hooks and filters
- All CRUD operations are properly sanitized and validated
- The code follows WordPress coding standards
- Public access is enabled via `admin_post_nopriv_` hooks
- You can customize styling by adding CSS to your theme or enqueue a stylesheet from the plugin

## Support

For issues or questions:
1. Check the WordPress debug log (`wp-content/debug.log` if WP_DEBUG and WP_DEBUG_LOG are enabled)
2. Verify all files are in the correct locations
3. Ensure proper file permissions for the web server user
4. Check the browser console for JavaScript errors

## Version
1.0.0 - Full CRUD functionality with security improvements
