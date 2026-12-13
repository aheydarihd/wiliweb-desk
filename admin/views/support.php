<?php
namespace Wiliweb\Desk;

defined( 'ABSPATH' ) || exit;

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
	<div class="wwd-columns wwd-support-grid<?php echo $technical ? '' : ' wwd-basic'; ?>">
		<section class="wwd-panel" id="wwd-report">
			<h2><span class="dashicons dashicons-edit-page" aria-hidden="true"></span>گزارش مشکل</h2>
			<p id="wwd-help">متن را ویرایش کنید. رمز عبور یا اطلاعات مشتری‌ها را وارد نکنید.</p>
			<label class="screen-reader-text" for="wwd-text">متن گزارش</label>
			<textarea id="wwd-text" rows="8" maxlength="1400" dir="auto" aria-describedby="wwd-help"><?php echo esc_textarea( $report ); ?></textarea>
			<?php if ( $technical ) : ?>
				<label class="wwd-check hide-if-no-js"><input type="checkbox" id="wwd-include">اطلاعات فنی سایت هم به گزارش اضافه شود</label>
				<pre dir="auto" id="wwd-extra" hidden>
				<?php
				foreach ( $technical as $key => $value ) {
					echo esc_html( $key . ': ' . $value ) . "\n";
				}
				?>
				</pre>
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
				<section class="wwd-panel" id="wwd-contacts"><h2>راه‌های ارتباطی</h2><div class="wwd-directory"><?php self::links(); ?></div></section>
	</div>
	<dialog class="wwd-panel" id="wwd-dialog" aria-label="راه‌های ارتباطی ویلی‌وب">
		<form method="dialog"><button class="wwd-btn" aria-label="بستن" autofocus>×</button></form>
		<h2>راه‌های ارتباطی ویلی‌وب</h2><?php self::links(); ?>
	</dialog>
</div>
