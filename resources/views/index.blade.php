@extends('layouts.main')

@section('title', 'Pizzashop - Home')

@section('header-cards')
<div class="header-cards" style="background-image: url(./img/Pizza.png);">
    <div class="header-card">
        <h1 class="pizza-header_title">{{ __('messages.pizza_delivery') }}</h1>
        <p class="pizza-header-text">{{ __('messages.delivery_text') }}</p>
        <img src="./img/Group 14.png" alt="png" class="coking-process_img">
        <div class="segmented-button">
            <button class="segmented-btn active">{{ __('messages.order_now') }}</button>
            <button class="segmented-btn">{{ __('messages.menu') }}</button>
        </div>
    </div>
    <div class="header-card">
        <img src="./img/shourav-sheikh-xLfqx4Psf94-unsplash 1.png" alt="Big Pizza" class="header-big_images">
        <img src="./img/Pizza (2).png" alt="Pizza" class="header-pizza_images">
        <img src="./img/french-fries 1.png" alt="Fries" class="header-fries_images">
    </div>
</div>
@endsection

@section('content')
<!-- Menu Section -->
<section id="menu" class="menu-section">
    <div class="container">
        <h2 class="section-title">{{ __('messages.menu') }}</h2>
        <div class="category-filters">
            <button class="category-btn active" data-category="all">{{ __('messages.show_all') }}</button>
            @foreach($categories as $category)
            <button class="category-btn" data-category="{{ $category->id }}">{{ $category->{'name_' . app()->getLocale()} ?? $category->name_en }}</button>
            @endforeach
        </div>
        <div class="pizza-grid">
            @if(isset($foods))
                @foreach($foods as $food)
                <div class="pizza-card" data-category-id="{{ $food->category_id }}">
                    <div class="pizza-image-container">
                        @if($food->image)
                            <img src="{{ asset('storage/' . $food->image) }}" alt="{{ $food->{'name_' . app()->getLocale()} ?? $food->name_en }}"
                                 width="159.1216278076172px" height="157px" class="pizza-image"
                                 onerror="this.src='https://via.placeholder.com/200';">
                        @else
                            <img src="https://via.placeholder.com/200" alt="{{ $food->{'name_' . app()->getLocale()} ?? $food->name_en }}"
                                 width="159.1216278076172px" height="157px" class="pizza-image">
                        @endif
                    </div>
                    <h3 class="pizza-name">{{ $food->{'name_' . app()->getLocale()} ?? $food->name_en }}</h3>
                    <p class="pizza-description">{{ $food->description ?? __('messages.no_description') }}</p>
                    <div class="size-selector">
                        @if($food->sizes_prices)
                            @php
                                $sizes = is_array($food->sizes_prices) ? $food->sizes_prices : json_decode($food->sizes_prices, true);
                            @endphp
                            @if(is_array($sizes))
                                @foreach(array_slice($sizes, 0, 3) as $index => $size)
                                    <button class="size-option {{ $index === 0 ? 'active' : '' }}" 
                                            data-price="{{ $size['price'] ?? '0.00' }}">
                                        {{ $size['size'] ?? __('messages.standard') }}
                                    </button>
                                @endforeach
                            @else
                                <button class="size-option active" data-price="0.00">{{ __('messages.standard') }}</button>
                            @endif
                        @else
                            <button class="size-option active" data-price="0.00">{{ __('messages.standard') }}</button>
                        @endif
                    </div>
                    <button class="ingredients-btn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 4V20M4 12H20" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                        </svg>
                        {{ __('messages.ingredients') }}
                    </button>
                    <div class="price">
                        @if($food->sizes_prices)
                            @php
                                $sizes = is_array($food->sizes_prices) ? $food->sizes_prices : json_decode($food->sizes_prices, true);
                            @endphp
                            @if(is_array($sizes) && !empty($sizes))
                                ${{ $sizes[0]['price'] ?? '0.00' }}
                            @else
                                $0.00
                            @endif
                        @else
                            $0.00
                        @endif
                    </div>
                    <div class="quantity-selector">
                        <button class="quantity-btn">-</button>
                        <span class="quantity">1</span>
                        <button class="quantity-btn">+</button>
                    </div>
                    <!-- Add hidden form for adding to cart -->
                    <form class="add-to-cart-form" style="display: none;">
                        @csrf
                        <input type="hidden" name="food_id" value="{{ $food->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <input type="hidden" name="size" value="">
                        <input type="hidden" name="price" value="">
                    </form>
                    <button class="order-btn" data-food-id="{{ $food->id }}">{{ __('messages.order_now') }}</button>
                </div>
                @endforeach
            @endif
        </div>
    </div>
</section>

<!-- Events Section -->
<section id="events" class="events-section">
    <div class="container">
        <h2 class="section-title">{{ __('messages.events') }}</h2>
        <div class="events-grid">
            @if(isset($events))
                @if($events->count() > 0)
                    @foreach($events as $event)
                    <div class="event-card">
                        <div class="event-image">
                            @if($event->image)
                                <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->{'title_' . app()->getLocale()} ?? $event->title_en }}">
                            @else
                                <img src="https://via.placeholder.com/300x200" alt="{{ $event->{'title_' . app()->getLocale()} ?? $event->title_en }}">
                            @endif
                        </div>
                        <div class="event-info">
                            <h3>{{ $event->{'title_' . app()->getLocale()} ?? $event->title_en }}</h3>
                            <p>{{ \Illuminate\Support\Str::limit($event->{'description_' . app()->getLocale()} ?? $event->description_en, 100) }}</p>
                            <a href="#" class="btn-more">{{ __('messages.more') }} <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                    @endforeach
                @else
                <div class="col-12">
                    <p class="text-center">{{ __('messages.no_events_found') }}</p>
                </div>
                @endif
            @else
            <div class="col-12">
                <p class="text-center">{{ __('messages.no_events_found') }}</p>
            </div>
            @endif
        </div>
    </div>
</section>

<!-- Add this after the closing </section> tag of your menu section -->
<section class="section-2">
    <div class="container">
        <div class="pizza-popular_box">
            <img src="./img/Rectangle 13 (1).png" alt="png" class="full-width_image" width="100%">
            <h1 class="popular-pizza-title">{{ __('messages.most_popular') }}</h1>
        </div>
        <br><br><br><br><br>
        <div class="pizza-grid">
            @if(isset($foods))
                @foreach($foods as $food)
                <div class="pizza-card" data-category-id="{{ $food->category_id }}">
                    <div class="pizza-image-container">
                        @if($food->image)
                            <img src="{{ asset('storage/' . $food->image) }}" alt="{{ $food->{'name_' . app()->getLocale()} ?? $food->name_en }}"
                                 width="159.1216278076172px" height="157px" class="pizza-image"
                                 onerror="this.src='https://via.placeholder.com/200';">
                        @else
                            <img src="https://via.placeholder.com/200" alt="{{ $food->{'name_' . app()->getLocale()} ?? $food->name_en }}"
                                 width="159.1216278076172px" height="157px" class="pizza-image">
                        @endif
                    </div>
                    <h3 class="pizza-name">{{ $food->{'name_' . app()->getLocale()} ?? $food->name_en }}</h3>
                    <p class="pizza-description">{{ $food->description ?? __('messages.no_description') }}</p>
                    <div class="size-selector">
                        @if($food->sizes_prices)
                            @php
                                $sizes = is_array($food->sizes_prices) ? $food->sizes_prices : json_decode($food->sizes_prices, true);
                            @endphp
                            @if(is_array($sizes))
                                @foreach(array_slice($sizes, 0, 3) as $index => $size)
                                    <button class="size-option {{ $index === 0 ? 'active' : '' }}" 
                                            data-price="{{ $size['price'] ?? '0.00' }}">
                                        {{ $size['size'] ?? __('messages.standard') }}
                                    </button>
                                @endforeach
                            @else
                                <button class="size-option active" data-price="0.00">{{ __('messages.standard') }}</button>
                            @endif
                        @else
                            <button class="size-option active" data-price="0.00">{{ __('messages.standard') }}</button>
                        @endif
                    </div>
                    <button class="ingredients-btn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 4V20M4 12H20" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                        </svg>
                        {{ __('messages.ingredients') }}
                    </button>
                    <div class="price">
                        @if($food->sizes_prices)
                            @php
                                $sizes = is_array($food->sizes_prices) ? $food->sizes_prices : json_decode($food->sizes_prices, true);
                            @endphp
                            @if(is_array($sizes) && !empty($sizes))
                                ${{ $sizes[0]['price'] ?? '0.00' }}
                            @else
                                $0.00
                            @endif
                        @else
                            $0.00
                        @endif
                    </div>
                    <div class="quantity-selector">
                        <button class="quantity-btn">-</button>
                        <span class="quantity">1</span>
                        <button class="quantity-btn">+</button>
                    </div>
                    <!-- Add hidden form for adding to cart -->
                    <form class="add-to-cart-form" style="display: none;">
                        @csrf
                        <input type="hidden" name="food_id" value="{{ $food->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <input type="hidden" name="size" value="">
                        <input type="hidden" name="price" value="">
                    </form>
                    <button class="order-btn" data-food-id="{{ $food->id }}">{{ __('messages.order_now') }}</button>
                </div>
                @endforeach
            @endif
        </div>
    </div>
</section>

<!-- Add this after the events section -->
<section id="about_us" class="about_uz-section">
    <div class="container">
        <div class="about-cards">
            <div class="about-card">
                <h1 class="about-title">{{ __('messages.about_us') }}</h1>
                <p class="about-text">{{ __('messages.about_us_text_1') }}</p>
                <img src="./img/Group 60.png" alt="png" class="about-pizza_image">
                <p class="about-text2">{{ __('messages.about_us_text_2') }}</p>
            </div>
            <div class="about-rightstrelka_image-box">
                <img src="./img/Vector 4.png" alt="png" class="right_strelka">
            </div>
            <img src="./img/top-view-pepperoni-pizza-with-mushroom-sausages-bell-pepper-olive-corn-black-wooden 1.png"
                 alt="png" class="about-big_pizza-images">
            <div class="about-card-images-box">
                <img src="./img/pizza 1.png" alt="png" class="kichkina_pizza-bolagi">

                <img src="./img/fries 1.png" alt="png" class="freesh-images">
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Define translated messages
    const messages = {
        itemAddedToCart: "{{ __('messages.item_added_to_cart') }}",
        errorAddingItemToCart: "{{ __('messages.error_adding_item_to_cart') }}",
        showAll: "{{ __('messages.show_all') }}"
    };
    
    // Handle "Order Now" button clicks
    document.querySelectorAll('.order-btn').forEach(button => {
        button.addEventListener('click', function() {
            const card = this.closest('.pizza-card');
            const foodId = this.getAttribute('data-food-id');
            const quantity = parseInt(card.querySelector('.quantity').textContent);
            const sizeElement = card.querySelector('.size-option.active');
            const size = sizeElement.textContent;
            const price = parseFloat(sizeElement.getAttribute('data-price'));
            
            // Find the hidden form in this card
            const form = card.querySelector('.add-to-cart-form');
            
            // Update form values
            form.querySelector('input[name="food_id"]').value = foodId;
            form.querySelector('input[name="quantity"]').value = quantity;
            form.querySelector('input[name="size"]').value = size;
            form.querySelector('input[name="price"]').value = price;
            
            // Submit form via AJAX
            const formData = new FormData(form);
            
            fetch('{{ route("cart.add") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show notification
                    showNotification(messages.itemAddedToCart, 'success');
                    
                    // Update cart count in header
                    const cartCountElement = document.querySelector('.cart-count');
                    if (cartCountElement) {
                        cartCountElement.textContent = data.cart_count;
                        cartCountElement.style.display = 'flex'; // Make sure it's visible
                    }
                } else {
                    showNotification(messages.errorAddingItemToCart, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification(messages.errorAddingItemToCart, 'error');
            });
        });
    });
    
    // Category filter functionality
    const categoryButtons = document.querySelectorAll('.category-btn');
    const pizzaCards = document.querySelectorAll('.pizza-card');
    
    categoryButtons.forEach(button => {
        button.addEventListener('click', () => {
            // Remove active class from all buttons
            categoryButtons.forEach(btn => btn.classList.remove('active'));
            // Add active class to clicked button
            button.classList.add('active');
            
            const categoryId = button.getAttribute('data-category');
            
            // Filter pizza cards
            pizzaCards.forEach(card => {
                if (categoryId === 'all') {
                    card.style.display = 'block';
                } else {
                    const cardCategoryId = card.getAttribute('data-category-id');
                    if (cardCategoryId && cardCategoryId === categoryId) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                }
            });
        });
    });
    
    // Size selector
    document.querySelectorAll('.size-option').forEach(button => {
        button.addEventListener('click', function() {
            const parentCard = this.closest('.pizza-card');
            parentCard.querySelectorAll('.size-option').forEach(btn => {
                btn.classList.remove('active');
            });
            this.classList.add('active');
            
            // Update price display when size changes
            const priceElement = parentCard.querySelector('.price');
            const newPrice = this.getAttribute('data-price');
            if (priceElement && newPrice) {
                priceElement.textContent = '$' + parseFloat(newPrice).toFixed(2);
            }
        });
    });
    
    // Quantity controls
    document.querySelectorAll('.quantity-btn').forEach(button => {
        button.addEventListener('click', function() {
            const parentCard = this.closest('.pizza-card');
            const quantityElement = parentCard.querySelector('.quantity');
            const priceElement = parentCard.querySelector('.price');
            let quantity = parseInt(quantityElement.textContent);
            
            // Get the base price (price for 1 item)
            let basePriceText = priceElement.getAttribute('data-base-price');
            if (!basePriceText) {
                // If base price is not stored, extract it from the current price display
                basePriceText = priceElement.textContent.replace('$', '');
                // Store the base price for future calculations
                priceElement.setAttribute('data-base-price', basePriceText);
            }
            const basePrice = parseFloat(basePriceText);
            
            if (this.textContent === '+' && quantity < 20) {
                quantityElement.textContent = quantity + 1;
                // Update price based on new quantity
                const newPrice = basePrice * (quantity + 1);
                priceElement.textContent = '$' + newPrice.toFixed(2);
            } else if (this.textContent === '-' && quantity > 1) {
                quantityElement.textContent = quantity - 1;
                // Update price based on new quantity
                const newPrice = basePrice * (quantity - 1);
                priceElement.textContent = '$' + newPrice.toFixed(2);
            }
        });
    });
    
    // Show notification function
    function showNotification(message, type) {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = 'notification ' + type;
        notification.textContent = message;
        
        // Add to body
        document.body.appendChild(notification);
        
        // Show notification
        setTimeout(() => {
            notification.classList.add('show');
        }, 100);
        
        // Hide notification after 3 seconds
        setTimeout(() => {
            notification.classList.remove('show');
            // Remove notification after animation completes
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 300);
        }, 3000);
    }
    
    // Cart dropdown functionality
    const cartBtn = document.querySelector('.cart-btn');
    const cartDropdown = document.querySelector('.cart-dropdown');
    const closeCartBtn = document.querySelector('.close-cart');
    
    if (cartBtn && cartDropdown) {
        cartBtn.addEventListener('click', function(e) {
            e.preventDefault();
            cartDropdown.classList.toggle('show');
        });
        
        // Close dropdown when clicking close button
        if (closeCartBtn) {
            closeCartBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                cartDropdown.classList.remove('show');
            });
        }
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!cartBtn.contains(e.target) && !cartDropdown.contains(e.target)) {
                cartDropdown.classList.remove('show');
            }
        });
    }
});
</script>
@endsection