<?php
/**
 * Port: where balances are kept.
 *
 * @package Volta_Loyalty_Points
 */

/**
 * A customer's points balance.
 */
interface VLP_Points_Ledger {

	/**
	 * Adds points, or removes them when negative. The balance stops at zero.
	 *
	 * @param int    $user_id  Customer.
	 * @param int    $delta    Points to add or remove.
	 * @param string $reason   Machine-readable reason.
	 * @param int    $order_id Related order.
	 */
	public function adjust( int $user_id, int $delta, string $reason, int $order_id ): void;

	/**
	 * Removes exactly this many points, or none at all.
	 *
	 * @param int    $user_id  Customer.
	 * @param int    $points   Points to remove.
	 * @param string $reason   Machine-readable reason.
	 * @param int    $order_id Related order.
	 * @throws VLP_Insufficient_Points If the customer has fewer points.
	 */
	public function spend( int $user_id, int $points, string $reason, int $order_id ): void;
}
