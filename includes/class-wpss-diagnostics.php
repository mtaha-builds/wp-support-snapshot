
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

        if ( ! is_array( $plugins ) ) {
            $plugins = array();
        }

        $active_plugins = get_option(
            'active_plugins',
            array()
        );

        if ( ! is_array( $active_plugins ) ) {
            $active_plugins = array();
        }

        $network_plugins = array();

        if ( is_multisite() ) {
            $network_plugins = get_site_option(
                'active_sitewide_plugins',
                array()
            );

            if ( ! is_array( $network_plugins ) ) {
                $network_plugins = array();
            }
        }

        // Combine site-active and network-active plugin file paths.
        $active_plugin_files = array_unique(
            array_merge(
                array_filter( $active_plugins, 'is_string' ),
                array_filter( array_keys( $network_plugins ), 'is_string' )
            )
        );

        // Count only active plugins that actually exist in the plugins directory.
        $installed_active_plugins = array_intersect(
            $active_plugin_files,
            array_keys( $plugins )
        );

        $theme = wp_get_theme();

        $theme_name = 'Unknown';
        $theme_version = 'Unknown';

        if (
            is_object( $theme )
            && method_exists( $theme, 'get' )
        ) {
            $theme_name = $theme->get( 'Name' ) ?: 'Unknown';
            $theme_version = $theme->get( 'Version' ) ?: 'Unknown';
        }

        // Check the configured home and WordPress installation URLs.
        if ( function_exists( 'wp_is_using_https' ) ) {
            $https_enabled = wp_is_using_https();
        } else {
            $home_scheme = wp_parse_url(
                home_url(),
                PHP_URL_SCHEME
            );

            $site_scheme = wp_parse_url(
                site_url(),
                PHP_URL_SCHEME
            );

            $https_enabled = (
                'https' === $home_scheme
                && 'https' === $site_scheme
            );
        }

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
            ? 'Both the WordPress home URL and installation URL use HTTPS.'
            : 'One or both WordPress URLs do not use HTTPS. Review the site URL configuration and SSL setup.';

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
                'value'   => $theme_name,
                'status'  => 'info',
                'message' => 'Currently active WordPress theme.',
            ),

            array(
                'label'   => 'Theme Version',
                'value'   => $theme_version,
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
                'value'   => count( $installed_active_plugins ),
                'status'  => 'info',
                'message' => 'Installed active plugins, including network-activated plugins on multisite.',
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
