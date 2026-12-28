<?php
/**
 * Points during the life of an order.
 *
 * @package Volta_Loyalty_Points
 */

// phpcs:disable

use PHPUnit\Framework\TestCase;

final class Order_Points_Test extends TestCase {

	private $ledger;
	private $points;

	protected function setUp(): void {
		$this->ledger = new Fake_Ledger( 100 );
		$this->points = new VLP_Order_Points( $this->ledger );
	}

	public function test_placing_an_order_takes_the_points_once(): void {
		$order = new Fake_Order( 18000 );

		$this->points->redeem( $order, 40 );
		$this->points->redeem( $order, 40 );

		$this->assertSame( 60, $this->ledger->balance );
	}

	public function test_an_order_is_refused_if_the_points_are_gone(): void {
		$this->ledger->balance = 30;

		try {
			$this->points->redeem( new Fake_Order( 18000 ), 40 );
			$this->fail( 'The order should have been refused' );
		} catch ( VLP_Insufficient_Points $e ) {
			$this->assertSame( 30, $this->ledger->balance );
		}
	}

	public function test_retrying_without_the_discount_returns_the_points(): void {
		$order = new Fake_Order( 20000 );
		$this->points->redeem( $order, 40 );

		$this->points->redeem( $order, 0 );

		$this->assertSame( 100, $this->ledger->balance );
	}

	public function test_points_are_awarded_once(): void {
		$order = new Fake_Order( 25999 );

		$this->points->award( $order );
		$this->points->award( $order );

		$this->assertSame( 125, $this->ledger->balance );
	}

	public function test_guests_earn_nothing(): void {
		$this->points->award( new Fake_Order( 25000, 0 ) );

		$this->assertSame( 100, $this->ledger->balance );
	}

	public function test_a_refund_undoes_everything_once(): void {
		$order = new Fake_Order( 18000 );
		$this->points->redeem( $order, 100 );
		$this->points->award( $order );
		$this->ledger->balance = 0; // The customer has spent the award.

		$this->points->reverse( $order );
		$this->points->reverse( $order );

		$this->assertSame( 82, $this->ledger->balance );
	}
}
