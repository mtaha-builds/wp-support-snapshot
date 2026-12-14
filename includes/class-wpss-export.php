
<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Generates privacy-conscious diagnostic JSON reports.
 */
class WPSS_Export {

    /**
     * Handle a diagnostic report download.
     */
    public static function handle_request() {

        // Only administrators can export diagnostic reports.
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( 'You are not allowed to export this report.' );
        }

        // Verify that the export request came from the WordPress admin.
        check_admin_referer( 'wpss_export_report' );

        $report = array_merge(
            WPSS_Diagnostics::get_report(),
            WPSS_Compatibility::get_report(),
            WPSS_Security::get_report()
        );

        if ( ! is_array( $report ) ) {
            wp_die( 'Unable to retrieve diagnostic information.' );
        }

        $safe_report = array();

        foreach ( $report as $item ) {

            // Ignore malformed diagnostic entries.
            if ( ! is_array( $item ) ) {
                continue;
            }

            if (
                ! isset( $item['label'], $item['value'], $item['status'] )
                || ! is_scalar( $item['label'] )
                || ! is_scalar( $item['value'] )
                || ! is_scalar( $item['status'] )
            ) {
                continue;
            }

            $status = sanitize_key( (string) $item['status'] );

            // Only allow recognized diagnostic statuses.
            if ( ! in_array(
                $status,
                array( 'info', 'good', 'warning', 'error' ),
                true
            ) ) {
                $status = 'info';
            }

            $safe_report[] = array(
                'label'   => sanitize_text_field( (string) $item['label'] ),
                'value'   => sanitize_text_field( (string) $item['value'] ),
                'status'  => $status,
                'message' => isset( $item['message'] )
                    && is_scalar( $item['message'] )
                        ? sanitize_text_field( (string) $item['message'] )
                        : 'Informational result.',
            );
        }

        $export = array(
            'report_name'    => 'WP Support Snapshot',
            'report_version' => '1.0',
            'generated_at'   => gmdate( 'c' ),
            'diagnostics'    => $safe_report,
        );

        $json = wp_json_encode(
            $export,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
        );

        if ( false === $json ) {
            wp_die( 'Unable to generate the diagnostic report.' );
        }

        // Prevent browsers and proxies from caching the report.
        nocache_headers();

        header( 'Content-Type: application/json; charset=utf-8' );

        header(
            'Content-Disposition: attachment; filename="wp-support-snapshot-report.json"'
        );

        header( 'X-Content-Type-Options: nosniff' );

        echo $json; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

        exit;
    }
}
