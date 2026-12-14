
<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Generates prioritized recommendations from diagnostic results.
 */
class WPSS_Recommendations {

    /**
     * Generate recommendations for diagnostic results.
     *
     * @param array $report Diagnostic report.
     * @return array
     */
    public static function get_recommendations( $report ) {

        $recommendations = array();

        $known_statuses = array(
            'good',
            'warning',
            'error',
            'info',
        );

        foreach ( $report as $item ) {

            if (
                ! isset( $item['label'], $item['status'] ) ||
                ! is_string( $item['label'] ) ||
                ! is_string( $item['status'] )
            ) {
                continue;
            }

            $label  = $item['label'];
            $status = $item['status'];

            if ( ! in_array( $status, $known_statuses, true ) ) {
                continue;
            }

            /*
             * Healthy and informational results do not require
             * corrective recommendations.
             */
            if ( 'good' === $status || 'info' === $status ) {
                continue;
            }

            $priority = 'medium';

            $message = 'Investigate this finding and review the relevant configuration.';

            if ( 'error' === $status ) {
                $priority = 'high';
                $message  = 'Investigate this error and resolve the underlying issue.';
            }

            /*
             * Specific recommendations for known diagnostics.
             */

            if ( 'HTTPS' === $label ) {

                $message = 'Check your SSL certificate, configure HTTPS at the server level, and verify that WordPress uses the HTTPS site URL. Confirm reverse-proxy configuration before treating this result as a failure.';

            } elseif ( 'WordPress Debug Mode' === $label ) {

                $message = 'If this is a production website, disable WP_DEBUG. Keep debugging enabled only when actively troubleshooting in a controlled environment.';

            } elseif ( 'Debug Display' === $label ) {

                $message = 'Set WP_DEBUG_DISPLAY to false and use a protected logging destination when debugging is required.';

            } elseif ( 'PHP Error Display' === $label ) {

                $message = 'Review the PHP display_errors setting and disable public error display on production websites. Use server-side logs for troubleshooting.';

            } elseif ( 'PHP Compatibility' === $label ) {

                $message = 'Review your PHP version against the requirements of WordPress, your active theme, and installed plugins before upgrading.';

            } elseif ( 'WordPress Compatibility' === $label ) {

                $message = 'Review your WordPress version and plan an update after checking theme and plugin compatibility.';

            }

            $recommendations[] = array(
                'diagnostic'     => $label,
                'status'         => $status,
                'priority'       => $priority,
                'recommendation' => $message,
            );
        }

        /*
         * Display highest-priority recommendations first.
         */
        $priority_order = array(
            'high'   => 1,
            'medium' => 2,
            'low'    => 3,
        );

        usort(
            $recommendations,
            function ( $a, $b ) use ( $priority_order ) {
                return $priority_order[ $a['priority'] ] <=> $priority_order[ $b['priority'] ];
            }
        );

        return $recommendations;
    }
}
