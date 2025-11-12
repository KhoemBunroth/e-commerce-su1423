@extends('layouts.admin')

@section('title', 'Manage Products')
@section('page-title', 'Products Management')

@section('content')
<div class="card shadow">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">All Products</h6>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.products.add-sample') }}" class="btn btn-success btn-sm">
                <i class="fas fa-plus me-1"></i> Add Sample Products
            </a>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i> Add New Product
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Brand</th>
                        <th>Price</th>
                        <th>SKU</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>
                            @if($product->images->count() > 0)
                                <img src="{{ $product->images->first()->image_path }}" 
                                     alt="{{ $product->name }}" 
                                     width="50" 
                                     height="50" 
                                     class="rounded object-cover border">
                            @else
                                <div class="bg-light rounded w-12 h-12 flex items-center justify-center">
                                    <i class="fas fa-image text-muted"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-bold">{{ Str::limit($product->name, 30) }}</div>
                            <small class="text-muted">{{ Str::limit($product->description, 40) }}</small>
                        </td>
                        <td>
                            @if($product->category)
                                <span class="badge bg-info">{{ $product->category->name }}</span>
                            @else
                                <span class="badge bg-secondary">No Category</span>
                            @endif
                        </td>
                        <td>
                            @if($product->brand)
                                <span class="badge bg-warning text-dark">{{ $product->brand->name }}</span>
                            @else
                                <span class="badge bg-secondary">No Brand</span>
                            @endif
                        </td>
                        <td>
                            <strong class="text-success">${{ number_format($product->price, 2) }}</strong>
                            @if($product->compare_price)
                                <br><small class="text-muted text-decoration-line-through">${{ number_format($product->compare_price, 2) }}</small>
                            @endif
                        </td>
                        <td>
                            <code class="bg-light p-1 rounded">{{ $product->sku }}</code>
                        </td>
                        <td>
                            <span class="badge bg-{{ $product->is_visible ? 'success' : 'secondary' }}">
                                {{ $product->is_visible ? 'Visible' : 'Hidden' }}
                            </span>
                        </td>
                        <td>
                            <small class="text-muted">{{ $product->created_at->format('M d, Y') }}</small>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('products.show', $product->slug) }}" 
                                   class="btn btn-info" 
                                   title="View on Site"
                                   target="_blank">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                                <a href="{{ route('admin.products.show', $product->id) }}" 
                                   class="btn btn-primary" 
                                   title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.products.edit', $product->id) }}" 
                                   class="btn btn-warning" 
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.products.destroy', $product->id) }}" 
                                      method="POST" 
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this product? This action cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-danger" 
                                            title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted py-4">
                            <i class="fas fa-box-open fa-3x mb-3"></i>
                            <h5>No Products Found</h5>
                            <p class="mb-3">Get started by creating your first product.</p>
                            <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Create First Product
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($products->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-4">
            <div class="text-muted">
                Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of {{ $products->total() }} entries
            </div>
            <nav>
                {{ $products->links() }}
            </nav>
        </div>
        @endif
    </div>
</div>

<!-- Quick Stats -->
<div class="row mt-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Products</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $products->total() }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-box fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Visible Products</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $products->where('is_visible', true)->count() }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-eye fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            With Images</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $products->filter(fn($p) => $p->images->count() > 0)->count() }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-image fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            On Sale</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $products->filter(fn($p) => $p->compare_price > 0)->count() }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-tag fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection