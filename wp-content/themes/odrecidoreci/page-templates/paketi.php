<?php
/**
 * Template Name: Paketi
 *
 * @package odrecidoreci
 */

defined( 'ABSPATH' ) || exit;

get_header();
odr_section( 'page-hero' );
odr_section( 'packages', array( 'title' => false ) );
odr_section( 'packages-table' );
odr_section( 'testimonials' );
odr_section( 'faq' );
odr_section( 'cta-banner' );

get_footer();
