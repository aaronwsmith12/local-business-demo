<?php
/**
 * Template Name: Elementor, full width
 *
 * The page body is whatever was built in Elementor.
 */
defined( 'ABSPATH' ) || exit;
get_header();
the_post();
?>
<main id="content">
	<?php the_content(); ?>
</main>
<?php
get_footer();
