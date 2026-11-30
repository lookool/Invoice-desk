@extends('layout')
@section('title', 'Invoices')
@section('content')
<div class="heading"><div><h1>Invoices</h1><p>Search and manage your billing records.</p></div><a class="button primary" href="{{ route('invoices.create') }}">+ New invoice</a></div>
<section class="panel"><form method="get" class="toolbar"><input name="q" placeholder="Invoice number or customer" aria-label="Search invoices" value="{{ request('q') }}"><select name="status" aria-label="Filter by status"><option value="">All statuses</option>@foreach(['draft','sent','paid','void'] as $status)<option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>@endforeach</select><button>Filter</button></form>@include('invoices.table')<div class="pagination">@if($invoices->previousPageUrl())<a href="{{ $invoices->previousPageUrl() }}">Previous</a>@endif <span>Page {{ $invoices->currentPage() }} of {{ $invoices->lastPage() }}</span> @if($invoices->nextPageUrl())<a href="{{ $invoices->nextPageUrl() }}">Next</a>@endif</div></section>
@endsection
