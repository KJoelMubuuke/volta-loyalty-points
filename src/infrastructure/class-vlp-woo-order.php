<?php
/**
 * Adapter: a WooCommerce order as the loyalty rules see it.
 *
 * @package Volta_Loyalty_Points
 */

/**
 * Stores the loyalty values as order meta, which works with and without HPOS.
 */
final class VLP_Woo_Order implements VLP_Loyalty_Order {

	/**
	 * The WooCommerce order.
	 *
	 * @var WC_Order
	 */
	private $order;

	/**
	 * Wraps an order.
	 *
	 * @param WC_Order $order The WooCommerce order.
	 */
	public function __construct( WC_Order $order ) {
		$this->order = $order;
	}

	/**
	 * Order ID.
	 */
	public function id(): int {
		return $this->order->get_id();
	}

	/**
	 * Customer ID, or 0 for a guest.
	 */
	public function customer_id(): int {
		return (int) $this->order->get_customer_id();
	}

	/**
	 * Final total in UGX.
	 */
	public function total(): float {
		return (float) $this->order->get_total();
	}

	/**
	 * Reads a number stored on the order, or 0.
	 *
	 * @param string $key Name of the value.
	 */
	public function get( string $key ): int {
		return (int) $this->order->get_meta( $key );
	}

	/**
	 * Stores numbers on the order.
	 *
	 * @param array<string,int> $values Values by name.
	 */
	public function save( array $values ): void {
		foreach ( $values as $key => $value ) {
			$this->order->update_meta_data( $key, $value );
		}
		$this->order->save();
	}
}
