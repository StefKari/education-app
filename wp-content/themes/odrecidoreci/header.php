<?php
/**
 * Site header.
 *
 * @package odrecidoreci
 */

defined( 'ABSPATH' ) || exit;

$odr_nav = odr_nav_items();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#173f5f">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#sadrzaj">Preskoči na sadržaj</a>

<header class="site-header sticky top-0 z-50 border-b border-transparent bg-background transition-all" data-header>
	<div class="container-x grid h-24 grid-cols-[minmax(0,1fr)_auto] items-center gap-6 md:h-28 lg:flex lg:h-32 lg:justify-between lg:gap-8">
		<?php get_template_part( 'template-parts/logo', null, array( 'class' => 'h-[4.5rem] md:h-24 lg:h-28' ) ); ?>
		<button type="button" class="text-navy lg:hidden" data-menu-open aria-label="Otvori meni" aria-controls="glavni-meni" aria-expanded="false">
			<?php echo odr_icon( 'menu', 'h-7 w-7' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</button>
		<?php
		/*
		 * One responsive menu in the markup (no duplicate desktop/mobile navigation):
		 * an off-canvas panel below lg, an inline row from lg up.
		 */
		?>
		<div class="mobile-menu-overlay fixed inset-0 z-50 bg-navy lg:hidden" data-menu-close aria-hidden="true"></div>
		<nav id="glavni-meni" class="mobile-menu-panel fixed right-0 top-0 z-50 flex h-dvh w-72 max-w-[78vw] flex-col bg-card p-5 lg:static lg:z-auto lg:h-auto lg:w-auto lg:max-w-none lg:bg-transparent lg:p-0" aria-label="Glavni meni">
			<button type="button" class="self-end text-navy lg:hidden" data-menu-close aria-label="Zatvori meni">
				<?php echo odr_icon( 'x', 'h-6 w-6' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</button>
			<?php
			$odr_logo_id = (int) odr_opt( 'site_logo' );
			if ( $odr_logo_id ) {
				echo odr_image( // phpcs:ignore WordPress.Security.EscapeOutput
					$odr_logo_id,
					'medium',
					array(
						'class'       => 'mt-1 ml-2 h-16 w-auto self-start lg:hidden',
						'alt'         => '',
						'aria-hidden' => 'true',
						'sizes'       => '120px',
					)
				);
			}
			?>
			<ul class="mt-6 flex flex-col gap-0.5 lg:mt-0 lg:flex-row lg:items-center lg:gap-5 xl:gap-7">
				<?php foreach ( $odr_nav as $odr_item ) : ?>
					<li>
						<a href="<?php echo esc_url( $odr_item['url'] ); ?>" class="nav-link block rounded-lg px-3 py-2.5 font-serif text-xl text-navy transition-colors hover:bg-accent lg:rounded-none lg:p-0 lg:font-sans lg:text-sm lg:font-medium lg:whitespace-nowrap lg:text-foreground lg:hover:bg-transparent lg:hover:text-teal"<?php echo $odr_item['current'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $odr_item['label'] ); ?></a>
					</li>
				<?php endforeach; ?>
			</ul>
		</nav>
	</div>
</header>

<main id="sadrzaj">
