@extends('products.index')

@section('title', 'Electronics - ShopEasy')

@section('content')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-select electronics category in filters
            const electronicsCheckboxes = document.querySelectorAll('input[value="electronics"]');
            electronicsCheckboxes.forEach(checkbox => {
                checkbox.checked = true;
            });
        });
    </script>
@endsection