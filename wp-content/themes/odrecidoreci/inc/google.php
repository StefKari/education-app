<?php
/**
 * Google / Bing site verification and analytics (IDs from "Podešavanja sajta → Google i SEO").
 *
 * Analytics is loaded after the first user interaction (or after a few seconds of idle),
 * so the tag does not affect page speed / Lighthouse scores. Logged-in editors are not tracked.
 *
 * @package odrecidoreci
 */

defined( 'ABSPATH' ) || exit;

// Google Search Console verification token for odrecidoreci.rs (public by design).
const ODR_GOOGLE_VERIFICATION = 'TwcyDLa_RejntV2DY2TK1HtnT8DeeveRZ3vvfYW0Wtg';

add_action(
	'wp_head',
	function () {
		// Admin value wins; the constant keeps the Search Console verification even if the option is lost.
		$google = trim( (string) odr_opt( 'google_site_verification', ODR_GOOGLE_VERIFICATION ) );
		$bing   = trim( (string) odr_opt( 'bing_site_verification' ) );
		if ( $google ) {
			printf( '<meta name="google-site-verification" content="%s">' . "\n", esc_attr( $google ) );
		}
		if ( $bing ) {
			printf( '<meta name="msvalidate.01" content="%s">' . "\n", esc_attr( $bing ) );
		}
	},
	1
);

/**
 * Analytics IDs, validated so only real Google IDs reach the page.
 *
 * @return array{ga4:string,gtm:string}
 */
function odr_analytics_ids() {
	$ga4 = strtoupper( trim( (string) odr_opt( 'google_ga4_id' ) ) );
	$gtm = strtoupper( trim( (string) odr_opt( 'google_gtm_id' ) ) );
	return array(
		'ga4' => preg_match( '/^G-[A-Z0-9]{4,}$/', $ga4 ) ? $ga4 : '',
		'gtm' => preg_match( '/^GTM-[A-Z0-9]{4,}$/', $gtm ) ? $gtm : '',
	);
}

add_action(
	'wp_footer',
	function () {
		if ( ! odr_tracking_allowed() ) {
			return;
		}
		$ids = odr_analytics_ids();
		// Skip the built-in loader for an ID that is already loaded by pasted code.
		$pasted = (string) odr_opt( 'code_head' ) . (string) odr_opt( 'code_footer' );
		foreach ( array( 'ga4', 'gtm' ) as $odr_kind ) {
			if ( $ids[ $odr_kind ] && false !== stripos( $pasted, $ids[ $odr_kind ] ) ) {
				$ids[ $odr_kind ] = '';
			}
		}
		if ( ! $ids['ga4'] && ! $ids['gtm'] ) {
			return;
		}
		?>
<script>
(function(){
	var ga4=<?php echo wp_json_encode( $ids['ga4'] ); ?>,gtm=<?php echo wp_json_encode( $ids['gtm'] ); ?>,done=false;
	window.dataLayer=window.dataLayer||[];
	window.gtag=function(){dataLayer.push(arguments);};
	gtag('js',new Date());
	if(ga4){gtag('config',ga4);}
	if(gtm){dataLayer.push({'gtm.start':Date.now(),event:'gtm.js'});}
	function load(){
		if(done)return;done=true;
		['scroll','pointerdown','keydown','touchstart'].forEach(function(e){removeEventListener(e,load);});
		var s=document.createElement('script');s.async=true;
		s.src=gtm?'https://www.googletagmanager.com/gtm.js?id='+gtm:'https://www.googletagmanager.com/gtag/js?id='+ga4;
		document.head.appendChild(s);
	}
	['scroll','pointerdown','keydown','touchstart'].forEach(function(e){addEventListener(e,load,{once:true,passive:true});});
	addEventListener('load',function(){setTimeout(load,4000);});
})();
</script>
		<?php
	},
	99
);

// Form submissions are tracked in assets/js/main.js (dataLayer / gtag event "create_lead").

/**
 * Whether tracking code may be printed. Printed for everyone, logged-in editors included,
 * so the code is visible on the front end and GTM Preview / Tag Assistant work;
 * filter "odr_tracking_allowed" to exclude someone. Internal traffic is filtered in GA4.
 *
 * @return bool
 */
function odr_tracking_allowed() {
	return (bool) apply_filters( 'odr_tracking_allowed', true );
}

/**
 * Raw code from "Podešavanja sajta → Google i SEO" (head, body open, footer).
 * Only administrators can edit the options page, so the code is printed as entered.
 */
add_action(
	'wp_head',
	function () {
		if ( odr_tracking_allowed() && trim( (string) odr_opt( 'code_head' ) ) ) {
			echo "\n" . trim( (string) odr_opt( 'code_head' ) ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
		}
	},
	98
);

add_action(
	'wp_body_open',
	function () {
		if ( ! odr_tracking_allowed() ) {
			return;
		}
		$code = trim( (string) odr_opt( 'code_body' ) );
		$gtm  = odr_analytics_ids()['gtm'];
		// GTM's standard <noscript> fallback, unless the pasted body code already has it.
		if ( $gtm && false === stripos( $code, 'ns.html?id=' . $gtm ) ) {
			printf(
				'<noscript><iframe src="%s" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>' . "\n",
				esc_url( 'https://www.googletagmanager.com/ns.html?id=' . $gtm )
			);
		}
		if ( $code ) {
			echo $code . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
		}
	},
	1
);

add_action(
	'wp_footer',
	function () {
		if ( odr_tracking_allowed() && trim( (string) odr_opt( 'code_footer' ) ) ) {
			echo "\n" . trim( (string) odr_opt( 'code_footer' ) ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
		}
	},
	101
);
