@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">New Material Order</h3>
        </div>
        <form action="{{ route('orders.store') }}" method="POST">
            @csrf
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Invoice number</label>
                            <input type="text" name="invoice_number" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Customer number</label>
                            <input type="text" name="customer_number" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Customer name</label>
                            <input type="text" name="customer_name" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Fiscal data</label>
                            <textarea name="fiscal_data" class="form-control" rows="3" placeholder="RFC, Fiscal address..." required></textarea>
                        </div>
                        <div class="form-group">
                            <label>Delivery address</label>
                            <input type="text" name="delivery_address" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Notes</label>
                            <input type="text" name="notes" class="form-control">
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Request order</button>
                <a href="/orders" class="btn btn-default">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection