import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();
  // دالة toggleSidebar
function toggleSidebar(e) {
    if (e) e.preventDefault();

    const sidebar = document.querySelector('.sidebar');
    const menuButton = document.querySelector('.menu-button');
    const closeButton = document.querySelector('.close-button');
    const overlay = document.getElementById('overlay');

    if (!sidebar || !menuButton || !closeButton || !overlay) return;

    const isOpen = sidebar.classList.contains('show');

    if (isOpen) {
        // اغلاق sidebar
        sidebar.classList.remove('show');
        overlay.classList.remove('active');
        menuButton.style.display = "inline-block"; // يظهر menu تاني
        closeButton.style.display = "none";        // يخفي close
    } else {
        // فتح sidebar
        sidebar.classList.add('show');
        overlay.classList.add('active');
        menuButton.style.display = "none";         // يخفي menu أثناء فتح sidebar
        closeButton.style.display = "inline-block"; // يظهر close
    }
}

// اغلاق sidebar عند الضغط على overlay
document.getElementById('overlay')?.addEventListener('click', toggleSidebar);

// expose globally عشان onclick يشتغل
window.toggleSidebar = toggleSidebar;



  // ===== Slider =====
  const slides = document.querySelectorAll(".slide");
const dotWrappers = document.querySelectorAll(".dot-wrapper");
let index = 0;

function showSlide(i) {
  slides.forEach((s,j)=> s.classList.toggle("active", j===i));
  dotWrappers.forEach((w,j)=> w.classList.toggle("active", j===i));
  index = i;
}

// الضغط على النقاط
dotWrappers.forEach((w,i)=>{
  w.querySelector(".dot").addEventListener("click", ()=>showSlide(i));
});

// تغيير تلقائي كل 10 ثواني
setInterval(()=>showSlide((index+1)%slides.length), 7000);

// عرض أول slide عند التحميل
showSlide(0);
const overlay = document.getElementById('overlay');
const slideCart = document.getElementById('slideCart');
const cartButton = document.getElementById('cartButton');
const closeCart = document.getElementById('closeCart');

cartButton.addEventListener('click', () => {
  slideCart.classList.remove('translate-x-full');
  overlay.classList.remove('opacity-0', 'pointer-events-none'); // يظهر overlay مع blur
});

closeCart.addEventListener('click', () => {
  slideCart.classList.add('translate-x-full');
  overlay.classList.add('opacity-0', 'pointer-events-none'); // يخفي overlay
});

overlay.addEventListener('click', () => {
  slideCart.classList.add('translate-x-full');
  overlay.classList.add('opacity-0', 'pointer-events-none'); // يخفي overlay عند الضغط عليه
});
const navSlide = document.getElementById('navSlide');
  const header = document.getElementById('mainHeader');

  const updateSlide = () => {
    if (window.scrollY > 0) {
      // Scroll down → overlay stays down
      navSlide.classList.remove('-translate-y-full');
      navSlide.classList.add('translate-y-0');
    } else {
      // Scroll top → اختفي إلا لو hover
      if (!header.matches(':hover')) {
        navSlide.classList.add('-translate-y-full');
        navSlide.classList.remove('translate-y-0');
      }
    }
  };

  window.addEventListener('scroll', updateSlide);

  // Hover detection
  header.addEventListener('mouseenter', () => {
    navSlide.classList.remove('-translate-y-full');
    navSlide.classList.add('translate-y-0');
  });
  header.addEventListener('mouseleave', () => {
    if (window.scrollY === 0) {
      navSlide.classList.add('-translate-y-full');
      navSlide.classList.remove('translate-y-0');
    }
  });
  // JS: add "scrolled" class to header on scroll


// إضافة class 'nav-link' لكل العناصر المطلوبة
document.querySelectorAll('#mainHeader .group-hover\\:text-black, #mainHeader .menu-button i, #mainHeader .hideOnmobile a, #cartButton i')
  .forEach(el => el.classList.add('nav-link'));

// Scroll listener
window.addEventListener('scroll', () => {
  if (window.scrollY > 10) { // متى يبدأ التأثير
    header.classList.add('scrolled');
  } else {
    header.classList.remove('scrolled');
  }
});

    function showMessage(text, type) {
        const messageEl = document.getElementById('message');
        messageEl.textContent = text;
        messageEl.className = `fixed top-5 left-1/2 transform -translate-x-1/2 px-5 py-3 rounded-md text-white text-sm z-50 transition-opacity ${
            type === 'success' ? 'bg-green-500' : 'bg-red-500'
        } opacity-100`;

        setTimeout(() => {
            messageEl.classList.add('opacity-0');
        }, 3000);
    }

    document.getElementById('loginForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;

        if (!email || !password) {
            showMessage('Please fill in all fields', 'error');
            return;
        }

        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            showMessage('Please enter a valid email', 'error');
            return;
        }

        if (password.length < 6) {
            showMessage('Password must be at least 6 characters', 'error');
            return;
        }

        showMessage('Login successful! Redirecting...', 'success');
    });

    document.getElementById('createAccount').addEventListener('click', function(e){
        e.preventDefault();
        showMessage('Redirecting to create a new account...', 'success');
    });

    document.getElementById('forgotPassword').addEventListener('click', function(e){
        e.preventDefault();
        showMessage('Redirecting to reset your password...', 'success');
    });

    // This script now only handles clicks for the "Shop Now" button
    document.addEventListener('DOMContentLoaded', function() {
        const shopNowButtons = document.querySelectorAll('.shop-now-btn');
        
        shopNowButtons.forEach(button => {
            button.addEventListener('click', function(event) {
                // Prevent the card's hover effect from firing a click event
                event.stopPropagation(); 
                
                // Find the parent card and get the product name from the data attribute
                const productCard = this.closest('.big-product-card');
                const productName = productCard ? productCard.dataset.productName : 'Unknown Product';
                
                // Log a message to the console (you can replace this with your shop logic)
                console.log(`Shop Now clicked for: ${productName}`);
                alert(`Shop Now for: ${productName}`); // Simple alert for demonstration
            });
        });
    });
    

// Close modal
        closeModal.addEventListener('click', () => {
            modal.style.display = 'none';
        });
        
        // Close modal when clicking outside
        window.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.style.display = 'none';
            }
        });
        
        // Initialize scroll position
        updateScrollPosition();
        
        // Update scroll position on window resize
        window.addEventListener('resize', () => {
            currentPosition = 0;
            updateScrollPosition();
        });
        
        // Touch support for mobile
        let startX = 0;
        let scrollLeft = 0;
        let isDown = false;
        
        cardsWrapper.addEventListener('touchstart', (e) => {
            isDown = true;
            startX = e.touches[0].pageX - cardsWrapper.offsetLeft;
            scrollLeft = currentPosition;
        });
        
        cardsWrapper.addEventListener('touchend', () => {
            isDown = false;
        });
        
        cardsWrapper.addEventListener('touchmove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.touches[0].pageX - cardsWrapper.offsetLeft;
            const walk = (x - startX) * -1;
            const newPosition = scrollLeft + walk;
            
            // Constrain to valid range
            const maxScroll = (cardsWrapper.children.length - getVisibleCards()) * scrollAmount;
            currentPosition = Math.max(0, Math.min(maxScroll, newPosition));
            updateScrollPosition();
        });
        // Product state
let selectedColor = 'black';
let selectedSize = null;

// Desktop image change
function changeMainImage(src, thumbnail) {
    const mainImage = document.getElementById('mainImage');
    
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
}

// Mobile image change
function changeMobileMainImage(src, thumbnail) {
    const mainImage = document.getElementById('mobileMainImage');
    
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
}

// Open lightbox
function openLightbox() {
    const lightbox = document.getElementById('lightbox');
    const lightboxImage = document.getElementById('lightboxImage');
    
    // Get current main image source
    const isDesktop = window.innerWidth >= 1024;
    const mainImage = isDesktop ? document.getElementById('mainImage') : document.getElementById('mobileMainImage');
    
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

// Select color
function selectColor(element, color) {
    selectedColor = color;
    
    // Update selected color
    document.querySelectorAll('.color-option').forEach(option => {
        option.classList.remove('selected');
    });
    element.classList.add('selected');
    
    // Change product images based on color
    const colorSuffix = color === 'black' ? 'black' : 'brown';
    const newSrc = `https://picsum.photos/seed/puffer-${colorSuffix}/600/800.jpg`;
    
    // Update both desktop and mobile images
    const desktopMain = document.getElementById('mainImage');
    const mobileMain = document.getElementById('mobileMainImage');
    
    if (desktopMain) desktopMain.src = newSrc;
    if (mobileMain) mobileMain.src = newSrc;
    
    // Update thumbnails
    const thumbnails = document.querySelectorAll('.thumbnail');
    thumbnails[0].src = `https://picsum.photos/seed/puffer-${colorSuffix}/100/150.jpg`;
    thumbnails[1].src = `https://picsum.photos/seed/puffer-${colorSuffix}-front/100/150.jpg`;
    thumbnails[2].src = `https://picsum.photos/seed/puffer-${colorSuffix}-back/100/150.jpg`;
    thumbnails[3].src = `https://picsum.photos/seed/puffer-${colorSuffix}-detail/100/150.jpg`;
}

// Select size
function selectSize(element, size) {
    selectedSize = size;
    
    // Update selected size
    document.querySelectorAll('.size-option').forEach(option => {
        option.classList.remove('selected');
    });
    element.classList.add('selected');
}

// Add to cart
function addToCart() {
    if (!selectedSize) {
        showNotification('Please select a size');
        return;
    }
    
    showNotification(`Added DOWNFILLED PUFFER (${selectedColor}, ${selectedSize}) to cart`);
}

// Buy now
function buyNow() {
    if (!selectedSize) {
        showNotification('Please select a size');
        return;
    }
    
    showNotification(`Proceeding to checkout with DOWNFILLED PUFFER (${selectedColor}, ${selectedSize})`);
}

// Show notification
function showNotification(message) {
    const notification = document.getElementById('notification');
    const notificationText = document.getElementById('notificationText');
    
    notificationText.textContent = message;
    notification.classList.add('show');
    
    // Hide notification after 3 seconds
    setTimeout(() => {
        notification.classList.remove('show');
    }, 3000);
}

// Handle window resize
window.addEventListener('resize', () => {
    // Sync images between desktop and mobile layouts
    const desktopMain = document.getElementById('mainImage');
    const mobileMain = document.getElementById('mobileMainImage');
    
    if (desktopMain && mobileMain) {
        if (window.innerWidth >= 1024) {
            desktopMain.src = mobileMain.src;
        } else {
            mobileMain.src = desktopMain.src;
        }
    }
});

// Keyboard navigation for lightbox
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        closeLightbox();
    }
});

// Prevent lightbox close when clicking on image
document.querySelectorAll('.main-image, .thumbnail').forEach(img => {
    img.addEventListener('click', (e) => {
        e.stopPropagation();
    });
});

//dashbord


