<?php
namespace Wiliweb\Desk;

if ( PHP_SAPI !== 'cli' ) {
    exit;
}
define( 'ABSPATH', __DIR__ );
const PAGE = 'wiliweb-agency';
require dirname( __DIR__ ) . '/includes/class-updates.php';

$asset = 'https://github.com/aheydarihd/wiliweb-desk/releases/download/v2.1.0/wiliweb-agency.zip';
$valid = [
    'tag_name' => 'v2.1.0',
    'assets' => [ [ 'browser_download_url' => $asset, 'state' => 'uploaded' ] ],
];
$parsed = Updates::parse( $valid );
if ( '2.1.0' !== $parsed['version'] || $asset !== $parsed['package'] || PAGE !== $parsed['slug'] ) {
    throw new \RuntimeException( 'Valid release ignored' );
}
foreach ( [
    [ 'prerelease' => true ],
    [ 'draft' => true ],
    [ 'tag_name' => 'v2.1.0-rc' ],
    [ 'tag_name' => 'v2.2.0' ],
    [ 'assets' => [] ],
    [ 'assets' => [ [ 'browser_download_url' => 'https://example.org/other.zip', 'state' => 'uploaded' ] ] ],
] as $change ) {
    if ( Updates::parse( $change + $valid ) ) {
        throw new \RuntimeException( 'Unexpected package accepted' );
    }
}
// Model the WordPress "Check again" action without talking to GitHub.
function current_user_can( $cap ) {
    return 'update_plugins' === $cap && $GLOBALS['can_update'];
}
function delete_site_transient( $key ) {
    $GLOBALS['deleted'][] = $key;
}
function add_filter( $hook, $handler ) {
    $GLOBALS['hooks'][ $hook ] = $handler;
}
function remove_filter( $hook, $handler ) {
    if ( ( $GLOBALS['hooks'][ $hook ] ?? null ) === $handler ) {
        unset( $GLOBALS['hooks'][ $hook ] );
    }
}
$GLOBALS['deleted'] = [];
$GLOBALS['can_update'] = true;
Updates::manual_check();
$_GET['force-check'] = '1';
$GLOBALS['can_update'] = false;
Updates::manual_check();
if ( $GLOBALS['deleted'] || ! empty( $GLOBALS['hooks'] ) ) {
    throw new \RuntimeException( 'Ordinary or unauthorized check changed the cache' );
}
$GLOBALS['can_update'] = true;
Updates::manual_check();
if ( [ 'wwd_release_v2' ] !== $GLOBALS['deleted'] ) {
    throw new \RuntimeException( 'Manual refresh must clear only the release cache' );
}
$cached = (object) [ 'last_checked' => time(), 'response' => [ 'other/plugin.php' => 'kept' ] ];
$read = $GLOBALS['hooks']['site_transient_update_plugins']( $cached );
if ( isset( $read->last_checked ) || ! isset( $cached->last_checked ) || $cached->response !== $read->response || $GLOBALS['hooks'] ) {
    throw new \RuntimeException( 'Expected a single fresh read without mutating unrelated data' );
}
echo "Release and manual refresh checks passed.\n";
