<?php
/**
 * Template Name: Landing page (Arabic RTL)
 *
 * Assign this template to a page. The text below is Arabic sample copy; edit it in this file
 * or replace the strings with get_post_meta() / ACF fields for client use.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header(); ?>
<section class="hero">
	<div class="wrap">
		<h1>مواقع سريعة وواضحة لنشاطك</h1>
		<p>نصمم ونطوّر مواقع ومتاجر إلكترونية تعمل بسلاسة على الجوال، مع دعم كامل للغة العربية والكتابة من اليمين إلى اليسار.</p>
		<a class="btn" href="#contact">تواصل معنا</a>
	</div>
</section>
<section class="services">
	<div class="wrap">
		<h2>خدماتنا</h2>
		<div class="service-grid">
			<div class="service"><h3>مواقع تعريفية</h3><p>صفحات واضحة وسريعة التحميل تعرض نشاطك.</p></div>
			<div class="service"><h3>متاجر إلكترونية</h3><p>عرض المنتجات والسلة والدفع بشكل صحيح.</p></div>
			<div class="service"><h3>صيانة ودعم</h3><p>تحديثات ونسخ احتياطية وإصلاحات صغيرة.</p></div>
		</div>
	</div>
</section>
<section class="content" id="contact">
	<div class="wrap">
		<h2>تواصل معنا</h2>
		<p>اكتب لنا عن مشروعك وسنرد عليك في أقرب وقت.</p>
		<?php while ( have_posts() ) : the_post(); the_content(); endwhile; ?>
	</div>
</section>
<?php get_footer();
