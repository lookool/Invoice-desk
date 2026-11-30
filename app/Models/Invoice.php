<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = ['customer_id', 'number', 'issued_on', 'due_on', 'status', 'tax_bps', 'discount_bps', 'subtotal_cents', 'discount_cents', 'tax_cents', 'total_cents'];
    public function customer() { return $this->belongsTo(Customer::class); }
    public function items() { return $this->hasMany(InvoiceItem::class); }
}
