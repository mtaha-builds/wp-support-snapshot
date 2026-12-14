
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

        // Return zero counts if the report is invalid.
        if ( ! is_array( $report ) ) {
            return $counts;
        }

        foreach ( $report as $item ) {

            // Ignore malformed diagnostic entries.
            if ( ! is_array( $item ) ) {
                continue;
            }

            if (
                ! isset( $item['status'] )
                || ! is_string( $item['status'] )
            ) {
                continue;
            }

            $status = $item['status'];

            // Count only recognized diagnostic statuses.
            if ( ! isset( $counts[ $status ] ) || 'total' === $status ) {
                continue;
            }

            $counts[ $status ]++;
            $counts['total']++;
        }

        return $counts;
    }
}
