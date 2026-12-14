<?php
/**
 * Default page template (e.g. privacy policy).
 *
 * @package odrecidoreci
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class(); ?>>
		<header class="bg-navy">
			<div class="container-x py-20 md:py-24">
				<h1 class="max-w-3xl text-5xl !text-on-dark md:text-6xl"><?php the_title(); ?></h1>
				<div class="gold-line mt-6" aria-hidden="true"></div>
			</div>
		</header>
		<div class="entry-content container-x max-w-3xl py-14 leading-relaxed md:py-16">
			<?php the_content(); ?>
		</div>
	</article>
	<?php
endwhile;
get_footer();
