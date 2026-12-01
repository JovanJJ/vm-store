<?php
/**
 * Graceful fallback for the club inquiry form when its companion plugin is inactive.
 *
 * @package fishing-store
 */

defined( 'ABSPATH' ) || exit;

if ( defined( 'FCI_PLUGIN_ACTIVE' ) ) {
	return;
}

/** Show a clear error rather than accepting an inquiry that cannot be stored. */
function fishing_store_club_inquiry_plugin_unavailable() {
	$reference = strtolower( wp_generate_password( 24, false, false ) );
	set_transient(
		'fishing_store_club_inquiry_' . $reference,
		array(
			'status' => 'error',
			'errors' => array( 'Obrazac je trenutno nedostupan. Pokušajte ponovo kasnije.' ),
		),
		15 * MINUTE_IN_SECONDS
	);

	$page = get_page_by_path( 'klupske-majice' );
	$url  = $page ? get_permalink( $page ) : home_url( '/klupske-majice/' );

	wp_safe_redirect( add_query_arg( 'upit', $reference, $url ) );
	exit;
}
add_action( 'admin_post_nopriv_fishing_store_club_inquiry', 'fishing_store_club_inquiry_plugin_unavailable' );
add_action( 'admin_post_fishing_store_club_inquiry', 'fishing_store_club_inquiry_plugin_unavailable' );
