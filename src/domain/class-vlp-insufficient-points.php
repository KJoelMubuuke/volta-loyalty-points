<?php
/**
 * Raised when a customer no longer has the points they want to spend.
 *
 * @package Volta_Loyalty_Points
 */

/**
 * Thrown by the ledger instead of deducting fewer points than requested.
 */
class VLP_Insufficient_Points extends RuntimeException {}
