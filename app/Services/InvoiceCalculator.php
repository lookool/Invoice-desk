<?php
namespace App\Services;

final class InvoiceCalculator
{
    public static function cents(string $value): int
    {
        if (!preg_match('/^\d{1,7}(?:\.\d{1,2})?$/D', $value)) {
            throw new \InvalidArgumentException('Invalid decimal amount.');
        }
        [$whole, $fraction] = array_pad(explode('.', $value), 2, '');
        return (int) $whole * 100 + (int) str_pad($fraction, 2, '0');
    }

    public function totals(array $items, int $discountBps, int $taxBps): array
    {
        if ($discountBps < 0 || $discountBps > 10000 || $taxBps < 0 || $taxBps > 10000 || !$items) {
            throw new \InvalidArgumentException('Invalid invoice rates or items.');
        }
        $subtotal = 0;
        foreach ($items as $item) {
            if ($item['quantity'] < 1 || $item['unit_cents'] < 0) {
                throw new \InvalidArgumentException('Invalid line item.');
            }
            $subtotal += $item['quantity'] * $item['unit_cents'];
        }
        $discount = intdiv($subtotal * $discountBps + 5000, 10000);
        $tax = intdiv(($subtotal - $discount) * $taxBps + 5000, 10000);
        return ['subtotal_cents' => $subtotal, 'discount_cents' => $discount,
            'tax_cents' => $tax, 'total_cents' => $subtotal - $discount + $tax];
    }
}
