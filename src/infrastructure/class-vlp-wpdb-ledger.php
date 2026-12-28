<?php
/**
 * Adapter: balances in user meta, with every change recorded in a table.
 *
 * @package Volta_Loyalty_Points
 */

/**
 * Each balance change is one SQL statement, so simultaneous orders cannot
 * overwrite each other.
 */
final class VLP_Wpdb_Ledger implements VLP_Points_Ledger {

	/**
	 * Adds points, or removes them when negative. The balance stops at zero.
	 *
	 * @param int    $user_id  Customer.
	 * @param int    $delta    Points to add or remove.
	 * @param string $reason   Machine-readable reason.
	 * @param int    $order_id Related order.
	 */
	public function adjust( int $user_id, int $delta, string $reason, int $order_id ): void {
		vlp_adjust_points( $user_id, $delta, $reason, $order_id );
	}

	/**
	 * Removes exactly this many points, or none at all.
	 *
	 * @param int    $user_id  Customer.
	 * @param int    $points   Points to remove.
	 * @param string $reason   Machine-readable reason.
	 * @param int    $order_id Related order.
	 * @throws VLP_Insufficient_Points If the customer has fewer points.
	 */
	public function spend( int $user_id, int $points, string $reason, int $order_id ): void {
		global $wpdb;

		// The balance is checked by the same statement that changes it.
		$changed = $wpdb->query( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$wpdb->prepare(
				"UPDATE {$wpdb->usermeta} SET meta_value = CAST(meta_value AS SIGNED) - %d WHERE user_id = %d AND meta_key = %s AND CAST(meta_value AS SIGNED) >= %d",
				$points,
				$user_id,
				'vlp_loyalty_points',
				$points
			)
		);
		wp_cache_delete( $user_id, 'user_meta' );

		if ( ! $changed ) {
			throw new VLP_Insufficient_Points( 'Not enough points' );
		}
		vlp_record_points_change( $user_id, -$points, $reason, $order_id );
	}
}
