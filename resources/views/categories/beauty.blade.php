@extends('products.index')

@section('title', 'Beauty - ShopEasy')

@section('content')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-select beauty category in filters
            const beautyCheckboxes = document.querySelectorAll('input[value="beauty"]');
            beautyCheckboxes.forEach(checkbox => {
                checkbox.checked = true;
            });
        });
    </script>
@endsection