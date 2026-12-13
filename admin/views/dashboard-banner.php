<?php
namespace Wiliweb\Desk;

defined( 'ABSPATH' ) || exit;

?>
<section class="wwd wwd-banner" dir="rtl" aria-label="پشتیبانی ویلی‌وب">
	<?php self::logo(); ?>
	<div class="wwd-title"><strong>میز پشتیبانی ویلی‌وب</strong><small><?php echo esc_html( get_bloginfo( 'name' ) ); ?></small></div>
	<div class="wwd-panorama" aria-hidden="true"></div>
	<div class="wwd-actions">
		<?php self::primary(); ?>
		<a class="wwd-btn" href="<?php echo esc_url( self::url( '#wwd-report' ) ); ?>">گزارش مشکل</a>
		<a class="wwd-more" href="<?php echo esc_url( self::url() ); ?>">همه خدمات <span class="dashicons dashicons-arrow-left-alt2" aria-hidden="true"></span></a>
	</div>
</section>
