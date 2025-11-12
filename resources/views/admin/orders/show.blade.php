@extends('layouts.admin')

@section('title', 'Order #' . $order->id)
@section('page-title', 'Order Details: #' . $order->id)

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Order Information</h6>
                <div class="btn-group">
                    <!-- Status Update Dropdown -->
                    <div class="dropdown">
                        <button class="btn btn-secondary dropdown-toggle" 
                                type="button" 
                                data-bs-toggle="dropdown"
                                aria-expanded="false">
                            Update Status
                        </button>
                        <ul class="dropdown-menu">
                            @php
                                $statusColors = [
                                    'pending' => 'warning',
                                    'processing' => 'info',
                                    'shipped' => 'primary',
                                    'delivered' => 'success',
                                    'cancelled' => 'danger'
                                ];
                            @endphp
                            @foreach(['pending', 'processing', 'shipped', 'delivered', 'cancelled'] as $status)
                                @if($status !== $order->status)
                                <li>
                                    <form action="{{ route('admin.orders.status', $order->id) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="{{ $status }}">
                                        <button type="submit" 
                                                class="dropdown-item text-{{ $statusColors[$status] }}">
                                            Mark as {{ ucfirst($status) }}
                                        </button>
                                    </form>
                                </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Customer Information</h6>
                        <p>
                            <strong>Name:</strong> {{ $order->user->name }}<br>
                            <strong>Email:</strong> {{ $order->user->email }}<br>
                            <strong>Phone:</strong> {{ $order->user->phone ?? 'N/A' }}
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h6>Order Details</h6>
                        <p>
                            <strong>Order ID:</strong> #{{ $order->id }}<br>
                            <strong>Date:</strong> {{ $order->created_at->format('M d, Y H:i') }}<br>
                            <strong>Status:</strong> 
                            <span class="badge bg-{{ $statusColors[$order->status] ?? 'secondary' }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </p>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="mt-4">
                    <h6>Order Items</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->orderItems as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($item->product->images->count() > 0)
                                                <img src="{{ $item->product->images->first()->image_path }}" 
                                                     alt="{{ $item->product->name }}" 
                                                     width="40" 
                                                     height="40" 
                                                     class="rounded me-3">
                                            @endif
                                            <div>
                                                <strong>{{ $item->product->name }}</strong><br>
                                                <small class="text-muted">SKU: {{ $item->product->sku }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>${{ number_format($item->price, 2) }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>${{ number_format($item->price * $item->quantity, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total Amount:</strong></td>
                                    <td><strong>${{ number_format($order->total_amount, 2) }}</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Order Summary -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Order Summary</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Order Total:</strong>
                    <span class="float-end">${{ number_format($order->total_amount, 2) }}</span>
                </div>
                <div class="mb-3">
                    <strong>Items Count:</strong>
                    <span class="float-end">{{ $order->orderItems->count() }} items</span>
                </div>
                <div class="mb-3">
                    <strong>Order Status:</strong>
                    <span class="float-end badge bg-{{ $statusColors[$order->status] ?? 'secondary' }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>
                <div class="mb-3">
                    <strong>Order Date:</strong>
                    <span class="float-end">{{ $order->created_at->format('M d, Y') }}</span>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Orders
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection