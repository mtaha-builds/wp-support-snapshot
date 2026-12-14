
<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Generates recommendations from diagnostic results.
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

            if ( 'good' === $status ) {
                $recommendations[] = array(
                    'diagnostic'      => $label,
                    'status'          => $status,
                    'recommendation'  => 'No action required based on this check.',
                );

                continue;
            }

            if ( 'HTTPS' === $label && 'warning' === $status ) {
                $message = 'Configure a valid SSL certificate and enable HTTPS.';
            } elseif ( 'WordPress Debug Mode' === $label && 'warning' === $status ) {
                $message = 'Review debugging settings and disable debug mode on production websites.';
            } elseif ( 'PHP Compatibility' === $label && 'warning' === $status ) {
                $message = 'Review the hosting environment and upgrade to a PHP version supported by WordPress and your installed software.';
            } elseif ( 'WordPress Compatibility' === $label && 'warning' === $status ) {
                $message = 'Review the WordPress version and plan an update after checking theme and plugin compatibility.';
            } else {
                $message = isset( $item['message'] ) && is_string( $item['message'] )
                    ? $item['message']
                    : 'Review this diagnostic result and investigate if necessary.';
            }

            $recommendations[] = array(
                'diagnostic'     => $label,
                'status'         => $status,
                'recommendation' => $message,
            );
        }

        return $recommendations;
    }
}
