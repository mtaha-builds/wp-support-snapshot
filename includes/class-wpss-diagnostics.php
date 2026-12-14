
<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Collects WordPress environment diagnostics.
 */
class WPSS_Diagnostics {

    /**
     * Collect the basic diagnostic report.
     *
     * @return array
     */
    public static function get_report() {

        require_once ABSPATH . 'wp-admin/includes/plugin.php';

        $plugins = get_plugins();

        $active_plugins = (array) get_option(
            'active_plugins',
            array()
        );

        if ( is_multisite() ) {
            $network_plugins = (array) get_site_option(
                'active_sitewide_plugins',
                array()
            );

            $active_plugins = array_merge(
                $active_plugins,
                array_keys( $network_plugins )
            );
        }

        $active_plugins = array_unique( $active_plugins );

        $theme = wp_get_theme();

        $https_enabled = is_ssl();

        $debug_enabled = defined( 'WP_DEBUG' ) && WP_DEBUG;

        $memory_limit = ini_get( 'memory_limit' );

        return array(

            array(
                'label'  => 'WordPress Version',
                'value'  => get_bloginfo( 'version' ),
                'status' => 'info',
            ),

            array(
                'label'  => 'PHP Version',
                'value'  => PHP_VERSION,
                'status' => 'info',
            ),

            array(
                'label'  => 'PHP Memory Limit',
                'value'  => $memory_limit ? $memory_limit : 'Unknown',
                'status' => 'info',
            ),

            array(
                'label'  => 'Active Theme',
                'value'  => $theme->get( 'Name' ) ?: 'Unknown',
                'status' => 'info',
            ),

            array(
                'label'  => 'Theme Version',
                'value'  => $theme->get( 'Version' ) ?: 'Unknown',
                'status' => 'info',
            ),

            array(
                'label'  => 'Installed Plugins',
                'value'  => count( $plugins ),
                'status' => 'info',
            ),

            array(
                'label'  => 'Active Plugins',
                'value'  => count( $active_plugins ),
                'status' => 'info',
            ),

            array(
                'label'  => 'HTTPS',
                'value'  => $https_enabled ? 'Enabled' : 'Not detected',
                'status' => $https_enabled ? 'good' : 'warning',
            ),

            array(
                'label'  => 'WordPress Debug Mode',
                'value'  => $debug_enabled ? 'Enabled' : 'Disabled',
                'status' => $debug_enabled ? 'warning' : 'good',
            ),

            array(
                'label'  => 'Multisite',
                'value'  => is_multisite() ? 'Enabled' : 'Disabled',
                'status' => 'info',
            ),

        );
    }
}
