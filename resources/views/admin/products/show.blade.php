@extends('layouts.admin')

@section('title', $product->name)
@section('page-title', 'Product Details: ' . $product->name)

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Product Information</h6>
                <div class="btn-group">
                    <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit me-1"></i> Edit
                    </a>
                    <a href="{{ route('products.show', $product->slug) }}" class="btn btn-info btn-sm" target="_blank">
                        <i class="fas fa-external-link-alt me-1"></i> View on Site
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        @if($product->images->count() > 0)
                            <img src="{{ $product->images->first()->image_path }}" 
                                 alt="{{ $product->name }}" 
                                 class="img-fluid rounded mb-3">
                        @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="fas fa-image fa-3x text-muted"></i>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-8">
                        <h4>{{ $product->name }}</h4>
                        <p class="text-muted">{{ $product->description }}</p>
                        
                        <div class="row mt-4">
                            <div class="col-6">
                                <strong>Price:</strong> 
                                <span class="text-success h5">${{ number_format($product->price, 2) }}</span>
                                @if($product->compare_price)
                                    <br>
                                    <small class="text-muted text-decoration-line-through">
                                        ${{ number_format($product->compare_price, 2) }}
                                    </small>
                                    <span class="badge bg-danger ms-1">
                                        Save {{ number_format((($product->compare_price - $product->price) / $product->compare_price) * 100, 0) }}%
                                    </span>
                                @endif
                            </div>
                            <div class="col-6">
                                <strong>SKU:</strong> <code>{{ $product->sku }}</code><br>
                                <strong>Status:</strong> 
                                <span class="badge bg-{{ $product->is_visible ? 'success' : 'secondary' }}">
                                    {{ $product->is_visible ? 'Visible' : 'Hidden' }}
                                </span>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-6">
                                <strong>Category:</strong> 
                                @if($product->category)
                                    <span class="badge bg-info">{{ $product->category->name }}</span>
                                @else
                                    <span class="text-muted">No Category</span>
                                @endif
                            </div>
                            <div class="col-6">
                                <strong>Brand:</strong> 
                                @if($product->brand)
                                    <span class="badge bg-warning text-dark">{{ $product->brand->name }}</span>
                                @else
                                    <span class="text-muted">No Brand</span>
                                @endif
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-6">
                                <strong>Created:</strong> 
                                <span class="text-muted">{{ $product->created_at->format('M d, Y H:i') }}</span>
                            </div>
                            <div class="col-6">
                                <strong>Updated:</strong> 
                                <span class="text-muted">{{ $product->updated_at->format('M d, Y H:i') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Images -->
        @if($product->images->count() > 1)
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Additional Images</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($product->images->skip(1) as $image)
                    <div class="col-md-3 mb-3">
                        <img src="{{ $image->image_path }}" 
                             alt="{{ $image->alt_text }}" 
                             class="img-fluid rounded border">
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>

    <div class="col-md-4">
        <!-- Quick Actions -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>Edit Product
                    </a>
                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" 
                          onsubmit="return confirm('Are you sure you want to delete this product?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fas fa-trash me-2"></i>Delete Product
                        </button>
                    </form>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Products
                    </a>
                </div>
            </div>
        </div>

        <!-- Product Stats -->
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Product Statistics</h6>
            </div>
            <div class="card-body">
                <div class="text-center">
                    <div class="mb-3">
                        <i class="fas fa-image fa-2x text-primary mb-2"></i>
                        <h5>{{ $product->images->count() }}</h5>
                        <small class="text-muted">Images</small>
                    </div>
                    <div class="mb-3">
                        <i class="fas fa-star fa-2x text-warning mb-2"></i>
                        <h5>{{ $product->reviews->count() }}</h5>
                        <small class="text-muted">Reviews</small>
                    </div>
                    @if($product->reviews->count() > 0)
                    <div class="mb-3">
                        <i class="fas fa-chart-line fa-2x text-success mb-2"></i>
                        <h5>{{ number_format($product->reviews->avg('rating'), 1) }}/5</h5>
                        <small class="text-muted">Average Rating</small>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection