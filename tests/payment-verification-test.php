<?php
// Run: php tests/payment-verification-test.php
require_once __DIR__.'/../woo-durianpay/includes/durianpay-verification.php';

$payment = [
    'id' => 'pay_test',
    'status' => 'completed',
    'order_id' => 'ord_test',
    'amount' => '1000.00',
    'order' => [
        'id' => 'ord_test',
        'order_ref_id' => '125',
        'currency' => 'IDR',
        'amount' => '1000.00',
        'status' => 'completed',
    ],
];

function expect_match(array $payment, $expectedId, bool $expected, string $case): void
{
    $actual = durianpay_payment_matches_order($payment, $expectedId, '125', 'IDR', 1000.0);
    if ($actual !== $expected) {
        throw new RuntimeException("Failed: $case");
    }
}

expect_match($payment, 'ord_test', true, 'complete payment');
expect_match($payment, '', false, 'missing persistent order binding');
expect_match($payment, 'ord_different', false, 'different bound order');

$fields = [
    ['status', 'processing'],
    ['order_id', 'ord_different'],
    ['amount', '1.00'],
];
foreach ($fields as [$field, $value]) {
    $changed = $payment;
    $changed[$field] = $value;
    expect_match($changed, 'ord_test', false, "changed payment $field");
}
foreach ([['id', 'ord_different'], ['order_ref_id', '126'], ['currency', 'USD'], ['amount', '1.00'], ['status', 'processing']] as [$field, $value]) {
    $changed = $payment;
    $changed['order'][$field] = $value;
    expect_match($changed, 'ord_test', false, "changed order $field");
}
$pending = $payment;
$pending['order']['status'] = 'processing';
if (!durianpay_payment_matches_order($pending, 'ord_test', '125', 'IDR', 1000, false)) {
    throw new RuntimeException('Expected the order-status retry eligibility check to pass');
}
echo "Payment verification assertions passed\n";
