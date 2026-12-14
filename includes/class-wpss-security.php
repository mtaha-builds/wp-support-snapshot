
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

        /*
         * WordPress defaults WP_DEBUG_DISPLAY to the value of
         * WP_DEBUG when WP_DEBUG_DISPLAY is not explicitly defined.
         */
        $debug_display = defined( 'WP_DEBUG_DISPLAY' )
            ? (bool) WP_DEBUG_DISPLAY
            : $debug_enabled;

        $file_editing_disabled = defined( 'DISALLOW_FILE_EDIT' )
            && DISALLOW_FILE_EDIT;

        $force_ssl_admin = defined( 'FORCE_SSL_ADMIN' )
            && FORCE_SSL_ADMIN;

        $php_display_errors_raw = ini_get( 'display_errors' );

        $php_display_errors = false;

        if ( false !== $php_display_errors_raw ) {
            $php_display_errors = filter_var(
                $php_display_errors_raw,
                FILTER_VALIDATE_BOOLEAN
            );
        }

        return array(

            array(
                'label'   => 'Debug Display',
                'value'   => $debug_display ? 'Enabled' : 'Disabled',
                'status'  => $debug_display ? 'warning' : 'good',
                'message' => $debug_display
                    ? 'Debug output may be displayed publicly. Review this setting, especially on production websites.'
                    : 'WordPress debug display is disabled.',
            ),

            array(
                'label'   => 'PHP Error Display',
                'value'   => false === $php_display_errors_raw
                    ? 'Unknown'
                    : ( $php_display_errors ? 'Enabled' : 'Disabled' ),
                'status'  => false === $php_display_errors_raw
                    ? 'info'
                    : ( $php_display_errors ? 'warning' : 'good' ),
                'message' => false === $php_display_errors_raw
                    ? 'The PHP display_errors setting could not be read.'
                    : (
                        $php_display_errors
                            ? 'PHP errors may be displayed to website visitors.'
                            : 'PHP error display is disabled.'
                    ),
            ),

            array(
                'label'   => 'WordPress File Editor',
                'value'   => $file_editing_disabled ? 'Disabled' : 'Enabled',
                'status'  => 'info',
                'message' => $file_editing_disabled
                    ? 'The built-in plugin and theme editor is disabled.'
                    : 'The built-in editor is available. Consider disabling it if your site does not need it.',
            ),

            array(
                'label'   => 'Force SSL for Admin',
                'value'   => $force_ssl_admin ? 'Enabled' : 'Not explicitly enabled',
                'status'  => 'info',
                'message' => $force_ssl_admin
                    ? 'FORCE_SSL_ADMIN is explicitly enabled.'
                    : 'FORCE_SSL_ADMIN is not explicitly enabled. This alone does not establish that administration traffic is insecure.',
            ),

        );
    }
}
