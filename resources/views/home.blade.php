<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Home') }} - Order Now</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-color: #2d5f4f;
            --secondary-color: #b8d4c8;
            --dark-bg: #1a3a3a;
            --orange: #ff6b35;
            --text-dark: #333;
            --text-light: #666;
            --white: #ffffff;
            --shadow-sm: 0 2px 8px rgba(0,0,0,0.08);
            --shadow-md: 0 4px 16px rgba(0,0,0,0.12);
            --shadow-lg: 0 8px 32px rgba(0,0,0,0.16);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #b8d4c8 0%, #a8c4b8 100%);
            color: var(--text-dark);
            line-height: 1.6;
            min-height: 100vh;
        }

        /* Header */
        .header {
            background: white;
            box-shadow: var(--shadow-md);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .header-content {
            max-width: 1600px;
            margin: 0 auto;
            padding: 20px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo {
            width: 50px;
            height: 50px;
            background: var(--primary-color);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
        }

        .logo-text {
            font-size: 20px;
            font-weight: 700;
            color: var(--primary-color);
        }

        .header-actions {
            display: flex;
            gap: 16px;
            align-items: center;
        }

        .btn {
            padding: 10px 24px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: var(--primary-color);
            color: white;
        }

        .btn-primary:hover {
            background: var(--dark-bg);
            transform: translateY(-2px);
        }

        /* Main Container */
        .container {
            max-width: 1600px;
            margin: 0 auto;
            padding: 40px 24px;
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 32px;
        }

        .left-section {
            display: flex;
            flex-direction: column;
            gap: 32px;
        }

        .right-section {
            position: sticky;
            top: 120px;
            height: fit-content;
        }

        /* Card Styles */
        .card {
            background: white;
            border-radius: 16px;
            padding: 32px;
            box-shadow: var(--shadow-md);
        }

        .card h2 {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* Product Grid */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 20px;
        }

        .product-card {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 12px;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
            border: 3px solid transparent;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
        }

        .product-card.selected {
            border-color: var(--primary-color);
            background: #e8f5f1;
        }

        .product-check {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 28px;
            height: 28px;
            background: var(--primary-color);
            color: white;
            border-radius: 50%;
            display: none;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 16px;
        }

        .product-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 12px;
        }

        .product-card-body {
            text-align: center;
        }

        .product-card-title {
            font-weight: 600;
            font-size: 15px;
            color: var(--text-dark);
            margin-bottom: 4px;
        }

        .product-card-price {
            font-weight: 700;
            font-size: 18px;
            color: var(--primary-color);
            margin-top: 8px;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 24px;
        }

        .form-label {
            display: block;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s;
            font-family: inherit;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(45, 95, 79, 0.1);
        }

        textarea.form-input {
            min-height: 100px;
            resize: vertical;
        }

        /* Shipping Options */
        .shipping-options {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .radio-label {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .radio-label:hover {
            border-color: var(--primary-color);
            background: #f8f9fa;
        }

        .radio-label input[type="radio"] {
            margin-right: 12px;
            width: 20px;
            height: 20px;
            cursor: pointer;
        }

        .radio-label input[type="radio"]:checked + span {
            font-weight: 600;
            color: var(--primary-color);
        }

        .price-tag {
            font-weight: 700;
            color: var(--primary-color);
        }

        /* Order Summary */
        .order-summary h2 {
            border-bottom: 2px solid #e0e0e0;
            padding-bottom: 16px;
            margin-bottom: 20px;
        }

        .product-item {
            display: flex;
            gap: 12px;
            padding: 16px 0;
            border-bottom: 1px solid #e0e0e0;
        }

        .product-img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 8px;
        }

        .product-details {
            flex: 1;
        }

        .product-details h3 {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .product-meta {
            font-size: 12px;
            color: var(--text-light);
            margin-bottom: 8px;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .qty-btn {
            width: 28px;
            height: 28px;
            border: 1px solid #ddd;
            background: white;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s;
        }

        .qty-btn:hover {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .qty-input {
            width: 50px;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 4px;
            font-weight: 600;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            font-size: 15px;
        }

        .summary-row.total {
            border-top: 2px solid #e0e0e0;
            margin-top: 12px;
            padding-top: 16px;
            font-size: 20px;
            font-weight: 700;
            color: var(--primary-color);
        }

        .cod-message {
            background: #fff3cd;
            border: 1px solid #ffc107;
            color: #856404;
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            margin: 20px 0;
            text-align: center;
        }

        .order-btn {
            width: 100%;
            padding: 16px;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
        }

        .order-btn:hover {
            background: var(--dark-bg);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .order-btn:active {
            transform: translateY(0);
        }

        /* WhatsApp Float */
        .whatsapp-float {
            position: fixed;
            bottom: 32px;
            right: 32px;
            width: 64px;
            height: 64px;
            background: #25D366;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 32px;
            box-shadow: var(--shadow-lg);
            cursor: pointer;
            z-index: 999;
            transition: all 0.3s;
            animation: pulse 2s infinite;
        }

        .whatsapp-float:hover {
            transform: scale(1.1);
        }

        @keyframes pulse {
            0%, 100% {
                box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.7);
            }
            50% {
                box-shadow: 0 0 0 20px rgba(37, 211, 102, 0);
            }
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .container {
                grid-template-columns: 1fr;
            }

            .right-section {
                position: static;
            }

            .product-grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 16px;
            }

            .container {
                padding: 20px 16px;
            }

            .card {
                padding: 20px;
            }

            .product-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }

            .whatsapp-float {
                width: 56px;
                height: 56px;
                font-size: 28px;
                bottom: 20px;
                right: 20px;
            }
        }

        @media (max-width: 480px) {
            .product-grid {
                grid-template-columns: 1fr;
            }

            .logo-text {
                font-size: 16px;
            }
        }

        .text-center {
            text-align: center;
        }

        .text-gray-500 {
            color: var(--text-light);
        }

        .py-4 {
            padding: 24px 0;
        }

        .text-xs {
            font-size: 12px;
        }

        .mb-1 {
            margin-bottom: 4px;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <header class="header">
        <div class="header-content">
            <div class="logo-section">
                <div class="logo">
                    <i class="fas fa-couch"></i>
                </div>
                <span class="logo-text">{{ config('app.name', 'Interior Design') }}</span>
            </div>
            <div class="header-actions">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                @else
                    @if(Route::has('login'))
                        <a href="{{ route('login') }}" class="btn btn-primary">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <div class="container">
        <!-- Left Section -->
        <div class="left-section">
            <!-- Products Section -->
            <div class="card">
                <h2>
                    <i class="fas fa-shopping-bag"></i> আমাদের পণ্যসমূহ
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
                    <i class="fas fa-edit"></i> অর্ডার করতে নিচের ফর্মটি পুরণ করুন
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
                                <span class="price-tag">৮০.০০৳</span>
                            </label>
                            <label class="radio-label">
                                <div>
                                    <input type="radio" name="shipping" value="150" onchange="calculateTotal()">
                                    <span>ঢাকা সিটির বাহিরে</span>
                                </div>
                                <span class="price-tag">১৫০.০০৳</span>
                            </label>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right Section (Order Summary) -->
        <div class="right-section card order-summary">
            <h2>
                <i class="fas fa-receipt"></i> অর্ডার সামারি
            </h2>
            
            <div id="cartItems">
                <!-- Dynamic Cart Items -->
                <div class="text-center text-gray-500 py-4" id="emptyCartMsg">
                    কোন পণ্য নির্বাচন করা হয়নি
                </div>
            </div>

            <div class="summary-row" style="margin-top: 20px;">
                <span>সাবটোটাল</span>
                <span><span id="subtotal">0</span>.০০৳</span>
            </div>
            <div class="summary-row">
                <span>ডেলিভারি চার্জ</span>
                <span><span id="shippingCharge">80</span>.০০৳</span>
            </div>
            <div class="summary-row total">
                <span>সর্বমোট</span>
                <span><span id="total">80</span>.০০৳</span>
            </div>

            <div class="cod-message">
                <i class="fas fa-money-bill-wave"></i> ক্যাশ অন ডেলিভারি (পণ্য হাতে পেয়ে মূল্য পরিশোধ করুন)
            </div>

            <button type="button" class="order-btn" onclick="placeOrder()">
                <i class="fas fa-check-circle"></i> অর্ডার করুন
            </button>
        </div>
    </div>

    <!-- WhatsApp Float Button -->
    <a href="https://wa.me/959xxxxxxxx" target="_blank" class="whatsapp-float" title="Chat on WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>

    <script>
        let cart = {}; // Object to store selected items: { id: { qty: 1, price: 100, name: '', ... } }

        function toggleProduct(id, name, size, price, image) {
            if (cart[id]) {
                // If already in cart, remove it
                delete cart[id];
                document.getElementById(`check-${id}`).parentNode.classList.remove('selected');
                document.getElementById(`check-${id}`).style.display = 'none';
            } else {
                // Add to cart
                cart[id] = {
                    id: id,
                    name: name,
                    size: size,
                    price: price,
                    image: image,
                    qty: 1
                };
                document.getElementById(`check-${id}`).parentNode.classList.add('selected');
                document.getElementById(`check-${id}`).style.display = 'flex';
            }
            renderCart();
        }

        function updateQty(id, change) {
            if (!cart[id]) return;

            let newQty = cart[id].qty + change;
            if (newQty < 1) {
                // Keep at minimum 1
                return;
            }

            cart[id].qty = newQty;
            renderCart();
        }

        function renderCart() {
            const container = document.getElementById('cartItems');
            const emptyMsg = document.getElementById('emptyCartMsg');
            container.innerHTML = '';

            if (Object.keys(cart).length === 0) {
                emptyMsg.style.display = 'block';
                calculateTotal();
                return;
            }

            emptyMsg.style.display = 'none';

            for (let id in cart) {
                let item = cart[id];
                let html = `
                    <div class="product-item">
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
                        <div style="font-weight:bold;">${item.price * item.qty}৳</div>
                    </div>
                `;
                container.innerHTML += html;
            }

            calculateTotal();
        }

        function calculateTotal() {
            let subtotal = 0;
            for (let id in cart) {
                subtotal += cart[id].price * cart[id].qty;
            }

            let shipping = 0;
            const radios = document.getElementsByName('shipping');
            for (let radio of radios) {
                if (radio.checked) {
                    shipping = parseInt(radio.value);
                    break;
                }
            }

            document.getElementById('subtotal').innerText = subtotal;
            document.getElementById('shippingCharge').innerText = shipping;
            document.getElementById('total').innerText = subtotal + shipping;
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
                        text: 'আপনার অর্ডারটি সফলভাবে গ্রহণ করা হয়েছে। অর্ডার আইডি: #' + data.order_id,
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

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });
    </script>
</body>
</html>
