
<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Checks basic WordPress and PHP compatibility information.
 */
class WPSS_Compatibility {

    /**
     * Get compatibility diagnostics.
     *
     * @return array
     */
    public static function get_report() {

        $php_version = PHP_VERSION;
        $wp_version  = get_bloginfo( 'version' );

        /*
         * Current WordPress recommended PHP baseline.
         * This is a recommendation, not a universal minimum.
         */
        $recommended_php = '8.3';

        $php_recommended = version_compare(
            $php_version,
            $recommended_php,
            '>='
        );

        return array(

            array(
                'label'   => 'PHP Compatibility',
                'value'   => $php_version,
                'status'  => $php_recommended ? 'good' : 'warning',
                'message' => $php_recommended
                    ? 'Meets the current WordPress recommended PHP baseline of 8.3 or newer. Theme and plugin compatibility should still be checked.'
                    : 'Below the current WordPress recommended PHP baseline of 8.3. Review PHP support and security status before planning an upgrade.',
            ),

            array(
                'label'   => 'WordPress Compatibility',
                'value'   => $wp_version,
                'status'  => 'info',
                'message' => 'WordPress version detected. Compatibility with PHP, themes, and plugins cannot be established from the WordPress version alone.',
            ),

        );
    }
}
