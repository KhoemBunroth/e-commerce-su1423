@extends('products.index')

@section('title', 'Books - ShopEasy')

@section('content')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-select books category in filters
            const booksCheckboxes = document.querySelectorAll('input[value="books"]');
            booksCheckboxes.forEach(checkbox => {
                checkbox.checked = true;
            });
        });
    </script>
@endsection