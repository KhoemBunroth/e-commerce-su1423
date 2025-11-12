@extends('products.index')

@section('title', 'Sports - ShopEasy')

@section('content')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-select sports category in filters
            const sportsCheckboxes = document.querySelectorAll('input[value="sports"]');
            sportsCheckboxes.forEach(checkbox => {
                checkbox.checked = true;
            });
        });
    </script>
@endsection