<?php
namespace Wiliweb\Desk;

defined( 'ABSPATH' ) || exit;

final class Plugin {
	public static function register(): void {
		require_once __DIR__ . '/class-updates.php';
		Updates::register();
		require_once __DIR__ . '/class-login.php';
		Login::register();
		if ( is_admin() ) {
			require_once dirname( __DIR__ ) . '/admin/class-admin.php';
			Admin::register();
		}
		add_action( 'admin_bar_menu', array( self::class, 'toolbar' ), 100 );
	}

	public static function toolbar( \WP_Admin_Bar $bar ): void {
		if ( is_admin_bar_showing() && current_user_can( 'read' ) && options()['bar'] ) {
			require_once dirname( __DIR__ ) . '/admin/class-admin.php';
			Admin::toolbar( $bar );
		}
	}
}
