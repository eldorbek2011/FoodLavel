@extends('layouts.main')

@section('title', __('messages.shopping_cart') . ' - Pizzashop')

@section('content')
<div class="container">
    <h1>{{ __('messages.shopping_cart') }}</h1>
    
    @if($cartItems->isEmpty())
        <div class="alert alert-info">
            {{ __('messages.cart_empty') }} <a href="{{ route('home') }}">{{ __('messages.continue_shopping') }}</a>
        </div>
    @else
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>{{ __('messages.cart_items') }}</h4>
                    </div>
                    <div class="card-body">
                        @foreach($cartItems as $item)
                        <div class="row mb-3 pb-3 border-bottom">
                            <div class="col-md-2">
                                @if($item->food->image)
                                    <img src="{{ asset('storage/' . $item->food->image) }}" alt="{{ $item->food->{'name_' . app()->getLocale()} ?? $item->food->name_en }}" class="img-fluid">
                                @else
                                    <img src="https://via.placeholder.com/100" alt="{{ $item->food->{'name_' . app()->getLocale()} ?? $item->food->name_en }}" class="img-fluid">
                                @endif
                            </div>
                            <div class="col-md-5">
                                <h5>{{ $item->food->{'name_' . app()->getLocale()} ?? $item->food->name_en }}</h5>
                                @if($item->size)
                                    <p>{{ __('messages.size') }}: {{ $item->size }}</p>
                                @endif
                            </div>
                            <div class="col-md-2">
                                <p>{{ __('messages.quantity') }}: {{ $item->quantity }}</p>
                            </div>
                            <div class="col-md-2">
                                <p class="cart-item-price">${{ number_format($item->price * $item->quantity, 2) }}</p>
                            </div>
                            <div class="col-md-1">
                                <form action="{{ route('cart.remove') }}" method="POST" class="remove-item-form">
                                    @csrf
                                    <input type="hidden" name="cart_item_id" value="{{ $item->id }}">
                                    <button type="submit" class="btn btn-danger btn-sm">{{ __('messages.remove') }}</button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h4>{{ __('messages.order_summary') }}</h4>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <span>{{ __('messages.total_items') }}:</span>
                            <span>{{ $totalItems }}</span>
                        </div>
                        <div class="d-flex justify-content-between mt-2">
                            <span>{{ __('messages.total_price') }}:</span>
                            <span class="cart-total-amount">${{ number_format($totalPrice, 2) }}</span>
                        </div>
                        <hr>
                        <button class="btn btn-primary w-100 checkout-btn">{{ __('messages.proceed_checkout') }}</button>
                        <a href="{{ route('home') }}" class="btn btn-secondary w-100 mt-2">{{ __('messages.continue_shopping') }}</a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle remove item form submission
    document.querySelectorAll('.remove-item-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('{{ route("cart.remove") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Reload the page to reflect changes
                    location.reload();
                } else {
                    alert('Error removing item from cart.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error removing item from cart.');
            });
        });
    });
    
    // Update cart total display
    function formatCurrency(amount) {
        return '$' + parseFloat(amount).toFixed(2);
    }
    
    // Ensure cart total is properly displayed
    const cartTotalElement = document.querySelector('.cart-total-amount');
    if (cartTotalElement) {
        const totalText = cartTotalElement.textContent;
        if (totalText && !totalText.startsWith('$')) {
            // If the total doesn't start with $, format it properly
            const numericValue = parseFloat(totalText.replace(/[^0-9.-]+/g,""));
            if (!isNaN(numericValue)) {
                cartTotalElement.textContent = formatCurrency(numericValue);
            }
        }
    }
});
</script>
@endsection