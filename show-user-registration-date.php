<?php
/**
 * Plugin Name: Show User Registration Date
 * Plugin URI: https://carlosmr.com/show-user-registration-date
 * Description: Display a localized user registration date in the Users table.
 * Version: 1.0.1
 * Author: Carlos Martínez Romero
 * Author URI: https://carlosmr.com
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: show-user-registration-date
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'init', 'cmr_suregd_load_textdomain', 0 );
add_filter( 'manage_users_columns', 'cmr_suregd_add_column' );
add_filter( 'manage_users_custom_column', 'cmr_suregd_column', 10, 3 );

function cmr_suregd_load_textdomain() {
    load_plugin_textdomain( 'show-user-registration-date', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}

function cmr_suregd_add_column( $columns ) {
    $columns['user_registered'] = esc_html__( 'Registration date', 'show-user-registration-date' );
    return $columns;
}

function cmr_suregd_column( $value, $column_name, $user_id ) {
    if ( 'user_registered' !== $column_name ) {
        return $value;
    }
    $user = get_userdata( $user_id );
    if ( ! $user || empty( $user->user_registered ) || '0000-00-00 00:00:00' === $user->user_registered ) {
        return '';
    }
    $format = get_option( 'date_format', 'Y-m-d' ) . ' ' . get_option( 'time_format', 'H:i' );
    return esc_html( mysql2date( $format, get_date_from_gmt( $user->user_registered ) ) );
}
