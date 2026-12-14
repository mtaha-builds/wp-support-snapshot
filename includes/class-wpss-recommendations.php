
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

            $priority = 'low';
            $message  = 'Review this result if further investigation is needed.';

            if ( 'good' === $status ) {

                $message = 'No action required based on this check.';

            } elseif ( 'error' === $status ) {

                $priority = 'high';
                $message  = 'Investigate and resolve this issue as soon as possible.';

            } elseif ( 'warning' === $status ) {

                $priority = 'medium';
                $message  = 'Review this configuration and take corrective action where appropriate.';

            }

            // Provide specific guidance for known diagnostics.
            if ( 'HTTPS' === $label && 'warning' === $status ) {
                $message = 'Configure a valid SSL certificate and enable HTTPS.';
            } elseif ( 'WordPress Debug Mode' === $label && 'warning' === $status ) {
                $message = 'Review debugging settings and disable debug mode on production websites.';
            } elseif ( 'PHP Compatibility' === $label && 'warning' === $status ) {
                $message = 'Review the hosting environment and upgrade to a PHP version supported by WordPress and your installed software.';
            } elseif ( 'WordPress Compatibility' === $label && 'warning' === $status ) {
                $message = 'Review the WordPress version and plan an update after checking theme and plugin compatibility.';
            }

            $recommendations[] = array(
                'diagnostic'     => $label,
                'status'         => $status,
                'priority'       => $priority,
                'recommendation' => $message,
            );
        }

        // Display highest-priority recommendations first.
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
