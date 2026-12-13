<?php
namespace Wiliweb\Desk;

defined( 'ABSPATH' ) || exit;

function defaults(): array {
	return array(
		'theme'     => 'peak',
		'banner'    => 1,
		'widget'    => 1,
		'bar'       => 1,
		'footer'    => 1,
		'reminder'  => 1,
		'phone'     => '989382145517',
		'email'     => 'info@wiliweb.ir',
		'telegram'  => 'wiliweb1',
		'instagram' => 'alireza.heydarrii',
	);
}

function options(): array {
	$values = (array) get_option( OPTION, array() ) + defaults();
	if ( ! is_string( $values['theme'] ) || ! isset( THEMES[ $values['theme'] ] ) ) {
		$values['theme'] = 'peak';
	}
	return $values;
}

function asset( string $name ): string {
	return plugins_url( 'assets/' . $name, FILE_PATH );
}
