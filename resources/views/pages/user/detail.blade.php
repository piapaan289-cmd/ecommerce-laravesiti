@extends('layouts.user.main')

@section('content')
    <style>
        /* ===== PREMIUM STYLES ===== */
        .premium-breadcrumb {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            padding: 60px 0;
            position: relative;
            overflow: hidden;
        }

        .premium-breadcrumb::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.05) 0%, transparent 70%);
            border-radius: 50%;
        }

        .premium-breadcrumb .breadcrumb-text h1 {
            color: #fff;
            font-size: 2.5rem;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .premium-breadcrumb .breadcrumb-text p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 1rem;
        }

        .premium-breadcrumb .breadcrumb-text a {
            color: #f5a623;
            text-decoration: none;
            transition: color 0.3s;
        }

        .premium-breadcrumb .breadcrumb-text a:hover {
            color: #ffd700;
        }

        /* Product Card */
        .premium-product-card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-top: -40px;
            position: relative;
            z-index: 10;
        }

        .premium-product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.12);
        }

        /* Product Image */
        .premium-image-wrapper {
            position: relative;
            overflow: hidden;
            border-radius: 20px 0 0 20px;
            background: #f8f9fa;
            min-height: 500px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .premium-image-wrapper img {
            max-width: 100%;
            max-height: 500px;
            object-fit: contain;
            transition: transform 0.6s ease;
        }

        .premium-image-wrapper:hover img {
            transform: scale(1.03);
        }

        /* Flash Sale Badge */
        .flash-sale-badge-premium {
            position: absolute;
            top: 20px;
            left: 20px;
            background: linear-gradient(135deg, #ff6b6b, #ee5a24);
            color: #fff;
            padding: 12px 24px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            box-shadow: 0 8px 25px rgba(238, 90, 36, 0.4);
            animation: pulse-premium 2s ease-in-out infinite;
            z-index: 5;
        }

        .flash-sale-badge-premium i {
            margin-right: 8px;
        }

        @keyframes pulse-premium {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }
        }

        /* Discount Badge */
        .discount-badge-premium {
            position: absolute;
            top: 20px;
            right: 20px;
            background: linear-gradient(135deg, #ffd700, #f5a623);
            color: #1a1a2e;
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 800;
            font-size: 0.9rem;
            box-shadow: 0 8px 25px rgba(245, 166, 35, 0.4);
            z-index: 5;
        }

        /* Product Info */
        .premium-product-info {
            padding: 50px 40px;
        }

        .premium-product-info .product-category {
            display: inline-block;
            background: #f0f2f5;
            padding: 6px 18px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            color: #6c757d;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-bottom: 15px;
        }

        .premium-product-info h1 {
            font-size: 2.2rem;
            font-weight: 800;
            color: #1a1a2e;
            margin-bottom: 10px;
            letter-spacing: -0.5px;
        }

        .premium-product-info .product-rating {
            color: #f5a623;
            margin-bottom: 20px;
        }

        .premium-product-info .product-rating span {
            color: #6c757d;
            font-size: 0.9rem;
            margin-left: 10px;
        }

        /* Price Section */
        .price-section-premium {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            padding: 25px 30px;
            border-radius: 16px;
            margin: 20px 0;
        }

        .price-section-premium .original-price {
            font-size: 1.1rem;
            color: #adb5bd;
            text-decoration: line-through;
            margin-right: 15px;
        }

        .price-section-premium .discount-price {
            font-size: 2.5rem;
            font-weight: 800;
            color: #2ecc71;
        }

        .price-section-premium .price-label {
            font-size: 0.9rem;
            color: #6c757d;
            font-weight: 500;
        }

        /* Timer */
        .timer-premium {
            display: flex;
            gap: 15px;
            margin: 25px 0;
            padding: 20px 0;
            border-top: 1px solid #e9ecef;
            border-bottom: 1px solid #e9ecef;
        }

        .timer-premium .time-box {
            background: #1a1a2e;
            color: #fff;
            padding: 12px 20px;
            border-radius: 12px;
            text-align: center;
            min-width: 70px;
        }

        .timer-premium .time-box .number {
            font-size: 1.8rem;
            font-weight: 700;
            display: block;
        }

        .timer-premium .time-box .label {
            font-size: 0.7rem;
            text-transform: uppercase;
            opacity: 0.7;
            letter-spacing: 1px;
        }

        /* Features */
        .feature-list-premium {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 15px;
            margin: 25px 0;
        }

        .feature-list-premium .feature-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.85rem;
            color: #495057;
        }

        .feature-list-premium .feature-item i {
            color: #2ecc71;
            font-size: 1.1rem;
        }

        /* Button */
        .btn-buy-premium {
            display: inline-block;
            padding: 16px 50px;
            background: linear-gradient(135deg, #2d3436, #1a1a2e);
            color: #fff;
            border: none;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
            text-decoration: none;
            width: 100%;
            text-align: center;
        }

        .btn-buy-premium:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.25);
            color: #fff;
            text-decoration: none;
        }

        .btn-buy-premium i {
            margin-right: 10px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .premium-product-card {
                margin-top: 0;
                border-radius: 0;
            }

            .premium-image-wrapper {
                border-radius: 0;
                min-height: 300px;
            }

            .premium-product-info {
                padding: 30px 20px;
            }

            .premium-product-info h1 {
                font-size: 1.6rem;
            }

            .price-section-premium .discount-price {
                font-size: 1.8rem;
            }

            .timer-premium .time-box {
                padding: 8px 12px;
                min-width: 50px;
            }

            .timer-premium .time-box .number {
                font-size: 1.2rem;
            }
        }
    </style>

    <!-- ===== PREMIUM BREADCRUMB ===== -->
    <section class="premium-breadcrumb">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb-text">
                        <h1>Detail Produk</h1>
                        <p>
                            <a href="{{ route('user.dashboard') }}">Home</a>
                            <span style="color: rgba(255,255,255,0.4); margin: 0 10px;">/</span>
                            <span style="color: rgba(255,255,255,0.6);">Detail Produk</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== PRODUCT DETAIL ===== -->
    <section style="padding-bottom: 80px; background: #f4f6f9;">
        <div class="container">
            <div class="premium-product-card">
                <div class="row g-0">

                    {{-- LEFT: IMAGE --}}
                    <div class="col-lg-6">
                        <div class="premium-image-wrapper">
                            @php
                                $flashSale = App\Models\FlashSale::where('product_id', $product->id)
                                    ->where('is_active', 1)
                                    ->where('start_time', '<=', now())
                                    ->where('end_time', '>=', now())
                                    ->first();
                            @endphp

                            @if($flashSale)
                                <span class="flash-sale-badge-premium">
                                    <i class="fas fa-bolt"></i> FLASH SALE
                                </span>
                                <span class="discount-badge-premium">
                                    -{{ $flashSale->discount_percentage }}%
                                </span>
                            @endif

                            <img class="img-fluid" src="{{ asset('images/' . $product->image) }}"
                                alt="{{ $product->name }}">
                        </div>
                    </div>

                    {{-- RIGHT: PRODUCT INFO --}}
                    <div class="col-lg-6">
                        <div class="premium-product-info">

                            {{-- Category --}}
                            <span class="product-category">
                                <i class="fas fa-tag"></i> {{ $product->category }}
                            </span>

                            {{-- Product Name --}}
                            <h1>{{ $product->name }}</h1>

                            {{-- Rating --}}
                            <div class="product-rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                                <span>(4.5 / 5.0) - 127 Ulasan</span>
                            </div>

                            {{-- Description --}}
                            <p style="color: #6c757d; line-height: 1.8; margin-bottom: 20px;">
                                {{ $product->description }}
                            </p>

                            {{-- PRICE SECTION --}}
                            @if($flashSale)
                                <div class="price-section-premium">
                                    <div style="display: flex; align-items: baseline; flex-wrap: wrap; gap: 10px;">
                                        <span class="original-price">
                                            Rp {{ number_format($product->price, 0, ',', '.') }}
                                        </span>
                                        <span class="discount-price">
                                            Rp {{ number_format($flashSale->discount_price, 0, ',', '.') }}
                                        </span>
                                        <span
                                            style="background: #2ecc71; color: #fff; padding: 2px 14px; border-radius: 50px; font-size: 0.8rem; font-weight: 700;">
                                            Hemat Rp
                                            {{ number_format($product->price - $flashSale->discount_price, 0, ',', '.') }}
                                        </span>
                                    </div>
                                    <div class="price-label">Harga Flash Sale (termasuk PPN)</div>
                                </div>
                            @else
                                <div class="price-section-premium">
                                    <div style="display: flex; align-items: baseline; gap: 10px;">
                                        <span class="discount-price" style="font-size: 2rem; color: #1a1a2e;">
                                            Rp {{ number_format($product->price, 0, ',', '.') }}
                                        </span>
                                    </div>
                                    <div class="price-label">Harga Normal (termasuk PPN)</div>
                                </div>
                            @endif

                            {{-- FLASH SALE TIMER --}}
                            @if($flashSale)
                                <div class="timer-premium" id="countdown">
                                    <div class="time-box">
                                        <span class="number" id="days">00</span>
                                        <span class="label">Hari</span>
                                    </div>
                                    <div class="time-box">
                                        <span class="number" id="hours">00</span>
                                        <span class="label">Jam</span>
                                    </div>
                                    <div class="time-box">
                                        <span class="number" id="minutes">00</span>
                                        <span class="label">Menit</span>
                                    </div>
                                    <div class="time-box">
                                        <span class="number" id="seconds">00</span>
                                        <span class="label">Detik</span>
                                    </div>
                                </div>
                            @endif

                            {{-- Features --}}
                            <div class="feature-list-premium">
                                <div class="feature-item">
                                    <i class="fas fa-truck"></i> Gratis Ongkir
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-undo"></i> Garansi 30 Hari
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-shield-alt"></i> 100% Original
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-credit-card"></i> Bayar di Tempat
                                </div>
                            </div>

                            {{-- BUY BUTTON --}}
                            <a class="btn-buy-premium" href="javascript:void(0);"
                                onclick="confirmPurchase('{{ $product->id }}', '{{ Auth::user()->id }}')">
                                <i class="fas fa-shopping-bag"></i> Beli Produk Sekarang
                            </a>

                            {{-- Stock Info --}}
                            <div style="margin-top: 15px; font-size: 0.85rem; color: #6c757d; text-align: center;">
                                <i class="fas fa-check-circle" style="color: #2ecc71;"></i>
                                Tersedia dalam stok
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    {{-- SCRIPTS --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmPurchase(productId, userId) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Anda akan membeli produk ini!",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#2d3436',
                cancelButtonColor: '#e74c3c',
                confirmButtonText: 'Ya, Beli!',
                cancelButtonText: 'Batal',
                background: '#ffffff',
                backdrop: 'rgba(0,0,0,0.6)',
                width: '480px',
                iconColor: '#f5a623'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '/product/purchase/' + productId + '/' + userId;
                }
            });
        }

        // ===== COUNTDOWN TIMER =====
        @if($flashSale)
            (function () {
                var endTime = new Date("{{ $flashSale->end_time }}").getTime();

                function updateCountdown() {
                    var now = new Date().getTime();
                    var distance = endTime - now;

                    if (distance < 0) {
                        document.getElementById('countdown').innerHTML =
                            '<div style="color: #e74c3c; font-weight: 700; width:100%; text-align:center;">⏰ Flash Sale Telah Berakhir</div>';
                        return;
                    }

                    var days = Math.floor(distance / (1000 * 60 * 60 * 24));
                    var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    var seconds = Math.floor((distance % (1000 * 60)) / 1000);

                    document.getElementById('days').textContent = String(days).padStart(2, '0');
                    document.getElementById('hours').textContent = String(hours).padStart(2, '0');
                    document.getElementById('minutes').textContent = String(minutes).padStart(2, '0');
                    document.getElementById('seconds').textContent = String(seconds).padStart(2, '0');
                }

                updateCountdown();
                setInterval(updateCountdown, 1000);
            })();
        @endif
        <a class="primary-btn" href="javascript:void(0);"
       onclick="confirmPurchase('{{ $product->id }}', '{{ Auth::user()->id }}')">
       Beli Produk
    </a>

    <script>
    function confirmPurchase(productId, userId) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Anda akan membeli produk ini!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Beli!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '/product/purchase/' + productId + '/' + userId;
            }
        });
    }
    </script>
@endsection