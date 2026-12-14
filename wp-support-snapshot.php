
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
 * Load diagnostic modules.
 */
require_once plugin_dir_path( __FILE__ ) . 'includes/class-wpss-diagnostics.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/class-wpss-compatibility.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/class-wpss-security.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/class-wpss-export.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/class-wpss-summary.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/class-wpss-recommendations.php';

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
 * Load dashboard styles.
 */
function wpss_enqueue_admin_styles( $hook ) {

    if ( 'toplevel_page_wp-support-snapshot' !== $hook ) {
        return;
    }

    wp_enqueue_style(
        'wpss-admin',
        plugin_dir_url( __FILE__ ) . 'assets/css/admin.css',
        array(),
        '1.0.1'
    );
}
add_action( 'admin_enqueue_scripts', 'wpss_enqueue_admin_styles' );


/**
 * Register the secure report export action.
 */
add_action(
    'admin_post_wpss_export_report',
    array( 'WPSS_Export', 'handle_request' )
);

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

    // Calculate diagnostic summary counts.
    $summary = WPSS_Summary::get_counts( $report );

    // Generate recommendations from diagnostic results.
    $recommendations = WPSS_Recommendations::get_recommendations( $report );
    ?>

    <div class="wrap">

        <h1>WP Support Snapshot</h1>

        <p>
            WordPress environment and configuration diagnostic report.
        </p>

        <h2>Diagnostic Summary</h2>

        <table class="widefat striped">
            <tbody>
                <tr>
                    <th>Total Checks</th>
                    <td><?php echo esc_html( $summary['total'] ); ?></td>
                </tr>
                <tr>
                    <th>Good</th>
                    <td><?php echo esc_html( $summary['good'] ); ?></td>
                </tr>
                <tr>
                    <th>Warnings</th>
                    <td><?php echo esc_html( $summary['warning'] ); ?></td>
                </tr>
                <tr>
                    <th>Errors</th>
                    <td><?php echo esc_html( $summary['error'] ); ?></td>
                </tr>
                <tr>
                    <th>Information</th>
                    <td><?php echo esc_html( $summary['info'] ); ?></td>
                </tr>
            </tbody>
        </table>

        <h2>Diagnostic Results</h2>

        <table class="widefat striped">

            <thead>
                <tr>
                    <th>Diagnostic</th>
                    <th>Result</th>
                    <th>Status</th>
                    <th>Details</th>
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

                        <td>
                            <?php
                            echo esc_html(
                                isset( $item['message'] )
                                    ? $item['message']
                                    : 'Informational result.'
                            );
                            ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

        <h2>Recommended Actions</h2>

        <table class="widefat striped">

            <thead>
                <tr>
                    <th>Diagnostic</th>
                    <th>Status</th>
                    <th>Priority</th>
                    <th>Recommended Action</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ( $recommendations as $recommendation ) : ?>

                    <tr>
                        <td>
                            <?php echo esc_html( $recommendation['diagnostic'] ); ?>
                        </td>

                        <td>
                            <?php echo esc_html( ucfirst( $recommendation['status'] ) ); ?>
                        </td>

                        <td>
                            <?php echo esc_html( ucfirst( $recommendation['priority'] ) ); ?>
                        </td>

                        <td>
                            <?php echo esc_html( $recommendation['recommendation'] ); ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

        <hr>

        <h2>Export Diagnostic Report</h2>

        <p>
            Download a JSON report containing the collected diagnostic
            information. Sensitive credentials and arbitrary website
            options are not included.
        </p>

        <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">

            <input
                type="hidden"
                name="action"
                value="wpss_export_report"
            >

            <?php wp_nonce_field( 'wpss_export_report' ); ?>

            <?php submit_button(
                'Download Diagnostic Report',
                'primary',
                'submit',
                false
            ); ?>

        </form>

        <p>
            <em>
                These checks provide configuration indicators and
                do not constitute a complete security audit.
            </em>
        </p>

    </div>

    <?php
}
