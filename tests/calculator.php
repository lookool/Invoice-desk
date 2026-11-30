<?php
require __DIR__.'/../app/Services/InvoiceCalculator.php';
use App\Services\InvoiceCalculator;
$calculator = new InvoiceCalculator();
function check($actual, $expected): void {
    if ($actual !== $expected) throw new RuntimeException('Unexpected result: '.var_export($actual, true));
}
check(InvoiceCalculator::cents('12.3'), 1230);
check(InvoiceCalculator::cents('0.01'), 1);
check($calculator->totals([['quantity'=>2, 'unit_cents'=>5000]], 1000, 800), ['subtotal_cents'=>10000,'discount_cents'=>1000,'tax_cents'=>720,'total_cents'=>9720]);
check($calculator->totals([['quantity'=>1,'unit_cents'=>5]], 1000, 0)['discount_cents'], 1);
check($calculator->totals([['quantity'=>1,'unit_cents'=>100]], 10000, 10000)['total_cents'], 0);
foreach (['-1', '1.001', '1e2'] as $invalid) {
    try { InvoiceCalculator::cents($invalid); throw new RuntimeException('Accepted invalid input'); } catch (InvalidArgumentException $expected) {}
}
echo "8 calculator checks passed\n";
