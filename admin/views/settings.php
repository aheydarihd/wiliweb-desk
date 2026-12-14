<?php
namespace Wiliweb\Desk;

defined( 'ABSPATH' ) || exit;

?>
<div class="wrap wwd wwd-page" dir="rtl">
	<div class="wwd-head"><h1>تنظیمات ویلی‌وب</h1><a class="wwd-more" href="<?php echo esc_url( self::url() ); ?>">میز پشتیبانی ←</a></div>
	<?php if ( $errors ) : ?>
		<p class="wwd-form-error" role="alert"><a href="#wwd-contact-fields">اطلاعات تماس را بررسی کنید.</a> مقدارهای نامعتبر ذخیره نشدند.</p>
	<?php else : ?>
		<?php settings_errors( 'general' ); ?>
	<?php endif; ?>
	<form action="options.php" method="post">
		<?php settings_fields( OPTION ); ?>
		<section class="wwd-panel">
			<h2>ظاهر صفحه ورود</h2>
			<p>یک طرح انتخاب کنید. لوگوی ویلی‌وب در همه طرح‌ها نمایش داده می‌شود.</p>
			<div class="wwd-themes">
				<?php foreach ( THEMES as $slug => $name ) : ?>
					<div>
						<label>
							<img src="<?php echo esc_url( asset( 'previews/' . $slug . '.webp' ) ); ?>" alt="">
							<input type="radio" name="<?php echo esc_attr( OPTION ); ?>[theme]" value="<?php echo esc_attr( $slug ); ?>" <?php checked( $o['theme'], $slug ); ?>>
							<?php echo esc_html( $name ); ?>
						</label>
						<a href="<?php echo esc_url( asset( 'previews/' . $slug . '.webp' ) ); ?>" target="_blank" rel="noopener"
							data-wwd-mobile="<?php echo esc_url( asset( 'previews/mobile/' . $slug . '.webp' ) ); ?>"
							data-wwd-preview="<?php echo isset( SCENES[ $slug ] ) ? esc_attr( $slug ) : ''; ?>"
							aria-label="<?php echo esc_attr( 'پیش‌نمایش ' . $name ); ?>"><?php echo isset( SCENES[ $slug ] ) ? 'نمایش زنده' : 'پیش‌نمایش'; ?></a>
					</div>
				<?php endforeach; ?>
			</div>
		</section>
		<div class="wwd-columns">
			<section class="wwd-panel" id="wwd-contact-fields">
				<h2>راه‌های ارتباطی</h2>
				<p>برای مخفی کردن هر روش، فیلد آن را خالی بگذارید.</p>
				<div class="wwd-fields">
				<?php foreach ( $fields as $key => $label ) : ?>
					<?php $error = $errors[ 'invalid_' . $key ] ?? ''; ?>
					<div>
						<label for="wwd-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label>
						<input id="wwd-<?php echo esc_attr( $key ); ?>" dir="ltr"
							type="<?php echo 'email' === $key ? 'email' : ( 'phone' === $key ? 'tel' : 'text' ); ?>"
							name="<?php echo esc_attr( OPTION . '[' . $key . ']' ); ?>" value="<?php echo esc_attr( $o[ $key ] ); ?>"
							<?php if ( $error ) : ?>
								aria-invalid="true" aria-describedby="wwd-error-<?php echo esc_attr( $key ); ?>"
							<?php elseif ( 'phone' === $key ) : ?>
								aria-describedby="wwd-phone-help"
							<?php endif; ?>
							>
						<?php if ( $error ) : ?>
							<small class="wwd-field-error" id="wwd-error-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $error ); ?></small>
						<?php endif; ?>
						<?php if ( 'phone' === $key ) : ?>
							<small id="wwd-phone-help">مثلاً <bdi dir="ltr">۰۹۱۲۱۲۳۴۵۶۷</bdi> یا <bdi dir="ltr">+989121234567</bdi></small>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
				</div>
			</section>
			<section class="wwd-panel">
				<h2>نمایش در مدیریت</h2>
				<?php foreach ( self::FLAGS as $key => $label ) : ?>
					<label class="wwd-check">
						<input type="checkbox" name="<?php echo esc_attr( OPTION . '[' . $key . ']' ); ?>" value="1" <?php checked( $o[ $key ], 1 ); ?>>
						<?php echo esc_html( $label ); ?>
					</label>
				<?php endforeach; ?>
			</section>
		</div>
		<button class="wwd-btn wwd-solid" type="submit">ذخیره تنظیمات</button>
	</form>
	<?php if ( current_user_can( 'update_plugins' ) ) : ?>
		<?php $status = Updates::status(); ?>
		<div class="wwd-update">
			<span>ویلی‌وب دسک <?php echo esc_html( VERSION ); ?></span>
			<?php if ( ! empty( $status['success'] ) ) : ?>
				<span>آخرین بررسی موفق گیت‌هاب در <?php echo esc_html( wp_date( 'Y/m/d H:i', $status['success'] ) ); ?> · نسخهٔ <?php echo esc_html( $status['version'] ); ?></span>
			<?php endif; ?>
			<?php if ( isset( $status['ok'] ) && ! $status['ok'] ) : ?>
				<span class="wwd-field-error">در آخرین تلاش، اطلاعات انتشار دریافت نشد.</span>
			<?php endif; ?>
			<a href="<?php echo esc_url( self_admin_url( 'update-core.php?force-check=1' ) ); ?>">بررسی دوبارهٔ به‌روزرسانی‌ها</a>
		</div>
	<?php endif; ?>
	<dialog id="wwd-preview" aria-labelledby="wwd-preview-title">
		<form method="dialog"><strong id="wwd-preview-title">پیش‌نمایش صفحه ورود</strong><button class="wwd-btn" autofocus>بستن</button></form>
		<div class="wwd-frame">
			<picture>
				<source media="(max-width: 850px)">
				<img alt="پیش‌نمایش صفحه ورود">
			</picture>
			<?php Login::scene(); ?>
		</div>
	</dialog>
</div>
