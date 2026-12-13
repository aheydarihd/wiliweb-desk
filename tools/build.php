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
if ( empty( $version[1] ) || strpos( $main, "const VERSION = '" . $version[1] . "';" ) === false ) {
    throw new RuntimeException( 'Plugin versions must match' );
}
$files = [
    'LICENSE', 'wiliweb-agency.php', 'uninstall.php', 'includes/admin.php', 'includes/updates.php',
    'assets/logo.png', 'assets/damavand.webp', 'assets/admin.css', 'assets/admin.js',
    'assets/font.css', 'assets/login.css', 'assets/OFL.txt', 'assets/vazirmatn.woff2',
    'assets/peak.webp', 'assets/paper.webp', 'assets/night.webp', 'assets/vista.webp',
];
$zip = new ZipArchive();
$path = $dir . '/wiliweb-agency.zip';
if ( true !== $zip->open( $path, ZipArchive::CREATE | ZipArchive::OVERWRITE ) ) {
    throw new RuntimeException( 'Cannot open archive' );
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
