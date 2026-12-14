
<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Checks important WordPress security configuration indicators.
 */
class WPSS_Security {

    /**
     * Collect security configuration diagnostics.
     *
     * @return array
     */
    public static function get_report() {

        $debug_enabled = defined( 'WP_DEBUG' ) && WP_DEBUG;

        $debug_display = defined( 'WP_DEBUG_DISPLAY' )
            && WP_DEBUG_DISPLAY;

        $file_editing_disabled = defined( 'DISALLOW_FILE_EDIT' )
            && DISALLOW_FILE_EDIT;

        $force_ssl_admin = defined( 'FORCE_SSL_ADMIN' )
            && FORCE_SSL_ADMIN;

        $php_display_errors = filter_var(
            ini_get( 'display_errors' ),
            FILTER_VALIDATE_BOOLEAN
        );

        return array(

            array(
                'label'   => 'WordPress Debug Mode',
                'value'   => $debug_enabled ? 'Enabled' : 'Disabled',
                'status'  => $debug_enabled ? 'warning' : 'good',
                'message' => $debug_enabled
                    ? 'Debug mode is enabled. Disable it on production websites.'
                    : 'WordPress debug mode is disabled.',
            ),

            array(
                'label'   => 'Debug Display',
                'value'   => $debug_display ? 'Enabled' : 'Disabled',
                'status'  => $debug_display ? 'warning' : 'good',
                'message' => $debug_display
                    ? 'Debug messages may be displayed on website pages.'
                    : 'WordPress debug display is disabled or not explicitly enabled.',
            ),

            array(
                'label'   => 'PHP Error Display',
                'value'   => $php_display_errors ? 'Enabled' : 'Disabled',
                'status'  => $php_display_errors ? 'warning' : 'good',
                'message' => $php_display_errors
                    ? 'PHP errors may be displayed to website visitors.'
                    : 'PHP error display is disabled.',
            ),

            array(
                'label'   => 'WordPress File Editor',
                'value'   => $file_editing_disabled ? 'Disabled' : 'Enabled',
                'status'  => $file_editing_disabled ? 'good' : 'info',
                'message' => $file_editing_disabled
                    ? 'The built-in plugin and theme editor is disabled.'
                    : 'Consider disabling the built-in editor on production websites.',
            ),

            array(
                'label'   => 'Force SSL for Admin',
                'value'   => $force_ssl_admin ? 'Enabled' : 'Not explicitly enabled',
                'status'  => $force_ssl_admin ? 'good' : 'info',
                'message' => $force_ssl_admin
                    ? 'WordPress is configured to force SSL in administration.'
                    : 'FORCE_SSL_ADMIN is not explicitly enabled.',
            ),

        );
    }
}
