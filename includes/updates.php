<?php
namespace Wiliweb\Desk;

defined( 'ABSPATH' ) || exit;

final class Updates {
    private const REPO = 'aheydarihd/wiliweb-desk';
    private const CACHE = 'wwd_release_v2';

    public static function register(): void {
        add_filter( 'update_plugins_github.com', [ self::class, 'check' ], 10, 3 );
        add_filter( 'plugins_api', [ self::class, 'details' ], 10, 3 );
        add_action( 'delete_site_transient_update_plugins', [ self::class, 'clear' ] );
    }

    public static function clear(): void {
        delete_site_transient( self::CACHE );
    }

    public static function parse( array $release ): array {
        if ( ! empty( $release['draft'] ) || ! empty( $release['prerelease'] )
            || ! preg_match( '/^v(\d+\.\d+\.\d+)$/D', $release['tag_name'] ?? '', $match ) ) {
            return [];
        }
        $url = 'https://github.com/' . self::REPO . '/releases';
        $package = $url . '/download/' . $match[0] . '/wiliweb-agency.zip';
        foreach ( (array) ( $release['assets'] ?? [] ) as $file ) {
            if ( $package === ( $file['browser_download_url'] ?? '' ) && 'uploaded' === ( $file['state'] ?? '' ) ) {
                return [
                    'slug' => PAGE,
                    'version' => $match[1],
                    'url' => $url . '/tag/' . $match[0],
                    'package' => $package,
                    'requires' => '6.3',
                    'requires_php' => '7.4',
                ];
            }
        }
        return [];
    }

    private static function release(): array {
        $cache = get_site_transient( self::CACHE );
        if ( is_array( $cache ) ) {
            return $cache;
        }
        $response = wp_safe_remote_get( 'https://api.github.com/repos/' . self::REPO . '/releases/latest', [
            'timeout' => 8,
            'redirection' => 0,
            'headers' => [ 'Accept' => 'application/vnd.github+json', 'User-Agent' => 'Wiliweb-Desk/' . VERSION ],
        ] );
        $result = [];
        if ( ! is_wp_error( $response ) && 200 === wp_remote_retrieve_response_code( $response ) ) {
            $result = self::parse( (array) json_decode( wp_remote_retrieve_body( $response ), true ) );
        }
        set_site_transient( self::CACHE, $result, $result ? 6 * HOUR_IN_SECONDS : 10 * MINUTE_IN_SECONDS );
        return $result;
    }

    public static function check( $update, $data, $file ) {
        if ( plugin_basename( FILE_PATH ) !== $file ) {
            return $update;
        }
        return self::release() ?: $update;
    }

    public static function details( $result, $action, $args ) {
        if ( 'plugin_information' !== $action || PAGE !== ( $args->slug ?? '' ) ) {
            return $result;
        }
        $release = self::release();
        if ( ! $release ) {
            return $result;
        }
        return (object) ( $release + [
            'name' => 'Wiliweb Desk',
            'author' => '<a href="https://wiliweb.com/">Wiliweb</a>',
            'homepage' => 'https://github.com/' . self::REPO,
            'download_link' => $release['package'],
            'sections' => [
                'description' => 'تم‌های صفحه ورود و میز پشتیبانی ویلی‌وب برای وردپرس.',
                'changelog' => '<a href="' . esc_url( $release['url'] ) . '" target="_blank" rel="noopener">تغییرات این نسخه در گیت‌هاب</a>',
            ],
        ] );
    }
}
