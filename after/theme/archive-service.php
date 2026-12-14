<?php
/** All services. */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="content" class="fh-wrap fh-page">
	<h1>Garden services and prices</h1>
	<p class="fh-lead">These are starting prices for an average garden. We confirm the exact price in writing before any work starts.</p>
	<?php echo do_shortcode( '[fernhollow_services heading="h2"]' ); ?>
</main>
<?php
get_footer();
