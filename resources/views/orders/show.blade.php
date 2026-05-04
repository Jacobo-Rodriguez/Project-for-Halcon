@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card card-primary">
            <div class="card-header"><h4>Order #{{ $order->invoice_number }}</h4></div>
            <div class="card-body">
                <p><strong>Customer:</strong> {{ $order->customer_name }} ({{ $order->customer_number }})</p>
                <p><strong>Address:</strong> {{ $order->delivery_address }}</p>
                <hr>
                
                <form method="POST" action="/orders/{{ $order->id }}/status">
                    @csrf
                    <label>Update Progress:</label>
                    <select name="status_id" class="form-control mb-2">
                        @foreach($statuses as $status)
                            <option value="{{ $status->id }}" {{ $order->status_id == $status->id ? 'selected' : '' }}>
                                {{ $status->name }}
                            </option>
                        @endforeach
                    </select>
                    <button class="btn btn-success w-100">Update Status</button>
                </form>
            </div>
        </div>
    </div>

    <!-- ROUTE ROLE ONLY: Upload Section -->
    @if(Auth::user()->role_id == 4) {{-- Assuming 4 is Route --}}
    <div class="col-md-6">
        <div class="card card-info">
            <div class="card-header"><h4>Route Evidence</h4></div>
            <div class="card-body">
                <form action="/orders/{{ $order->id }}/photos" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label>Photo Type</label>
                        <select name="type" class="form-control">
                            <option value="loaded">Unit Loaded</option>
                            <option value="delivered">Material Delivered</option>
                        </select>
                    </div>
                    <input type="file" name="photo" class="form-control mb-2">
                    <button class="btn btn-info w-100">Upload Photo</button>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>

<div class="mt-4">
    <h4>Gallery</h4>
    <div class="row">
        @foreach($order->photos as $photo)
            <div class="col-sm-3">
                <p class="text-muted small">{{ ucfirst($photo->type) }}</p>
                <img src="{{ asset('storage/'.$photo->file_path) }}" class="img-thumbnail">
            </div>
        @endforeach
    </div>
</div>
@endsection