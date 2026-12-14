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
	}
}
