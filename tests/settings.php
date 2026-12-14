<?php
namespace Wiliweb\Desk;

if ( PHP_SAPI !== 'cli' ) {
    exit;
}
define( 'ABSPATH', __DIR__ );
const OPTION = 'wiliweb_desk_options';
const THEMES = [ 'peak' => 'Peak' ];
require dirname( __DIR__ ) . '/includes/functions.php';
require dirname( __DIR__ ) . '/admin/class-admin.php';

function get_option( $name, $fallback ) {
    return $GLOBALS['stored_options'] ?? $fallback;
}
function add_settings_error( $option, $code, $message ) {
    $GLOBALS['field_errors'][] = $code;
}
function is_email( $email ) {
    return filter_var( $email, FILTER_VALIDATE_EMAIL );
}

$original = defaults();
// A legacy installation may still have the removed toolbar switch enabled.
$GLOBALS['stored_options'] = [ 'bar' => 1 ] + $original;
$saved = Admin::sanitize( $GLOBALS['stored_options'] );
if ( array_key_exists( 'bar', $original ) || $saved !== $original ) {
    throw new \RuntimeException( 'Only the legacy toolbar setting should be removed' );
}
unset( $GLOBALS['stored_options'] );
foreach ( [
    [ 'phone', '۰۹۱۲ ۱۲۳ ۴۵۶۷', '989121234567' ],
    [ 'phone', '٠٠٩٨٩١٢١٢٣٤٥٦٧', '989121234567' ],
    [ 'phone', '+44 7700-900123', '447700900123' ],
    [ 'phone', '+', false ],
    [ 'phone', '++989121234567', false ],
    [ 'phone', '۰۹۱', false ],
    [ 'telegram', '@', false ],
    [ 'instagram', '@@', false ],
    [ 'instagram', '@example.test', 'example.test' ],
    [ 'email', 'invalid', false ],
    [ 'phone', '', '' ],
    [ 'telegram', ' ', '' ],
] as [ $key, $input, $expected ] ) {
    $GLOBALS['field_errors'] = [];
    $values = Admin::sanitize( [ $key => $input ] );
    $errors = false === $expected ? [ 'invalid_' . $key ] : [];
    if ( $GLOBALS['field_errors'] !== $errors || $values[ $key ] !== ( false === $expected ? $original[ $key ] : $expected ) ) {
        throw new \RuntimeException( 'Unexpected contact validation for ' . $key . ' ' . $input );
    }
    foreach ( [ 'phone', 'email', 'telegram', 'instagram' ] as $other ) {
        if ( $other !== $key && $original[ $other ] !== $values[ $other ] ) {
            throw new \RuntimeException( 'Missing contact was cleared: ' . $other );
        }
    }
}
echo "Contact checks passed.\n";
