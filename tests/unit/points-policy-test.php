<?php
/**
 * Loyalty rules.
 *
 * @package Volta_Loyalty_Points
 */

// phpcs:disable

use PHPUnit\Framework\TestCase;

final class Points_Policy_Test extends TestCase {

	/**
	 * @testWith [999, 0]
	 *           [1000, 1]
	 *           [25999, 25]
	 *           [-5000, 0]
	 */
	public function test_one_point_for_every_1000_spent( float $total, int $points ): void {
		$this->assertSame( $points, VLP_Points_Policy::earned( $total ) );
	}

	public function test_redemption_is_limited_by_request_balance_and_half_the_cart(): void {
		$this->assertSame( 30, VLP_Points_Policy::redeemable( 30, 500, 20000 ), 'request' );
		$this->assertSame( 20, VLP_Points_Policy::redeemable( 100, 20, 20000 ), 'balance' );
		$this->assertSame( 200, VLP_Points_Policy::redeemable( 999, 999, 20000 ), 'half the cart' );
		$this->assertSame( 0, VLP_Points_Policy::redeemable( -5, 500, 20000 ), 'negative request' );
	}

	public function test_a_point_is_worth_50_ugx(): void {
		$this->assertSame( 1500, VLP_Points_Policy::discount( 30 ) );
	}
}
