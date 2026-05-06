@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Order Management</h3>
        <div class="card-tools">
            <!-- Search Form -->
            <form action="/orders" method="GET" class="input-group input-group-sm" style="width: 250px;">
                <input type="text" name="search" class="form-control" placeholder="Search Invoice/Customer...">
                <div class="input-group-append">
                    <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
                </div>
            </form>
        </div>
    </div>
    @if(Auth::user()->role_id == 2)
    <div class="mb-3">
        <a href="{{ route('orders.create') }}" class="btn btn-success">
            <i class="fas fa-plus"></i> New order
        </a>
    </div>
    @endif
    <div class="card-body p-0">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Customer</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td>{{ $order->invoice_number }}</td>
                    <td>{{ $order->customer_name }}</td>
                    <td>
                        <span class="badge {{ $order->status_id == 4 ? 'badge-success' : 'badge-warning' }}">
                            {{ $order->status->name }}
                        </span>
                    </td>
                    <td>
                        <a href="/orders/{{ $order->id }}" class="btn btn-info btn-sm">Edit</a>
                        <!-- Logical Delete Form -->
                        <form action="/orders/{{ $order->id }}/delete" method="POST" style="display:inline">
                            @csrf @method('PATCH')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Archive order?')">Archive</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection