<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header(); ?>
<section class="hero">
	<div class="wrap">
		<h1><?php bloginfo( 'name' ); ?></h1>
		<p><?php bloginfo( 'description' ); ?></p>
		<a class="btn" href="#services"><?php esc_html_e( 'Our services', 'rtl-business' ); ?></a>
	</div>
</section>
<section class="services" id="services">
	<div class="wrap">
		<h2><?php esc_html_e( 'Services', 'rtl-business' ); ?></h2>
		<div class="service-grid">
			<?php foreach ( rtlb_services() as $svc ) : ?>
				<div class="service"><h3><?php echo esc_html( $svc['title'] ); ?></h3><p><?php echo esc_html( $svc['text'] ); ?></p></div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php get_footer();
