<?php
/**
 * Use cases: what happens to points during the life of an order.
 *
 * @package Volta_Loyalty_Points
 */

/**
 * Every method can safely run twice for the same order.
 */
final class VLP_Order_Points {

	const AWARDED        = '_vlp_points_awarded';
	const AWARDED_AMOUNT = '_vlp_points_awarded_amount';
	const CLAWED_BACK    = '_vlp_points_clawed_back';
	const REDEEMED       = '_vlp_points_redeemed_amount';
	const RESTORED       = '_vlp_points_restored';

	/**
	 * Where balances are kept.
	 *
	 * @var VLP_Points_Ledger
	 */
	private $ledger;

	/**
	 * Connects the use cases to a ledger.
	 *
	 * @param VLP_Points_Ledger $ledger Where balances are kept.
	 */
	public function __construct( VLP_Points_Ledger $ledger ) {
		$this->ledger = $ledger;
	}

	/**
	 * Takes the points that paid for this order's discount.
	 *
	 * A customer can place the same order again after a failed payment, perhaps
	 * with a different discount, so only the difference is taken or given back.
	 *
	 * @param VLP_Loyalty_Order $order  The order being placed.
	 * @param int               $points Points behind the discount on the order.
	 * @throws VLP_Insufficient_Points If the customer no longer has the points.
	 */
	public function redeem( VLP_Loyalty_Order $order, int $points ): void {
		if ( ! $order->customer_id() ) {
			return;
		}

		$held       = $order->get( self::RESTORED ) ? 0 : $order->get( self::REDEEMED );
		$difference = $points - $held;

		if ( 0 === $difference ) {
			return;
		}
		if ( $difference > 0 ) {
			$this->ledger->spend( $order->customer_id(), $difference, 'redeemed_at_checkout', $order->id() );
		} else {
			$this->ledger->adjust( $order->customer_id(), -$difference, 'redeemed_points_restored', $order->id() );
		}
		$order->save(
			array(
				self::REDEEMED => $points,
				self::RESTORED => 0,
			)
		);
	}

	/**
	 * Gives the customer the points they earned with a completed order.
	 *
	 * @param VLP_Loyalty_Order $order The completed order.
	 */
	public function award( VLP_Loyalty_Order $order ): void {
		$points = VLP_Points_Policy::earned( $order->total() );

		if ( ! $order->customer_id() || ! $points || $order->get( self::AWARDED ) ) {
			return;
		}
		$this->ledger->adjust( $order->customer_id(), $points, 'order_completed', $order->id() );
		$order->save(
			array(
				self::AWARDED        => 1,
				self::AWARDED_AMOUNT => $points,
			)
		);
	}

	/**
	 * Undoes both sides of a refunded or cancelled order.
	 *
	 * @param VLP_Loyalty_Order $order The refunded or cancelled order.
	 */
	public function reverse( VLP_Loyalty_Order $order ): void {
		$awarded  = $order->get( self::CLAWED_BACK ) ? 0 : $order->get( self::AWARDED_AMOUNT );
		$redeemed = $order->get( self::RESTORED ) ? 0 : $order->get( self::REDEEMED );

		// Given back first, so that taking the award back does not stop at zero too early.
		if ( $redeemed > 0 ) {
			$this->ledger->adjust( $order->customer_id(), $redeemed, 'redeemed_points_restored', $order->id() );
			$order->save( array( self::RESTORED => 1 ) );
		}
		if ( $awarded > 0 ) {
			$this->ledger->adjust( $order->customer_id(), -$awarded, 'order_refunded_or_cancelled', $order->id() );
			$order->save( array( self::CLAWED_BACK => 1 ) );
		}
	}
}
