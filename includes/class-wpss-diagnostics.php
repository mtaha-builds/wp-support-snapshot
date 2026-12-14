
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

        $network_plugins = array();

        if ( is_multisite() ) {
            $network_plugins = (array) get_site_option(
                'active_sitewide_plugins',
                array()
            );
        }

        $all_active_plugins = array_unique(
            array_merge(
                $active_plugins,
                array_keys( $network_plugins )
            )
        );

        $theme = wp_get_theme();

        $https_enabled = is_ssl();

        $debug_enabled = defined( 'WP_DEBUG' ) && WP_DEBUG;

        $memory_limit = ini_get( 'memory_limit' );

        if ( false === $memory_limit || '' === $memory_limit ) {
            $memory_limit = 'Unknown';
        }

        $memory_message = 'PHP memory limit reported by the server.';

        if ( '-1' === $memory_limit ) {
            $memory_message = 'PHP memory limit is unlimited.';
        }

        $debug_message = $debug_enabled
            ? 'Debug mode is enabled. Disable it on production sites unless actively troubleshooting.'
            : 'WordPress debug mode is disabled.';

        $https_message = $https_enabled
            ? 'The current request is detected as HTTPS.'
            : 'The current request is not detected as HTTPS. Reverse proxies may affect this result.';

        return array(

            array(
                'label'   => 'WordPress Version',
                'value'   => get_bloginfo( 'version' ),
                'status'  => 'info',
                'message' => 'Currently installed WordPress version.',
            ),

            array(
                'label'   => 'PHP Version',
                'value'   => PHP_VERSION,
                'status'  => 'info',
                'message' => 'PHP version currently running on the server.',
            ),

            array(
                'label'   => 'PHP Memory Limit',
                'value'   => $memory_limit,
                'status'  => 'info',
                'message' => $memory_message,
            ),

            array(
                'label'   => 'Active Theme',
                'value'   => $theme->get( 'Name' ) ?: 'Unknown',
                'status'  => 'info',
                'message' => 'Currently active WordPress theme.',
            ),

            array(
                'label'   => 'Theme Version',
                'value'   => $theme->get( 'Version' ) ?: 'Unknown',
                'status'  => 'info',
                'message' => 'Version reported by the active theme.',
            ),

            array(
                'label'   => 'Installed Plugins',
                'value'   => count( $plugins ),
                'status'  => 'info',
                'message' => 'Total plugins detected in the standard plugins directory.',
            ),

            array(
                'label'   => 'Active Plugins',
                'value'   => count( $all_active_plugins ),
                'status'  => 'info',
                'message' => 'Active plugins, including network-activated plugins on multisite.',
            ),

            array(
                'label'   => 'HTTPS',
                'value'   => $https_enabled ? 'Enabled' : 'Not detected',
                'status'  => $https_enabled ? 'good' : 'warning',
                'message' => $https_message,
            ),

            array(
                'label'   => 'WordPress Debug Mode',
                'value'   => $debug_enabled ? 'Enabled' : 'Disabled',
                'status'  => $debug_enabled ? 'warning' : 'good',
                'message' => $debug_message,
            ),

            array(
                'label'   => 'Multisite',
                'value'   => is_multisite() ? 'Enabled' : 'Disabled',
                'status'  => 'info',
                'message' => is_multisite()
                    ? 'This WordPress installation uses multisite.'
                    : 'This WordPress installation is a single site.',
            ),

        );
    }
}
