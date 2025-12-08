<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Checkout | {{ config('app.name') }}</title>
    <style>
        /* [Previous CSS remains largely the same, adding Product Grid Styles] */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f4f7f6;
            color: #333;
            line-height: 1.6;
        }

        .container {
            max-width: 1600px;
            margin: 40px auto;
            padding: 0 20px;
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
        }

        h2 {
            font-size: 1.5rem;
            margin-bottom: 20px;
            color: #2c3e50;
            font-weight: 600;
        }

        .card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            padding: 25px;
            margin-bottom: 20px;
        }

        .left-section {
            flex: 1 1 55%;
            min-width: 300px;
        }

        .right-section {
            flex: 1 1 35%;
            min-width: 300px;
        }

        .order-summary {
            position: sticky;
            top: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #4a5568;
        }

        .form-input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        .form-input:focus {
            outline: none;
            border-color: #0f8b3d;
            box-shadow: 0 0 0 3px rgba(15, 139, 61, 0.1);
        }

        textarea.form-input {
            resize: vertical;
            min-height: 100px;
        }

        .shipping-options {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .radio-label {
            display: flex;
            align-items: center;
            padding: 15px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .radio-label:hover {
            border-color: #0f8b3d;
            background-color: #f0fdf4;
        }

        .radio-label input[type="radio"] {
            margin-right: 12px;
            accent-color: #0f8b3d;
            transform: scale(1.2);
        }

        .price-tag {
            font-weight: bold;
            color: #0f8b3d;
            margin-left: auto;
        }

        .product-item {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }

        .product-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            background-color: #eee;
        }

        .product-details {
            flex: 1;
        }

        .product-details h3 {
            font-size: 0.95rem;
            margin-bottom: 5px;
            color: #2d3748;
        }

        .product-meta {
            font-size: 0.85rem;
            color: #718096;
            margin-bottom: 5px;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .qty-btn {
            background: #edf2f7;
            border: none;
            width: 25px;
            height: 25px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }

        .qty-input {
            width: 30px;
            text-align: center;
            border: none;
            background: transparent;
            font-weight: 600;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            color: #4a5568;
        }

        .summary-row.total {
            border-top: 1px solid #eee;
            padding-top: 15px;
            margin-top: 15px;
            font-weight: bold;
            font-size: 1.2rem;
            color: #2d3748;
        }

        .cod-message {
            margin-top: 15px;
            background: #fff7ed;
            color: #c2410c;
            padding: 10px;
            border-radius: 6px;
            text-align: center;
            font-size: 0.9rem;
            border: 1px solid #ffedd5;
        }

        .order-btn {
            width: 100%;
            padding: 15px;
            background: #0f8b3d;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 20px;
        }

        .order-btn:hover {
            background: #0d7a35;
        }

        .order-btn:disabled {
            background: #a0aec0;
            cursor: not-allowed;
        }

        /* Product Grid Styles */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }

        .product-card {
            border: 1px solid #eee;
            border-radius: 8px;
            overflow: hidden;
            transition: all 0.2s;
            position: relative;
            cursor: pointer;
        }

        .product-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .product-card.selected {
            border-color: #0f8b3d;
            background-color: #f0fdf4;
        }

        .product-card img {
            width: 100%;
            height: 120px;
            object-fit: cover;
        }

        .product-card-body {
            padding: 10px;
        }

        .product-card-title {
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 5px;
            line-height: 1.2;
        }

        .product-card-price {
            color: #0f8b3d;
            font-weight: bold;
            font-size: 0.9rem;
        }

        .product-check {
            position: absolute;
            top: 10px;
            right: 10px;
            background: white;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: none;
            align-items: center;
            justify-content: center;
            border: 2px solid #ddd;
            transition: all 0.2s;
        }

        .product-card.selected .product-check {
            border-color: #0f8b3d;
            background: #0f8b3d;
            color: white;
            display: flex;
        }

        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }

            .left-section,
            .right-section {
                flex: 1 1 100%;
            }

            .order-summary {
                position: static;
            }
        }
    </style>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

    <div class="container">
        <!-- Left Section -->
        <div class="left-section">
            <!-- Products Section -->
            <div class="card">
                <h2>আমাদের পণ্যসমূহ</h2>
                <div class="product-grid">
                    @foreach($products as $product)
                        <div class="product-card"
                            onclick="toggleProduct({{ $product->id }}, '{{ addslashes($product->name) }}', '{{ $product->product_size ?? $product->size }}', {{ $product->price }}, '{{ asset('images/' . $product->image) }}')">
                            <div class="product-check" id="check-{{ $product->id }}">✓</div>
                            <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->name }}"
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
                <h2>অর্ডার করতে নিচের ফর্মটি পুরণ করুন</h2>
                <form id="checkoutForm">
                    <div class="form-group">
                        <label class="form-label">আপনার নাম *</label>
                        <input type="text" id="name" class="form-input" placeholder="আপনার পূর্ণ নাম লিখুন" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">মোবাইল নাম্বার *</label>
                        <input type="tel" id="mobile" class="form-input" placeholder="আপনার মোবাইল নাম্বার" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">সম্পূর্ণ ঠিকানা *</label>
                        <textarea id="address" class="form-input" placeholder="হাউজ নং, রোড নং, থানা, জেলা"
                            required></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">শিপিং মেথড সিলেক্ট করুন *</label>
                        <div class="shipping-options">
                            <label class="radio-label">
                                <input type="radio" name="shipping" value="80" checked onchange="calculateTotal()">
                                <span>ঢাকা সিটির ভিতরে</span>
                                <span class="price-tag">৮০.০০৳</span>
                            </label>
                            <label class="radio-label">
                                <input type="radio" name="shipping" value="150" onchange="calculateTotal()">
                                <span>ঢাকা সিটির বাহিরে</span>
                                <span class="price-tag">১৫০.০০৳</span>
                            </label>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right Section (Order Summary) -->
        <div class="right-section card order-summary">
            <h2>অর্ডার সামারি</h2>
            <div id="cartItems">
                <!-- Dynamic Cart Items -->
                <div class="text-center text-gray-500 py-4" id="emptyCartMsg">কোন পণ্য নির্বাচন করা হয়নি</div>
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
                ক্যাশ অন ডেলিভারি (পণ্য হাতে পেয়ে মূল্য পরিশোধ করুন)
            </div>

            <button type="button" class="order-btn" onclick="placeOrder()">অর্ডার করুন</button>
        </div>
    </div>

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
                // Remove item if quantity becomes 0? Or just keep at 1?
                // Usually keeping at 1 is safer for UX unless explicit remove button
                // If user wants to remove, they can uncheck product.
                return;
            }
            cart[id].qty = newQty;
            renderCart();
        }

        function renderCart() {
            const container = document.getElementById('cartItems');
            container.innerHTML = '';

            if (Object.keys(cart).length === 0) {
                document.getElementById('emptyCartMsg').style.display = 'block';
                calculateTotal();
                return;
            }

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
                    shippingMethod = radio.nextElementSibling.innerText;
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
                            text: 'আপনার অর্ডারটি সফলভাবে গ্রহণ করা হয়েছে। অর্ডার আইডি: #' + data.order_id,
                            icon: 'success'
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error', 'অর্ডার প্লেস করতে সমস্যা হয়েছে।', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire('Error', 'Something went wrong.', 'error');
                });
        }
        // Initialize Cart
        document.addEventListener('DOMContentLoaded', function () {
            @foreach($products as $product)
                @if($product->is_default)
                    toggleProduct({{ $product->id }}, '{{ $product->name }}', '{{ $product->size }}', {{ $product->price }}, '{{ $product->image }}');
                @endif
            @endforeach
        });

    </script>
</body>

</html>