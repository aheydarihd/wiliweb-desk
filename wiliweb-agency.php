<?php
/**
 * Plugin Name: Wiliweb Desk
 * Plugin URI: https://github.com/aheydarihd/wiliweb-desk
 * Description: میز پشتیبانی ویلی‌وب، گزارش مشکل و هشت طرح برای صفحه ورود وردپرس.
 * Version: 2.1.0
 * Requires at least: 6.3
 * Requires PHP: 7.4
 * Author: Wiliweb
 * Author URI: https://wiliweb.com/
 * Update URI: https://github.com/aheydarihd/wiliweb-desk
 * License: GPL-2.0-or-later
 * Text Domain: wiliweb-agency
 */

namespace Wiliweb\Desk;

defined( 'ABSPATH' ) || exit;

const VERSION   = '2.1.0';
const FILE_PATH = __FILE__;
const WEBSITE   = 'https://wiliweb.com/';
const OPTION    = 'wiliweb_desk_options';
const PAGE      = 'wiliweb-agency';
const SCENES    = array(
	'orbit' => 'مدار',
	'silk'  => 'حریر',
	'pond'  => 'برکه',
	'prism' => 'منشور',
);
const THEMES    = SCENES + array(
	'peak'  => 'دماوند',
	'paper' => 'سپید',
	'night' => 'شب',
	'vista' => 'چشم‌انداز',
);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/class-plugin.php';

Plugin::register();
