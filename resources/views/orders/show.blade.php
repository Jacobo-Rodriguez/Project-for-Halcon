@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- SECCIÓN DE INFORMACIÓN DE LA ORDEN -->
        <div class="col-md-6">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Order #{{ $order->invoice_number }}</h3>
                </div>
                <div class="card-body">
                    <p><strong>Customer:</strong> {{ $order->customer_name }} ({{ $order->customer_number }})</p>
                    <p><strong>Address:</strong> {{ $order->delivery_address }}</p>
                    <hr>
                    
                    <!-- Formulario de Estatus: Visible para Admin, Almacén y Ruta -->
                    <form method="POST" action="/orders/{{ $order->id }}/status">
                        @csrf
                        <div class="form-group">
                            <label>Update Progress:</label>
                            <select name="status_id" class="form-control mb-2">
                                @foreach($statuses as $status)
                                    <option value="{{ $status->id }}" {{ $order->status_id == $status->id ? 'selected' : '' }}>
                                        {{ $status->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button class="btn btn-success w-100">Update Status</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Photos upload -->
        <div class="col-md-6">
            @if(Auth::user()->role_id == 4)
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-camera"></i> Upload Evidence</h3>
                    </div>
                    <form action="/photos" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                        
                        <div class="card-body">
                            <div class="form-group">
                                <label>Evidence Type</label>
                                <select name="type" class="form-control" required>
                                    <option value="Load">In Truck (In Route)</option>
                                    <option value="Delivered">Material Delivered (Final Evidence)</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Select Photo</label>
                                <div class="custom-file">
                                    <input type="file" name="photo" class="custom-file-input" id="photoFile" accept="image/*" required>
                                    <label class="custom-file-label" for="photoFile">Choose photo...</label>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-info shadow">Upload photo</button>
                        </div>
                    </form>
                </div>
            @else
                <div class="info-box bg-light shadow-sm">
                    <span class="info-box-icon"><i class="fas fa-info-circle"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Current Status</span>
                        <span class="info-box-number text-primary">{{ $order->status->name }}</span>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Evidence gallery -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card card-dark">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-images"></i> Delivery Evidence Gallery</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        @forelse($order->photos as $photo)
                            <div class="col-sm-6 col-md-3 mb-4">
                                <div class="card h-100 border">
                                    <a href="{{ asset('storage/' . $photo->file_path) }}" target="_blank">
                                        <img src="{{ asset('storage/' . $photo->file_path) }}" class="card-img-top p-1" alt="Evidence" style="height: 200px; object-fit: cover;">
                                    </a>
                                    <div class="card-footer bg-white text-center p-2">
                                        <span class="badge {{ $photo->type == 'Entrega' ? 'badge-success' : 'badge-warning' }}">
                                            {{ $photo->type }}
                                        </span>
                                        <br>
                                        <small class="text-muted">{{ $photo->created_at->format('M d, Y - H:i') }}</small>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-5">
                                <i class="fas fa-camera-retro fa-3x text-gray mb-3"></i>
                                <p class="text-muted">No evidence has been uploaded for this order yet.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const fileInput = document.getElementById('photoFile');
        if (fileInput) {
            fileInput.addEventListener('change', function(e){
                var fileName = e.target.files[0].name;
                var nextSibling = e.target.nextElementSibling;
                nextSibling.innerText = fileName;
            });
        }
    });
</script>
@endsection