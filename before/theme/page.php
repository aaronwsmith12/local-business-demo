<?php get_header(); ?>
<table width="960" cellpadding="0" cellspacing="0"><tr>
<td id="main">
<?php while ( have_posts() ) : the_post(); ?>
<h2><?php the_title(); ?></h2>
<?php the_content(); ?>
<?php endwhile; ?>
</td>
<?php get_sidebar(); ?>
</tr></table>
<?php get_footer();
