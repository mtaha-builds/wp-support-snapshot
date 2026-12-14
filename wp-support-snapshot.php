
<?php
/**
 * Plugin Name: WP Support Snapshot
 * Description: Privacy-first WordPress diagnostic reports for developers.
 * Version: 1.0.1
 * Author: Muhammad Taha
 * License: GPL-3.0-or-later
 * Text Domain: wp-support-snapshot
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Get active plugins, including network-activated plugins.
 */
function wpss_get_active_plugins() {
    $active_plugins = (array) get_option( 'active_plugins', array() );

    if ( is_multisite() ) {
        $network_plugins = (array) get_site_option(
            'active_sitewide_plugins',
            array()
        );

        $active_plugins = array_merge(
            $active_plugins,
            array_keys( $network_plugins )
        );
    }

    return array_unique( $active_plugins );
}

/**
 * Register the admin menu.
 */
function wpss_register_admin_menu() {
    add_menu_page(
        'WP Support Snapshot',
        'Support Snapshot',
        'manage_options',
        'wp-support-snapshot',
        'wpss_render_dashboard',
        'dashicons-clipboard',
        80
    );
}
add_action( 'admin_menu', 'wpss_register_admin_menu' );

/**
 * Render the diagnostic dashboard.
 */
function wpss_render_dashboard() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    require_once ABSPATH . 'wp-admin/includes/plugin.php';

    $theme          = wp_get_theme();
    $plugins        = get_plugins();
    $active_plugins = wpss_get_active_plugins();
    ?>

    <div class="wrap">
        <h1>WP Support Snapshot</h1>

        <p>
            Basic website diagnostics for WordPress administrators.
        </p>

        <h2>WordPress Environment</h2>

        <table class="widefat striped">
            <tbody>
                <tr>
                    <th>WordPress Version</th>
                    <td><?php echo esc_html( get_bloginfo( 'version' ) ); ?></td>
                </tr>

                <tr>
                    <th>PHP Version</th>
                    <td><?php echo esc_html( PHP_VERSION ); ?></td>
                </tr>

                <tr>
                    <th>Active Theme</th>
                    <td><?php echo esc_html( $theme->get( 'Name' ) ?: 'Unknown' ); ?></td>
                </tr>

                <tr>
                    <th>Theme Version</th>
                    <td><?php echo esc_html( $theme->get( 'Version' ) ?: 'Unknown' ); ?></td>
                </tr>

                <tr>
                    <th>Active Plugins</th>
                    <td><?php echo esc_html( count( $active_plugins ) ); ?></td>
                </tr>
            </tbody>
        </table>

        <h2>Installed Plugins</h2>

        <table class="widefat striped">
            <thead>
                <tr>
                    <th>Plugin</th>
                    <th>Version</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ( $plugins as $plugin_file => $plugin_data ) : ?>
                    <tr>
                        <td>
                            <?php echo esc_html( $plugin_data['Name'] ?? 'Unknown' ); ?>
                        </td>

                        <td>
                            <?php echo esc_html( $plugin_data['Version'] ?? 'Unknown' ); ?>
                        </td>

                        <td>
                            <?php
                            echo esc_html(
                                in_array( $plugin_file, $active_plugins, true )
                                    ? 'Active'
                                    : 'Inactive'
                            );
                            ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php
}
