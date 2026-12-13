<?php
namespace Wiliweb\Desk;

defined( 'ABSPATH' ) || exit;

?>
<div class="wrap wwd wwd-page" dir="rtl">
	<div class="wwd-head"><h1>تنظیمات ویلی‌وب</h1><a class="wwd-more" href="<?php echo esc_url( self::url() ); ?>">میز پشتیبانی ←</a></div>
	<?php settings_errors(); ?>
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
						<a href="<?php echo esc_url( asset( 'previews/' . $slug . '.webp' ) ); ?>" target="_blank" rel="noopener" data-wwd-preview="<?php echo isset( SCENES[ $slug ] ) ? esc_attr( $slug ) : ''; ?>" aria-label="<?php echo esc_attr( 'پیش‌نمایش ' . $name ); ?>"><?php echo isset( SCENES[ $slug ] ) ? 'نمایش زنده' : 'پیش‌نمایش'; ?></a>
					</div>
				<?php endforeach; ?>
			</div>
		</section>
		<div class="wwd-columns">
			<section class="wwd-panel">
				<h2>راه‌های ارتباطی</h2>
				<p>برای مخفی کردن هر روش، فیلد آن را خالی بگذارید.</p>
				<div class="wwd-fields">
				<?php foreach ( $fields as $key => $label ) : ?>
					<label><?php echo esc_html( $label ); ?>
						<input dir="ltr" type="<?php echo 'email' === $key ? 'email' : 'text'; ?>" name="<?php echo esc_attr( OPTION . '[' . $key . ']' ); ?>" value="<?php echo esc_attr( $o[ $key ] ); ?>">
					</label>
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
	<dialog id="wwd-preview" aria-label="پیش‌نمایش صفحه ورود">
		<form method="dialog"><button class="wwd-btn" autofocus>بستن</button></form>
		<img alt="پیش‌نمایش صفحه ورود">
		<?php Login::scene(); ?>
	</dialog>
</div>
