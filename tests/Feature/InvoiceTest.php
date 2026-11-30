<?php
namespace Tests\Feature;
use App\Models\{Customer, Invoice};
use Illuminate\Foundation\Testing\{RefreshDatabase, TestCase};

class InvoiceTest extends TestCase
{
    use RefreshDatabase;
    public function test_invoice_lifecycle(): void
    {
        $customer = Customer::create(['name' => 'Example Client']);
        $this->get('/')->assertOk();
        $this->get('/invoices/create')->assertOk();
        $this->post('/invoices', ['customer_id'=>$customer->id,'issued_on'=>'2026-01-01','due_on'=>'2026-01-15','discount'=>'10','tax'=>'8','items'=>[['description'=>'Design','quantity'=>2,'price'=>'50.00']]])->assertRedirect();
        $invoice = Invoice::firstOrFail();
        $this->assertEquals(9720, $invoice->total_cents);
        $this->get('/invoices/'.$invoice->id)->assertOk();
        $this->patch('/invoices/'.$invoice->id.'/status', ['status'=>'paid'])->assertStatus(409);
        $this->patch('/invoices/'.$invoice->id.'/status', ['status'=>'sent'])->assertRedirect();
        $this->patch('/invoices/'.$invoice->id.'/status', ['status'=>'paid'])->assertRedirect();
        $this->assertSame('paid', $invoice->fresh()->status);
    }
}
