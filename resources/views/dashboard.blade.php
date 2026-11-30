@extends('layout')
@section('content')
<div class="heading"><div><p class="eyebrow">FINANCIAL WORKSPACE</p><h1>Overview</h1><p>Keep track of invoices and outstanding balances.</p></div><a class="button primary" href="{{ route('invoices.create') }}">+ New invoice</a></div>
<div class="metrics">
    <section class="panel"><p>Collected revenue</p><strong>${{ number_format($paid / 100, 2) }}</strong><small>Paid invoices</small></section>
    <section class="panel"><p>Outstanding</p><strong>${{ number_format($outstanding / 100, 2) }}</strong><small>Sent invoices</small></section>
    <section class="panel"><p>Total invoices</p><strong>{{ $count }}</strong><small>All statuses</small></section>
</div>
<section class="panel"><div class="heading compact"><h2>Recent invoices</h2><a href="{{ route('invoices.index') }}">View all</a></div>@include('invoices.table', ['invoices' => $recent])</section>
@endsection
