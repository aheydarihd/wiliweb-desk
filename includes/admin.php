<?php
namespace Wiliweb\Desk;

defined( 'ABSPATH' ) || exit;

final class Admin {
    private static $screens = [];
    private const FLAGS = [
        'banner' => 'نوار پشتیبانی بالای پیشخوان',
        'widget' => 'ابزارک پشتیبانی پیشخوان',
        'bar' => 'منوی ویلی‌وب در نوار مدیریت',
        'footer' => 'نام ویلی‌وب در پایین مدیریت',
        'reminder' => 'یادآوری نگهداری در میز پشتیبانی',
    ];

    public static function register(): void {
        add_action( 'admin_menu', static function () {
            self::$screens[] = add_menu_page( 'میز پشتیبانی ویلی‌وب', 'ویلی‌وب', 'read', PAGE, [ self::class, 'page' ], 'dashicons-headphones', 58 );
            self::$screens[] = add_submenu_page( PAGE, 'تنظیمات ویلی‌وب', 'تنظیمات', 'manage_options', PAGE . '-settings', [ self::class, 'settings' ] );
        } );
        add_action( 'admin_init', static function () {
            register_setting( OPTION, OPTION, [
                'type' => 'array',
                'sanitize_callback' => [ self::class, 'sanitize' ],
            ] );
        } );
        add_filter( 'plugin_action_links_' . plugin_basename( FILE_PATH ), static function ( $links ) {
            if ( current_user_can( 'manage_options' ) ) {
                array_unshift( $links, '<a href="' . esc_url( self::url( '-settings' ) ) . '">تنظیمات</a>' );
            }
            return $links;
        } );
        add_action( 'admin_enqueue_scripts', static function ( $hook ) {
            $screen = get_current_screen();
            if ( ! $screen || is_network_admin() || is_user_admin() ) {
                return;
            }
            $dashboard = 'dashboard' === $screen->id && ( options()['widget'] || options()['banner'] );
            if ( ! $dashboard && ! in_array( $hook, self::$screens, true ) ) {
                return;
            }
            wp_enqueue_style( 'wwd-font', asset( 'font.css' ), [], VERSION );
            wp_enqueue_style( 'wwd-admin', asset( 'admin.css' ), [ 'wwd-font', 'dashicons' ], VERSION );
            wp_enqueue_script( 'wwd-admin', asset( 'admin.js' ), [], VERSION, true );
        } );
        add_action( 'wp_dashboard_setup', static function () {
            if ( options()['widget'] && current_user_can( 'read' ) ) {
                wp_add_dashboard_widget( 'wiliweb_support_widget', 'پشتیبانی ویلی‌وب', [ self::class, 'widget' ] );
            }
        } );
        add_action( 'admin_notices', static function () {
            $screen = get_current_screen();
            if ( $screen && 'dashboard' === $screen->id && current_user_can( 'read' ) && options()['banner'] ) {
                self::banner();
            }
        } );
        add_filter( 'admin_footer_text', static function ( $text ) {
            return options()['footer'] ? 'طراحی و پشتیبانی توسط <a href="https://wiliweb.com/" target="_blank" rel="noopener noreferrer">ویلی‌وب</a>' : $text;
        } );
    }

    public static function sanitize( $raw ): array {
        $raw = is_array( $raw ) ? $raw : [];
        $out = options();
        foreach ( self::FLAGS as $key => $label ) {
            $out[ $key ] = empty( $raw[ $key ] ) ? 0 : 1;
        }
        if ( is_string( $raw['theme'] ?? null ) && isset( THEMES[ $raw['theme'] ] ) ) {
            $out['theme'] = $raw['theme'];
        }
        foreach ( [ 'phone', 'telegram', 'instagram', 'email' ] as $key ) {
            $value = is_string( $raw[ $key ] ?? null ) ? trim( $raw[ $key ] ) : '';
            if ( 'phone' === $key ) {
                $value = ltrim( $value, '+' );
                $valid = preg_match( '/^[1-9][0-9]{6,14}$/D', $value );
            } elseif ( 'email' === $key ) {
                $valid = is_email( $value );
            } else {
                $value = ltrim( $value, '@' );
                $valid = preg_match( '/^[a-zA-Z0-9_][a-zA-Z0-9_.]{0,62}$/D', $value );
            }
            if ( '' === $value || $valid ) {
                $out[ $key ] = $value;
            } else {
                add_settings_error( OPTION, 'invalid_' . $key, 'مقدار نامعتبر بود و تنظیم قبلی حفظ شد (' . esc_html( $key ) . ').' );
            }
        }
        return $out;
    }

    private static function url( string $suffix = '' ): string {
        return admin_url( 'admin.php?page=' . PAGE . $suffix );
    }

    private static function contacts(): array {
        $o = options();
        $items = [];
        if ( $o['phone'] ) {
            $items['quick'] = [ 'واتساپ پشتیبانی', '+' . $o['phone'], 'https://wa.me/' . $o['phone'] . '?text=' . rawurlencode( 'سلام، برای سایت ' . home_url( '/' ) . ' راهنمایی می‌خواهم.' ), 'whatsapp' ];
            $items['phone'] = [ 'تماس تلفنی', '+' . $o['phone'], 'tel:+' . $o['phone'], 'phone' ];
        }
        if ( $o['email'] ) {
            $items['email'] = [ 'ایمیل', $o['email'], 'mailto:' . $o['email'], 'email-alt' ];
        }
        if ( $o['telegram'] ) {
            $items['telegram'] = [ 'تلگرام', '@' . $o['telegram'], 'https://t.me/' . $o['telegram'], 'paperclip' ];
        }
        if ( $o['instagram'] ) {
            $items['instagram'] = [ 'اینستاگرام', '@' . $o['instagram'], 'https://www.instagram.com/' . $o['instagram'] . '/', 'instagram' ];
        }
        $items['website'] = [ 'وب‌سایت', 'wiliweb.com', WEBSITE, 'admin-site-alt3' ];
        return $items;
    }

    public static function toolbar( \WP_Admin_Bar $bar ): void {
        $bar->add_node( [ 'id' => 'wiliweb-support', 'title' => 'ویلی‌وب', 'href' => self::url() ] );
        $bar->add_node( [ 'id' => 'wiliweb-report', 'parent' => 'wiliweb-support', 'title' => 'گزارش مشکل', 'href' => self::url( '#wwd-report' ) ] );
        foreach ( self::contacts() as $key => $item ) {
            $bar->add_node( [
                'id' => 'wiliweb-support-' . $key,
                'parent' => 'wiliweb-support',
                'title' => $item[0],
                'href' => $item[2],
                'meta' => [ 'target' => '_blank', 'rel' => 'noopener noreferrer' ],
            ] );
        }
    }

    private static function logo(): void {
        echo '<img class="wwd-logo" alt="ویلی‌وب" src="' . esc_url( asset( 'logo.png' ) ) . '">';
    }

    private static function primary(): void {
        $items = self::contacts();
        $link = $items['quick'] ?? $items['email'] ?? [ 'تماس با ویلی‌وب', '', WEBSITE . 'contact/', 'headphones' ];
        ?>
        <a class="wwd-btn wwd-solid" target="_blank" rel="noopener noreferrer" href="<?php echo esc_url( $link[2] ); ?>">
            <span class="dashicons dashicons-<?php echo esc_attr( $link[3] ); ?>" aria-hidden="true"></span><?php echo esc_html( $link[0] ); ?>
        </a>
        <?php
    }

    public static function banner(): void {
        ?>
        <section class="wwd wwd-banner" dir="rtl" aria-label="پشتیبانی ویلی‌وب">
            <?php self::logo(); ?>
            <div class="wwd-title"><strong>میز پشتیبانی ویلی‌وب</strong><small><?php echo esc_html( get_bloginfo( 'name' ) ); ?></small></div>
            <div class="wwd-actions">
                <?php self::primary(); ?>
                <a class="wwd-btn" href="<?php echo esc_url( self::url( '#wwd-report' ) ); ?>">گزارش مشکل</a>
                <a class="wwd-more" href="<?php echo esc_url( self::url() ); ?>">همه خدمات <span class="dashicons dashicons-arrow-left-alt2" aria-hidden="true"></span></a>
            </div>
        </section>
        <?php
    }

    public static function widget(): void {
        ?>
        <div class="wwd wwd-widget" dir="rtl">
            <div class="wwd-art"><?php self::logo(); ?></div>
            <h3>چطور کمکتون کنیم؟</h3>
            <p>برای آموزش، رفع خطا یا تغییرات سایت با تیم ویلی‌وب در ارتباط باشید.</p>
            <div class="wwd-actions">
                <?php self::primary(); ?>
                <a class="wwd-btn" href="<?php echo esc_url( self::url( '#wwd-report' ) ); ?>">گزارش مشکل</a>
            </div>
            <details><summary>همه راه‌های ارتباطی</summary><?php self::links(); ?></details>
        </div>
        <?php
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
        $o = options();
        $technical = current_user_can( 'manage_options' ) ? [
            'وردپرس' => get_bloginfo( 'version' ),
            'PHP' => PHP_VERSION,
            'HTTPS' => is_ssl() ? 'فعال' : 'غیرفعال',
            'پوسته' => wp_get_theme()->get( 'Name' ),
        ] : [];
        $report = "سلام، برای این سایت به کمک نیاز دارم.\n" . get_bloginfo( 'name' ) . "\n" . home_url( '/' ) . "\n\nصفحه موردنظر: \nزمان مشاهده: \nشرح مشکل: ";
        ?>
        <div class="wrap wwd wwd-page" dir="rtl">
            <div class="wwd-head">
                <h1>میز پشتیبانی ویلی‌وب</h1>
                <?php if ( current_user_can( 'manage_options' ) ) : ?>
                    <a class="wwd-btn" href="<?php echo esc_url( self::url( '-settings' ) ); ?>"><span class="dashicons dashicons-admin-settings" aria-hidden="true"></span>تنظیمات</a>
                <?php endif; ?>
            </div>
            <div class="wwd-hero">
                <div><?php self::logo(); ?><h2>پشتیبانی <?php echo esc_html( get_bloginfo( 'name' ) ); ?></h2>
                    <p>برای آموزش مدیریت سایت، تغییر محتوا یا توسعه فروشگاه، با تیم ویلی‌وب صحبت کنید.</p>
                    <div class="wwd-actions"><?php self::primary(); ?><a href="#wwd-contacts" class="wwd-btn" data-wwd-open>راه‌های ارتباطی</a></div>
                </div>
            </div>
            <div class="wwd-columns">
                <section class="wwd-panel" id="wwd-report">
                    <h2><span class="dashicons dashicons-edit-page" aria-hidden="true"></span>گزارش مشکل</h2>
                    <p id="wwd-help">متن را ویرایش کنید. رمز عبور یا اطلاعات مشتری‌ها را وارد نکنید.</p>
                    <label class="screen-reader-text" for="wwd-text">متن گزارش</label>
                    <textarea id="wwd-text" rows="8" maxlength="1400" dir="auto" aria-describedby="wwd-help"><?php echo esc_textarea( $report ); ?></textarea>
                    <?php if ( $technical ) : ?>
                        <label class="wwd-check hide-if-no-js"><input type="checkbox" id="wwd-include">اطلاعات فنی سایت هم به گزارش اضافه شود</label>
                        <pre dir="auto" id="wwd-extra" hidden><?php
                        foreach ( $technical as $key => $value ) {
                            echo esc_html( $key . ': ' . $value ) . "\n";
                        }
                        ?></pre>
                    <?php endif; ?>
                    <div class="wwd-actions hide-if-no-js">
                        <button class="wwd-btn wwd-solid" id="wwd-copy" type="button">کپی گزارش</button>
                        <?php if ( $o['phone'] ) : ?>
                            <a class="wwd-btn" id="wwd-send" data-base="<?php echo esc_url( 'https://wa.me/' . $o['phone'] ); ?>" target="_blank" rel="noopener noreferrer">باز کردن در واتساپ</a>
                        <?php endif; ?>
                    </div>
                    <span role="status" id="wwd-status"></span>
                </section>
                <div>
                    <?php if ( $technical ) : ?>
                        <section class="wwd-panel">
                            <h2><span class="dashicons dashicons-chart-area" aria-hidden="true"></span>اطلاعات فنی سایت</h2>
                            <?php foreach ( $technical as $key => $value ) : ?>
                                <div class="wwd-row"><?php echo esc_html( $key ); ?><bdi><?php echo esc_html( $value ); ?></bdi></div>
                            <?php endforeach; ?>
                            <a class="wwd-more" href="<?php echo esc_url( admin_url( 'site-health.php' ) ); ?>">بررسی سلامت سایت ←</a>
                        </section>
                        <?php if ( $o['reminder'] ) : ?>
                            <section class="wwd-panel wwd-hint">
                                <h2>نگهداری سایت</h2>
                                <p>قبل از به‌روزرسانی، از فایل‌ها و پایگاه داده نسخه پشتیبان بگیرید و از امکان بازیابی آن مطمئن شوید.</p>
                                <a class="wwd-more" href="<?php echo esc_url( $o['phone'] ? 'https://wa.me/' . $o['phone'] . '?text=' . rawurlencode( 'لطفاً وضعیت نگهداری و پشتیبان‌گیری سایت ' . home_url( '/' ) . ' را بررسی کنید.' ) : WEBSITE . 'contact/' ); ?>" target="_blank" rel="noopener noreferrer">درخواست بررسی سایت ←</a>
                            </section>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
            <section class="wwd-panel" id="wwd-contacts"><h2>راه‌های ارتباطی</h2><div class="wwd-directory"><?php self::links(); ?></div></section>
            <dialog class="wwd-panel" id="wwd-dialog" aria-label="راه‌های ارتباطی ویلی‌وب">
                <form method="dialog"><button class="wwd-btn" aria-label="بستن" autofocus>×</button></form>
                <h2>راه‌های ارتباطی ویلی‌وب</h2><?php self::links(); ?>
            </dialog>
        </div>
        <?php
    }

    public static function settings(): void {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }
        $o = options();
        $fields = [
            'phone' => 'موبایل و واتساپ با کد کشور',
            'email' => 'ایمیل پشتیبانی',
            'telegram' => 'شناسه تلگرام',
            'instagram' => 'شناسه اینستاگرام',
        ];
        ?>
        <div class="wrap wwd wwd-page" dir="rtl">
            <div class="wwd-head"><h1>تنظیمات ویلی‌وب</h1><a class="wwd-more" href="<?php echo esc_url( self::url() ); ?>">میز پشتیبانی ←</a></div>
            <?php settings_errors(); ?>
            <form action="options.php" method="post">
                <?php settings_fields( OPTION ); ?>
                <section class="wwd-panel">
                    <h2>ظاهر صفحه ورود</h2>
                    <p>یک طرح انتخاب کنید. لوگوی ویلی‌وب در هر چهار طرح نمایش داده می‌شود.</p>
                    <div class="wwd-themes">
                        <?php foreach ( THEMES as $slug => $name ) : ?>
                            <div>
                                <label>
                                    <img src="<?php echo esc_url( asset( $slug . '.webp' ) ); ?>" alt="">
                                    <input type="radio" name="<?php echo esc_attr( OPTION ); ?>[theme]" value="<?php echo esc_attr( $slug ); ?>" <?php checked( $o['theme'], $slug ); ?>>
                                    <?php echo esc_html( $name ); ?>
                                </label>
                                <a href="<?php echo esc_url( asset( $slug . '.webp' ) ); ?>" target="_blank" rel="noopener" data-wwd-preview aria-label="<?php echo esc_attr( 'پیش‌نمایش ' . $name ); ?>">پیش‌نمایش</a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
                <div class="wwd-columns">
                    <section class="wwd-panel">
                        <h2>راه‌های ارتباطی</h2>
                        <p>برای مخفی کردن هر روش، فیلد آن را خالی بگذارید.</p>
                        <div class="wwd-fields">
                        <?php foreach ( $fields as $key => $label ) : ?>
                            <label><?php echo esc_html( $label ); ?>
                                <input dir="ltr" type="<?php echo 'email' === $key ? 'email' : 'text'; ?>" name="<?php echo esc_attr( OPTION . '[' . $key . ']' ); ?>" value="<?php echo esc_attr( $o[ $key ] ); ?>">
                            </label>
                        <?php endforeach; ?>
                        </div>
                    </section>
                    <section class="wwd-panel">
                        <h2>نمایش در مدیریت</h2>
                        <?php foreach ( self::FLAGS as $key => $label ) : ?>
                            <label class="wwd-check">
                                <input type="checkbox" name="<?php echo esc_attr( OPTION . '[' . $key . ']' ); ?>" value="1" <?php checked( $o[ $key ], 1 ); ?>>
                                <?php echo esc_html( $label ); ?>
                            </label>
                        <?php endforeach; ?>
                    </section>
                </div>
                <button class="wwd-btn wwd-solid" type="submit">ذخیره تنظیمات</button>
            </form>
            <dialog id="wwd-preview" aria-label="پیش‌نمایش صفحه ورود">
                <form method="dialog"><button class="wwd-btn" autofocus>بستن</button></form>
                <img alt="پیش‌نمایش صفحه ورود">
            </dialog>
        </div>
        <?php
    }
}
