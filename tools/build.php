<?php
// Run from a checkout using PHP CLI with ext-zip.
if ( PHP_SAPI !== 'cli' ) {
    exit;
}
$root = dirname( __DIR__ );
$dir = $root . '/dist';
if ( ! is_dir( $dir ) && ! mkdir( $dir, 0755, true ) ) {
    throw new RuntimeException( 'Cannot create dist' );
}
$main = file_get_contents( $root . '/wiliweb-agency.php' );
preg_match( '/Version: (\d+\.\d+\.\d+)/', $main, $version );
if ( empty( $version[1] ) || ! preg_match( "/const VERSION\s*=\s*'([^']+)';/", $main, $code ) || $code[1] !== $version[1] ) {
    throw new RuntimeException( 'Plugin versions must match' );
}
$files = [
    'LICENSE', 'readme.txt', 'wiliweb-agency.php', 'uninstall.php', 'includes/functions.php', 'includes/class-updates.php',
    'includes/class-plugin.php', 'includes/class-login.php', 'admin/class-admin.php',
    'admin/views/dashboard-banner.php', 'admin/views/dashboard-widget.php', 'admin/views/support.php', 'admin/views/settings.php',
    'assets/images/logo.png', 'assets/images/damavand.webp', 'assets/images/menu.svg',
    'assets/images/banner.webp', 'assets/images/icon.svg', 'assets/css/plugin-list.css',
    'assets/css/admin.css', 'assets/css/font.css', 'assets/css/login.css', 'assets/css/motion.css',
    'assets/js/admin.js', 'assets/js/motion.js', 'assets/fonts/OFL.txt', 'assets/fonts/vazirmatn.woff2',
    'assets/previews/peak.webp', 'assets/previews/paper.webp', 'assets/previews/night.webp', 'assets/previews/vista.webp',
    'assets/previews/orbit.webp', 'assets/previews/silk.webp', 'assets/previews/pond.webp', 'assets/previews/prism.webp',
];
$zip = new ZipArchive();
$path = $dir . '/wiliweb-agency.zip';
if ( true !== $zip->open( $path, ZipArchive::CREATE | ZipArchive::OVERWRITE ) ) {
    throw new RuntimeException( 'Cannot open archive' );
}
foreach ( [ 'peak', 'paper', 'night', 'vista', 'orbit', 'silk', 'pond', 'prism' ] as $theme ) {
    $files[] = 'assets/previews/mobile/' . $theme . '.webp';
}
foreach ( $files as $file ) {
    $source = $root . '/' . $file;
    if ( ! is_file( $source ) || ! filesize( $source ) || ! $zip->addFile( $source, 'wiliweb-agency/' . $file ) ) {
        throw new RuntimeException( 'Missing file: ' . $file );
    }
}
if ( ! $zip->close() ) {
    throw new RuntimeException( 'Failed to write ZIP' );
}
echo 'v' . $version[1] . ' SHA256 ' . hash_file( 'sha256', $path ) . PHP_EOL;
