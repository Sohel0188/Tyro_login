<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Home') }} - Interior Design & Furniture</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/frontend/style.css') }}">

  
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="container">
            <div class="nav-content">
                <div class="logo-section">
                    <div class="logo">
                        <i class="fas fa-couch"></i>
                    </div>
                    <span class="logo-text">{{ config('app.name', 'Interior Design') }}</span>
                </div>
                <div class="nav-links">
                    <a href="#home">Home</a>
                    <a href="#showcase">Gallery</a>
                    <a href="#order">Order Now</a>
                    <a href="#services">Services</a>
                    <a href="#contact">Contact</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-primary">Dashboard</a>
                    @else
                        @if(Route::has('login'))
                            <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
                        @endif
                    @endauth
                </div>
                <button class="mobile-menu-btn" id="mobileMenuBtn">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
            <div class="hero-badge">
                <i class="fas fa-star"></i> အိမ်တွင်းအလှဆင်ခြင်းနှင့် ပရိဘောဂများအတွက် သင့်အတွက် အကောင်းဆုံးရွေးချယ်မှု
            </div>
            <h1 class="hero-title">Transform Your Space Into Something Beautiful</h1>
            <p class="hero-subtitle">
                Discover premium furniture and interior design solutions that bring your dream home to life. 
                Quality craftsmanship meets modern elegance.
            </p>
            <a href="#order" class="btn btn-primary">Order Now</a>
        </div>
    </section>

    <!-- Showcase Section -->
    <section class="section" id="showcase">
        <div class="container">
            <h2 class="section-title">Featured Collections</h2>
            <div class="showcase-grid">
                <div class="showcase-card">
                    <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=600&h=400&fit=crop" alt="Living Room" class="showcase-image">
                    <div class="showcase-info">
                        <h3 class="showcase-title">Modern Living Room</h3>
                        <p class="showcase-desc">Contemporary designs for comfortable living spaces</p>
                    </div>
                </div>
                <div class="showcase-card">
                    <img src="https://images.unsplash.com/photo-1556228578-0d85b1a4d571?w=600&h=400&fit=crop" alt="Office Space" class="showcase-image">
                    <div class="showcase-info">
                        <h3 class="showcase-title">Office Solutions</h3>
                        <p class="showcase-desc">Professional workspace furniture and decor</p>
                    </div>
                </div>
                <div class="showcase-card">
                    <img src="https://images.unsplash.com/photo-1540518614846-7eded433c457?w=600&h=400&fit=crop" alt="Bedroom" class="showcase-image">
                    <div class="showcase-info">
                        <h3 class="showcase-title">Bedroom Essentials</h3>
                        <p class="showcase-desc">Create your perfect sanctuary for rest</p>
                    </div>
                </div>
                <div class="showcase-card">
                    <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=600&h=400&fit=crop" alt="Decor" class="showcase-image">
                    <div class="showcase-info">
                        <h3 class="showcase-title">Decorative Pieces</h3>
                        <p class="showcase-desc">Unique accents to personalize your space</p>
                    </div>
                </div>
                <div class="showcase-card">
                    <img src="https://images.unsplash.com/photo-1567016432779-094069958ea5?w=600&h=400&fit=crop" alt="Modern Room" class="showcase-image">
                    <div class="showcase-info">
                        <h3 class="showcase-title">Minimalist Design</h3>
                        <p class="showcase-desc">Clean lines and functional beauty</p>
                    </div>
                </div>
                <div class="showcase-card">
                    <img src="https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=600&h=400&fit=crop" alt="Lighting" class="showcase-image">
                    <div class="showcase-info">
                        <h3 class="showcase-title">Lighting Solutions</h3>
                        <p class="showcase-desc">Illuminate your space with style</p>
                    </div>
                </div>
            </div>

            <!-- Info Card -->
            <div class="info-card" id="services">
                <h3>ကျွန်ုပ်တို့၏ ဝန်ဆောင်မှုများ</h3>
                <ul class="info-list">
                    <li>
                        <i class="fas fa-check-circle"></i>
                        <span>အိမ်တွင်းအလှဆင်ခြင်းအတွက် ပရော်ဖက်ရှင်နယ် အကြံပြုချက်များ</span>
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        <span>အရည်အသွေးမြင့် ပရိဘောဂများ ရောင်းချခြင်း</span>
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        <span>အိမ်သို့ အခမဲ့ ပို့ဆောင်ပေးခြင်း (ရန်ကုန်မြို့တွင်း)</span>
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        <span>ထည့်သွင်းတပ်ဆင်ပေးခြင်း ဝန်ဆောင်မှု</span>
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        <span>အာမခံချက်ပါဝင်သော ထုတ်ကုန်များ</span>
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        <span>စိတ်ကြိုက် ဒီဇိုင်းပြုလုပ်ပေးခြင်း</span>
                    </li>
                </ul>
            </div>

            <!-- Featured Section -->
            <div class="featured-section">
                <div class="featured-image">
                    <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=500&h=600&fit=crop" alt="Featured">
                </div>
                <div class="featured-grid">
                    <div class="featured-box">View More</div>
                    <div class="featured-box">Gallery</div>
                    <div class="featured-box">Portfolio</div>
                    <div class="featured-box">Designs</div>
                    <div class="featured-box">Projects</div>
                    <div class="featured-box">Ideas</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Order Section -->
    <section class="section" id="order" style="background: white; padding: 80px 0;">
        <div class="container">
            <h2 class="section-title">
                <i class="fas fa-shopping-cart"></i> আমাদের পণ্যসমূহ - অর্ডার করুন
            </h2>
            
            <div class="order-container">
                <!-- Left Section -->
                <div class="order-left">
                    <!-- Products Grid -->
                    <div class="card">
                        <h2>
                            <i class="fas fa-shopping-bag"></i> পণ্য নির্বাচন করুন
                        </h2>
                        <div class="product-grid">
                            @foreach($products as $product)
                            <div class="product-card" 
                                 onclick="toggleProduct({{ $product->id }}, '{{ addslashes($product->name) }}', '{{ $product->product_size ?? $product->size }}', {{ $product->price }}, '{{ asset('images/' . $product->image) }}')">
                                <div class="product-check" id="check-{{ $product->id }}">✓</div>
                                <img src="{{ asset('images/' . $product->image) }}" 
                                     alt="{{ $product->name }}"
                                     onerror="this.src='https://placehold.co/150x150/eee/999?text=No+Image'">
                                <div class="product-card-body">
                                    <div class="product-card-title">{{ $product->name }}</div>
                                    <div class="text-xs text-gray-500 mb-1">{{ $product->size }}</div>
                                    <div class="product-card-price">{{ number_format($product->price, 0) }}৳</div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Customer Form -->
                    <div class="card">
                        <h2>
                            <i class="fas fa-edit"></i> আপনার তথ্য দিন
                        </h2>
                        <form id="checkoutForm">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-user"></i> আপনার নাম *
                                </label>
                                <input type="text" id="name" class="form-input" placeholder="আপনার পূর্ণ নাম লিখুন" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-phone"></i> মোবাইল নাম্বার *
                                </label>
                                <input type="tel" id="mobile" class="form-input" placeholder="আপনার মোবাইল নাম্বার" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-map-marker-alt"></i> সম্পূর্ণ ঠিকানা *
                                </label>
                                <textarea id="address" class="form-input" placeholder="হাউজ নং, রোড নং, থানা, জেলা" required></textarea>
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-shipping-fast"></i> শিপিং মেথড সিলেক্ট করুন *
                                </label>
                                <div class="shipping-options">
                                    <label class="radio-label">
                                        <div>
                                            <input type="radio" name="shipping" value="80" checked onchange="calculateTotal()">
                                            <span>ঢাকা সিটির ভিতরে</span>
                                        </div>
                                        <span class="price-tag">80.00৳</span>
                                    </label>
                                    <label class="radio-label">
                                        <div>
                                            <input type="radio" name="shipping" value="150" onchange="calculateTotal()">
                                            <span>ঢাকা সিটির বাহিরে</span>
                                        </div>
                                        <span class="price-tag">150.00৳</span>
                                    </label>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Right Section (Order Summary) -->
                <div class="order-right card order-summary">
                    <h2>
                        <i class="fas fa-receipt"></i> অর্ডার সামারি
                    </h2>
                    
                    <div id="cartItems">
                        <div class="text-center text-gray-500 py-4" id="emptyCartMsg">
                            কোন পণ্য নির্বাচন করা হয়নি
                        </div>
                    </div>

                    <div class="summary-row" style="margin-top: 20px;">
                        <span>সাবটোটাল</span>
                        <span><span id="subtotal">0</span>.00৳</span>
                    </div>
                    <div class="summary-row">
                        <span>ডেলিভারি চার্জ</span>
                        <span><span id="shippingCharge">80</span>.00৳</span>
                    </div>
                    <div class="summary-row total">
                        <span>সর্বমোট</span>
                        <span><span id="total">80</span>.00৳</span>
                    </div>

                    <div class="cod-message">
                        <i class="fas fa-money-bill-wave"></i> ক্যাশ অন ডেলিভারি (পণ্য হাতে পেয়ে মূল্য পরিশোধ করুন)
                    </div>

                    <button type="button" class="order-btn" onclick="placeOrder()">
                        <i class="fas fa-check-circle"></i> অর্ডার করুন
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Dark Comparison Section -->
    <div class="dark-section">
        <div class="comparison-wrapper">
            <h2 class="comparison-title">
                ကျွန်ုပ်တို့၏ ထုတ်ကုန်များကို အသုံးပြုခြင်းဖြင့် သင့်အိမ်ကို ပိုမိုလှပစေပါ
            </h2>
            
            <div class="comparison-grid">
                <div class="comparison-card">
                    <h4><i class="fas fa-times-circle" style="color: #e74c3c;"></i> အရင်က</h4>
                    <img src="https://images.unsplash.com/photo-1556228578-0d85b1a4d571?w=500&h=400&fit=crop" alt="Before">
                </div>
                <div class="comparison-card">
                    <h4><i class="fas fa-check-circle" style="color: #27ae60;"></i> အခုက</h4>
                    <img src="https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=500&h=400&fit=crop" alt="After">
                </div>
            </div>

            <div class="cta-banner">
                <i class="fas fa-gift"></i> ယခုပဲ မှာယူပြီး သင့်အိမ်ကို ပြောင်းလဲလိုက်ပါ
            </div>

            <a href="#order" class="btn btn-orange">
                <i class="fas fa-rocket"></i> အခုပဲ မှာယူမယ်
            </a>
        </div>
    </div>

    <!-- Features Section -->
    <section class="section">
        <div class="container">
            <h2 class="section-title">Why Choose Us</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-gem"></i>
                    </div>
                    <h3 class="feature-title">Premium Quality</h3>
                    <p class="feature-desc">အရည်အသွေးမြင့် ပစ္စည်းများကို တင်သွင်းရောင်းချခြင်း - ကျွန်ုပ်တို့သည် အရည်အသွေးကောင်းမွန်သော ပစ္စည်းများကိုသာ ရွေးချယ်ပြီး ရောင်းချပါသည်။</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="feature-title">Expert Team</h3>
                    <p class="feature-desc">ပရော်ဖက်ရှင်နယ် ဒီဇိုင်းနာများ - ကျွန်ုပ်တို့တွင် အတွေ့အကြုံရှိသော ဒီဇိုင်းနာများက သင့်အိမ်အတွက် အကောင်းဆုံး ဒီဇိုင်းများကို ပြုလုပ်ပေးပါမည်။</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-comments"></i>
                    </div>
                    <h3 class="feature-title">Free Consultation</h3>
                    <p class="feature-desc">အခမဲ့ တိုင်ပင်ဆွေးနွေးခြင်း - သင့်အိမ်အတွက် မည်သည့်ပုံစံ သင့်တော်မည်ကို အခမဲ့ တိုင်ပင်ဆွေးနွေးနိုင်ပါသည်။</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h3 class="feature-title">Fast Delivery</h3>
                    <p class="feature-desc">အမြန်ဆုံး ပို့ဆောင်ခြင်း - မှာယူပြီးသည်နှင့် အမြန်ဆုံး ပို့ဆောင်ပေးပါမည်။</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 class="feature-title">Warranty Included</h3>
                    <p class="feature-desc">ပြီးပြည့်စုံသော အာမခံချက် - ကျွန်ုပ်တို့၏ ထုတ်ကုန်များတွင် အာမခံချက်ပါဝင်ပါသည်။</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h3 class="feature-title">Installation Service</h3>
                    <p class="feature-desc">ထည့်သွင်းတပ်ဆင်ပေးခြင်း ဝန်ဆောင်မှု - ပရော်ဖက်ရှင်နယ် တပ်ဆင်မှုဖြင့် စိတ်ချရပါသည်။</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Phone Mockup Section -->
    <section class="phone-section">
        <div class="container">
            <h2 class="section-title">Download Our Mobile App</h2>
            <div class="phone-grid">
                <div class="phone-card">
                    <h4><i class="fab fa-apple"></i> iOS အတွက်</h4>
                    <img src="https://via.placeholder.com/280x560/ffffff/667eea?text=iOS+App+Preview" alt="iOS App" class="phone-mockup-img">
                </div>
                <div class="phone-card">
                    <h4><i class="fab fa-android"></i> Android အတွက်</h4>
                    <img src="https://via.placeholder.com/280x560/ffffff/667eea?text=Android+App+Preview" alt="Android App" class="phone-mockup-img">
                </div>
            </div>
            <div class="app-badges">
                <div class="app-badge" title="Download on App Store">
                    <i class="fab fa-apple"></i>
                </div>
                <div class="app-badge" title="Get it on Google Play">
                    <i class="fab fa-google-play"></i>
                </div>
                <div class="app-badge" title="Available on Web">
                    <i class="fab fa-chrome"></i>
                </div>
                <div class="app-badge" title="Windows App">
                    <i class="fab fa-windows"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section" id="contact">
        <div class="container">
            <h2><i class="fas fa-phone-alt"></i> ယခုပဲ ဆက်သွယ်ပါ</h2>
            <p>သင့်အိမ်ကို လှပစေရန် ကျွန်ုပ်တို့နှင့် ဆက်သွယ်ပါ</p>
            
            <div class="social-icons">
                <a href="#" class="social-icon" title="Facebook">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="#" class="social-icon" title="Viber">
                    <i class="fab fa-viber"></i>
                </a>
                <a href="#" class="social-icon" title="Telegram">
                    <i class="fab fa-telegram"></i>
                </a>
                <a href="https://wa.me/959xxxxxxxx" class="social-icon" title="WhatsApp">
                    <i class="fab fa-whatsapp"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- WhatsApp Float Button -->
    <a href="https://wa.me/959xxxxxxxx" target="_blank" class="whatsapp-float" title="Chat on WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>

    <script>
        let cart = {}; // Object to store selected items

        function toggleProduct(id, name, size, price, image) {
            console.log('Toggle Product:', id, name, price); // Debug log
            
            if (cart[id]) {
                // Remove from cart
                delete cart[id];
                document.getElementById(`check-${id}`).parentNode.classList.remove('selected');
                document.getElementById(`check-${id}`).style.display = 'none';
            } else {
                // Add to cart
                cart[id] = {
                    id: id,
                    name: name,
                    size: size,
                    price: parseFloat(price), // Ensure price is a number
                    image: image,
                    qty: 1
                };
                document.getElementById(`check-${id}`).parentNode.classList.add('selected');
                document.getElementById(`check-${id}`).style.display = 'flex';
            }
            
            console.log('Cart after toggle:', cart); // Debug log
            renderCart();
        }

        function updateQty(id, change) {
            console.log('Update Qty:', id, change); // Debug log
            
            if (!cart[id]) {
                console.log('Product not in cart!');
                return;
            }
            
            let newQty = cart[id].qty + change;
            if (newQty < 1) {
                console.log('Quantity cannot be less than 1');
                return;
            }
            
            cart[id].qty = newQty;
            console.log('Cart after qty update:', cart); // Debug log
            renderCart();
        }

        function renderCart() {
            console.log('Rendering cart...', cart); // Debug log
            
            const container = document.getElementById('cartItems');
            const emptyMsg = document.getElementById('emptyCartMsg');
            
            if (!container) {
                console.error('Cart container not found!');
                return;
            }
            
            // Clear existing content except empty message
            const items = container.querySelectorAll('.product-item');
            items.forEach(item => item.remove());

            if (Object.keys(cart).length === 0) {
                if (emptyMsg) emptyMsg.style.display = 'block';
                calculateTotal();
                return;
            }

            if (emptyMsg) emptyMsg.style.display = 'none';

            // Build cart HTML
            for (let id in cart) {
                let item = cart[id];
                let itemTotal = (item.price * item.qty).toFixed(0);
                
                let productDiv = document.createElement('div');
                productDiv.className = 'product-item';
                productDiv.innerHTML = `
                    <img src="${item.image}" alt="${item.name}" class="product-img">
                    <div class="product-details">
                        <h3>${item.name}</h3>
                        ${item.size ? `<div class="product-meta">Size: ${item.size}</div>` : ''}
                        <div class="quantity-control">
                            <button type="button" class="qty-btn" onclick="updateQty(${id}, -1)">-</button>
                            <input type="text" value="${item.qty}" class="qty-input" readonly>
                            <button type="button" class="qty-btn" onclick="updateQty(${id}, 1)">+</button>
                        </div>
                    </div>
                    <div style="font-weight:bold;">${itemTotal}৳</div>
                `;
                container.appendChild(productDiv);
            }

            calculateTotal();
        }

        function calculateTotal() {
            let subtotal = 0;
            
            for (let id in cart) {
                let itemPrice = parseFloat(cart[id].price);
                let itemQty = parseInt(cart[id].qty);
                subtotal += (itemPrice * itemQty);
            }

            let shipping = 0;
            const radios = document.getElementsByName('shipping');
            for (let radio of radios) {
                if (radio.checked) {
                    shipping = parseInt(radio.value);
                    break;
                }
            }

            console.log('Subtotal:', subtotal, 'Shipping:', shipping); // Debug log

            document.getElementById('subtotal').innerText = subtotal.toFixed(0);
            document.getElementById('shippingCharge').innerText = shipping;
            document.getElementById('total').innerText = (subtotal + shipping).toFixed(0);
        }

        function placeOrder() {
            const name = document.getElementById('name').value;
            const mobile = document.getElementById('mobile').value;
            const address = document.getElementById('address').value;

            if (!name || !mobile || !address) {
                Swal.fire('Error', 'অনুগ্রহ করে নাম, মোবাইল নাম্বার এবং ঠিকানা দিন।', 'error');
                return;
            }

            if (Object.keys(cart).length === 0) {
                Swal.fire('Error', 'অনুগ্রহ করে অন্তত একটি পণ্য নির্বাচন করুন।', 'error');
                return;
            }

            let shippingCost = 0;
            let shippingMethod = '';
            const radios = document.getElementsByName('shipping');
            for (let radio of radios) {
                if (radio.checked) {
                    shippingCost = parseInt(radio.value);
                    shippingMethod = radio.parentElement.querySelector('span').innerText;
                    break;
                }
            }

            const orderData = {
                customer_name: name,
                customer_phone: mobile,
                customer_address: address,
                shipping_method: shippingMethod,
                shipping_cost: shippingCost,
                items: Object.values(cart)
            };

            // Show loading
            Swal.fire({
                title: 'অর্ডার প্রসেস হচ্ছে...',
                text: 'অনুগ্রহ করে অপেক্ষা করুন',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            // AJAX Submission
            fetch('/order/store', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(orderData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: 'ধন্যবাদ!',
                        text: 'আপনার অর্ডারটি সফলভাবে গ্রহণ করা হয়েছে।',
                        icon: 'success',
                        confirmButtonColor: '#2d5f4f'
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Error', 'অর্ডার প্লেস করতে সমস্যা হয়েছে।', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('Error', 'Something went wrong.', 'error');
            });
        }

        // Initialize Cart with default products
        document.addEventListener('DOMContentLoaded', function () {
            @foreach($products as $product)
                @if($product->is_default)
                    toggleProduct(
                        {{ $product->id }}, 
                        '{{ addslashes($product->name) }}', 
                        '{{ $product->product_size ?? $product->size }}', 
                        {{ $product->price }}, 
                        '{{ asset('images/' . $product->image) }}'
                    );
                @endif
            @endforeach
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const navLinks = document.querySelector('.nav-links');
        
        mobileMenuBtn.addEventListener('click', function() {
            if (navLinks.style.display === 'flex') {
                navLinks.style.display = 'none';
            } else {
                navLinks.style.display = 'flex';
                navLinks.style.position = 'absolute';
                navLinks.style.top = '100%';
                navLinks.style.left = '0';
                navLinks.style.right = '0';
                navLinks.style.background = 'white';
                navLinks.style.flexDirection = 'column';
                navLinks.style.padding = '20px';
                navLinks.style.boxShadow = '0 4px 12px rgba(0,0,0,0.1)';
            }
        });

        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe elements for animation
        document.querySelectorAll('.showcase-card, .feature-card, .phone-card').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';
            observer.observe(el);
        });
    </script>
</body>
</html>
