@extends('products.index')

@section('title', 'Home & Kitchen - ShopEasy')

@section('content')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-select home & kitchen category in filters
            const homeKitchenCheckboxes = document.querySelectorAll('input[value="home-kitchen"]');
            homeKitchenCheckboxes.forEach(checkbox => {
                checkbox.checked = true;
            });
        });
    </script>
@endsection