<?php
/**
 * Validate authoritative payment and order fields for the full-payment checkout flow.
 * $expectedAmount is the nominal amount sent at order creation (excluding shipping).
 * Shipping and local order eligibility are checked by the WooCommerce gateway.
 */
function durianpay_payment_matches_order(array $payment, $expectedOrderId, string $expectedReference,
    string $expectedCurrency, $expectedAmount, bool $requireCompletedOrder = true): bool
{
    if (!is_string($expectedOrderId) || preg_match('/^ord_[A-Za-z0-9_]+$/D', $expectedOrderId) !== 1
        || !is_numeric($expectedAmount) || (float) $expectedAmount <= 0)
    {
        return false;
    }

    $order = $payment['order'] ?? null;
    return is_array($order)
        && ($payment['status'] ?? null) === 'completed'
        && ($payment['order_id'] ?? null) === $expectedOrderId
        && ($order['id'] ?? null) === $expectedOrderId
        && ($order['order_ref_id'] ?? null) === $expectedReference
        && ($order['currency'] ?? null) === $expectedCurrency
        && (!$requireCompletedOrder || ($order['status'] ?? null) === 'completed')
        && is_numeric($payment['amount'] ?? null)
        && is_numeric($order['amount'] ?? null)
        && (float) $payment['amount'] === (float) $expectedAmount
        && (float) $order['amount'] === (float) $expectedAmount;
}
