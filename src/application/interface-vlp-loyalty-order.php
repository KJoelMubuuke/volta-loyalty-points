<?php
/**
 * Port: what the loyalty rules need to know about an order.
 *
 * @package Volta_Loyalty_Points
 */

/**
 * An order as the loyalty rules see it.
 */
interface VLP_Loyalty_Order {

	/**
	 * Order ID.
	 */
	public function id(): int;

	/**
	 * Customer ID, or 0 for a guest.
	 */
	public function customer_id(): int;

	/**
	 * Final total in UGX.
	 */
	public function total(): float;

	/**
	 * Reads a number stored on the order, or 0.
	 *
	 * @param string $key Name of the value.
	 */
	public function get( string $key ): int;

	/**
	 * Stores numbers on the order.
	 *
	 * @param array<string,int> $values Values by name.
	 */
	public function save( array $values ): void;
}
