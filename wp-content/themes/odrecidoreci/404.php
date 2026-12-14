<?php
/**
 * Not found.
 *
 * @package odrecidoreci
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="container-x flex min-h-[60vh] items-center justify-center py-20">
	<div class="max-w-md text-center">
		<p class="font-serif text-7xl font-bold text-navy" aria-hidden="true">404</p>
		<h1 class="mt-4 text-4xl">Stranica nije pronađena</h1>
		<p class="mt-3 text-muted-foreground">Stranica koju tražite ne postoji ili je premeštena.</p>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary mt-8">Nazad na početnu</a>
	</div>
</section>
<?php
get_footer();
