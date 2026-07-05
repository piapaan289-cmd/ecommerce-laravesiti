@extends('layouts.user.main')

@section('content')
<style>
    /* ============================================
       FLASH SALE PAGE - PREMIUM STYLES
    ============================================ */

    /* ----- HERO BANNER ----- */
    .flash-hero {
        background: linear-gradient(135deg, #0f0f1a 0%, #1a1a2e 30%, #2d1b69 60%, #ee5a24 100%);
        padding: 80px 0 60px;
        position: relative;
        overflow: hidden;
        text-align: center;
    }

    .flash-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(255, 107, 107, 0.15) 0%, transparent 70%);
        border-radius: 50%;
        animation: heroGlow 6s ease-in-out infinite alternate;
    }

    .flash-hero::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: -10%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(245, 166, 35, 0.1) 0%, transparent 70%);
        border-radius: 50%;
        animation: heroGlow 8s ease-in-out infinite alternate-reverse;
    }

    @keyframes heroGlow {
        0% { transform: translate(0, 0) scale(1); }
        100% { transform: translate(50px, 50px) scale(1.2); }
    }

    .flash-hero .hero-content {
        position: relative;
        z-index: 2;
    }

    .flash-hero .flash-badge-main {
        display: inline-block;
        background: linear-gradient(135deg, #ff6b6b, #ee5a24);
        color: #fff;
        padding: 15px 50px;
        border-radius: 50px;
        font-size: 1.8rem;
        font-weight: 800;
        letter-spacing: 4px;
        text-transform: uppercase;
        animation: pulseFlash 1.5s ease-in-out infinite;
        box-shadow: 0 8px 40px rgba(238, 90, 36, 0.5);
        margin-bottom: 20px;
    }

    .flash-hero .flash-badge-main i {
        margin-right: 15px;
    }

    @keyframes pulseFlash {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    .flash-hero h1 {
        color: #fff;
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .flash-hero h1 span {
        background: linear-gradient(135deg, #ffd700, #f5a623);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .flash-hero p {
        color: rgba(255,255,255,0.6);
        font-size: 1.2rem;
        max-width: 600px;
        margin: 0 auto;
    }

    /* ----- FLASH SALE TIMER (BESAR) ----- */
    .flash-timer-big {
        display: flex;
        justify-content: center;
        gap: 30px;
        margin: 40px 0;
        position: relative;
        z-index: 2;
    }

    .flash-timer-big .time-box {
        background: rgba(255,255,255,0.08);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.1);
        padding: 25px 40px;
        border-radius: 20px;
        text-align: center;
        min-width: 120px;
        transition: all 0.3s ease;
    }

    .flash-timer-big .time-box:hover {
        background: rgba(255,255,255,0.15);
        transform: translateY(-5px);
        border-color: rgba(245, 166, 35, 0.3);
    }

    .flash-timer-big .time-box .number {
        font-size: 4rem;
        font-weight: 800;
        color: #fff;
        display: block;
        line-height: 1;
    }

    .flash-timer-big .time-box .label {
        font-size: 0.8rem;
        color: rgba(255,255,255,0.4);
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-top: 8px;
    }

    .flash-timer-big .time-box .number.days { color: #ffd700; }
    .flash-timer-big .time-box .number.hours { color: #f5a623; }
    .flash-timer-big .time-box .number.minutes { color: #2ecc71; }
    .flash-timer-big .time-box .number.seconds { color: #ff6b6b; }

    /* ----- PRODUCTS SECTION ----- */
    .flash-products-section {
        padding: 80px 0;
        background: #f8f9fa;
    }

    .flash-products-section .section-title {
        text-align: center;
        margin-bottom: 50px;
    }

    .flash-products-section .section-title .subtitle {
        display: inline-block;
        background: linear-gradient(135deg, rgba(255, 107, 107, 0.15), rgba(238, 90, 36, 0.1));
        color: #ee5a24;
        padding: 6px 24px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-bottom: 10px;
        border: 1px solid rgba(238, 90, 36, 0.2);
    }

    .flash-products-section .section-title h2 {
        font-size: 2.8rem;
        font-weight: 800;
        color: #1a1a2e;
    }

    .flash-products-section .section-title h2 span {
        background: linear-gradient(135deg, #ff6b6b, #ee5a24);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .flash-products-section .section-title p {
        color: #6c757d;
        max-width: 500px;
        margin: 0 auto;
    }

    /* ----- PRODUCT CARDS ----- */
    .flash-product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 30px;
    }

    .flash-product-card-premium {
        background: #ffffff;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(0,0,0,0.06);
        transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        position: relative;
        border: 1px solid rgba(0,0,0,0.04);
    }

    .flash-product-card-premium:hover {
        transform: translateY(-12px);
        box-shadow: 0 25px 60px rgba(0,0,0,0.15);
        border-color: rgba(238, 90, 36, 0.3);
    }

    .flash-product-card-premium .card-image {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        padding: 30px;
        height: 250px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .flash-product-card-premium .card-image img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        transition: transform 0.6s ease;
    }

    .flash-product-card-premium:hover .card-image img {
        transform: scale(1.08);
    }

    .flash-product-card-premium .discount-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: linear-gradient(135deg, #ff6b6b, #ee5a24);
        color: #fff;
        padding: 8px 20px;
        border-radius: 50px;
        font-size: 0.9rem;
        font-weight: 800;
        box-shadow: 0 4px 15px rgba(238, 90, 36, 0.4);
    }

    .flash-product-card-premium .flash-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        background: linear-gradient(135deg, #ffd700, #f5a623);
        color: #1a1a2e;
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        animation: pulseFlash 2s ease-in-out infinite;
    }

    .flash-product-card-premium .card-body {
        padding: 25px;
    }

    .flash-product-card-premium .card-body .product-category {
        font-size: 0.7rem;
        color: #ee5a24;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 600;
        background: rgba(238, 90, 36, 0.08);
        padding: 2px 14px;
        border-radius: 50px;
        display: inline-block;
    }

    .flash-product-card-premium .card-body .product-name {
        font-size: 1.2rem;
        font-weight: 700;
        color: #1a1a2e;
        margin: 10px 0 5px;
    }

    .flash-product-card-premium .card-body .product-description {
        font-size: 0.85rem;
        color: #6c757d;
        margin-bottom: 12px;
        line-height: 1.5;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .flash-product-card-premium .card-body .price-wrapper {
        display: flex;
        align-items: baseline;
        gap: 15px;
        margin: 12px 0;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 12px;
    }

    .flash-product-card-premium .card-body .price-wrapper .original {
        font-size: 0.9rem;
        color: #adb5bd;
        text-decoration: line-through;
    }

    .flash-product-card-premium .card-body .price-wrapper .discount {
        font-size: 1.6rem;
        font-weight: 800;
        color: #2ecc71;
    }

    .flash-product-card-premium .card-actions {
        display: flex;
        gap: 10px;
        margin-top: 15px;
    }

    .flash-product-card-premium .card-actions .btn-buy {
        flex: 1;
        padding: 14px 20px;
        background: linear-gradient(135deg, #ff6b6b, #ee5a24);
        color: #fff;
        border: none;
        border-radius: 14px;
        font-weight: 700;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
        text-decoration: none;
    }

    .flash-product-card-premium .card-actions .btn-buy:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(238, 90, 36, 0.4);
        color: #fff;
        text-decoration: none;
    }

    .flash-product-card-premium .card-actions .btn-buy i {
        margin-right: 8px;
    }

    .flash-product-card-premium .card-actions .btn-detail {
        padding: 14px 18px;
        background: #f0f2f5;
        color: #495057;
        border: none;
        border-radius: 14px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .flash-product-card-premium .card-actions .btn-detail:hover {
        background: #1a1a2e;
        color: #ffffff;
        text-decoration: none;
        transform: translateX(3px);
    }

    /* ----- EMPTY STATE ----- */
    .flash-empty-state {
        text-align: center;
        padding: 80px 0;
    }

    .flash-empty-state i {
        font-size: 5rem;
        color: #dee2e6;
        margin-bottom: 20px;
    }

    .flash-empty-state h3 {
        color: #495057;
        margin-bottom: 10px;
    }

    .flash-empty-state p {
        color: #adb5bd;
    }

    /* ----- RESPONSIVE ----- */
    @media (max-width: 992px) {
        .flash-hero h1 { font-size: 2.5rem; }
        .flash-timer-big .time-box { padding: 15px 25px; min-width: 80px; }
        .flash-timer-big .time-box .number { font-size: 2.8rem; }
        .flash-product-grid { grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 20px; }
        .flash-products-section .section-title h2 { font-size: 2.2rem; }
    }

    @media (max-width: 576px) {
        .flash-hero { padding: 50px 0 30px; }
        .flash-hero .flash-badge-main { font-size: 1.2rem; padding: 10px 25px; letter-spacing: 2px; }
        .flash-hero h1 { font-size: 1.8rem; }
        .flash-hero p { font-size: 0.9rem; }
        .flash-timer-big { gap: 10px; flex-wrap: wrap; }
        .flash-timer-big .time-box { padding: 10px 15px; min-width: 55px; border-radius: 12px; }
        .flash-timer-big .time-box .number { font-size: 1.8rem; }
        .flash-timer-big .time-box .label { font-size: 0.5rem; }
        .flash-product-grid { grid-template-columns: 1fr 1fr; gap: 12px; }
        .flash-product-card-premium .card-body { padding: 15px; }
        .flash-product-card-premium .card-body .price-wrapper .discount { font-size: 1.2rem; }
        .flash-product-card-premium .card-body .product-name { font-size: 0.9rem; }
        .flash-product-card-premium .card-actions .btn-buy { font-size: 0.7rem; padding: 10px 12px; }
        .flash-product-card-premium .card-actions .btn-detail { padding: 10px 12px; }
        .flash-products-section .section-title h2 { font-size: 1.6rem; }
        .flash-products-section { padding: 40px 0; }
    }
</style>

<!-- ============================================
     FLASH SALE HERO BANNER
============================================ -->
<section class="flash-hero">
    <div class="container">
        <div class="hero-content">
            <div class="flash-badge-main">
                <i class="fas fa-bolt"></i> FLASH SALE
            </div>
            <h1>Penawaran <span>Spesial!</span></h1>
            <p>Dapatkan diskon besar-besaran untuk produk pilihan. Jangan sampai kehabisan!</p>

            <!-- Timer -->
            @if(isset($flashSales) && $flashSales->isNotEmpty())
            <div class="flash-timer-big" id="flashCountdown">
                <div class="time-box">
                    <span class="number days" id="flashDays">00</span>
                    <span class="label">Hari</span>
                </div>
                <div class="time-box">
                    <span class="number hours" id="flashHours">00</span>
                    <span class="label">Jam</span>
                </div>
                <div class="time-box">
                    <span class="number minutes" id="flashMinutes">00</span>
                    <span class="label">Menit</span>
                </div>
                <div class="time-box">
                    <span class="number seconds" id="flashSeconds">00</span>
                    <span class="label">Detik</span>
                </div>
            </div>
            @endif
        </div>
    </div>
</section>

<!-- ============================================
     FLASH SALE PRODUCTS
============================================ -->
<section class="flash-products-section">
    <div class="container">

        <div class="section-title">
            <span class="subtitle"><i class="fas fa-fire"></i> Diskon Terbatas</span>
            <h2>Produk <span>Flash Sale</span></h2>
            <p>Segera dapatkan produk favoritmu dengan harga spesial!</p>
        </div>

        @if(isset($flashSales) && $flashSales->isNotEmpty())
            <div class="flash-product-grid">
                @foreach($flashSales as $flash)
                    <div class="flash-product-card-premium">
                        <div class="card-image">
                            <span class="flash-badge"><i class="fas fa-bolt"></i> FLASH</span>
                            <span class="discount-badge">-{{ $flash->discount_percentage }}%</span>
                            <img src="{{ asset('images/' . $flash->product->image) }}" alt="{{ $flash->product->name }}">
                        </div>
                        <div class="card-body">
                            <span class="product-category">{{ $flash->product->category }}</span>
                            <div class="product-name">{{ $flash->product->name }}</div>
                            <div class="product-description">{{ Str::limit($flash->product->description, 60) }}</div>

                            <div class="price-wrapper">
                                <span class="original">Rp {{ number_format($flash->product->price, 0, ',', '.') }}</span>
                                <span class="discount">Rp {{ number_format($flash->discount_price, 0, ',', '.') }}</span>
                            </div>

                            <div class="card-actions">
                                <a class="btn-buy" href="javascript:void(0);"
                                   onclick="confirmPurchase('{{ $flash->product->id }}', '{{ Auth::user()->id }}')">
                                    <i class="fas fa-shopping-bag"></i> Beli Sekarang
                                </a>
                                <a class="btn-detail" href="{{ route('user.detail.product', $flash->product->id) }}">
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="flash-empty-state">
                <i class="fas fa-clock"></i>
                <h3>Belum Ada Flash Sale</h3>
                <p>Pantau terus halaman ini untuk penawaran menarik!</p>
            </div>
        @endif

    </div>
</section>

<!-- ============================================
     SCRIPTS
============================================ -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmPurchase(productId, userId) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Anda akan membeli produk ini!",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#ee5a24',
            cancelButtonColor: '#e74c3c',
            confirmButtonText: 'Ya, Beli!',
            cancelButtonText: 'Batal',
            background: '#1a1a2e',
            color: '#ffffff',
            backdrop: 'rgba(0,0,0,0.8)',
            iconColor: '#f5a623'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '/product/purchase/' + productId + '/' + userId;
            }
        });
    }

    // ============================================
    // FLASH SALE COUNTDOWN
    // ============================================
    @if(isset($flashSales) && $flashSales->isNotEmpty())
    (function() {
        var flashEndTime = new Date("{{ $flashSales->first()->end_time }}").getTime();

        function updateFlashCountdown() {
            var now = new Date().getTime();
            var distance = flashEndTime - now;

            if (distance < 0) {
                document.getElementById('flashCountdown').innerHTML = 
                    '<div style="color: #ff6b6b; font-weight: 700; text-align:center; width:100%; padding:20px; background:rgba(255,0,0,0.1); border-radius:16px; border:1px solid rgba(255,0,0,0.2);">' +
                    '<i class="fas fa-exclamation-triangle"></i> Flash Sale Telah Berakhir!' +
                    '</div>';
                return;
            }

            var days = Math.floor(distance / (1000 * 60 * 60 * 24));
            var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            var seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.getElementById('flashDays').textContent = String(days).padStart(2, '0');
            document.getElementById('flashHours').textContent = String(hours).padStart(2, '0');
            document.getElementById('flashMinutes').textContent = String(minutes).padStart(2, '0');
            document.getElementById('flashSeconds').textContent = String(seconds).padStart(2, '0');
        }

        updateFlashCountdown();
        setInterval(updateFlashCountdown, 1000);
    })();
    @endif
</script>
@endsection