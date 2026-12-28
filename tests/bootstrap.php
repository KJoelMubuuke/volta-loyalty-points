<?php
/**
 * Loads the rules and use cases without WordPress.
 *
 * @package Volta_Loyalty_Points
 */

define( 'VLP_UGX_PER_POINT', 1000 );
define( 'VLP_REDEEM_VALUE_UGX', 50 );
define( 'VLP_MAX_REDEEM_PERCENT', 50 );

$vlp_src = dirname( __DIR__ ) . '/src';
require_once $vlp_src . '/domain/class-vlp-insufficient-points.php';
require_once $vlp_src . '/domain/class-vlp-points-policy.php';
require_once $vlp_src . '/application/interface-vlp-points-ledger.php';
require_once $vlp_src . '/application/interface-vlp-loyalty-order.php';
require_once $vlp_src . '/application/class-vlp-order-points.php';
require_once __DIR__ . '/unit/fakes.php';
