@extends('layouts.admin')

@section('title', $category->name)
@section('page-title', 'Category Details: ' . $category->name)

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Category Information</h6>
                <div class="btn-group">
                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit me-1"></i> Edit
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <h4>{{ $category->name }}</h4>
                        <p class="text-muted">{{ $category->description ?? 'No description provided.' }}</p>
                        
                        <div class="row mt-4">
                            <div class="col-6">
                                <strong>Slug:</strong> 
                                <code>{{ $category->slug }}</code>
                            </div>
                            <div class="col-6">
                                <strong>Status:</strong> 
                                <span class="badge bg-{{ $category->is_active ? 'success' : 'secondary' }}">
                                    {{ $category->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-6">
                                <strong>Parent Category:</strong> 
                                @if($category->parent)
                                    <span class="badge bg-info">{{ $category->parent->name }}</span>
                                @else
                                    <span class="text-muted">Main Category</span>
                                @endif
                            </div>
                            <div class="col-6">
                                <strong>Display Order:</strong> 
                                <span class="text-muted">{{ $category->order }}</span>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-6">
                                <strong>Products Count:</strong> 
                                <span class="badge bg-primary">{{ $category->products_count }}</span>
                            </div>
                            <div class="col-6">
                                <strong>Subcategories:</strong> 
                                <span class="badge bg-secondary">{{ $category->children->count() }}</span>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-6">
                                <strong>Created:</strong> 
                                <span class="text-muted">{{ $category->created_at->format('M d, Y H:i') }}</span>
                            </div>
                            <div class="col-6">
                                <strong>Updated:</strong> 
                                <span class="text-muted">{{ $category->updated_at->format('M d, Y H:i') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products in this Category -->
        @if($category->products->count() > 0)
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Products in this Category ({{ $category->products->count() }})</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Product Name</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($category->products as $product)
                            <tr>
                                <td>{{ $product->id }}</td>
                                <td>{{ $product->name }}</td>
                                <td>${{ number_format($product->price, 2) }}</td>
                                <td>
                                    <span class="badge bg-{{ $product->is_visible ? 'success' : 'secondary' }}">
                                        {{ $product->is_visible ? 'Visible' : 'Hidden' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.products.show', $product->id) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif

        <!-- Subcategories -->
        @if($category->children->count() > 0)
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Subcategories ({{ $category->children->count() }})</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($category->children as $subcategory)
                    <div class="col-md-4 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="card-title">{{ $subcategory->name }}</h6>
                                <p class="card-text text-muted small">{{ Str::limit($subcategory->description, 50) }}</p>
                                <div class="d-flex justify-content-between">
                                    <span class="badge bg-primary">{{ $subcategory->products_count }} products</span>
                                    <a href="{{ route('admin.categories.show', $subcategory->id) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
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
                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>Edit Category
                    </a>
                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" 
                          onsubmit="return confirm('Are you sure you want to delete this category?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="btn btn-danger w-100"
                                {{ $category->products_count > 0 ? 'disabled' : '' }}>
                            <i class="fas fa-trash me-2"></i>Delete Category
                        </button>
                    </form>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Categories
                    </a>
                </div>
                @if($category->products_count > 0)
                <div class="alert alert-warning mt-3">
                    <small><i class="fas fa-exclamation-triangle me-1"></i> Cannot delete category with products.</small>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection