<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="pt-[7.5rem]"> <!-- المجموع: الماركيه 2.5rem + الهيدر 5rem -->

<!-- Marquee -->
<div class="fixed top-0 left-0 w-full h-10 bg-[rgb(0,38,0)] text-white flex items-center overflow-hidden z-50">
  <div class="flex animate-marquee gap-8">
    <p class="whitespace-nowrap">Black Friday is coming!</p>
    <p class="whitespace-nowrap">Huge discounts on all items!</p>
    <p class="whitespace-nowrap">Limited time offer – grab it now!</p>
    <p class="whitespace-nowrap">Free shipping on orders above $50!</p>
    <p class="whitespace-nowrap">Don't miss our exclusive deals!</p>
  </div>
</div>

<!-- Header -->
<header id="mainHeader" class="fixed top-10 left-0 w-full z-50 h-20 flex items-center 
  px-4 md:px-8 justify-between bg-white border-b border-gray-200">
  <!-- Sidebar -->
  <div class="sidebar hidden">
    <ul class="flex flex-col mt-10 relative">
      <li class="px-5 py-3"><a href="{{ route('index') }}" class="text-white">Home</a></li>
      <li class="px-5 py-3"><a href="{{ route('shop') }}" class="text-white">Shop</a></li>
      <li class="px-5 py-3"><a href="{{ route('policy') }}" class="text-white">Policy</a></li>
      @auth
  @if (Auth::user()->isAdmin())
  <li class="px-5 py-3">
    <a href="{{ route('admin.dashboard',Auth::user()->id) }}" class="text-white">Dashboard</a>
  </li>
   @else
    <li class="px-5 py-3">
    <a href="{{ route('profile.show',Auth::user()->id) }}" class="text-white">MyAccount</a>
  </li>
  @endif
  @endauth
 @guest
  <li class="px-5 py-3">
    <a href="{{ route('login') }}" class="text-white">Login</a>
    <div class="h-[1px] w-[100vw] bg-white mx-auto mt-2"></div>
  </li>
  @endguest
    </ul>
  </div>

  <!-- Left menu -->
  <ul class="flex gap-6 items-center relative z-20">
    <li class="close-button hidden">
      <a href="#" onclick="toggleSidebar(event)">
        <img src="img/close_24dp_1F1F1F_FILL0_wght400_GRAD0_opsz24.svg" class="h-6 w-6" alt="close">
      </a>
    </li>
    <li>
      <a href="#" onclick="toggleSidebar(event)" class="menu-button">
        <i class="fa-solid fa-bars text-black !text-black text-lg"></i>
      </a>
    </li>
    <li class="relative hideOnmobile"><a href="{{ route('index') }}" class="text-black !text-black">Home</a></li>
    <li class="relative hideOnmobile"><a href="{{ route('shop') }}" class="text-black !text-black">Shop</a></li>
    <li class="relative hideOnmobile"><a href="{{ route('policy') }}" class="text-black !text-black">Policy</a></li>
  </ul>

  <!-- Logo in center -->
  <div class="flex justify-center relative z-10">
    <img src="img/logo.png" alt="logo" class="h-20">
  </div>

  <!-- Right menu -->
  <ul class="flex gap-6 items-center relative z-20">
    @auth
  @if (Auth::user()->isAdmin())

    <li class="relative hideOnmobile"><a href="{{ route('admin.dashboard',Auth::user()->id) }}" 
      class="text-black !text-black">Dashboard</a>
    </li>
   @else
       <li class="relative hideOnmobile"><a href="{{ route('profile.show',Auth::user()->id) }}"
         class="text-black !text-black">MyAccount</a>
        </li>
  @endif
 
  @endauth

    @guest

    <li class="relative hideOnmobile"><a href="{{ route('login') }}" class="text-black !text-black">Login</a></li>
    @endguest
    <li><a href="#"><i class="fa-solid fa-magnifying-glass text-black text-lg"></i></a></li>
    <li><a href="#" id="cartButton"><i class="fa-solid fa-bag-shopping text-black !text-black text-lg"></i></a></li>
  </ul>
</header>

<!-- Main Content -->
<main class="mt-4">
  @yield('content')
</main>


<!-- Overlay -->
<div id="overlay" class="fixed inset-0 bg-black/50 backdrop-blur-sm opacity-0 pointer-events-none transition-opacity duration-300 z-40"></div>

<!-- Slide Cart -->
<div id="slideCart" class="fixed top-0 right-0 w-[450px] h-full bg-white shadow-2xl transform translate-x-full transition-transform duration-300 z-50 flex flex-col">
    
    <!-- Header -->
    <div class="px-6 py-4 flex justify-between items-center border-b border-gray-200">
        <h2 class="text-xl font-bold text-gray-900 uppercase tracking-wide">CART</h2>
        <button id="closeCart" class="text-gray-400 hover:text-gray-900 text-2xl transition-colors">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <!-- Cart Items -->
    <div id="cartItems" class="flex-1 overflow-y-auto px-6 py-4">
        <!-- Dummy item -->
        <div class="cart-item flex gap-4 mb-4">
            <img src="https://picsum.photos/seed/demo/100/120" alt="Demo Product" class="w-20 h-24 object-cover rounded">
            <div class="flex-1">
                <h3 class="font-semibold text-gray-900 text-sm mb-1">Demo Product</h3>
                <p class="font-bold text-gray-900 mb-2">LE 999.00</p>
                <div class="flex items-center gap-2">
                    <button class="w-8 h-8 flex items-center justify-center border border-gray-300 hover:bg-gray-50 transition-colors cursor-pointer">-</button>
                    <span class="text-sm font-medium px-2">1</span>
                    <button class="w-8 h-8 flex items-center justify-center border border-gray-300 hover:bg-gray-50 transition-colors cursor-pointer">+</button>
                </div>
                <button class="text-xs text-gray-500 hover:text-red-500 underline transition-colors cursor-pointer mt-2">Remove</button>
            </div>
        </div>
    </div>

    <!-- Cart Footer -->
    <div id="cartFooter" class="px-6 py-4 border-t border-gray-200">
        <div class="space-y-3 mb-4">
            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Subtotal</span>
                <span id="subtotal" class="font-semibold text-gray-900">LE 999.00</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Shipping</span>
                <span class="font-semibold text-gray-900">LE 50.00</span>
            </div>
            <div class="flex justify-between pt-3 border-t border-gray-200">
                <span class="font-semibold text-gray-900">Total</span>
                <span id="total" class="font-bold text-lg text-gray-900">LE 1,049.00</span>
            </div>
        </div>
        
        <button class="w-full py-3 bg-gray-900 text-white rounded-md hover:bg-gray-800 transition-colors duration-300 font-semibold uppercase tracking-wide">
            Checkout
        </button>
        
        <button class="w-full py-3 mt-2 border border-gray-900 text-gray-900 rounded-md hover:bg-gray-900 hover:text-white transition-colors duration-300 font-semibold uppercase tracking-wide">
            Continue Shopping
        </button>
    </div>
</div>

  <!-- Footer -->
  <footer class="bg-[rgb(0,38,0)] text-white pt-16 pb-6 ">
    <div class="max-w-6xl mx-auto px-6">
      
      <!-- Top Section -->
      <div class="flex flex-wrap justify-between mb-10 gap-8">
        
        <!-- Support -->
        <div class="flex-1 min-w-[250px]">
          <h3 class="text-lg font-semibold uppercase mb-4 relative pb-2">
            SUPPORT
            <span class="absolute bottom-0 left-0 w-10 h-[2px] bg-gray-300"></span>
          </h3>
          <ul class="space-y-2 text-white">
            <li><a href="#" class="hover:text-[rgb(240,222,146)] transition-colors">Contact Us</a></li>
            <li><a href="#" class="hover:text-[rgb(240,222,146)] transition-colors">FAQs</a></li>
            <li><a href="#" class="hover:text-[rgb(240,222,146)] transition-colors">Shipping & Returns</a></li>
            <li><a href="#" class="hover:text-[rgb(240,222,146)] transition-colors">Size Guide</a></li>
            <li><a href="#" class="hover:text-[rgb(240,222,146)] transition-colors">Track Order</a></li>
          </ul>
        </div>

        <!-- Newsletter -->
        <div class="flex-1 min-w-[250px]">
          <h3 class="text-lg font-semibold uppercase mb-4 relative pb-2">
            NEWSLETTER
            <span class="absolute bottom-0 left-0 w-10 h-[2px] bg-gray-300"></span>
          </h3>
          <p class="text-gray-400 mb-4">Subscribe to receive updates, access to exclusive deals, and more.</p>
          <form class="flex">
            <input type="email" placeholder="Enter your email" class="flex-1 px-4 py-2 rounded-l-md bg-[rgb(24,28,35)] text-white placeholder-gray-400 border border-gray-700 focus:outline-none">
            <button type="submit" class="px-4 py-2 bg-gray-700 rounded-r-md hover:bg-gray-600 transition-colors">
              <i class="fas fa-arrow-right"></i>
            </button>
          </form>
        </div>
      </div>

      <!-- Middle Section -->
      <div class="flex flex-wrap justify-between items-center py-6 border-t border-b border-gray-700 mb-6 gap-6">
        
        <!-- Language & Currency -->
        <div class="flex gap-4 flex-wrap">
          <select class="bg-gray-800 text-gray-400 border border-gray-700 px-3 py-1 rounded cursor-pointer">
            <option>English</option>
            <option>Français</option>
            <option>Español</option>
            <option>Deutsch</option>
          </select>

          <select class="bg-gray-800 text-gray-400 border border-gray-700 px-3 py-1 rounded cursor-pointer">
            <option>EGP</option>
            <option>USD</option>
            <option>EUR</option>
            <option>GBP</option>
          </select>
        </div>

        <!-- Payment Icons -->
        <div class="flex gap-4 text-2xl text-white">
          <i class="fab fa-cc-amex hover:text-gray-400 transition-colors" title="American Express"></i>
          <i class="fab fa-apple-pay hover:text-gray-400 transition-colors" title="Apple Pay"></i>
          <i class="fab fa-cc-mastercard hover:text-gray-400 transition-colors" title="Mastercard"></i>
          <i class="fab fa-cc-visa hover:text-gray-400 transition-colors" title="Visa"></i>
        </div>
      </div>

      <!-- Bottom Section -->
      <div class="text-center text-white text-sm">
        <p>©2025 Head Out, All rights reserved. Powered by <a href="#" class="hover:text-white transition-colors">Mohamed osama</a></p>
      </div>
    </div>
  </footer>

</body>
</html>