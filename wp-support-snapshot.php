
<?php
/**
 * Plugin Name: WP Support Snapshot
 * Description: Privacy-conscious WordPress diagnostic reports for developers.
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
require_once plugin_dir_path( __FILE__ ) . 'includes/class-wpss-health-score.php';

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
 *
 * @param string $hook Current admin page hook.
 */
function wpss_enqueue_admin_styles( $hook ) {

    if ( 'toplevel_page_wp-support-snapshot' !== $hook ) {
        return;
    }

    $plugin_data = get_file_data(
        __FILE__,
        array( 'Version' => 'Version' )
    );

    wp_enqueue_style(
        'wpss-admin',
        plugin_dir_url( __FILE__ ) . 'assets/css/admin.css',
        array(),
        $plugin_data['Version']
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

    $summary = WPSS_Summary::get_counts( $report );

    $recommendations = WPSS_Recommendations::get_recommendations( $report );

    $health_score = WPSS_Health_Score::calculate( $report );

    if (
        ! is_array( $health_score )
        || ! isset( $health_score['score'], $health_score['rating'] )
    ) {
        $health_score = array(
            'score'  => 0,
            'rating' => 'Unavailable',
        );
    }

    $score = max( 0, min( 100, absint( $health_score['score'] ) ) );
    ?>

    <div class="wrap wpss-dashboard">

        <div class="wpss-header">
            <div>
                <h1>WP Support Snapshot</h1>
                <p>
                    WordPress environment health and diagnostic overview.
                </p>
            </div>
        </div>

        <div class="wpss-health-score">
            <div class="wpss-health-score-content">

                <span class="wpss-health-score-label">
                    Configuration Score
                </span>

                <div class="wpss-health-score-value">
                    <?php echo esc_html( $score ); ?>
                    <span>/ 100</span>
                </div>

                <span class="wpss-health-score-rating">
                    <?php echo esc_html( $health_score['rating'] ); ?>
                </span>

                <div
                    class="wpss-health-score-bar"
                    role="progressbar"
                    aria-label="Configuration score"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    aria-valuenow="<?php echo esc_attr( $score ); ?>"
                >
                    <div
                        class="wpss-health-score-progress"
                        style="width: <?php echo esc_attr( $score ); ?>%;"
                    ></div>
                </div>

                <p class="description">
                    This is an indicative configuration score, not a complete
                    security assessment.
                </p>

            </div>
        </div>

        <h2>Site Overview</h2>

        <div class="wpss-summary-grid">

            <div class="wpss-summary-card">
                <h3>Total Checks</h3>
                <p class="wpss-summary-number">
                    <?php echo esc_html( $summary['total'] ); ?>
                </p>
            </div>

            <div class="wpss-summary-card">
                <h3>Good</h3>
                <p class="wpss-summary-number">
                    <?php echo esc_html( $summary['good'] ); ?>
                </p>
            </div>

            <div class="wpss-summary-card">
                <h3>Warnings</h3>
                <p class="wpss-summary-number">
                    <?php echo esc_html( $summary['warning'] ); ?>
                </p>
            </div>

            <div class="wpss-summary-card">
                <h3>Errors</h3>
                <p class="wpss-summary-number">
                    <?php echo esc_html( $summary['error'] ); ?>
                </p>
            </div>

            <div class="wpss-summary-card">
                <h3>Information</h3>
                <p class="wpss-summary-number">
                    <?php echo esc_html( $summary['info'] ); ?>
                </p>
            </div>

        </div>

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

                    <?php
                    if (
                        ! is_array( $item )
                        || ! isset( $item['label'], $item['value'], $item['status'] )
                    ) {
                        continue;
                    }

                    $label  = is_scalar( $item['label'] ) ? (string) $item['label'] : 'Unknown';
                    $value  = is_scalar( $item['value'] ) ? (string) $item['value'] : 'Unknown';
                    $status = is_string( $item['status'] ) ? $item['status'] : 'info';

                    if ( ! in_array( $status, array( 'good', 'warning', 'error', 'info' ), true ) ) {
                        $status = 'info';
                    }

                    $status_class = 'wpss-status-' . $status;

                    $message = isset( $item['message'] ) && is_scalar( $item['message'] )
                        ? (string) $item['message']
                        : 'Informational result.';
                    ?>

                    <tr>
                        <td><?php echo esc_html( $label ); ?></td>

                        <td><?php echo esc_html( $value ); ?></td>

                        <td>
                            <span class="wpss-status <?php echo esc_attr( $status_class ); ?>">
                                <?php echo esc_html( ucfirst( $status ) ); ?>
                            </span>
                        </td>

                        <td><?php echo esc_html( $message ); ?></td>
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

                <?php if ( empty( $recommendations ) ) : ?>

                    <tr>
                        <td colspan="4">
                            No recommended actions at this time.
                        </td>
                    </tr>

                <?php else : ?>

                    <?php foreach ( $recommendations as $recommendation ) : ?>

                        <?php
                        if (
                            ! is_array( $recommendation )
                            || ! isset(
                                $recommendation['diagnostic'],
                                $recommendation['status'],
                                $recommendation['priority'],
                                $recommendation['recommendation']
                            )
                        ) {
                            continue;
                        }

                        $priority = is_string( $recommendation['priority'] )
                            ? $recommendation['priority']
                            : 'low';

                        $priority_class = in_array( $priority, array( 'high', 'medium', 'low' ), true )
                            ? 'wpss-priority-' . $priority
                            : 'wpss-priority-low';
                        ?>

                        <tr>
                            <td>
                                <?php echo esc_html( $recommendation['diagnostic'] ); ?>
                            </td>

                            <td>
                                <?php echo esc_html( ucfirst( $recommendation['status'] ) ); ?>
                            </td>

                            <td>
                                <span class="wpss-priority <?php echo esc_attr( $priority_class ); ?>">
                                    <?php echo esc_html( ucfirst( $priority ) ); ?>
                                </span>
                            </td>

                            <td>
                                <?php echo esc_html( $recommendation['recommendation'] ); ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>

        <div class="wpss-export-panel">

            <h2>Export Diagnostic Report</h2>

            <p>
                Download a JSON report containing collected diagnostic
                information. Review the report before sharing it.
            </p>

            <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">

                <input
                    type="hidden"
                    name="action"
                    value="wpss_export_report"
                >

                <?php wp_nonce_field( 'wpss_export_report' ); ?>

                <?php
                submit_button(
                    'Download Diagnostic Report',
                    'primary',
                    'submit',
                    false
                );
                ?>

            </form>

        </div>

        <p class="description">
            These checks provide configuration indicators and do not
            constitute a complete security audit.
        </p>

    </div>

    <?php
}
