<?php
/**
 * The loyalty rules, free of WordPress and WooCommerce.
 *
 * @package Volta_Loyalty_Points
 */

/**
 * How points are earned, and how many can be spent on one order.
 */
final class VLP_Points_Policy {

	/**
	 * Points a customer earns for a paid total. Part of a step earns nothing.
	 *
	 * @param float $order_total Order total in UGX, after any points discount.
	 */
	public static function earned( float $order_total ): int {
		return max( 0, (int) floor( $order_total / VLP_UGX_PER_POINT ) );
	}

	/**
	 * How many of the requested points can be used on this cart.
	 *
	 * @param int   $requested     Points the customer asked to use.
	 * @param int   $balance       Points the customer has.
	 * @param float $cart_subtotal Cart subtotal in UGX.
	 */
	public static function redeemable( int $requested, int $balance, float $cart_subtotal ): int {
		$most_by_cart = (int) floor( $cart_subtotal * VLP_MAX_REDEEM_PERCENT / 100 / VLP_REDEEM_VALUE_UGX );

		return max( 0, min( $requested, $balance, $most_by_cart ) );
	}

	/**
	 * What a number of points is worth at checkout, in UGX.
	 *
	 * @param int $points Number of points.
	 */
	public static function discount( int $points ): int {
		return $points * VLP_REDEEM_VALUE_UGX;
	}
}
