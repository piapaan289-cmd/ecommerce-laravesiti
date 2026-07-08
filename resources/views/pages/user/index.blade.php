@extends('layouts.user.main')

@section('content')

<style>
/* ============================================
   MINIMAL DESIGN SYSTEM
   Palette: ink #1C1C1C, paper #FAFAF8, line #E7E5E0,
            muted #8A8A8A, accent #3D5A80
============================================ */

:root {
    --ink: #1c1c1c;
    --paper: #fafaf8;
    --line: #e7e5e0;
    --muted: #8a8a8a;
    --accent: #3d5a80;
    --accent-soft: #eef2f6;
}

.section-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 2.5px;
    text-transform: uppercase;
    color: var(--muted);
    margin-bottom: 14px;
}

.section-eyebrow::before {
    content: '';
    width: 24px;
    height: 1px;
    background: var(--accent);
    display: inline-block;
}

/* ----- HERO ----- */
.premium-hero {
    background: var(--paper);
    padding: 100px 0;
    border-bottom: 1px solid var(--line);
}

.hero-title {
    font-size: 3.2rem;
    font-weight: 700;
    color: var(--ink);
    line-height: 1.15;
    letter-spacing: -0.02em;
    margin-bottom: 20px;
}

.hero-title .highlight {
    color: var(--accent);
}

.hero-subtitle {
    font-size: 1.05rem;
    color: var(--muted);
    line-height: 1.7;
    max-width: 440px;
    margin-bottom: 32px;
}

.hero-buttons {
    display: flex;
    gap: 14px;
    flex-wrap: wrap;
}

.btn-hero-primary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 14px 32px;
    background: var(--ink);
    color: #fff;
    border: 1px solid var(--ink);
    border-radius: 4px;
    font-size: 0.9rem;
    font-weight: 600;
    letter-spacing: 0.3px;
    cursor: pointer;
    transition: opacity 0.2s ease;
    text-decoration: none;
}

.btn-hero-primary:hover {
    opacity: 0.85;
    color: #fff;
    text-decoration: none;
}

.btn-hero-secondary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 14px 32px;
    background: transparent;
    color: var(--ink);
    border: 1px solid var(--line);
    border-radius: 4px;
    font-size: 0.9rem;
    font-weight: 600;
    cursor: pointer;
    transition: border-color 0.2s ease;
    text-decoration: none;
}

.btn-hero-secondary:hover {
    border-color: var(--ink);
    color: var(--ink);
    text-decoration: none;
}

.hero-image-wrapper img {
    width: 100%;
    max-width: 520px;
}

.hero-stats {
    display: flex;
    gap: 44px;
    margin-top: 44px;
    padding-top: 28px;
    border-top: 1px solid var(--line);
}

.hero-stats .stat-number {
    font-size: 1.6rem;
    font-weight: 700;
    color: var(--ink);
    display: block;
}

.hero-stats .stat-label {
    font-size: 0.75rem;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* ----- SECTION TITLE ----- */
.section-title-premium {
    text-align: center;
    margin-bottom: 48px;
}

.section-title-premium h2 {
    font-size: 2.2rem;
    font-weight: 700;
    color: var(--ink);
    letter-spacing: -0.01em;
    margin-bottom: 8px;
}

.section-title-premium h2 .highlight {
    color: var(--accent);
}

.section-title-premium p {
    color: var(--muted);
    max-width: 460px;
    margin: 0 auto;
    font-size: 0.98rem;
}

/* ----- PRODUCT CARDS ----- */
.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 24px;
}

.product-card-premium {
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 6px;
    overflow: hidden;
    transition: border-color 0.2s ease, transform 0.2s ease;
    position: relative;
}

.product-card-premium:hover {
    border-color: var(--ink);
    transform: translateY(-3px);
}

.product-card-premium .card-image {
    position: relative;
    background: var(--paper);
    padding: 24px;
    height: 230px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-bottom: 1px solid var(--line);
}

.product-card-premium .card-image img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}

.product-card-premium .flash-tag {
    position: absolute;
    top: 14px;
    left: 14px;
    background: var(--ink);
    color: #fff;
    padding: 4px 12px;
    border-radius: 3px;
    font-size: 0.65rem;
    font-weight: 700;
    letter-spacing: 0.5px;
    text-transform: uppercase;
}

.product-card-premium .discount-tag {
    position: absolute;
    top: 14px;
    right: 14px;
    background: var(--accent);
    color: #fff;
    padding: 4px 12px;
    border-radius: 3px;
    font-size: 0.65rem;
    font-weight: 700;
}

.product-card-premium .card-body {
    padding: 20px;
}

.product-card-premium .card-body .product-category {
    font-size: 0.65rem;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 600;
}

.product-card-premium .card-body .product-name {
    font-size: 1.05rem;
    font-weight: 600;
    color: var(--ink);
    margin: 6px 0 10px;
}

.product-card-premium .card-body .price-wrapper {
    display: flex;
    align-items: baseline;
    gap: 10px;
    margin-bottom: 16px;
}

.product-card-premium .card-body .price-wrapper .original {
    font-size: 0.82rem;
    color: var(--muted);
    text-decoration: line-through;
}

.product-card-premium .card-body .price-wrapper .discount,
.product-card-premium .card-body .price-wrapper .normal {
    font-size: 1.15rem;
    font-weight: 700;
    color: var(--ink);
}

.product-card-premium .card-actions {
    display: flex;
    gap: 8px;
}

.product-card-premium .card-actions .btn-buy {
    flex: 1;
    padding: 11px 16px;
    background: var(--ink);
    color: #fff;
    border: none;
    border-radius: 4px;
    font-weight: 600;
    font-size: 0.8rem;
    cursor: pointer;
    transition: opacity 0.2s ease;
    text-align: center;
    text-decoration: none;
}

.product-card-premium .card-actions .btn-buy:hover {
    opacity: 0.85;
    color: #fff;
    text-decoration: none;
}

.product-card-premium .card-actions .btn-detail {
    padding: 11px 14px;
    background: #fff;
    border: 1px solid var(--line);
    color: var(--ink);
    border-radius: 4px;
    cursor: pointer;
    transition: border-color 0.2s ease;
    text-decoration: none;
    display: flex;
    align-items: center;
    justify-content: center;
}

.product-card-premium .card-actions .btn-detail:hover {
    border-color: var(--ink);
    color: var(--ink);
    text-decoration: none;
}

/* ============================================
   FLASH SALE SECTION - MINIMAL
============================================ */
.flash-sale-section {
    background: var(--ink);
    padding: 72px 0;
    margin: 56px 0;
    border-radius: 8px;
}

.flash-sale-header {
    text-align: center;
    margin-bottom: 40px;
}

.flash-sale-header .section-eyebrow {
    color: rgba(255,255,255,0.55);
    justify-content: center;
}

.flash-sale-header .section-eyebrow::before {
    background: #fff;
}

.flash-sale-header h2 {
    color: #fff;
    font-size: 2.2rem;
    font-weight: 700;
    margin-top: 6px;
}

.flash-sale-header h2 span {
    color: var(--accent);
}

.flash-sale-header p {
    color: rgba(255,255,255,0.5);
    font-size: 0.98rem;
    margin-top: 6px;
}

.flash-timer {
    display: flex;
    justify-content: center;
    gap: 16px;
    margin: 32px 0 44px;
}

.flash-timer .time-box {
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.12);
    padding: 16px 28px;
    border-radius: 6px;
    text-align: center;
    min-width: 90px;
}

.flash-timer .time-box .number {
    font-size: 2rem;
    font-weight: 700;
    color: #fff;
    display: block;
    line-height: 1;
}

.flash-timer .time-box .label {
    font-size: 0.68rem;
    color: rgba(255,255,255,0.4);
    text-transform: uppercase;
    letter-spacing: 1.5px;
    margin-top: 8px;
}

.flash-product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 20px;
}

.flash-product-card {
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 6px;
    padding: 22px;
    text-align: center;
    transition: border-color 0.2s ease;
}

.flash-product-card:hover {
    border-color: rgba(255,255,255,0.3);
}

.flash-product-card .flash-card-image {
    height: 180px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 14px;
    position: relative;
}

.flash-product-card .flash-card-image img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}

.flash-product-card .flash-card-image .stock-badge {
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    background: rgba(255,255,255,0.9);
    color: var(--ink);
    padding: 4px 16px;
    border-radius: 3px;
    font-size: 0.65rem;
    font-weight: 600;
    white-space: nowrap;
}

.flash-product-card .flash-card-name {
    color: #fff;
    font-weight: 600;
    font-size: 1rem;
    margin-bottom: 10px;
}

.flash-product-card .flash-card-prices {
    display: flex;
    justify-content: center;
    align-items: baseline;
    gap: 12px;
    margin-bottom: 16px;
}

.flash-product-card .flash-card-prices .original {
    color: rgba(255,255,255,0.3);
    text-decoration: line-through;
    font-size: 0.85rem;
}

.flash-product-card .flash-card-prices .discount {
    color: #fff;
    font-size: 1.35rem;
    font-weight: 700;
}

.flash-product-card .flash-actions {
    display: flex;
    gap: 8px;
}

.flash-product-card .btn-flash-buy {
    flex: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 18px;
    background: #fff;
    color: var(--ink);
    border: none;
    border-radius: 4px;
    font-weight: 600;
    font-size: 0.82rem;
    cursor: pointer;
    transition: opacity 0.2s ease;
    text-decoration: none;
}

.flash-product-card .btn-flash-buy:hover {
    opacity: 0.85;
    color: var(--ink);
    text-decoration: none;
}

.flash-product-card .btn-flash-detail {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 12px 16px;
    background: transparent;
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 4px;
    color: rgba(255,255,255,0.6);
    transition: border-color 0.2s ease;
    text-decoration: none;
    width: 48px;
}

.flash-product-card .btn-flash-detail:hover {
    border-color: rgba(255,255,255,0.4);
    color: #fff;
    text-decoration: none;
}

.flash-empty {
    text-align: center;
    padding: 60px 0;
    color: rgba(255,255,255,0.5);
}

.flash-empty i {
    font-size: 2.6rem;
    margin-bottom: 16px;
    opacity: 0.4;
}

.flash-empty h4 {
    color: rgba(255,255,255,0.7);
    font-size: 1.2rem;
    font-weight: 600;
}

/* ----- FEATURES BANNER ----- */
.features-banner {
    border: 1px solid var(--line);
    border-radius: 8px;
    padding: 48px 32px;
    margin: 56px 0 0;
}

.features-banner .feature-item {
    text-align: center;
}

.features-banner .feature-item .icon-wrapper {
    width: 52px;
    height: 52px;
    margin: 0 auto 14px;
    background: var(--accent-soft);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.features-banner .feature-item .icon-wrapper i {
    font-size: 1.3rem;
    color: var(--accent);
}

.features-banner .feature-item h5 {
    font-weight: 600;
    color: var(--ink);
    margin-bottom: 4px;
    font-size: 0.95rem;
}

.features-banner .feature-item p {
    color: var(--muted);
    font-size: 0.82rem;
    margin: 0;
}

/* ----- RESPONSIVE ----- */
@media (max-width: 992px) {
    .premium-hero { padding: 64px 0; }
    .hero-title { font-size: 2.3rem; }
    .hero-image-wrapper img { max-width: 380px; margin-top: 32px; }
    .hero-stats { gap: 28px; }
    .product-grid { grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 18px; }
    .flash-product-grid { grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 16px; }
    .flash-sale-header h2 { font-size: 1.8rem; }
    .flash-timer .time-box { padding: 12px 18px; min-width: 66px; }
    .flash-timer .time-box .number { font-size: 1.5rem; }
    .features-banner { padding: 36px 20px; }
    .features-banner .feature-item { margin-bottom: 24px; }
    .section-title-premium h2 { font-size: 1.8rem; }
}

@media (max-width: 576px) {
    .premium-hero { padding: 48px 0; }
    .hero-title { font-size: 1.8rem; }
    .hero-subtitle { font-size: 0.95rem; }
    .hero-buttons { flex-direction: column; width: 100%; }
    .hero-buttons .btn-hero-primary,
    .hero-buttons .btn-hero-secondary { width: 100%; justify-content: center; }
    .hero-image-wrapper img { max-width: 260px; }
    .hero-stats { flex-wrap: wrap; gap: 20px; }
    .hero-stats .stat-number { font-size: 1.3rem; }
    .section-title-premium h2 { font-size: 1.5rem; }
    .product-grid { grid-template-columns: 1fr 1fr; gap: 12px; }
    .product-card-premium .card-body { padding: 14px; }
    .product-card-premium .card-body .price-wrapper .discount,
    .product-card-premium .card-body .price-wrapper .normal { font-size: 1rem; }
    .product-card-premium .card-actions .btn-buy { font-size: 0.72rem; padding: 9px 10px; }
    .flash-sale-section { border-radius: 6px; padding: 40px 15px; margin: 32px 0; }
    .flash-sale-header h2 { font-size: 1.5rem; }
    .flash-sale-header p { font-size: 0.85rem; }
    .flash-timer { gap: 8px; flex-wrap: wrap; }
    .flash-timer .time-box { padding: 10px 14px; min-width: 52px; border-radius: 5px; }
    .flash-timer .time-box .number { font-size: 1.3rem; }
    .flash-timer .time-box .label { font-size: 0.5rem; }
    .flash-product-grid { grid-template-columns: 1fr 1fr; gap: 12px; }
    .flash-product-card { padding: 14px; }
    .flash-product-card .flash-card-image { height: 110px; }
    .flash-product-card .flash-card-prices .discount { font-size: 1.05rem; }
    .flash-product-card .flash-card-name { font-size: 0.85rem; }
    .flash-product-card .btn-flash-buy { font-size: 0.68rem; padding: 10px 12px; }
    .flash-product-card .btn-flash-detail { width: 40px; padding: 10px; }
    .features-banner { padding: 28px 14px; }
    .features-banner .feature-item .icon-wrapper { width: 44px; height: 44px; }
    .features-banner .feature-item .icon-wrapper i { font-size: 1.1rem; }
}
</style>

<!-- ============================================
     SECTION 1: HERO
============================================ -->
<section class="premium-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="hero-content">
                    <div class="section-eyebrow">New Arrivals 2026</div>
                    <h1 class="hero-title">
                        Nike New <span class="highlight">Collection</span>
                    </h1>
                    <p class="hero-subtitle">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit,
                        sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                    </p>
                    <div class="hero-buttons">
                        <a href="#products" class="btn-hero-primary">
                            <i class="fas fa-shopping-bag"></i> Belanja Sekarang
                        </a>
                        <a href="#products" class="btn-hero-secondary">
                            Lihat Produk
                        </a>
                    </div>
                    <div class="hero-stats">
                        <div class="stat-item">
                            <span class="stat-number">50K+</span>
                            <span class="stat-label">Pelanggan</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">500+</span>
                            <span class="stat-label">Produk</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">4.9</span>
                            <span class="stat-label">Rating</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <div class="hero-image-wrapper">
                    <img src="{{ asset('assets/templates/user/img/banner/banner-img.png') }}" alt="Nike Collection">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     SECTION 2: FLASH SALE
============================================ -->
<section class="flash-sale-section">
    <div class="container">
        <div class="flash-sale-header">
            <div class="section-eyebrow">Flash Sale</div>
            <h2>Penawaran <span>Terbatas</span></h2>
            <p>Jangan lewatkan diskon besar-besaran hanya hari ini</p>
        </div>

        <div class="flash-timer" id="flashCountdown">
            <div class="time-box">
                <span class="number" id="flashDays">00</span>
                <span class="label">Hari</span>
            </div>
            <div class="time-box">
                <span class="number" id="flashHours">00</span>
                <span class="label">Jam</span>
            </div>
            <div class="time-box">
                <span class="number" id="flashMinutes">00</span>
                <span class="label">Menit</span>
            </div>
            <div class="time-box">
                <span class="number" id="flashSeconds">00</span>
                <span class="label">Detik</span>
            </div>
        </div>

        @php
            $flashProducts = App\Models\FlashSale::with('product')
                ->where('is_active', 1)
                ->where('start_time', '<=', now())
                ->where('end_time', '>=', now())
                ->orderBy('created_at', 'desc')
                ->get();
        @endphp

        @if($flashProducts->isNotEmpty())
            <div class="flash-product-grid">
                @foreach($flashProducts as $flash)
                    <div class="flash-product-card">
                        <div class="flash-card-image">
                            <img src="{{ asset('images/' . $flash->product->image) }}" alt="{{ $flash->product->name }}">
                            <span class="stock-badge">
                                <i class="fas fa-check-circle"></i> Tersedia
                            </span>
                        </div>
                        <div class="flash-card-name">{{ $flash->product->name }}</div>
                        <div class="flash-card-prices">
                            <span class="original">Rp {{ number_format($flash->product->price, 0, ',', '.') }}</span>
                            <span class="discount">Rp {{ number_format($flash->discount_price, 0, ',', '.') }}</span>
                        </div>
                        <div class="flash-actions">
                            <a class="btn-flash-buy" href="javascript:void(0);"
                               onclick="confirmPurchase('{{ $flash->product->id }}', '{{ Auth::user()->id }}')">
                                Beli
                            </a>
                            <a class="btn-flash-detail" href="{{ route('user.detail.product', $flash->product->id) }}">
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="flash-empty">
                <i class="fas fa-clock"></i>
                <h4>Belum Ada Flash Sale Saat Ini</h4>
                <p style="color: rgba(255,255,255,0.35);">Pantau terus untuk penawaran menarik</p>
            </div>
        @endif
    </div>
</section>

<!-- ============================================
     SECTION 3: PRODUCTS
============================================ -->
<section id="products" style="padding: 72px 0;">
    <div class="container">
        <div class="section-title-premium">
            <div class="section-eyebrow" style="justify-content:center;">Best Seller</div>
            <h2>Produk <span class="highlight">Terbaru</span></h2>
            <p>Dapatkan produk terbaru dari kami dengan harga terbaik</p>
        </div>

        <div class="product-grid">
            @forelse($products as $item)
                @php
                    $flashSale = App\Models\FlashSale::where('product_id', $item->id)
                        ->where('is_active', 1)
                        ->where('start_time', '<=', now())
                        ->where('end_time', '>=', now())
                        ->first();
                @endphp

                <div class="product-card-premium">
                    <div class="card-image">
                        @if($flashSale)
                            <span class="flash-tag">Flash</span>
                            <span class="discount-tag">-{{ $flashSale->discount_percentage }}%</span>
                        @endif
                        <img src="{{ asset('images/' . $item->image) }}" alt="{{ $item->name }}">
                    </div>
                    <div class="card-body">
                        <span class="product-category">{{ $item->category }}</span>
                        <div class="product-name">{{ $item->name }}</div>

                        <div class="price-wrapper">
                            @if($flashSale)
                                <span class="original">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                <span class="discount">Rp {{ number_format($flashSale->discount_price, 0, ',', '.') }}</span>
                            @else
                                <span class="normal">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                            @endif
                        </div>

                        <div class="card-actions">
                            <a class="btn-buy" href="javascript:void(0);"
                               onclick="confirmPurchase('{{ $item->id }}', '{{ Auth::user()->id }}')">
                                Beli
                            </a>
                            <a class="btn-detail" href="{{ route('user.detail.product', $item->id) }}">
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center" style="padding: 60px 0;">
                    <i class="fas fa-box-open" style="font-size: 2.4rem; color: var(--line);"></i>
                    <h4 style="color: var(--muted); margin-top: 15px; font-weight: 600;">Belum Ada Produk</h4>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- ============================================
     SECTION 4: FEATURES BANNER
============================================ -->
<section style="padding-bottom: 72px;">
    <div class="container">
        <div class="features-banner">
            <div class="row">
                <div class="col-md-3 col-6">
                    <div class="feature-item">
                        <div class="icon-wrapper">
                            <i class="fas fa-truck"></i>
                        </div>
                        <h5>Gratis Ongkir</h5>
                        <p>Minimal belanja Rp 100K</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="feature-item">
                        <div class="icon-wrapper">
                            <i class="fas fa-undo"></i>
                        </div>
                        <h5>Garansi 30 Hari</h5>
                        <p>Retur tanpa ribet</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="feature-item">
                        <div class="icon-wrapper">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h5>100% Original</h5>
                        <p>Produk berkualitas</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="feature-item">
                        <div class="icon-wrapper">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h5>Support 24/7</h5>
                        <p>CS siap membantu</p>
                    </div>
                </div>
            </div>
        </div>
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
            confirmButtonColor: '#1c1c1c',
            cancelButtonColor: '#8a8a8a',
            confirmButtonText: 'Ya, Beli!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '/product/purchase/' + productId + '/' + userId;
            }
        });
    }

    // FLASH SALE COUNTDOWN
    @if(isset($flashProducts) && $flashProducts->isNotEmpty())
    (function() {
        var flashEndTime = new Date("{{ $flashProducts->first()->end_time }}").getTime();

        function updateFlashCountdown() {
            var now = new Date().getTime();
            var distance = flashEndTime - now;

            if (distance < 0) {
                document.getElementById('flashCountdown').innerHTML =
                    '<div style="color: #fff; font-weight: 600; text-align:center; width:100%; padding:18px; background:rgba(255,255,255,0.08); border-radius:6px; border:1px solid rgba(255,255,255,0.15);">' +
                    '<i class="fas fa-exclamation-triangle"></i> Flash Sale Telah Berakhir' +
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