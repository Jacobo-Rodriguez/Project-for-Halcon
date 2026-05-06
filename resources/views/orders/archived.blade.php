@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card card-secondary">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-archive"></i> Archived Orders</h3>
                    <div class="card-tools">
                        <a href="{{ route('orders.index') }}" class="btn btn-sm btn-default">Back to Active Orders</a>
                    </div>
                </div>
                <!-- /.card-header -->
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th>Invoice #</th>
                                <th>Customer</th>
                                <th>Date Archived</th>
                                <th>Final Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($archivedOrders as $order)
                                <tr>
                                    <td>{{ $order->invoice_number }}</td>
                                    <td>{{ $order->customer_name }}</td>
                                    <td>{{ $order->updated_at->format('d/m/Y') }}</td>
                                    <td><span class="badge badge-secondary">{{ $order->status->name }}</span></td>
                                    <td>
                                        <!-- Botón para restaurar (Solo Admin/Ventas) -->
                                        <form action="/orders/{{ $order->id }}/restore" method="POST" style="display:inline;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-success">
                                                <i class="fas fa-trash-restore"></i> Restore
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">No archived orders found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
    </div>
</div>
@endsection