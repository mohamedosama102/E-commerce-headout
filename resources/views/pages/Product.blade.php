@extends('layouts.test')

@section('title', 'shop')

@section('content')
 <main class="container px-4 py-8">
        <div class="product-layout">
            <!-- Images Section -->
            <div class="images-section">
                <!-- Mobile Layout -->
                <div class="mobile-layout md:hidden">
                    <!-- Main Image Container -->
                    <div class="main-image-container">
                        <img id="mobileMainImage" 
                             src="{{ asset('storage/' . $product->images->first()->url) }}" 
                             alt="DOWNFILLED PUFFER" 
                             class="main-image">
                        <button class="lightbox-btn" onclick="openLightbox('mobile')">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                    
                    <!-- Thumbnails Container -->
                    <div class="thumbnails-container">
                        @foreach ($product->images as $image )
                        
                        <div class="thumbnail active" 
                             data-main="{{ asset('storage/' . $image->url) }}"
                             onclick="changeMobileImage('{{ asset('storage/' . $image->url) }}', this)">
                            <img src="{{ asset('storage/' . $image->url) }}" alt="Thumbnail 1">
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Desktop Layout -->
                <div class="desktop-layout hidden md:flex">
                    <!-- Thumbnails Column -->
                    <div class="thumbnails-column">
                         @foreach ($product->images as $image )
                        <div class="thumbnail active" 
                             data-main="{{ asset('storage/' . $image->url) }}"
                             onclick="changeDesktopImage('{{ asset('storage/' . $image->url) }}', this)">
                            <img src="{{ asset('storage/' . $image->url) }}" alt="Thumbnail 1">
                        </div>
                       @endforeach
                    </div>
                    
                    <!-- Main Image Container -->
                    <div class="main-image-wrapper">
                        <img id="desktopMainImage" 
                             src="{{ asset('storage/' . $product->images->first()->url) }}" 
                             alt="DOWNFILLED PUFFER" 
                             class="main-image">
                        <button class="lightbox-btn" onclick="openLightbox('desktop')">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Product Details Section -->
            <div class="details-section">
                <!-- Product Title and Price -->
                <div class="product-header">
                    <h1 class="product-title">{{ $product->name }}</h1>
                    <p class="product-price">{{ $product->price }}</p>
                </div>
                
               
               
                
                <!-- Action Buttons -->
                <div class="action-buttons">
                    <button class="btn btn-primary" onclick="addToCart()">
                        <i class="fas fa-shopping-cart mr-2"></i>
                        ADD TO CART
                    </button>
                    <button class="btn btn-secondary" onclick="buyNow()">
                        <i class="fas fa-bolt mr-2"></i>
                        BUY NOW
                    </button>
                </div>
                
                <!-- Product Description -->
                <div class="selection-group">
                    <h3 class="section-title">DESCRIPTION</h3>
                    <p class="description-text">
                        Introducing our premium downfilled puffer jacket, engineered for maximum warmth and style. 
                        Crafted with high-quality materials and attention to detail, this jacket combines functionality 
                        with contemporary design to keep you comfortable in cold weather conditions.
                    </p>
                </div>
                
                <!-- Product Details -->
                <div class="selection-group">
                    <h3 class="section-title">PRODUCT DETAILS</h3>
                    <p class="details-text">
                        SEVEN: THE NUMBER OF COMPLETENESS AND PERFECTION. THE OFFERING: AN IMMOVABLE NARRATIVE 
                        ROOTED IN PERPETUITY AND UNBOUND BY TIME.
                    </p>
                    <ul class="features-list">
                        <li><i class="fas fa-check text-green-500 mr-2"></i>100% premium down filling for optimal insulation</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Water-resistant outer shell fabric</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Removable hood with adjustable drawstrings</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Multiple pockets for practical storage</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Available in multiple sizes and colors</li>
                    </ul>
                </div>
                
                <!-- Shipping & Returns Info -->
                <div class="info-section">
                    <div class="info-item">
                        <i class="fas fa-truck text-gray-600 mr-3"></i>
                        <span class="info-text">Free shipping on orders over $100</span>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-undo text-gray-600 mr-3"></i>
                        <span class="info-text">30-day return policy</span>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Lightbox Modal -->
    <div id="lightbox" class="lightbox" onclick="closeLightbox()">
        <div class="lightbox-content">
            <img id="lightboxImage" src="" alt="Product Image" class="lightbox-image">
            <button class="lightbox-close" onclick="closeLightbox()">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>

       <!-- Products Section (This is the section you can place between header and footer) -->
    <section class="products-section">
        <div class="max-w-7xl mx-auto px-4">
            <!-- Section Header -->
            <div class="section-header">
                <h2 class="section-title">Featured Products</h2>
                <p class="section-subtitle">Discover our curated collection of premium fashion pieces designed to elevate your style</p>
            </div>
            
            <!-- Scroll Container -->
            <div class="scroll-container">
                <!-- Previous Button -->
                <button class="scroll-btn prev">
                    <i class="fas fa-chevron-left text-gray-700"></i>
                </button>
                
                <!-- Next Button -->
                <button class="scroll-btn next">
                    <i class="fas fa-chevron-right text-gray-700"></i>
                </button>
                
                <!-- Cards Wrapper -->
                <div class="cards-wrapper">
                        @foreach ( $relatedProducts as $product )
                        <a href="{{ route('singleproduct',$product->id) }}">
                        <div class="product-card" data-product-name="Arctic White Puffer">
                            <div class="card-image-container">
                                <img class="img-primary" src="{{ asset('storage/' . $product->images->first()->url) }}" alt="White Puffer Jacket Front">
                                <img class="img-secondary" src="{{ asset('storage/' . $product->images->last()->url) }}" alt="White Puffer Jacket Back">
                                <button class="quick-view-btn">QUICK VIEW</button>
                            </div>
                            <div class="product-info">
                                <div class="product-category">head out</div>
                                <div class="product-name">{{ $product->name }}</div>
                                <div class="product-price">$1,999</div>
                            </div>
                        </div>
                        </a>
                        @endforeach

                </div>
            </div>
    </section>
    <script>
                // Product state
        let selectedColor = 'black';
        let selectedSize = null;
        let currentMainImage = {
            desktop: 'https://picsum.photos/seed/puffer-main/600/800.jpg',
            mobile: 'https://picsum.photos/seed/puffer-main/600/800.jpg'
        };

        // Initialize when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Product page loaded successfully');
        });

        // Change desktop image
        function changeDesktopImage(src, thumbnail) {
            const mainImage = document.getElementById('desktopMainImage');
            if (!mainImage) return;
            
            // Add fade effect
            mainImage.style.opacity = '0';
            
            setTimeout(() => {
                mainImage.src = src;
                mainImage.style.opacity = '1';
            }, 200);
            
            // Update active thumbnail
            document.querySelectorAll('.desktop-layout .thumbnail').forEach(thumb => {
                thumb.classList.remove('active');
            });
            thumbnail.classList.add('active');
            
            // Update current image
            currentMainImage.desktop = src;
        }

        // Change mobile image
        function changeMobileImage(src, thumbnail) {
            const mainImage = document.getElementById('mobileMainImage');
            if (!mainImage) return;
            
            // Add fade effect
            mainImage.style.opacity = '0';
            
            setTimeout(() => {
                mainImage.src = src;
                mainImage.style.opacity = '1';
            }, 200);
            
            // Update active thumbnail
            document.querySelectorAll('.mobile-layout .thumbnail').forEach(thumb => {
                thumb.classList.remove('active');
            });
            thumbnail.classList.add('active');
            
            // Update current image
            currentMainImage.mobile = src;
        }

        // Open lightbox
        function openLightbox(type) {
            const lightbox = document.getElementById('lightbox');
            const lightboxImage = document.getElementById('lightboxImage');
            
            // Get current main image source
            const isDesktop = window.innerWidth >= 768;
            const mainImage = isDesktop ? document.getElementById('desktopMainImage') : document.getElementById('mobileMainImage');
            
            lightboxImage.src = mainImage.src;
            lightbox.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        // Close lightbox
        function closeLightbox() {
            const lightbox = document.getElementById('lightbox');
            lightbox.style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Handle window resize
        window.addEventListener('resize', () => {
            // Sync images between desktop and mobile layouts if needed
            const desktopMain = document.getElementById('desktopMainImage');
            const mobileMain = document.getElementById('mobileMainImage');
            
            if (desktopMain && mobileMain) {
                // You can add synchronization logic here if needed
            }
        });

        // Keyboard navigation for lightbox
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeLightbox();
            }
        });

        // Prevent image drag
        document.addEventListener('dragstart', (e) => {
            if (e.target.tagName === 'IMG') {
                e.preventDefault();
            }
        });
        // Get elements
        const cardsWrapper = document.querySelector('.cards-wrapper');
        const prevBtn = document.querySelector('.scroll-btn.prev');
        const nextBtn = document.querySelector('.scroll-btn.next');
        const modal = document.getElementById('quickViewModal');
        const modalBody = document.getElementById('modalBody');
        const closeModal = document.querySelector('.close-modal');
        
        // Calculate scroll amount based on card width + gap
        const cardWidth = 280;
        const gap = 30;
        const scrollAmount = cardWidth + gap;
        
        // Current scroll position
        let currentPosition = 0;
        
        // Update scroll position
        function updateScrollPosition() {
            cardsWrapper.style.transform = `translateX(-${currentPosition}px)`;
            
            // Disable/enable buttons based on scroll position
            const maxScroll = (cardsWrapper.children.length - getVisibleCards()) * scrollAmount;
            prevBtn.disabled = currentPosition <= 0;
            nextBtn.disabled = currentPosition >= maxScroll;
            
            // Update button opacity based on disabled state
            prevBtn.style.opacity = prevBtn.disabled ? '0.5' : '1';
            nextBtn.style.opacity = nextBtn.disabled ? '0.5' : '1';
        }
        
        // Get number of visible cards based on container width
        function getVisibleCards() {
            const containerWidth = document.querySelector('.scroll-container').offsetWidth;
            return Math.floor(containerWidth / scrollAmount);
        }
        
        // Scroll to previous cards
        prevBtn.addEventListener('click', () => {
            if (currentPosition > 0) {
                currentPosition = Math.max(0, currentPosition - scrollAmount);
                updateScrollPosition();
            }
        });
        
        // Scroll to next cards
        nextBtn.addEventListener('click', () => {
            const maxScroll = (cardsWrapper.children.length - getVisibleCards()) * scrollAmount;
            if (currentPosition < maxScroll) {
                currentPosition = Math.min(maxScroll, currentPosition + scrollAmount);
                updateScrollPosition();
            }
        });
        
        // Quick view functionality
        document.querySelectorAll('.quick-view-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const productCard = e.target.closest('.product-card');
                const productName = productCard.dataset.productName;
                const productCategory = productCard.querySelector('.product-category').textContent;
                const productPrice = productCard.querySelector('.product-price').textContent;
                const primaryImg = productCard.querySelector('.img-primary').src;
                const secondaryImg = productCard.querySelector('.img-secondary').src;
                
                // Populate modal with product details
                modalBody.innerHTML = `
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <div class="relative">
                                <img src="${primaryImg}" alt="${productName}" class="w-full h-auto rounded-lg">
                            </div>
                        </div>
                        <div>
                            <div class="product-category text-sm text-gray-600 mb-2">${productCategory}</div>
                            <h2 class="text-2xl font-bold mb-2">${productName}</h2>
                            <div class="text-xl font-semibold mb-4">${productPrice}</div>
                            <p class="mb-4 text-gray-600">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam auctor, nisl eget ultricies tincidunt, nisl nisl aliquam nisl, eget ultricies nisl nisl eget nisl.</p>
                            <div class="mb-4">
                                <h3 class="font-semibold mb-2">Size</h3>
                                <div class="flex gap-2">
                                    <button class="px-4 py-2 border border-gray-300 hover:bg-gray-100 rounded">XS</button>
                                    <button class="px-4 py-2 border border-gray-300 hover:bg-gray-100 rounded">S</button>
                                    <button class="px-4 py-2 border border-gray-300 hover:bg-gray-100 rounded">M</button>
                                    <button class="px-4 py-2 border border-gray-300 hover:bg-gray-100 rounded">L</button>
                                    <button class="px-4 py-2 border border-gray-300 hover:bg-gray-100 rounded">XL</button>
                                </div>
                            </div>
                            <div class="mb-4">
                                <h3 class="font-semibold mb-2">Color</h3>
                                <div class="flex gap-2">
                                    <button class="w-8 h-8 bg-white border border-gray-300 rounded-full"></button>
                                    <button class="w-8 h-8 bg-black rounded-full"></button>
                                    <button class="w-8 h-8 bg-blue-500 rounded-full"></button>
                                    <button class="w-8 h-8 bg-green-500 rounded-full"></button>
                                    <button class="w-8 h-8 bg-orange-500 rounded-full"></button>
                                </div>
                            </div>
                            <div class="flex gap-4">
                                <button class="flex-1 bg-black text-white py-3 px-4 hover:bg-gray-800 transition rounded">Add to Cart</button>
                                <button class="p-3 border border-gray-300 hover:bg-gray-100 transition rounded">
                                    <i class="far fa-heart"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                
                // Show modal
                modal.style.display = 'flex';
            });
        });
        
        
    </script>
@endsection