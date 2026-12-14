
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
 * Load the diagnostic engine.
 */
require_once plugin_dir_path( __FILE__ ) . 'includes/class-wpss-diagnostics.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/class-wpss-compatibility.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/class-wpss-security.php';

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

    $report = array_merge(
    WPSS_Diagnostics::get_report(),
    WPSS_Compatibility::get_report(),
    WPSS_Security::get_report()
);
    ?>

    <div class="wrap">

        <h1>WP Support Snapshot</h1>

        <p>
            WordPress environment diagnostic report.
        </p>

        <h2>System Diagnostics</h2>

        <table class="widefat striped">

            <thead>
                <tr>
                    <th>Diagnostic</th>
                    <th>Result</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ( $report as $item ) : ?>

                    <tr>
                        <td>
                            <?php echo esc_html( $item['label'] ); ?>
                        </td>

                        <td>
                            <?php echo esc_html( $item['value'] ); ?>
                        </td>

                        <td>
                            <?php echo esc_html( ucfirst( $item['status'] ) ); ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

        <p>
            <em>
                These results are informational and do not constitute
                a complete security audit.
            </em>
        </p>

    </div>

    <?php
}
