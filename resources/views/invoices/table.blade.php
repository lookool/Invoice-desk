<div class="table-scroll"><table><thead><tr><th>Invoice</th><th>Customer</th><th>Due date</th><th>Status</th><th>Amount</th></tr></thead><tbody>
@forelse($invoices as $invoice)
<tr><td><a href="{{ route('invoices.show', $invoice) }}">{{ $invoice->number }}</a></td><td>{{ $invoice->customer->name }}</td><td>{{ $invoice->due_on }}</td><td><span class="status {{ $invoice->status }}">{{ ucfirst($invoice->status) }}</span></td><td>${{ number_format($invoice->total_cents / 100, 2) }}</td></tr>
@empty<tr><td colspan="5" class="empty">No invoices yet.</td></tr>@endforelse
</tbody></table></div>
