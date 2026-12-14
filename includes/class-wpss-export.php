
<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Generates privacy-safe diagnostic JSON reports.
 */
class WPSS_Export {

    /**
     * Handle a diagnostic report download.
     */
    public static function handle_request() {

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( 'You are not allowed to export this report.' );
        }

        check_admin_referer( 'wpss_export_report' );

        $report = array_merge(
            WPSS_Diagnostics::get_report(),
            WPSS_Compatibility::get_report(),
            WPSS_Security::get_report()
        );

        $safe_report = array();

        foreach ( $report as $item ) {

            if (
                ! isset( $item['label'], $item['value'], $item['status'] )
                || ! is_scalar( $item['label'] )
                || ! is_scalar( $item['value'] )
                || ! is_scalar( $item['status'] )
            ) {
                continue;
            }

            $status = sanitize_key( (string) $item['status'] );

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
