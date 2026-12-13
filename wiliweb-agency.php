<?php
/**
 * Plugin Name: Wiliweb Desk
 * Plugin URI: https://github.com/aheydarihd/wiliweb-desk
 * Description: میز پشتیبانی ویلی‌وب، گزارش مشکل و چهار طرح برای صفحه ورود وردپرس.
 * Version: 2.0.0
 * Requires at least: 6.3
 * Requires PHP: 7.4
 * Author: Wiliweb
 * Author URI: https://wiliweb.com/
 * Update URI: https://github.com/aheydarihd/wiliweb-desk
 * License: GPL-2.0-or-later
 * Text Domain: wiliweb-agency
 */

namespace Wiliweb\Desk;

defined( 'ABSPATH' ) || exit;

const VERSION = '2.0.0';
const FILE_PATH = __FILE__;
const WEBSITE = 'https://wiliweb.com/';
const OPTION = 'wiliweb_desk_options';
const PAGE = 'wiliweb-agency';
const THEMES = [
    'peak' => 'دماوند',
    'paper' => 'سپید',
    'night' => 'شب',
    'vista' => 'چشم‌انداز',
];

function defaults(): array {
    return [
        'theme' => 'peak',
        'banner' => 1,
        'widget' => 1,
        'bar' => 1,
        'footer' => 1,
        'reminder' => 1,
        'phone' => '989382145517',
        'email' => 'info@wiliweb.ir',
        'telegram' => 'wiliweb1',
        'instagram' => 'alireza.heydarrii',
    ];
}

function options(): array {
    $values = (array) get_option( OPTION, [] ) + defaults();
    if ( ! isset( THEMES[ $values['theme'] ] ) ) {
        $values['theme'] = 'peak';
    }
    return $values;
}

function asset( string $name ): string {
    return plugins_url( 'assets/' . $name, FILE_PATH );
}

add_action( 'login_enqueue_scripts', static function () {
    wp_enqueue_style( 'wwd-font', asset( 'font.css' ), [], VERSION );
    wp_enqueue_style( 'wwd-login', asset( 'login.css' ), [ 'wwd-font' ], VERSION );
}, 99 );

add_filter( 'login_body_class', static function ( $classes ) {
    $classes[] = 'wwd-' . options()['theme'];
    return $classes;
} );

add_filter( 'login_headerurl', static function () { return WEBSITE; }, 999 );
add_filter( 'login_headertext', static function () { return 'Wiliweb'; }, 999 );
add_filter( 'login_message', static function ( $message ) {
    global $action;
    if ( 'login' !== $action ) {
        return $message;
    }
    return '<div class="wwd-welcome">' . esc_html( sprintf( is_rtl() ? 'ورود به %s' : 'Log in to %s', get_bloginfo( 'name' ) ) ) . '</div>' . $message;
} );

require_once __DIR__ . '/includes/updates.php';
Updates::register();

add_action( 'admin_bar_menu', static function ( $bar ) {
    if ( options()['bar'] && current_user_can( 'read' ) && is_admin_bar_showing() ) {
        require_once __DIR__ . '/includes/admin.php';
        Admin::toolbar( $bar );
    }
}, 100 );

if ( is_admin() ) {
    require_once __DIR__ . '/includes/admin.php';
    Admin::register();
}
