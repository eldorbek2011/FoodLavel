<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Pizzashop')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body class="font-sans antialiased">
    <header class="site-header">
        <div class="header-content">
            <div class="logo">
                <h1>pizzashop</h1>
            </div>
            
            <nav class="main-nav">
                <ul>
                    <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">{{ __('messages.home') }}</a></li>
                    <li><a href="#menu" class="{{ request()->routeIs('menu*') ? 'active' : '' }}">{{ __('messages.menu') }}</a></li>
                    <li><a href="#events" class="{{ request()->routeIs('events*') ? 'active' : '' }}">{{ __('messages.events') }}</a></li>
                    <li><a href="#about" class="{{ request()->routeIs('about*') ? 'active' : '' }}">{{ __('messages.about_us') }}</a></li>
                </ul>
            </nav>
            
            <div class="header-actions">
                <!-- Language Switcher -->
                <div class="language-switcher">
                    <button class="lang-btn">
                        {{ strtoupper(app()->getLocale()) }}
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="lang-dropdown">
                        <a href="{{ route('lang.switch', ['lang' => 'en']) }}" class="lang-option">English</a>
                        <a href="{{ route('lang.switch', ['lang' => 'ru']) }}" class="lang-option">Русский</a>
                        <a href="{{ route('lang.switch', ['lang' => 'uz']) }}" class="lang-option">O'zbek</a>
                    </div>
                </div>

                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn--login">{{ __('messages.logout') }}</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn--login">{{ __('messages.login') }}</a>
                @endauth

                <!-- Cart Container -->
                <div class="cart-container">
                    <a href="{{ route('cart.index') }}" class="cart-btn">
                        <img src="{{ asset('img/bag (1).png') }}" alt="{{ __('messages.shopping_cart') }}">
                        @php
                            $cartCount = Auth::check() ? App\Models\Cart::where('user_id', Auth::id())->sum('quantity') : 0;
                        @endphp
                        @if($cartCount > 0)
                            <span class="cart-count">{{ $cartCount }}</span>
                        @endif
                    </a>
                    <!-- Cart Dropdown -->
                    <div class="cart-dropdown">
                        <div class="cart-header">
                            <h3>{{ __('messages.shopping_cart') }}</h3>
                            <button class="close-cart">&times;</button>
                        </div>
                        <div class="cart-items">
                            @if(Auth::check())
                                @php
                                    $cartItems = App\Models\Cart::with('food')->where('user_id', Auth::id())->get();
                                    $cartTotal = $cartItems->sum(function($item) {
                                        return $item->quantity * $item->price;
                                    });
                                @endphp
                                @if($cartItems->count() > 0)
                                    @foreach($cartItems as $item)
                                    <div class="cart-item">
                                        @if($item->food->image)
                                            <img src="{{ asset('storage/' . $item->food->image) }}" alt="{{ $item->food->{'name_' . app()->getLocale()} ?? $item->food->name_en }}">
                                        @else
                                            <img src="https://via.placeholder.com/60" alt="{{ $item->food->{'name_' . app()->getLocale()} ?? $item->food->name_en }}">
                                        @endif
                                        <div class="cart-item-details">
                                            <h4>{{ $item->food->{'name_' . app()->getLocale()} ?? $item->food->name_en }}</h4>
                                            @if($item->size)
                                                <span class="cart-item-size">{{ $item->size }}</span>
                                            @endif
                                            <span class="cart-item-price">${{ number_format($item->price, 2) }} × {{ $item->quantity }}</span>
                                            <div class="quantity-controls">
                                                <button class="quantity-btn">-</button>
                                                <span class="quantity">{{ $item->quantity }}</span>
                                                <button class="quantity-btn">+</button>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                @else
                                    <p class="cart-empty-message">{{ __('messages.cart_empty') }}</p>
                                @endif
                            @else
                                <p class="cart-empty-message">{{ __('messages.login_to_view_cart') }}</p>
                            @endif
                        </div>
                        <div class="cart-footer">
                            <div class="cart-total">
                                <span>{{ __('messages.total') }}:</span>
                                <span class="cart-total-amount">
                                    @if(Auth::check())
                                        ${{ number_format($cartTotal ?? 0, 2) }}
                                    @else
                                        $0.00
                                    @endif
                                </span>
                            </div>
                            <a href="{{ route('cart.index') }}" class="checkout-btn">{{ __('messages.view_cart') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
    <main class="main">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-logo">
                    <h1 class="logo_foter">pizzashop</h1>
                </div>

                <div class="footer-links">
                    <h3>{{ __('messages.home') }}</h3>
                    <ul>
                        <li><a href="#">{{ __('messages.order_now') }}</a></li>
                        <li><a href="#">{{ __('messages.about_us') }}</a></li>
                        <li><a href="#">{{ __('messages.events') }}</a></li>
                        <li><a href="#">{{ __('messages.menu') }}</a></li>
                    </ul>
                </div>

                <div class="footer-links">
                    <h3>{{ __('messages.events') }}</h3>
                    <ul>
                        <li><a href="#">{{ __('messages.free_coffee_for_three_pizza') }}</a></li>
                        <li><a href="#">{{ __('messages.two_pizza_for_one_price') }}</a></li>
                        <li><a href="#">{{ __('messages.kitchen_tour') }}</a></li>
                    </ul>
                </div>

                <div class="footer-links">
                    <h3>{{ __('messages.menu') }}</h3>
                    <ul>
                        <li><a href="#">{{ __('messages.show_all') }}</a></li>
                        <li><a href="#">Seaproducts</a></li>
                        <li><a href="#">Vegan</a></li>
                        <li><a href="#">Meat</a></li>
                    </ul>
                </div>
                <div class="footer-links">
                    <h3>{{ __('messages.about_us') }}</h3>
                    <ul>
                        <li><a href="#">{{ __('messages.about_us') }}</a></li>
                        <li><a href="#">Why We?</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <h2 class="footer-bottom_caall-number">+7 (937) 333-55-33</h2>
                <div class="social-icons">
                    <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </footer>
    <script src="{{ asset('script.js') }}"></script>
    @yield('scripts')
</body>

</html>