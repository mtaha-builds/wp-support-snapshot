
<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Calculates a site health score from diagnostic results.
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

        foreach ( $report as $item ) {

            if (
                ! isset( $item['status'] ) ||
                ! is_string( $item['status'] )
            ) {
                continue;
            }

            if ( 'error' === $item['status'] ) {
                $score -= 20;
            } elseif ( 'warning' === $item['status'] ) {
                $score -= 10;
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
