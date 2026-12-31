<?php
/**
 * Plugin Name: Export All Posts Urls
 * Description: Preview and export published WordPress post and page URLs.
 * Version: 1.1.0-dev
 * Requires at least: 6.7
 * Requires PHP: 8.3
 * Author: Sivah Tech
 * Author URI: https://sivahtech.com/
 * License: GPLv2 or later
 */
defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/functions.php';

add_action( 'admin_menu', 'sh_epua_post_check_admin_menu' );
add_action( 'admin_post_sh_epua_export_csv', 'sh_epua_handle_export' );

function sh_epua_post_check_admin_menu() {
    add_menu_page( 'Export Posts', 'Export Posts/Pages', 'manage_options', 'export-post-setting-page', 'sh_epua_export_post_setting' );
}

function sh_epua_export_post_setting() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( 'Access denied.', '', array( 'response' => 403 ) );
    }
    require __DIR__ . '/sh-export-post-settings.php';
}

function sh_epua_handle_export() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( 'Access denied.', '', array( 'response' => 403 ) );
    }
    if ( ( $_SERVER['REQUEST_METHOD'] ?? '' ) !== 'POST' ) {
        wp_die( 'POST required.', '', array( 'response' => 405 ) );
    }
    check_admin_referer( 'sh_epua_export_csv' );
    $type = sh_epua_type( wp_unslash( $_POST['selected_post_type'] ?? '' ) );
    if ( ! $type ) {
        wp_die( 'Invalid post type.', '', array( 'response' => 400 ) );
    }
    $stream = fopen( 'php://output', 'w' );
    if ( false === $stream ) {
        wp_die( 'Could not open export stream.', '', array( 'response' => 500 ) );
    }
    nocache_headers();
    header( 'Content-Type: text/csv; charset=UTF-8' );
    header( 'Content-Disposition: attachment; filename="wordpress-' . $type . '-urls.csv"' );
    header( 'X-Content-Type-Options: nosniff' );
    sh_epua_write_csv( $stream, $type );
    fclose( $stream );
    exit;
}
