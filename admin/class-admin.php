<?php
namespace Wiliweb\Desk;

defined( 'ABSPATH' ) || exit;

final class Admin {
	private static $screens = array();
	private const FLAGS     = array(
		'banner'   => 'نوار پشتیبانی بالای پیشخوان',
		'widget'   => 'ابزارک پشتیبانی پیشخوان',
		'bar'      => 'منوی ویلی‌وب در نوار مدیریت',
		'footer'   => 'نام ویلی‌وب در پایین مدیریت',
		'reminder' => 'یادآوری نگهداری در میز پشتیبانی',
	);

	public static function register(): void {
		add_action(
			'admin_menu',
			static function () {
				self::$screens[] = add_menu_page( 'میز پشتیبانی ویلی‌وب', 'ویلی‌وب', 'read', PAGE, array( self::class, 'page' ), 'data:image/svg+xml;base64,' . base64_encode( file_get_contents( __DIR__ . '/../assets/images/menu.svg' ) ), 58 );
				self::$screens[] = add_submenu_page( PAGE, 'تنظیمات ویلی‌وب', 'تنظیمات', 'manage_options', PAGE . '-settings', array( self::class, 'settings' ) );
			}
		);
		add_action(
			'admin_init',
			static function () {
				register_setting(
					OPTION,
					OPTION,
					array(
						'type'              => 'array',
						'sanitize_callback' => array( self::class, 'sanitize' ),
					)
				);
			}
		);
		add_filter(
			'plugin_action_links_' . plugin_basename( FILE_PATH ),
			static function ( $links ) {
				if ( current_user_can( 'manage_options' ) ) {
					array_unshift( $links, '<a href="' . esc_url( self::url( '-settings' ) ) . '">تنظیمات</a>' );
				}
				return $links;
			}
		);
		add_action(
			'admin_enqueue_scripts',
			static function ( $hook ) {
				if ( 'plugins.php' === $hook ) {
					wp_enqueue_style( 'wwd-plugin-list', asset( 'css/plugin-list.css' ), array(), VERSION );
					return;
				}
				$screen = get_current_screen();
				if ( ! $screen || is_network_admin() || is_user_admin() ) {
					return;
				}
				$dashboard = 'dashboard' === $screen->id && ( options()['widget'] || options()['banner'] );
				if ( ! $dashboard && ! in_array( $hook, self::$screens, true ) ) {
					return;
				}
				wp_enqueue_style( 'wwd-font', asset( 'css/font.css' ), array(), VERSION );
				wp_enqueue_style( 'wwd-admin', asset( 'css/admin.css' ), array( 'wwd-font', 'dashicons' ), VERSION );
				if ( ! empty( self::$screens[1] ) && self::$screens[1] === $hook ) {
					Login::enqueue_motion();
				}
				wp_enqueue_script( 'wwd-admin', asset( 'js/admin.js' ), array(), VERSION, true );
			}
		);
		add_action(
			'wp_dashboard_setup',
			static function () {
				if ( options()['widget'] && current_user_can( 'read' ) ) {
					wp_add_dashboard_widget( 'wiliweb_support_widget', 'پشتیبانی ویلی‌وب', array( self::class, 'widget' ) );
				}
			}
		);
		add_action(
			'admin_notices',
			static function () {
				$screen = get_current_screen();
				if ( $screen && 'dashboard' === $screen->id && current_user_can( 'read' ) && options()['banner'] ) {
					self::banner();
				}
			}
		);
		add_filter(
			'admin_footer_text',
			static function ( $text ) {
				return options()['footer'] ? 'طراحی و پشتیبانی توسط <a href="https://wiliweb.com/" target="_blank" rel="noopener noreferrer">ویلی‌وب</a>' : $text;
			}
		);
	}

	public static function sanitize( $raw ): array {
		$raw = is_array( $raw ) ? $raw : array();
		$out = options();
		foreach ( self::FLAGS as $key => $label ) {
			$out[ $key ] = empty( $raw[ $key ] ) ? 0 : 1;
		}
		if ( is_string( $raw['theme'] ?? null ) && isset( THEMES[ $raw['theme'] ] ) ) {
			$out['theme'] = $raw['theme'];
		}
		foreach ( array( 'phone', 'telegram', 'instagram', 'email' ) as $key ) {
			if ( ! is_string( $raw[ $key ] ?? null ) ) {
				continue;
			}
			$value = trim( $raw[ $key ] );
			if ( '' === $value ) {
				$out[ $key ] = '';
				continue;
			}
			if ( 'phone' === $key ) {
				$value = self::normalize_phone( $value );
				$valid = preg_match( '/^[1-9][0-9]{6,14}$/D', $value );
				$error = 'شماره را با کد کشور یا با ۰۹ وارد کنید. شمارهٔ قبلی حفظ شد.';
			} elseif ( 'email' === $key ) {
				$valid = is_email( $value );
				$error = 'نشانی ایمیل کامل نیست. ایمیل قبلی حفظ شد.';
			} else {
				$value = preg_replace( '/^@/', '', $value );
				$valid = preg_match( '/^[a-zA-Z0-9_][a-zA-Z0-9_.]{0,62}$/D', $value );
				$error = 'شناسه را بدون نشانی سایت وارد کنید. شناسهٔ قبلی حفظ شد.';
			}
			if ( $valid ) {
				$out[ $key ] = $value;
			} else {
				add_settings_error( OPTION, 'invalid_' . $key, $error );
			}
		}
		return $out;
	}

	private static function normalize_phone( string $value ): string {
		$digits = preg_split( '//u', '۰۱۲۳۴۵۶۷۸۹٠١٢٣٤٥٦٧٨٩', -1, PREG_SPLIT_NO_EMPTY );
		$value  = strtr( $value, array_combine( $digits, str_split( '01234567890123456789' ) ) );
		$value  = preg_replace( '/[\s()-]+/', '', $value );
		if ( preg_match( '/^09[0-9]{9}$/D', $value ) ) {
			return '98' . substr( $value, 1 );
		}
		return preg_replace( '/^(?:\+|00)/', '', $value );
	}

	private static function url( string $suffix = '' ): string {
		return admin_url( 'admin.php?page=' . PAGE . $suffix );
	}

	private static function contacts(): array {
		$o     = options();
		$items = array();
		if ( $o['phone'] ) {
			$items['quick'] = array( 'واتساپ پشتیبانی', '+' . $o['phone'], 'https://wa.me/' . $o['phone'] . '?text=' . rawurlencode( 'سلام، برای سایت ' . home_url( '/' ) . ' راهنمایی می‌خواهم.' ), 'whatsapp' );
			$items['phone'] = array( 'تماس تلفنی', '+' . $o['phone'], 'tel:+' . $o['phone'], 'phone' );
		}
		if ( $o['email'] ) {
			$items['email'] = array( 'ایمیل', $o['email'], 'mailto:' . $o['email'], 'email-alt' );
		}
		if ( $o['telegram'] ) {
			$items['telegram'] = array( 'تلگرام', '@' . $o['telegram'], 'https://t.me/' . $o['telegram'], 'paperclip' );
		}
		if ( $o['instagram'] ) {
			$items['instagram'] = array( 'اینستاگرام', '@' . $o['instagram'], 'https://www.instagram.com/' . $o['instagram'] . '/', 'instagram' );
		}
		$items['website'] = array( 'وب‌سایت', 'wiliweb.com', WEBSITE, 'admin-site-alt3' );
		return $items;
	}

	public static function toolbar( \WP_Admin_Bar $bar ): void {
		$bar->add_node(
			array(
				'id'    => 'wiliweb-support',
				'title' => '<img src="' . esc_url( asset( 'images/menu.svg' ) ) . '" width="18" height="18" style="vertical-align:middle;margin-inline-end:5px" alt="">ویلی‌وب',
				'href'  => self::url(),
			)
		);
		$bar->add_node(
			array(
				'id'     => 'wiliweb-report',
				'parent' => 'wiliweb-support',
				'title'  => 'گزارش مشکل',
				'href'   => self::url( '#wwd-report' ),
			)
		);
		foreach ( self::contacts() as $key => $item ) {
			$bar->add_node(
				array(
					'id'     => 'wiliweb-support-' . $key,
					'parent' => 'wiliweb-support',
					'title'  => $item[0],
					'href'   => $item[2],
					'meta'   => array(
						'target' => '_blank',
						'rel'    => 'noopener noreferrer',
					),
				)
			);
		}
	}

	private static function logo(): void {
		echo '<img class="wwd-logo" alt="ویلی‌وب" src="' . esc_url( asset( 'images/logo.png' ) ) . '">';
	}

	private static function primary(): void {
		$items = self::contacts();
		$link  = $items['quick'] ?? $items['email'] ?? array( 'تماس با ویلی‌وب', '', WEBSITE . 'contact/', 'headphones' );
		?>
		<a class="wwd-btn wwd-solid" target="_blank" rel="noopener noreferrer" href="<?php echo esc_url( $link[2] ); ?>">
			<span class="dashicons dashicons-<?php echo esc_attr( $link[3] ); ?>" aria-hidden="true"></span><?php echo esc_html( $link[0] ); ?>
		</a>
		<?php
	}

	public static function banner(): void {
		require __DIR__ . '/views/dashboard-banner.php';
	}

	public static function widget(): void {
		require __DIR__ . '/views/dashboard-widget.php';
	}

	private static function links(): void {
		foreach ( self::contacts() as $item ) {
			?>
			<a class="wwd-link" href="<?php echo esc_url( $item[2] ); ?>" target="_blank" rel="noopener noreferrer">
				<span class="dashicons dashicons-<?php echo esc_attr( $item[3] ); ?>" aria-hidden="true"></span>
				<?php echo esc_html( $item[0] ); ?><bdi dir="ltr"><?php echo esc_html( $item[1] ); ?></bdi>
			</a>
			<?php
		}
	}

	public static function page(): void {
		$o         = options();
		$technical = current_user_can( 'manage_options' ) ? array(
			'وردپرس' => get_bloginfo( 'version' ),
			'PHP'    => PHP_VERSION,
			'HTTPS'  => is_ssl() ? 'فعال' : 'غیرفعال',
			'پوسته'  => wp_get_theme()->get( 'Name' ),
		) : array();
		$report    = "سلام، برای این سایت به کمک نیاز دارم.\n" . get_bloginfo( 'name' ) . "\n" . home_url( '/' ) . "\n\nصفحه موردنظر: \nزمان مشاهده: \nشرح مشکل: ";
		require __DIR__ . '/views/support.php';
	}

	public static function settings(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$o      = options();
		$fields = array(
			'phone'     => 'موبایل و واتساپ',
			'email'     => 'ایمیل پشتیبانی',
			'telegram'  => 'شناسه تلگرام',
			'instagram' => 'شناسه اینستاگرام',
		);
		$errors = array();
		foreach ( get_settings_errors( OPTION ) as $error ) {
			$errors[ $error['code'] ] = $error['message'];
		}
		require __DIR__ . '/views/settings.php';
	}
}
