
<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Summarizes diagnostic results.
 */
class WPSS_Summary {

    /**
     * Count diagnostic results by status.
     *
     * @param array $report Diagnostic report.
     * @return array
     */
    public static function get_counts( $report ) {

        $counts = array(
            'total'   => 0,
            'good'    => 0,
            'warning' => 0,
            'error'   => 0,
            'info'    => 0,
        );

        foreach ( $report as $item ) {

            if ( ! isset( $item['status'] ) ) {
                continue;
            }

            $status = $item['status'];

            if ( ! isset( $counts[ $status ] ) || 'total' === $status ) {
                continue;
            }

            $counts[ $status ]++;
            $counts['total']++;
        }

        return $counts;
    }
}
