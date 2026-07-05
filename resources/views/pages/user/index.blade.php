@extends('layouts.user.main')

@section('content')

<style>

/* ============================================
   FLASH SALE SECTION - BESAR & MENONJOL
============================================ */
.flash-sale-section {
    background: linear-gradient(135deg, #0f0f1a 0%, #1a1a2e 30%, #2d1b69 60%, #ee5a24 100%);
    padding: 100px 0;
    margin: 50px 0;
    border-radius: 40px;
    position: relative;
    overflow: hidden;
    min-height: 500px;
}

.flash-sale-section::before {
    content: '';
    position: absolute;
    top: -40%;
    right: -15%;
    width: 700px;
    height: 700px;
    background: radial-gradient(circle, rgba(255, 107, 107, 0.2) 0%, transparent 70%);
    border-radius: 50%;
    animation: heroGlow 6s ease-in-out infinite alternate;
}

.flash-sale-section::after {
    content: '';
    position: absolute;
    bottom: -30%;
    left: -10%;
    width: 500px;
    height: 500px;
    background: radial-gradient(circle, rgba(245, 166, 35, 0.15) 0%, transparent 70%);
    border-radius: 50%;
    animation: heroGlow 8s ease-in-out infinite alternate-reverse;
}

.flash-sale-header {
    text-align: center;
    margin-bottom: 50px;
    position: relative;
    z-index: 2;
}

.flash-sale-header .flash-badge {
    display: inline-block;
    background: linear-gradient(135deg, #ff6b6b, #ee5a24);
    color: #fff;
    padding: 18px 60px;
    border-radius: 60px;
    font-size: 2rem;
    font-weight: 900;
    letter-spacing: 5px;
    text-transform: uppercase;
    animation: pulseFlash 1.5s ease-in-out infinite;
    box-shadow: 0 10px 50px rgba(238, 90, 36, 0.5);
}

.flash-sale-header .flash-badge i {
    margin-right: 15px;
}

.flash-sale-header h2 {
    color: #fff;
    font-size: 4rem;
    font-weight: 900;
    margin-top: 25px;
    text-shadow: 0 4px 30px rgba(0,0,0,0.3);
}

.flash-sale-header h2 span {
    background: linear-gradient(135deg, #ffd700, #f5a623);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.flash-sale-header p {
    color: rgba(255,255,255,0.7);
    font-size: 1.4rem;
    margin-top: 10px;
}

/* Flash Sale Timer - LEBIH BESAR */
.flash-timer {
    display: flex;
    justify-content: center;
    gap: 35px;
    margin: 40px 0 60px;
    position: relative;
    z-index: 2;
}

.flash-timer .time-box {
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(10px);
    border: 2px solid rgba(255,255,255,0.1);
    padding: 25px 45px;
    border-radius: 25px;
    text-align: center;
    min-width: 130px;
    transition: all 0.3s ease;
}

.flash-timer .time-box:hover {
    background: rgba(255,255,255,0.15);
    transform: translateY(-8px);
    border-color: rgba(245, 166, 35, 0.4);
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
}

.flash-timer .time-box .number {
    font-size: 4.5rem;
    font-weight: 900;
    color: #fff;
    display: block;
    line-height: 1;
    text-shadow: 0 4px 20px rgba(0,0,0,0.3);
}

.flash-timer .time-box .label {
    font-size: 1rem;
    color: rgba(255,255,255,0.5);
    text-transform: uppercase;
    letter-spacing: 3px;
    margin-top: 10px;
}

.flash-timer .time-box .number.days { color: #ffd700; }
.flash-timer .time-box .number.hours { color: #f5a623; }
.flash-timer .time-box .number.minutes { color: #2ecc71; }
.flash-timer .time-box .number.seconds { 
    color: #ff6b6b;
    animation: pulseNumber 1s ease-in-out infinite;
}

@keyframes pulseNumber {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

/* Flash Sale Products Grid - LEBIH BESAR */
.flash-product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 35px;
    position: relative;
    z-index: 2;
}

.flash-product-card {
    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 25px;
    padding: 30px;
    text-align: center;
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
}

.flash-product-card::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255, 107, 107, 0.05) 0%, transparent 70%);
    opacity: 0;
    transition: opacity 0.4s ease;
}

.flash-product-card:hover {
    transform: translateY(-12px);
    border-color: rgba(245, 166, 35, 0.3);
    background: rgba(255,255,255,0.1);
    box-shadow: 0 30px 80px rgba(0,0,0,0.3);
}

.flash-product-card:hover::before {
    opacity: 1;
}

.flash-product-card .flash-card-image {
    height: 220px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 15px;
    position: relative;
}

.flash-product-card .flash-card-image img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
    transition: transform 0.4s ease;
}

.flash-product-card:hover .flash-card-image img {
    transform: scale(1.08);
}

.flash-product-card .flash-card-image .stock-badge {
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    background: rgba(46, 204, 113, 0.95);
    color: #fff;
    padding: 6px 25px;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 700;
    white-space: nowrap;
    letter-spacing: 0.5px;
}

.flash-product-card .flash-card-image .stock-badge i {
    margin-right: 5px;
}

.flash-product-card .flash-card-name {
    color: #fff;
    font-weight: 700;
    font-size: 1.2rem;
    margin-bottom: 10px;
}

.flash-product-card .flash-card-prices {
    display: flex;
    justify-content: center;
    align-items: baseline;
    gap: 15px;
    margin-bottom: 20px;
}

.flash-product-card .flash-card-prices .original {
    color: rgba(255,255,255,0.3);
    text-decoration: line-through;
    font-size: 1rem;
}

.flash-product-card .flash-card-prices .discount {
    color: #2ecc71;
    font-size: 2rem;
    font-weight: 900;
    text-shadow: 0 2px 20px rgba(46, 204, 113, 0.3);
}

.flash-product-card .flash-actions {
    display: flex;
    gap: 12px;
}

.flash-product-card .btn-flash-buy {
    flex: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 16px 25px;
    background: linear-gradient(135deg, #ff6b6b, #ee5a24);
    color: #fff;
    border: none;
    border-radius: 60px;
    font-weight: 700;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    box-shadow: 0 6px 30px rgba(238, 90, 36, 0.3);
}

.flash-product-card .btn-flash-buy:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 40px rgba(238, 90, 36, 0.5);
    color: #fff;
    text-decoration: none;
}

.flash-product-card .btn-flash-detail {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 16px 20px;
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 60px;
    color: rgba(255,255,255,0.6);
    transition: all 0.3s ease;
    text-decoration: none;
    width: 60px;
}

.flash-product-card .btn-flash-detail:hover {
    background: rgba(255,255,255,0.15);
    color: #fff;
    text-decoration: none;
    transform: translateX(3px);
}

/* Flash Sale Empty */
.flash-empty {
    text-align: center;
    padding: 80px 0;
    color: rgba(255,255,255,0.5);
    position: relative;
    z-index: 2;
}

.flash-empty i {
    font-size: 5rem;
    margin-bottom: 20px;
    opacity: 0.3;
}

.flash-empty h4 {
    color: rgba(255,255,255,0.6);
    font-size: 1.8rem;
}

.flash-empty p {
    font-size: 1.1rem;
}

/* ----- RESPONSIVE FLASH SALE ----- */
@media (max-width: 992px) {
    .flash-sale-section {
        padding: 60px 0;
        border-radius: 25px;
    }
    .flash-sale-header .flash-badge {
        font-size: 1.4rem;
        padding: 14px 35px;
    }
    .flash-sale-header h2 {
        font-size: 2.8rem;
    }
    .flash-timer {
        gap: 20px;
    }
    .flash-timer .time-box {
        padding: 18px 25px;
        min-width: 90px;
    }
    .flash-timer .time-box .number {
        font-size: 3rem;
    }
    .flash-product-grid {
        grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
        gap: 25px;
    }
}

@media (max-width: 576px) {
    .flash-sale-section {
        border-radius: 16px;
        padding: 40px 15px;
        margin: 20px 0;
    }
    .flash-sale-header .flash-badge {
        font-size: 1rem;
        padding: 10px 20px;
        letter-spacing: 2px;
    }
    .flash-sale-header h2 {
        font-size: 1.8rem;
        margin-top: 15px;
    }
    .flash-sale-header p {
        font-size: 0.9rem;
    }
    .flash-timer {
        gap: 10px;
        flex-wrap: wrap;
    }
    .flash-timer .time-box {
        padding: 12px 18px;
        min-width: 60px;
        border-radius: 15px;
    }
    .flash-timer .time-box .number {
        font-size: 1.8rem;
    }
    .flash-timer .time-box .label {
        font-size: 0.5rem;
        letter-spacing: 1px;
    }
    .flash-product-grid {
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }
    .flash-product-card {
        padding: 18px;
        border-radius: 18px;
    }
    .flash-product-card .flash-card-image {
        height: 130px;
    }
    .flash-product-card .flash-card-prices .discount {
        font-size: 1.3rem;
    }
    .flash-product-card .flash-card-name {
        font-size: 0.9rem;
    }
    .flash-product-card .btn-flash-buy {
        font-size: 0.7rem;
        padding: 12px 15px;
    }
    .flash-product-card .btn-flash-detail {
        width: 45px;
        padding: 12px 15px;
    }
    .flash-empty i {
        font-size: 3rem;
    }
    .flash-empty h4 {
        font-size: 1.2rem;
    }
}

</style>
<style>
    /* ============================================
       PREMIUM COLORFUL STYLES
    ============================================ */

    /* ----- HERO SECTION ----- */
    .premium-hero {
        position: relative;
        min-height: 90vh;
        background: linear-gradient(135deg, #0f0f1a 0%, #1a1a2e 30%, #2d1b69 60%, #0f3460 100%);
        display: flex;
        align-items: center;
        overflow: hidden;
        padding: 80px 0;
    }

    .premium-hero::before {
        content: '';
        position: absolute;
        top: -30%;
        right: -10%;
        width: 700px;
        height: 700px;
        background: radial-gradient(circle, rgba(245, 166, 35, 0.15) 0%, transparent 70%);
        border-radius: 50%;
        animation: heroGlow 8s ease-in-out infinite alternate;
    }

    .premium-hero::after {
        content: '';
        position: absolute;
        bottom: -20%;
        left: -10%;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(46, 204, 113, 0.08) 0%, transparent 70%);
        border-radius: 50%;
        animation: heroGlow 10s ease-in-out infinite alternate-reverse;
    }

    @keyframes heroGlow {
        0% { transform: translate(0, 0) scale(1); }
        100% { transform: translate(50px, 50px) scale(1.2); }
    }

    .hero-content {
        position: relative;
        z-index: 2;
    }

    .hero-badge {
        display: inline-block;
        background: linear-gradient(135deg, rgba(46, 204, 113, 0.2), rgba(46, 204, 113, 0.05));
        color: #2ecc71;
        padding: 8px 24px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 600;
        letter-spacing: 1px;
        text-transform: uppercase;
        border: 1px solid rgba(46, 204, 113, 0.3);
        margin-bottom: 20px;
        animation: fadeInUp 0.8s ease;
        backdrop-filter: blur(10px);
    }

    .hero-badge i {
        margin-right: 8px;
        animation: pulseIcon 2s ease-in-out infinite;
    }

    @keyframes pulseIcon {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.2); }
    }

    .hero-title {
        font-size: 4rem;
        font-weight: 800;
        color: #ffffff;
        line-height: 1.1;
        margin-bottom: 20px;
        animation: fadeInUp 1s ease;
    }

    .hero-title .highlight {
        background: linear-gradient(135deg, #f5a623, #ff6b6b, #f5a623);
        background-size: 200% 200%;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        animation: gradientMove 3s ease-in-out infinite;
    }

    @keyframes gradientMove {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .hero-subtitle {
        font-size: 1.2rem;
        color: rgba(255,255,255,0.7);
        line-height: 1.8;
        max-width: 500px;
        margin-bottom: 30px;
        animation: fadeInUp 1.2s ease;
    }

    .hero-buttons {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        animation: fadeInUp 1.4s ease;
    }

    .btn-hero-primary {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        padding: 16px 40px;
        background: linear-gradient(135deg, #f5a623, #ff6b6b);
        color: #ffffff;
        border: none;
        border-radius: 50px;
        font-size: 1rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        box-shadow: 0 8px 30px rgba(245, 166, 35, 0.3);
    }

    .btn-hero-primary:hover {
        transform: translateY(-3px) scale(1.02);
        box-shadow: 0 12px 40px rgba(245, 166, 35, 0.5);
        color: #ffffff;
        text-decoration: none;
    }

    .btn-hero-secondary {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        padding: 16px 40px;
        background: rgba(255,255,255,0.08);
        color: #ffffff;
        border: 2px solid rgba(255,255,255,0.2);
        border-radius: 50px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        backdrop-filter: blur(10px);
    }

    .btn-hero-secondary:hover {
        background: rgba(255,255,255,0.15);
        border-color: #f5a623;
        color: #ffffff;
        text-decoration: none;
        transform: translateY(-3px);
    }

    .hero-image-wrapper {
        position: relative;
        z-index: 2;
        animation: floatImage 6s ease-in-out infinite;
    }

    @keyframes floatImage {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-20px); }
    }

    .hero-image-wrapper img {
        width: 100%;
        max-width: 600px;
        filter: drop-shadow(0 30px 60px rgba(0,0,0,0.5));
    }

    .floating-element {
        position: absolute;
        border-radius: 50%;
        animation: floatElement 8s ease-in-out infinite;
    }

    .floating-element.e1 {
        width: 100px;
        height: 100px;
        background: rgba(245, 166, 35, 0.1);
        top: 20%;
        right: 5%;
        border: 1px solid rgba(245, 166, 35, 0.1);
    }

    .floating-element.e2 {
        width: 60px;
        height: 60px;
        background: rgba(46, 204, 113, 0.08);
        bottom: 30%;
        left: 5%;
        border: 1px solid rgba(46, 204, 113, 0.1);
        animation-delay: 2s;
    }

    @keyframes floatElement {
        0%, 100% { transform: translate(0, 0) scale(1); }
        25% { transform: translate(20px, -30px) scale(1.1); }
        50% { transform: translate(-10px, -50px) scale(0.9); }
        75% { transform: translate(30px, -20px) scale(1.05); }
    }

    .hero-stats {
        display: flex;
        gap: 50px;
        margin-top: 40px;
        padding-top: 30px;
        border-top: 1px solid rgba(255,255,255,0.08);
        animation: fadeInUp 1.6s ease;
    }

    .hero-stats .stat-item {
        text-align: center;
    }

    .hero-stats .stat-number {
        font-size: 2.2rem;
        font-weight: 800;
        background: linear-gradient(135deg, #f5a623, #ff6b6b);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        display: block;
    }

    .hero-stats .stat-label {
        font-size: 0.8rem;
        color: rgba(255,255,255,0.4);
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* ----- SECTION TITLE ----- */
    .section-title-premium {
        text-align: center;
        margin-bottom: 50px;
    }

    .section-title-premium .subtitle {
        display: inline-block;
        background: linear-gradient(135deg, rgba(245, 166, 35, 0.15), rgba(255, 107, 107, 0.1));
        color: #f5a623;
        padding: 6px 24px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-bottom: 10px;
        border: 1px solid rgba(245, 166, 35, 0.2);
    }

    .section-title-premium h2 {
        font-size: 2.8rem;
        font-weight: 800;
        color: #1a1a2e;
        margin-bottom: 10px;
    }

    .section-title-premium h2 .highlight {
        background: linear-gradient(135deg, #f5a623, #ff6b6b);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .section-title-premium p {
        color: #6c757d;
        max-width: 500px;
        margin: 0 auto;
        font-size: 1rem;
    }

    /* ----- PRODUCT CARDS ----- */
    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
        gap: 30px;
    }

    .product-card-premium {
        background: #ffffff;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(0,0,0,0.06);
        transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        position: relative;
        border: 1px solid rgba(0,0,0,0.04);
    }

    .product-card-premium:hover {
        transform: translateY(-12px);
        box-shadow: 0 25px 60px rgba(0,0,0,0.15);
        border-color: rgba(245, 166, 35, 0.3);
    }

    .product-card-premium .card-image {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        padding: 30px;
        height: 250px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .product-card-premium .card-image img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        transition: transform 0.6s ease;
    }

    .product-card-premium:hover .card-image img {
        transform: scale(1.08);
    }

    .product-card-premium .flash-tag {
        position: absolute;
        top: 15px;
        left: 15px;
        background: linear-gradient(135deg, #ff6b6b, #ee5a24);
        color: #fff;
        padding: 6px 18px;
        border-radius: 50px;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.5px;
        animation: pulseFlash 2s ease-in-out infinite;
        box-shadow: 0 4px 15px rgba(238, 90, 36, 0.4);
    }

    @keyframes pulseFlash {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    .product-card-premium .discount-tag {
        position: absolute;
        top: 15px;
        right: 15px;
        background: linear-gradient(135deg, #ffd700, #f5a623);
        color: #1a1a2e;
        padding: 6px 18px;
        border-radius: 50px;
        font-size: 0.7rem;
        font-weight: 800;
        box-shadow: 0 4px 15px rgba(245, 166, 35, 0.4);
    }

    .product-card-premium .card-body {
        padding: 25px;
        background: #ffffff;
    }

    .product-card-premium .card-body .product-category {
        font-size: 0.7rem;
        color: #f5a623;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 600;
        background: rgba(245, 166, 35, 0.08);
        padding: 2px 14px;
        border-radius: 50px;
        display: inline-block;
    }

    .product-card-premium .card-body .product-name {
        font-size: 1.15rem;
        font-weight: 700;
        color: #1a1a2e;
        margin: 8px 0 5px;
    }

    .product-card-premium .card-body .price-wrapper {
        display: flex;
        align-items: baseline;
        gap: 12px;
        margin: 12px 0;
    }

    .product-card-premium .card-body .price-wrapper .original {
        font-size: 0.85rem;
        color: #adb5bd;
        text-decoration: line-through;
    }

    .product-card-premium .card-body .price-wrapper .discount {
        font-size: 1.5rem;
        font-weight: 800;
        background: linear-gradient(135deg, #2ecc71, #27ae60);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .product-card-premium .card-body .price-wrapper .normal {
        font-size: 1.5rem;
        font-weight: 800;
        color: #1a1a2e;
    }

    .product-card-premium .card-actions {
        display: flex;
        gap: 10px;
        margin-top: 15px;
    }

    .product-card-premium .card-actions .btn-buy {
        flex: 1;
        padding: 12px 20px;
        background: linear-gradient(135deg, #1a1a2e, #2d1b69);
        color: #fff;
        border: none;
        border-radius: 14px;
        font-weight: 600;
        font-size: 0.85rem;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
        text-decoration: none;
    }

    .product-card-premium .card-actions .btn-buy:hover {
        background: linear-gradient(135deg, #f5a623, #ff6b6b);
        transform: translateY(-2px);
        color: #fff;
        text-decoration: none;
        box-shadow: 0 8px 25px rgba(245, 166, 35, 0.3);
    }

    .product-card-premium .card-actions .btn-detail {
        padding: 12px 18px;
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

    .product-card-premium .card-actions .btn-detail:hover {
        background: linear-gradient(135deg, #f5a623, #ff6b6b);
        color: #ffffff;
        text-decoration: none;
        transform: translateX(3px);
    }

    /* ============================================
       FLASH SALE SECTION
    ============================================ */
    .flash-sale-section {
        background: linear-gradient(135deg, #0f0f1a 0%, #1a1a2e 30%, #2d1b69 60%, #ee5a24 100%);
        padding: 80px 0;
        margin: 40px 0;
        border-radius: 30px;
        position: relative;
        overflow: hidden;
    }

    .flash-sale-section::before {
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

    .flash-sale-section::after {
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

    .flash-sale-header {
        text-align: center;
        margin-bottom: 40px;
        position: relative;
        z-index: 2;
    }

    .flash-sale-header .flash-badge {
        display: inline-block;
        background: linear-gradient(135deg, #ff6b6b, #ee5a24);
        color: #fff;
        padding: 12px 40px;
        border-radius: 50px;
        font-size: 1.4rem;
        font-weight: 800;
        letter-spacing: 3px;
        text-transform: uppercase;
        animation: pulseFlash 1.5s ease-in-out infinite;
        box-shadow: 0 8px 30px rgba(238, 90, 36, 0.4);
    }

    .flash-sale-header .flash-badge i {
        margin-right: 12px;
    }

    .flash-sale-header h2 {
        color: #fff;
        font-size: 3rem;
        font-weight: 800;
        margin-top: 20px;
    }

    .flash-sale-header h2 span {
        background: linear-gradient(135deg, #ffd700, #f5a623);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .flash-sale-header p {
        color: rgba(255,255,255,0.6);
        font-size: 1.2rem;
    }

    .flash-timer {
        display: flex;
        justify-content: center;
        gap: 25px;
        margin: 30px 0 50px;
        position: relative;
        z-index: 2;
    }

    .flash-timer .time-box {
        background: rgba(255,255,255,0.08);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.1);
        padding: 20px 35px;
        border-radius: 20px;
        text-align: center;
        min-width: 100px;
        transition: all 0.3s ease;
    }

    .flash-timer .time-box:hover {
        background: rgba(255,255,255,0.15);
        transform: translateY(-5px);
        border-color: rgba(245, 166, 35, 0.3);
    }

    .flash-timer .time-box .number {
        font-size: 3.5rem;
        font-weight: 800;
        color: #fff;
        display: block;
        line-height: 1;
    }

    .flash-timer .time-box .label {
        font-size: 0.8rem;
        color: rgba(255,255,255,0.4);
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-top: 8px;
    }

    .flash-timer .time-box .number.days { color: #ffd700; }
    .flash-timer .time-box .number.hours { color: #f5a623; }
    .flash-timer .time-box .number.minutes { color: #2ecc71; }
    .flash-timer .time-box .number.seconds { color: #ff6b6b; }

    .flash-product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 30px;
        position: relative;
        z-index: 2;
    }

    .flash-product-card {
        background: rgba(255,255,255,0.06);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 20px;
        padding: 25px;
        text-align: center;
        transition: all 0.4s ease;
        position: relative;
        overflow: hidden;
    }

    .flash-product-card:hover {
        transform: translateY(-10px);
        border-color: rgba(245, 166, 35, 0.3);
        background: rgba(255,255,255,0.1);
        box-shadow: 0 20px 50px rgba(0,0,0,0.2);
    }

    .flash-product-card .flash-card-image {
        height: 200px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 15px;
        position: relative;
    }

    .flash-product-card .flash-card-image img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        transition: transform 0.4s ease;
    }

    .flash-product-card:hover .flash-card-image img {
        transform: scale(1.08);
    }

    .flash-product-card .flash-card-image .stock-badge {
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(46, 204, 113, 0.9);
        color: #fff;
        padding: 4px 20px;
        border-radius: 50px;
        font-size: 0.7rem;
        font-weight: 600;
        white-space: nowrap;
    }

    .flash-product-card .flash-card-name {
        color: #fff;
        font-weight: 700;
        font-size: 1.1rem;
        margin-bottom: 10px;
    }

    .flash-product-card .flash-card-prices {
        display: flex;
        justify-content: center;
        align-items: baseline;
        gap: 15px;
        margin-bottom: 18px;
    }

    .flash-product-card .flash-card-prices .original {
        color: rgba(255,255,255,0.3);
        text-decoration: line-through;
        font-size: 0.9rem;
    }

    .flash-product-card .flash-card-prices .discount {
        color: #2ecc71;
        font-size: 1.8rem;
        font-weight: 800;
    }

    .flash-product-card .flash-actions {
        display: flex;
        gap: 10px;
    }

    .flash-product-card .btn-flash-buy {
        flex: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 14px 20px;
        background: linear-gradient(135deg, #ff6b6b, #ee5a24);
        color: #fff;
        border: none;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .flash-product-card .btn-flash-buy:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(238, 90, 36, 0.4);
        color: #fff;
        text-decoration: none;
    }

    .flash-product-card .btn-flash-detail {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 14px 18px;
        background: rgba(255,255,255,0.08);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 50px;
        color: rgba(255,255,255,0.6);
        transition: all 0.3s ease;
        text-decoration: none;
        width: 55px;
    }

    .flash-product-card .btn-flash-detail:hover {
        background: rgba(255,255,255,0.15);
        color: #fff;
        text-decoration: none;
        transform: translateX(3px);
    }

    .flash-empty {
        text-align: center;
        padding: 60px 0;
        color: rgba(255,255,255,0.5);
        position: relative;
        z-index: 2;
    }

    .flash-empty i {
        font-size: 4rem;
        margin-bottom: 20px;
        opacity: 0.3;
    }

    .flash-empty h4 {
        color: rgba(255,255,255,0.6);
        font-size: 1.5rem;
    }

    /* ----- FEATURES BANNER ----- */
    .features-banner {
        background: linear-gradient(135deg, #1a1a2e 0%, #2d1b69 50%, #0f3460 100%);
        border-radius: 30px;
        padding: 60px 40px;
        margin: 60px 0;
        position: relative;
        overflow: hidden;
    }

    .features-banner::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(245, 166, 35, 0.08) 0%, transparent 70%);
        border-radius: 50%;
        animation: heroGlow 6s ease-in-out infinite alternate;
    }

    .features-banner .feature-item {
        text-align: center;
        color: #fff;
        position: relative;
        z-index: 2;
    }

    .features-banner .feature-item .icon-wrapper {
        width: 70px;
        height: 70px;
        margin: 0 auto 15px;
        background: linear-gradient(135deg, rgba(245, 166, 35, 0.15), rgba(255, 107, 107, 0.1));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(245, 166, 35, 0.15);
        transition: all 0.3s ease;
    }

    .features-banner .feature-item:hover .icon-wrapper {
        background: linear-gradient(135deg, rgba(245, 166, 35, 0.3), rgba(255, 107, 107, 0.2));
        transform: scale(1.1);
        border-color: rgba(245, 166, 35, 0.3);
    }

    .features-banner .feature-item .icon-wrapper i {
        font-size: 1.8rem;
        color: #f5a623;
    }

    .features-banner .feature-item h5 {
        font-weight: 700;
        margin-bottom: 5px;
        font-size: 1rem;
    }

    .features-banner .feature-item p {
        color: rgba(255,255,255,0.5);
        font-size: 0.85rem;
        margin: 0;
    }

    /* ----- RESPONSIVE ----- */
    @media (max-width: 992px) {
        .hero-title { font-size: 2.8rem; }
        .hero-image-wrapper img { max-width: 400px; }
        .hero-stats { gap: 30px; }
        .product-grid { grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 20px; }
        .flash-product-grid { grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px; }
        .flash-sale-header h2 { font-size: 2.2rem; }
        .flash-timer .time-box { padding: 15px 20px; min-width: 70px; }
        .flash-timer .time-box .number { font-size: 2.5rem; }
        .features-banner { padding: 40px 20px; }
        .features-banner .feature-item { margin-bottom: 30px; }
        .section-title-premium h2 { font-size: 2.2rem; }
    }

    @media (max-width: 576px) {
        .hero-title { font-size: 2rem; }
        .hero-subtitle { font-size: 1rem; }
        .hero-buttons { flex-direction: column; width: 100%; }
        .hero-buttons .btn-hero-primary,
        .hero-buttons .btn-hero-secondary { width: 100%; justify-content: center; }
        .hero-image-wrapper img { max-width: 280px; }
        .hero-stats { flex-wrap: wrap; justify-content: center; gap: 20px; }
        .hero-stats .stat-number { font-size: 1.5rem; }
        .section-title-premium h2 { font-size: 1.6rem; }
        .product-grid { grid-template-columns: 1fr 1fr; gap: 12px; }
        .product-card-premium .card-body { padding: 15px; }
        .product-card-premium .card-body .price-wrapper .discount,
        .product-card-premium .card-body .price-wrapper .normal { font-size: 1.1rem; }
        .product-card-premium .card-actions .btn-buy { font-size: 0.7rem; padding: 10px 12px; }
        .product-card-premium .card-actions .btn-detail { padding: 10px 12px; }
        .flash-sale-section { border-radius: 16px; padding: 30px 15px; margin: 20px 0; }
        .flash-sale-header .flash-badge { font-size: 1rem; padding: 8px 20px; }
        .flash-sale-header h2 { font-size: 1.6rem; }
        .flash-sale-header p { font-size: 0.9rem; }
        .flash-timer { gap: 10px; flex-wrap: wrap; }
        .flash-timer .time-box { padding: 10px 15px; min-width: 55px; border-radius: 12px; }
        .flash-timer .time-box .number { font-size: 1.5rem; }
        .flash-timer .time-box .label { font-size: 0.5rem; }
        .flash-product-grid { grid-template-columns: 1fr 1fr; gap: 12px; }
        .flash-product-card { padding: 15px; border-radius: 14px; }
        .flash-product-card .flash-card-image { height: 120px; }
        .flash-product-card .flash-card-prices .discount { font-size: 1.2rem; }
        .flash-product-card .flash-card-name { font-size: 0.85rem; }
        .flash-product-card .btn-flash-buy { font-size: 0.7rem; padding: 10px 12px; }
        .flash-product-card .btn-flash-detail { width: 40px; padding: 10px; }
        .features-banner { padding: 30px 15px; border-radius: 16px; }
        .features-banner .feature-item .icon-wrapper { width: 50px; height: 50px; }
        .features-banner .feature-item .icon-wrapper i { font-size: 1.3rem; }
        .features-banner .feature-item h5 { font-size: 0.85rem; }
        .features-banner .feature-item p { font-size: 0.75rem; }
    }
</style>

<!-- ============================================
     SECTION 1: HERO
============================================ -->
<section class="premium-hero">
    <div class="floating-element e1"></div>
    <div class="floating-element e2"></div>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="hero-content">
                    <div class="hero-badge">
                        <i class="fas fa-bolt"></i> New Arrivals 2026
                    </div>
                    <h1 class="hero-title">
                        Nike New <br><span class="highlight">Collection!</span>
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
                            <i class="fas fa-play-circle"></i> Lihat Produk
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
                            <span class="stat-number">4.9⭐</span>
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
     SECTION 2: FLASH SALE (DITENGAH)
============================================ -->
<section class="flash-sale-section">
    <div class="container">
        <div class="flash-sale-header">
            <div class="flash-badge">
                <i class="fas fa-bolt"></i> FLASH SALE
            </div>
            <h2>Penawaran <span>Terbatas!</span></h2>
            <p>Jangan lewatkan diskon besar-besaran hanya hari ini!</p>
        </div>

        <div class="flash-timer" id="flashCountdown">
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
                                <i class="fas fa-bolt"></i> Beli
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
                <p style="color: rgba(255,255,255,0.3);">Pantau terus untuk penawaran menarik!</p>
            </div>
        @endif
    </div>
</section>

<!-- ============================================
     SECTION 3: PRODUCTS
============================================ -->
<section id="products" style="padding: 80px 0; background: #f8f9fa;">
    <div class="container">
        <div class="section-title-premium">
            <span class="subtitle"><i class="fas fa-fire"></i> Best Seller</span>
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
                            <span class="flash-tag"><i class="fas fa-bolt"></i> FLASH</span>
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
                                <i class="fas fa-shopping-bag"></i> Beli
                            </a>
                            <a class="btn-detail" href="{{ route('user.detail.product', $item->id) }}">
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center" style="padding: 60px 0;">
                    <i class="fas fa-box-open" style="font-size: 3rem; color: #dee2e6;"></i>
                    <h4 style="color: #6c757d; margin-top: 15px;">Belum Ada Produk</h4>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- ============================================
     SECTION 4: FEATURES BANNER
============================================ -->
<section style="padding-bottom: 80px; background: #f8f9fa;">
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
            confirmButtonColor: '#f5a623',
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

    // FLASH SALE COUNTDOWN
    @if(isset($flashProducts) && $flashProducts->isNotEmpty())
    (function() {
        var flashEndTime = new Date("{{ $flashProducts->first()->end_time }}").getTime();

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