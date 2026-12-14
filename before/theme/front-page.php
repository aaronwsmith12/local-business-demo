<?php get_header(); ?>
<div id="slider">
<?php foreach ( array( 'garden-path', 'shade-border', 'clipped-hedge', 'new-bed', 'raised-beds' ) as $slide ) : ?>
<img src="<?php echo fh2011_img( $slide ); ?>">
<?php endforeach; ?>
</div>
<table width="960" cellpadding="0" cellspacing="0"><tr>
<td id="main">
<h2>Welcome To Our Website!</h2>
<p>Welcome to the website of Fernhollow Garden Care. We are a family run business and we have been looking after gardens in the area for many years. No job is too big or too small! Whatever your garden needs we can help. We pride ourselves on our friendly and reliable service and competitive prices. Please have a look around our website and do not hesitate to contact us if you have any questions.</p>
<h2>What We Do</h2>
<p>We do garden maintenance, lawn care, weeding, planting, hedge cutting, shrub pruning, mulching, leaf clearing, garden clean ups, bed design, and much more. <a href="<?php echo home_url( '/our-services/' ); ?>">Click here</a> for more information.</p>
<h2>Our Recent Work</h2>
<div class="thumbs">
<?php foreach ( array( 'cottage-path', 'rose-arch', 'mulched-fern', 'shade-border', 'new-bed', 'clipped-hedge' ) as $thumb ) : ?>
<img src="<?php echo fh2011_img( $thumb ); ?>">
<?php endforeach; ?>
</div>
</td>
<?php get_sidebar(); ?>
</tr></table>
<?php get_footer();
