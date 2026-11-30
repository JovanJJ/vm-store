<?php
/**
 * WooCommerce classic checkout presentation and launch defaults.
 *
 * @package fishing-store
 */

/** Default checkout country to Serbia when the customer has no saved value. */
function fishing_store_checkout_default_country( $country, $input = '' ) {
	return 'RS';
}
add_filter( 'default_checkout_billing_country', 'fishing_store_checkout_default_country', 10, 2 );
add_filter( 'default_checkout_shipping_country', 'fishing_store_checkout_default_country', 10, 2 );

/** Limit storefront selling/delivery destinations to Serbia for the initial launch. */
function fishing_store_checkout_allowed_countries( $countries ) {
	if ( is_admin() ) {
		return $countries;
	}

	$all_countries = function_exists( 'WC' ) && WC()->countries ? WC()->countries->get_countries() : array();

	return isset( $all_countries['RS'] ) ? array( 'RS' => $all_countries['RS'] ) : $countries;
}
add_filter( 'woocommerce_countries_allowed_countries', 'fishing_store_checkout_allowed_countries' );

/** Keep guest checkout available while continuing to use WooCommerce checkout. */
add_filter( 'woocommerce_checkout_registration_required', '__return_false' );

/** Localize and simplify WooCommerce's native billing/shipping/order fields. */
function fishing_store_checkout_fields( $fields ) {
	$labels = array(
		'first_name' => 'Ime',
		'last_name'  => 'Prezime',
		'country'    => 'Država',
		'address_1'  => 'Ulica i kućni broj',
		'address_2'  => 'Dodatne informacije o adresi (opciono)',
		'city'       => 'Grad',
		'state'      => 'Okrug',
		'postcode'   => 'Poštanski broj',
		'phone'      => 'Telefon',
		'email'      => 'Imejl adresa',
	);

	foreach ( array( 'billing', 'shipping' ) as $fieldset ) {
		if ( empty( $fields[ $fieldset ] ) ) {
			continue;
		}

		unset( $fields[ $fieldset ][ $fieldset . '_company' ] );

		foreach ( $labels as $key => $label ) {
			$field_key = $fieldset . '_' . $key;
			if ( isset( $fields[ $fieldset ][ $field_key ] ) ) {
				$fields[ $fieldset ][ $field_key ]['label'] = $label;
				if ( 'address_1' === $key ) {
					$fields[ $fieldset ][ $field_key ]['placeholder'] = 'Ulica i kućni broj';
				} elseif ( 'address_2' === $key ) {
					$fields[ $fieldset ][ $field_key ]['placeholder'] = 'Stan, sprat, ulaz (opciono)';
				}
			}
		}
	}

	if ( isset( $fields['order']['order_comments'] ) ) {
		$fields['order']['order_comments']['label']       = 'Napomena za dostavu (opciono)';
		$fields['order']['order_comments']['placeholder'] = 'Dodatne informacije za kurira';
		$fields['order']['order_comments']['required']    = false;
	}

	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'fishing_store_checkout_fields' );

/** Use the native Cash on Delivery gateway with Serbian storefront copy. */
function fishing_store_checkout_gateway_title( $title, $gateway_id ) {
	return 'cod' === $gateway_id ? 'Plaćanje pouzećem' : $title;
}
add_filter( 'woocommerce_gateway_title', 'fishing_store_checkout_gateway_title', 10, 2 );

function fishing_store_checkout_gateway_description( $description, $gateway_id ) {
	return 'cod' === $gateway_id ? 'Porudžbinu plaćate kuriru prilikom preuzimanja paketa.' : $description;
}
add_filter( 'woocommerce_gateway_description', 'fishing_store_checkout_gateway_description', 10, 2 );

function fishing_store_checkout_no_payment_methods_message() {
	return 'Plaćanje pouzećem trenutno nije dostupno. Kontaktirajte nas za pomoć.';
}
add_filter( 'woocommerce_no_available_payment_methods_message', 'fishing_store_checkout_no_payment_methods_message' );

/** Restrict checkout to the native COD gateway for the Serbia-only launch. */
function fishing_store_checkout_available_gateways( $gateways ) {
	if ( is_admin() ) {
		return $gateways;
	}

	return isset( $gateways['cod'] ) ? array( 'cod' => $gateways['cod'] ) : array();
}
add_filter( 'woocommerce_available_payment_gateways', 'fishing_store_checkout_available_gateways' );

function fishing_store_checkout_order_button_text() {
	return 'Poruči uz obavezu plaćanja';
}
add_filter( 'woocommerce_order_button_text', 'fishing_store_checkout_order_button_text' );
