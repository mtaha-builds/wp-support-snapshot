
<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Calculates a configuration score from diagnostic results.
 *
 * This is a project-defined indicator, not a formal security rating.
 */
class WPSS_Health_Score {

    /**
     * Calculate the health score.
     *
     * @param array $report Diagnostic report.
     * @return array
     */
    public static function calculate( $report ) {

        $score = 100;
        $processed = array();

        /*
         * Project-defined deductions for known findings.
         */
        $deductions = array(
            'HTTPS'                  => 10,
            'WordPress Debug Mode'   => 10,
            'Debug Display'          => 15,
            'PHP Error Display'      => 15,
            'PHP Compatibility'     => 15,
            'WordPress Compatibility' => 15,
        );

        if ( ! is_array( $report ) ) {
            $report = array();
        }

        foreach ( $report as $item ) {

            if (
                ! is_array( $item ) ||
                ! isset( $item['label'], $item['status'] ) ||
                ! is_string( $item['label'] ) ||
                ! is_string( $item['status'] )
            ) {
                continue;
            }

            $label  = $item['label'];
            $status = $item['status'];

            /*
             * Avoid counting the same diagnostic more than once.
             */
            if ( isset( $processed[ $label ] ) ) {
                continue;
            }

            $processed[ $label ] = true;

            /*
             * Good and informational checks do not reduce the score.
             */
            if ( 'good' === $status || 'info' === $status ) {
                continue;
            }

            if ( 'error' === $status ) {

                $score -= isset( $deductions[ $label ] )
                    ? max( 20, $deductions[ $label ] )
                    : 20;

            } elseif ( 'warning' === $status ) {

                $score -= isset( $deductions[ $label ] )
                    ? $deductions[ $label ]
                    : 5;

            }
        }

        $score = max( 0, min( 100, $score ) );

        if ( $score >= 90 ) {
            $rating = 'Excellent';
        } elseif ( $score >= 75 ) {
            $rating = 'Good';
        } elseif ( $score >= 50 ) {
            $rating = 'Needs Attention';
        } else {
            $rating = 'Critical';
        }

        return array(
            'score'  => $score,
            'rating' => $rating,
        );
    }
}
