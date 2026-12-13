<?php
namespace Wiliweb\Desk;

defined( 'ABSPATH' ) || exit;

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
