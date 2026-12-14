<?php
/**
 * Template Name: Pripremna nastava
 *
 * @package odrecidoreci
 */

defined( 'ABSPATH' ) || exit;

get_header();
odr_section( 'page-hero' );
odr_section(
	'teaching',
	array(
		'detailed'   => true,
		'image'      => odr_field( 'teaching_image' ),
		'step_label' => odr_field( 'step_label', 'Korak' ),
	)
);
odr_section( 'faq', array( 'wide' => true ) );
odr_section( 'cta-banner' );

get_footer();
