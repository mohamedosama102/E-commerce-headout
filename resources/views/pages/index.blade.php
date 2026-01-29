<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>test</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
      <style>
        .clip-shape {
            clip-path: polygon(15px 0%, 100% 0%, 100% calc(100% - 15px), calc(100% - 15px) 100%, 0% 100%, 0% 15px);
        }
    </style>
</head>
<body>
<div class="fixed top-0 left-0 w-full h-10 bg-[rgb(0,38,0)] text-white flex items-center overflow-hidden z-50">
  <div class="flex animate-marquee gap-8">
    <p class="whitespace-nowrap">Black Friday is coming!</p>
    <p class="whitespace-nowrap">Huge discounts on all items!</p>
    <p class="whitespace-nowrap">Limited time offer – grab it now!</p>
    <p class="whitespace-nowrap">Free shipping on orders above $50!</p>
    <p class="whitespace-nowrap">Don't miss our exclusive deals!</p>
  </div>
</div>

<header id="mainHeader" class="fixed top-10 left-0 w-full z-50 h-25 flex items-center px-4 md:px-8 justify-between group border-b border-white overflow-hidden ">
  
  <!-- Slide-down overlay -->
  <div id="navSlide" class="nav-slide absolute top-0 left-0 w-full h-full bg-white
              transform -translate-y-full transition-transform duration-500
              group-hover:translate-y-0 z-0"></div>

  <!-- Sidebar -->
  <div class="sidebar">
   <ul class="flex flex-col mt-10 relative">
  <li class="px-5 py-3">
    <a href="{{route('index')}}" class="text-white">Home</a>
    <div class="h-[1px] w-[100vw] bg-white mx-auto mt-2"></div>
  </li>
  <li class="px-5 py-3">
    <a href="{{ route('shop') }}" class="text-white">Shop</a>
    <div class="h-[0.5px] w-[100vw] bg-white mx-auto mt-2"></div>
  </li>
  <li class="px-5 py-3">
    <a href="{{route('policy')}}" class="text-white">Policy</a>
    <div class="h-[1px] w-[100vw] bg-white mx-auto mt-2"></div>
  </li>
  @auth
  @if (Auth::user()->isAdmin())
  <li class="px-5 py-3">
    <a href="{{ route('admin.dashboard',Auth::user()->id) }}" class="text-white">Dashboard</a>
    <div class="h-[1px] w-[100vw] bg-white mx-auto mt-2"></div>
  </li>
   @else
    <li class="px-5 py-3">
    <a href="{{ route('profile.show',Auth::user()->id) }}" class="text-white">MyAccount</a>
    <div class="h-[1px] w-[100vw] bg-white mx-auto mt-2"></div>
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
  <div id="overlay" class="overlay"></div>

  <!-- Left menu -->
  <ul class="flex gap-6 items-center relative z-10">
   <li class="close-button hidden">
  <a href="#" onclick="toggleSidebar(event)">
    <img src="img/close_24dp_1F1F1F_FILL0_wght400_GRAD0_opsz24.svg" class="h-6 w-6" alt="close">
  </a>
</li>

<li>
  <a href="#" onclick="toggleSidebar(event)" class="menu-button group">
    <i class="fa-solid fa-bars text-white text-lg transition-colors duration-300 group-hover:text-black"></i>
  </a>
</li>


    <li class="relative hideOnmobile">
      <a href="{{route('index')}}" class="text-white transition-colors duration-300 group-hover:text-black ">Home</a>
    </li>
    <li class="relative hideOnmobile">
      <a href="{{ route('shop') }}" class="text-white transition-colors duration-300 group-hover:text-black">Shop</a>
    </li>
    <li class="relative hideOnmobile">
      <a href="{{route('policy')}}" class="text-white transition-colors duration-300 group-hover:text-black">Policy</a>
    </li>
  </ul>

  <!-- Logo in center -->
  <div class="flex justify-center relative z-10">
    <img src="img/logo.png" alt="logo" class="h-20">
  </div>

  <!-- Right menu -->
  <ul class="flex gap-6 items-center relative z-10">
    @auth
    @if (Auth::user()->isAdmin())
    <li class="relative hideOnmobile">
      <a href="{{ route('admin.dashboard',auth()->user()->id) }}" class="text-white transition-colors duration-300 group-hover:text-black">dashboard</a>
    </li>
   
    @else
     <li class="relative hideOnmobile">
      <a href="{{ route('profile.show',auth()->user()->id) }}" class="text-white transition-colors duration-300 group-hover:text-black">MyAccount</a>
    </li>
 @endif
    @endauth
    @guest
    <li class="relative hideOnmobile">
      <a href="{{ route('login') }}" class="text-white transition-colors duration-300 group-hover:text-black">Login</a>
    </li>
    @endguest
    <li>
      <a href="#">
        <i class="fa-solid fa-magnifying-glass text-white text-lg transition-colors duration-300 group-hover:text-black"></i>
      </a>
    </li>
   <li>
  <a href="#" id="cartButton" class="group">
    <i class="fa-solid fa-bag-shopping text-white text-lg transition-colors duration-300 group-hover:text-black"></i>
  </a>
</li>
  </ul>

</header>

<section class="hero relative w-full h-screen overflow-hidden">

    <!-- Slide 1 -->
    <div class="slide absolute inset-0 w-full h-full">
        <img src="img/hero3.jpg" class="w-full h-full object-cover absolute top-0 left-0 -z-10">
        <div class="absolute inset-0 flex flex-col items-center justify-center text-white z-10 space-y-4">
            <h4 class="text-4xl font-bold">F W 25</h4>
            <p class="text-lg">Street Kings</p>
            <button class="px-8 py-3 bg-white/0 border border-white hover:bg-white hover:text-black transition-colors duration-500">
                shop caps
            </button>
        </div>
    </div>

    <!-- Slide 2 -->
    <div class="slide absolute inset-0 w-full h-full">
        <img src="img/hero2.jpg" class="w-full h-full object-cover absolute top-0 left-0 -z-10">
        <div class="absolute inset-0 flex flex-col items-center justify-center text-white z-10 space-y-4">
            <h4 class="text-4xl font-bold">S S 25</h4>
            <p class="text-lg">Urban Vibes</p>
            <div class="flex p-10 gap-3">
              <button class="px-8 py-3 bg-white text-black hover:bg-black/50 hover:text-white transition-colors duration-500">
                shop hats
            </button>
            <button class="px-8 py-3 bg-white/0 border border-white hover:bg-white hover:text-black transition-colors duration-500">
                shop Knet
            </button>
            </div>
            
        </div>
    </div>

    <!-- Pagination dots -->
    <<div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 flex space-x-4 z-20">
  <!-- Dot 1 -->
  <div class="dot-wrapper relative w-6 h-6 flex items-center justify-center">
    <button class="dot w-2.5 h-2.5 rounded-full bg-white/50 z-10"></button>
    <svg class="circle absolute w-6 h-6 -z-10" viewBox="0 0 24 24">
      <circle cx="12" cy="12" r="10" stroke="white" stroke-width="2" fill="none"
              stroke-dasharray="62.8" stroke-dashoffset="62.8"></circle>
    </svg>
  </div>

  <!-- Dot 2 -->
  <div class="dot-wrapper relative w-6 h-6 flex items-center justify-center">
    <button class="dot w-2.5 h-2.5 rounded-full bg-white/50 z-10"></button>
    <svg class="circle absolute w-6 h-6 -z-10" viewBox="0 0 24 24">
      <circle cx="12" cy="12" r="10" stroke="white" stroke-width="2" fill="none"
              stroke-dasharray="62.8" stroke-dashoffset="62.8"></circle>
    </svg>
  </div>
</div>
</section>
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

<!-- 1. Section Header with Title on the Left -->
<div class="collection-header">
    <h1>NEW COLLECTION</h1>
    <p>Explore latest styles and trends for season.</p>
</div>

<!-- 2. Main Collection Section -->
<section class="collection-section">
    <div class="collection-grid">
        
        <!-- Hero Product with Text Overlay -->
        <div class="hero-product custom-shape">
            <img src="img/123.jpg" alt="Featured Puffer Jacket Model">
            <div class="hero-overlay">
                <h2>AURORA™</h2>
                <p>Discover the new winter essentials</p>
            </div>
        </div>

        <!-- Product Card 1 (appears next to hero on mobile) -->
        @foreach ($products as $product )
        
        
        <div class="product-card" data-product-name="Arctic White Puffer">
            <div class="card-image-container custom-shape">
                <img class="img-primary" src="{{ asset('storage/' . $product->images->first()->url) }}" alt="White Puffer Jacket Front">
                <img class="img-secondary" src="{{ asset('storage/' . $product->images->last()->url) }}">
                <a href="{{ route('singleproduct',$product->id) }}" class="quick-view-btn">QUICK VIEW</a>
            </div>
            <div class="product-info">
                <div class="product-name">{{ $product->name }}</div>
                <div class="product-price">{{ $product->price }}</div>
            </div>
        </div>
        @endforeach
        
    </div>
</section>

<!-- HTML Structure for the Video Section -->
<section class="video-hero-section">
    
    <!-- Background Video -->
    <video autoplay muted loop playsinline>
        <!-- Replace with your video file -->
        <source src="img/vevo.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>

    <!-- Text Overlay with Hoverable Words -->
    <div class="video-overlay">
        <h1>
            <!-- Each word is wrapped in a span for the hover effect -->
            <span>Explore</span> 
            <span>The</span> 
            <span>Unknown</span>
        </h1>
    </div>

</section>







<!-- HTML Structure for the simplified Big Cards Section -->
<section class="big-cards-section">
    <div class="section-header">
        <h2>Featured Products</h2>
    </div>

    <div class="big-cards-grid">
        
        <!-- Big Product Card 1 -->
        <div class="big-product-card" data-product-name="Urban Explorer Jacket">
            <div class="big-card-image-container custom-shape">
                <img class="img-primary" src="img/4.jpg" alt="Explorer Jacket Front">
                <img class="img-secondary" src="img/42.jpg" alt="Explorer Jacket Back">
                
                <!-- Always Visible Content -->
                <div class="bottom-left-info">
                    <div class="product-name-on-image">Urban Explorer Jacket</div>
                    <button class="shop-now-btn">Shop Now</button>
                </div>
            </div>
        </div>
        
        <!-- Big Product Card 2 -->
        <div class="big-product-card" data-product-name="Classic Wool Coat">
            <div class="big-card-image-container custom-shape">
                <img class="img-primary" src="img/5.jpg" alt="Wool Coat Front">
                <img class="img-secondary" src="img/52.jpg" alt="Wool Coat Back">

                <!-- Always Visible Content -->
                <div class="bottom-left-info">
                    <div class="product-name-on-image">Classic Wool Coat</div>
                    <button class="shop-now-btn">Shop Now</button>
                </div>
            </div>
        </div>

    </div>
</section>



<!-- HTML Structure for the section -->
<section class="featured-logos-section">
    
    <!-- This is the single container that scrolls everything -->
    <div class="scrolling-content">
        
        <!-- First set of content (Title + Logos) -->
        <h2>As Seen In</h2>
        <img src="img/222.png" alt="Vogue Logo">
        <h2>As Seen In</h2>
        <img src="img/222.png" alt="Elle Logo">
        <h2>As Seen In</h2>
        <img src="img/222.png" alt="Harper's Bazaar Logo">
        <h2>As Seen In</h2>
        <!-- Second set of content (duplicate for the infinite loop) -->
        <h2>As Seen In</h2>
        <img src="img/222.png" alt="Vogue Logo">
        <img src="img/222.png" alt="GQ Logo">
        <img src="img/222.png" alt="Elle Logo">
        
    </div>
</section>
  




    <!-- Service Section -->
<div class="bg-[rgb(255,255,255)] border-gray-200 shadow-md py-5">
    <div class="max-w-6xl mx-auto flex flex-wrap justify-center items-center gap-20 px-5">
        
        <!-- Service Item 1 -->
        <div class="flex flex-col items-center gap-3 cursor-pointer transition-all duration-300 hover:opacity-80">
            <img src="img/support.jpg" alt="Customer Support" class="w-16 h-16 md:w-20 md:h-20 object-contain">
            <div class="text-center">
                <h3 class="text-gray-800 font-semibold text-sm md:text-base">Customer Support</h3>
                <p class="text-gray-500 text-xs md:text-sm">Sat - Thurs, 11am - 7pm</p>
            </div>
        </div>
        
        <!-- Service Item 2 -->
        <div class="flex flex-col items-center gap-3 cursor-pointer transition-all duration-300 hover:opacity-80">
            <img src="img/return.jpg" alt="Easy Returns" class="w-16 h-16 md:w-20 md:h-20 object-contain">
            <div class="text-center">
                <h3 class="text-gray-800 font-semibold text-sm md:text-base">Easy Returns</h3>
                <p class="text-gray-500 text-xs md:text-sm">Returns & Exchanges extended to 14 days</p>
            </div>
        </div>

       
    </div>
</div>

  <!-- Footer -->
  <footer class="bg-[rgb(0,38,0)] text-white pt-16 pb-6">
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