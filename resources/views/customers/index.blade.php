@extends('layout')
@section('title', 'Customers')
@section('content')
<div class="heading"><div><h1>Customers</h1><p>Maintain your billing contacts.</p></div></div>
<div class="split"><section class="panel"><h2>Add customer</h2><form method="post" action="{{ route('customers.store') }}">@csrf<label>Name<input name="name" required maxlength="150"></label><label>Email<input type="email" name="email"></label><label>Billing address<textarea name="address"></textarea></label><button class="primary">Add customer</button></form></section>
<section class="panel"><h2>Customer directory</h2>@forelse($customers as $customer)<details><summary>{{ $customer->name }} <small>{{ $customer->email }}</small></summary><form method="post" action="{{ route('customers.update', $customer) }}">@csrf @method('PUT')<label>Name<input name="name" required value="{{ $customer->name }}"></label><label>Email<input name="email" type="email" value="{{ $customer->email }}"></label><label>Address<textarea name="address">{{ $customer->address }}</textarea></label><button>Save changes</button></form><form method="post" action="{{ route('customers.destroy', $customer) }}">@csrf @method('DELETE')<button class="danger">Remove customer</button></form></details>@empty<p>No customers yet.</p>@endforelse</section></div>
@endsection
