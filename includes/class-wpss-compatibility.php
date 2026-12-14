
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

        global $wp_version;

        $php_version = PHP_VERSION;
        $wp_version  = get_bloginfo( 'version' );

        /*
         * These are configurable baseline checks, not guarantees
         * of compatibility with every plugin or theme.
         */
        $minimum_php = '8.0';
        $minimum_wp  = '6.0';

        $php_supported = version_compare(
            $php_version,
            $minimum_php,
            '>='
        );

        $wp_supported = version_compare(
            $wp_version,
            $minimum_wp,
            '>='
        );

        return array(

            array(
                'label'  => 'PHP Compatibility',
                'value'  => $php_version,
                'status' => $php_supported ? 'good' : 'warning',
                'message' => $php_supported
                    ? 'Meets the configured PHP baseline.'
                    : 'Below the configured PHP baseline.',
            ),

            array(
                'label'  => 'WordPress Compatibility',
                'value'  => $wp_version,
                'status' => $wp_supported ? 'good' : 'warning',
                'message' => $wp_supported
                    ? 'Meets the configured WordPress baseline.'
                    : 'Below the configured WordPress baseline.',
            ),

        );
    }
}
