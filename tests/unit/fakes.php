<?php
/**
 * In-memory versions of the ports.
 *
 * @package Volta_Loyalty_Points
 */

// phpcs:disable

final class Fake_Ledger implements VLP_Points_Ledger {

	public $balance;

	public function __construct( int $balance ) {
		$this->balance = $balance;
	}

	public function adjust( int $user_id, int $delta, string $reason, int $order_id ): void {
		$this->balance = max( 0, $this->balance + $delta );
	}

	public function spend( int $user_id, int $points, string $reason, int $order_id ): void {
		if ( $points > $this->balance ) {
			throw new VLP_Insufficient_Points( 'Not enough points' );
		}
		$this->balance -= $points;
	}
}

final class Fake_Order implements VLP_Loyalty_Order {

	private $total;
	private $customer;
	private $values = array();

	public function __construct( float $total, int $customer = 7 ) {
		$this->total    = $total;
		$this->customer = $customer;
	}

	public function id(): int {
		return 1;
	}

	public function customer_id(): int {
		return $this->customer;
	}

	public function total(): float {
		return $this->total;
	}

	public function get( string $key ): int {
		return $this->values[ $key ] ?? 0;
	}

	public function save( array $values ): void {
		$this->values = array_merge( $this->values, $values );
	}
}
