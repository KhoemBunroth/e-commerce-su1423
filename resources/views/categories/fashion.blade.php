@extends('products.index')

@section('title', 'Fashion - ShopEasy')

@section('content')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-select fashion category in filters
            const fashionCheckboxes = document.querySelectorAll('input[value="fashion"]');
            fashionCheckboxes.forEach(checkbox => {
                checkbox.checked = true;
            });
        });
    </script>
@endsection