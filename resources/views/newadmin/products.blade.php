<!DOCTYPE html>
<html>
<head>
    <title>Products Collection</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
            padding: 30px;
            min-height: 100vh;
        }

        .page-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .page-title {
            font-size: 2.5rem;
            color: #2c3e50;
            margin-bottom: 10px;
            font-weight: 700;
            position: relative;
            display: inline-block;
        }

        .page-title:after {
            content: '';
            position: absolute;
            width: 60%;
            height: 4px;
            background: linear-gradient(to right, #3498db, #2ecc71);
            bottom: -10px;
            left: 20%;
            border-radius: 2px;
        }

        .page-subtitle {
            color: #7f8c8d;
            font-size: 1.1rem;
            margin-top: 20px;
        }

        .product-wrapper {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .product-card {
            background: #fff;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            position: relative;
            transition: all 0.3s ease;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.8);
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }

        .product-card:hover .product-img {
            transform: scale(1.05);
        }

        .sale-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: linear-gradient(45deg, #ff6b6b, #ff4757);
            color: #fff;
            padding: 6px 15px;
            font-size: 12px;
            border-radius: 20px;
            font-weight: 700;
            letter-spacing: 0.5px;
            z-index: 2;
            box-shadow: 0 4px 8px rgba(255, 71, 87, 0.3);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { box-shadow: 0 4px 8px rgba(255, 71, 87, 0.3); }
            50% { box-shadow: 0 4px 15px rgba(255, 71, 87, 0.5); }
            100% { box-shadow: 0 4px 8px rgba(255, 71, 87, 0.3); }
        }

        .image-container {
            width: 100%;
            height: 220px;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 20px;
            position: relative;
            background: #f8f9fa;
        }

        .product-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .product-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 8px;
            line-height: 1.3;
        }

        .category {
            display: inline-block;
            font-size: 0.85rem;
            color: #7f8c8d;
            background: #f1f8ff;
            padding: 4px 12px;
            border-radius: 20px;
            margin-bottom: 15px;
            font-weight: 500;
        }

        .stock-info {
            display: flex;
            align-items: center;
            margin: 15px 0;
            font-size: 0.95rem;
        }

        .in-stock {
            color: #27ae60;
            font-weight: 600;
            display: flex;
            align-items: center;
        }

        .in-stock i {
            margin-right: 5px;
        }

        .out-stock {
            color: #e74c3c;
            font-weight: 600;
            display: flex;
            align-items: center;
        }

        .out-stock i {
            margin-right: 5px;
        }

        .price-container {
            display: flex;
            align-items: center;
            margin: 20px 0;
            flex-wrap: wrap;
        }

        .original-price {
            font-size: 1rem;
            color: #95a5a6;
            text-decoration: line-through;
            margin-right: 10px;
        }

        .current-price {
            font-size: 1.8rem;
            color: #2c3e50;
            font-weight: 800;
        }

        .discount-percent {
            background: #ffeaa7;
            color: #d35400;
            font-size: 0.9rem;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 10px;
            margin-left: 10px;
        }

        .cart-btn {
            width: 100%;
            padding: 14px;
            margin-top: 10px;
            background: linear-gradient(to right, #3498db, #2980b9);
            color: white;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            font-size: 1rem;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cart-btn i {
            margin-right: 8px;
            font-size: 1.1rem;
        }

        .cart-btn:hover:not(:disabled) {
            background: linear-gradient(to right, #2980b9, #1c5d87);
            transform: translateY(-2px);
            box-shadow: 0 7px 15px rgba(52, 152, 219, 0.3);
        }

        .cart-btn:disabled {
            background: #bdc3c7;
            cursor: not-allowed;
            transform: none !important;
            box-shadow: none !important;
        }

        .product-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #ecf0f1;
        }

        .rating {
            color: #f39c12;
            font-size: 0.9rem;
        }

        .rating span {
            color: #7f8c8d;
            margin-left: 5px;
            font-weight: 500;
        }

        .product-id {
            color: #95a5a6;
            font-size: 0.8rem;
            font-family: monospace;
        }

        @media (max-width: 768px) {
            .product-wrapper {
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
                gap: 20px;
            }
            
            body {
                padding: 20px;
            }
            
            .page-title {
                font-size: 2rem;
            }
        }

        @media (max-width: 480px) {
            .product-wrapper {
                grid-template-columns: 1fr;
            }
            
            .page-title {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>

<div class="page-header">
    <h1 class="page-title">Our Products</h1>
    <p class="page-subtitle">Discover amazing products at great prices</p>
</div>

<div class="product-wrapper">

@foreach($products as $product)
    <div class="product-card">

        {{-- SALE BADGE --}}
        @if($product->isOnSale())
            <div class="sale-badge">FLASH SALE</div>
        @endif

        {{-- PRODUCT IMAGE --}}
        <div class="image-container">
            <img src="{{ asset('products/'.$product->image) }}"
                 class="product-img"
                 alt="{{ $product->name }}">
        </div>

        {{-- PRODUCT NAME --}}
        <div class="product-title">{{ $product->name }}</div>

        {{-- CATEGORY --}}
        <div class="category">
            <i class="fas fa-tag"></i> {{ $product->category->name }}
        </div>

        {{-- STOCK --}}
        <div class="stock-info">
            @if($product->quantity > 0)
                <div class="in-stock">
                    <i class="fas fa-check-circle"></i> In Stock ({{ $product->quantity }} left)
                </div>
            @else
                <div class="out-stock">
                    <i class="fas fa-times-circle"></i> Out of Stock
                </div>
            @endif
        </div>

        {{-- PRICE --}}
        <div class="price-container">
            @if($product->isOnSale())
                <div class="original-price">₹{{ number_format($product->price, 2) }}</div>
                <div class="current-price">₹{{ number_format($product->final_price, 2) }}</div>
                @php
                    $discount = round((($product->price - $product->final_price) / $product->price) * 100);
                @endphp
                <div class="discount-percent">-{{ $discount }}%</div>
            @else
                <div class="current-price">₹{{ number_format($product->price, 2) }}</div>
            @endif
        </div>

        {{-- ADD TO CART --}}
        <form method="POST" action="{{ route('cart.add', $product->id) }}">
            @csrf
            <button class="cart-btn" {{ $product->quantity <= 0 ? 'disabled' : '' }}>
                <i class="fas fa-shopping-cart"></i>
                {{ $product->quantity <= 0 ? 'Out of Stock' : 'Add to Cart' }}
            </button>
        </form>

        {{-- PRODUCT FOOTER --}}
        <div class="product-footer">
            <div class="rating">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
                <span>(4.5)</span>
            </div>
            <div class="product-id">#{{ sprintf('%06d', $product->id) }}</div>
        </div>

    </div>
@endforeach

</div>

</body>
</html>