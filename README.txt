=== Custom Meta Field ===
Contributors: rathimegha
Tags: custom-fields, meta-box, post-meta, custom-post-type, wordpress-fields
Requires at least: 4.6
Tested up to: 7.2
Stable tag: 1.0.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Easily create and manage custom fields for WordPress posts, pages, and custom post types with a simple admin interface.

== Description ==

Custom Meta Field is a simple and developer-friendly WordPress plugin that allows you to create and manage custom meta fields for posts, pages, and custom post types.

Add additional information to your WordPress content using a user-friendly admin interface without manually creating meta boxes for every post type.

Whether you are building a custom WordPress website, managing dynamic content, or developing custom post types, Custom Meta Field helps you organize and manage additional content efficiently.

= Features =

* **Custom Meta Fields:** Create and manage custom fields for posts, pages, and custom post types.
* **Multiple Field Types:** Add text, textarea, and image fields.
* **Easy Administration:** Manage custom meta fields through the WordPress admin dashboard.
* **Flexible Content Management:** Store additional information alongside your WordPress content.
* **Frontend Access:** Retrieve saved custom field values using WordPress post meta functions.
* **Developer Friendly:** Customize and extend functionality using available hooks and filters.

= How to Use =

1. Install and activate the Custom Meta Field plugin.
2. Navigate to Settings > Custom Meta Fields.
3. Select the post type where you want to add custom fields.
4. Configure your custom meta fields.
5. Edit or create a post, page, or custom post type entry.
6. Add values to the available custom fields.
7. Save or update your content.

= Retrieve Custom Meta Fields =

You can retrieve the saved custom meta field data using WordPress's built-in get_post_meta() function.

Example:

    $custom_mfs = get_post_meta( get_the_ID(), 'custom_mfs', true );

    if ( ! empty( $custom_mfs ) ) {
        echo '<pre>';
        print_r( $custom_mfs );
        echo '</pre>';
    }

Note: The returned data structure depends on the configured custom fields. The example above is useful for inspecting the saved values during development.

== Frequently Asked Questions ==

= What is Custom Meta Field? =

Custom Meta Field is a WordPress plugin that allows you to create and manage additional fields for posts, pages, and custom post types.

= Which field types are supported? =

The plugin currently supports text, textarea, and image fields.

= Can I use custom fields with custom post types? =

Yes. You can configure custom meta fields for custom post types as well as standard posts and pages.

= How do I create a custom meta field? =

Navigate to Settings > Custom Meta Fields in your WordPress admin dashboard. Select the desired post type and configure your custom fields.

= Can I retrieve custom field values on the frontend? =

Yes. You can retrieve saved custom field values using WordPress's get_post_meta() function.

= Does this plugin require coding knowledge? =

No. You can create and manage custom meta fields through the WordPress admin interface. Developers can also retrieve the saved values using PHP.

== Installation ==

1. Upload the plugin files to the /wp-content/plugins/custom-meta-field directory, or install the plugin directly through the WordPress Plugins screen.
2. Activate the plugin through the Plugins screen in WordPress.
3. Navigate to Settings > Custom Meta Fields.
4. Configure your custom fields and start adding additional content to your posts, pages, and custom post types.

== Screenshots ==

1. Custom Meta Field - Settings
2. Custom Meta Field - Custom post type page

== Changelog ==

= 1.0.2 =
* Current stable release.

= 1.0.1 =
* Verified compatibility with WordPress 6.7.x.

= 1.0.0 =
* Initial release.

== Upgrade Notice ==

= 1.0.2 =
* Current stable release of Custom Meta Field.