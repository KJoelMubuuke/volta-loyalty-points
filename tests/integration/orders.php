<?php
/**
 * Runs orders through a real WordPress and WooCommerce. CI starts it with
 * "wp eval-file". Do not run it on a live shop: it creates orders.
 *
 * @package Volta_Loyalty_Points
 */

// phpcs:disable

function vlp_expect( $expected, $actual, $what ) {
	if ( $expected !== $actual ) {
		WP_CLI::error( sprintf( '%s: expected %s, got %s', $what, wp_json_encode( $expected ), wp_json_encode( $actual ) ) );
	}
	WP_CLI::log( "ok - $what" );
}

function vlp_place_order( $points, $before_placing = null ) {
	WC()->cart->empty_cart();
	WC()->cart->add_to_cart( $GLOBALS['vlp_product'] );
	WC()->session->set( 'vlp_redeemed_points', $points );
	WC()->cart->calculate_totals();
	$order = wc_get_order( WC()->checkout()->create_order( array( 'payment_method' => 'cod' ) ) );
	if ( $before_placing ) {
		$before_placing();
	}
	return $order;
}

$user = wp_create_user( 'vlp_customer', wp_generate_password(), 'customer@example.com' );
wp_set_current_user( $user );
wc_load_cart();

$product = new WC_Product_Simple();
$product->set_name( 'Coffee' );
$product->set_regular_price( '20000' );
$vlp_product = $product->save();
$GLOBALS['vlp_product'] = $vlp_product;

vlp_adjust_points( $user, 100, 'test' );

// Classic checkout: discount, deduction, award, refund.
$order = vlp_place_order( 40 );
vlp_expect( 18000.0, (float) $order->get_total(), '40 points take UGX 2,000 off' );
do_action( 'woocommerce_checkout_order_processed', $order->get_id(), array(), $order );
vlp_expect( 60, vlp_get_user_balance( $user ), 'the points are taken' );
$order->update_status( 'completed' );
vlp_expect( 78, vlp_get_user_balance( $user ), 'a completed order earns 18 points' );
wc_get_order( $order->get_id() )->update_status( 'refunded' );
vlp_expect( 100, vlp_get_user_balance( $user ), 'a refund undoes both' );

// Block checkout.
$order = vlp_place_order( 40 );
do_action( 'woocommerce_store_api_checkout_order_processed', $order );
vlp_expect( 60, vlp_get_user_balance( $user ), 'the block checkout takes the points too' );

// The points are spent in another tab just before the order is placed.
$order   = vlp_place_order(
	50,
	function () use ( $user ) {
		vlp_adjust_points( $user, -30, 'test' );
	}
);
$refused = false;
try {
	do_action( 'woocommerce_checkout_order_processed', $order->get_id(), array(), $order );
} catch ( Exception $e ) {
	$refused = true;
}
vlp_expect( true, $refused, 'an order is refused when the points are gone' );
vlp_expect( 30, vlp_get_user_balance( $user ), 'a refused order takes no points' );
vlp_expect( 'cancelled', wc_get_order( $order->get_id() )->get_status(), 'a refused order cannot be paid later' );

$log = vlp_get_points_log( $user, 1 );
vlp_expect( 30, (int) $log[0]->balance_after, 'the ledger ends at the current balance' );

WP_CLI::success( 'Orders work.' );
