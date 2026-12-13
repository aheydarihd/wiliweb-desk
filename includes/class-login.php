<?php
namespace Wiliweb\Desk;

defined( 'ABSPATH' ) || exit;

final class Login {
	public static function register(): void {
		add_action( 'login_enqueue_scripts', array( self::class, 'assets' ), 99 );
		add_action( 'login_header', array( self::class, 'header' ) );
		add_filter( 'login_body_class', array( self::class, 'classes' ) );
		add_filter(
			'login_headerurl',
			static function () {
				return WEBSITE;
			},
			999
		);
		add_filter(
			'login_headertext',
			static function () {
				return 'Wiliweb';
			},
			999
		);
		add_filter( 'login_message', array( self::class, 'welcome' ) );
	}

	public static function assets(): void {
		wp_enqueue_style( 'wwd-font', asset( 'css/font.css' ), array(), VERSION );
		wp_enqueue_style( 'wwd-login', asset( 'css/login.css' ), array( 'wwd-font' ), VERSION );
		if ( isset( SCENES[ options()['theme'] ] ) ) {
			self::enqueue_motion();
		}
	}

	public static function enqueue_motion(): void {
		wp_enqueue_style( 'wwd-motion', asset( 'css/motion.css' ), array( 'wwd-font' ), VERSION );
		wp_enqueue_script( 'wwd-motion', asset( 'js/motion.js' ), array(), VERSION, true );
	}

	public static function classes( $classes ) {
		$theme     = options()['theme'];
		$classes[] = 'wwd-' . $theme;
		if ( isset( SCENES[ $theme ] ) ) {
			$classes[] = 'wwd-animated';
		}
		return $classes;
	}

	public static function header(): void {
		$theme = options()['theme'];
		if ( isset( SCENES[ $theme ] ) ) {
			self::scene( $theme );
		}
	}

	public static function scene( string $theme = '' ): void {
		?>
		<div class="wwd-scene" data-scene="<?php echo esc_attr( $theme ); ?>">
			<canvas aria-hidden="true"></canvas>
			<button type="button" class="wwd-motion-toggle" hidden
				data-stop="<?php echo esc_attr( is_rtl() ? 'توقف حرکت' : 'Pause animation' ); ?>"
				data-play="<?php echo esc_attr( is_rtl() ? 'ادامه حرکت' : 'Play animation' ); ?>"></button>
		</div>
		<?php
	}

	public static function welcome( $message ) {
		global $action;
		if ( 'login' !== $action ) {
			return $message;
		}
		$title = sprintf( is_rtl() ? 'ورود به %s' : 'Log in to %s', get_bloginfo( 'name' ) );
		return '<div class="wwd-welcome">' . esc_html( $title ) . '</div>' . $message;
	}
}
