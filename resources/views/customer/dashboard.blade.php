@extends('layouts.customer')

@section('title', 'Selamat Datang - Sensasi Coffe')
@section('body_class', 'home-mobile-body')

@push('styles')
<style>
    /* Fullscreen mobile fit - strict zero scroll */
    html, body.home-mobile-body {
        height: 100%;
        height: 100dvh;
        max-height: 100dvh;
        overflow: hidden !important;
        margin: 0;
        padding: 0;
    }

    body.home-mobile-body .app-shell {
        height: 100dvh;
        max-height: 100dvh;
        overflow: hidden;
    }

    body.home-mobile-body main {
        height: calc(100dvh - 110px); /* 52px navbar + 58px bottom nav */
        max-height: calc(100dvh - 110px);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        padding-bottom: 0;
    }

    /* Ambient background */
    .home-screen {
        height: 100%;
        width: 100%;
        padding: 0.6rem 1rem 0.4rem;
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
    }

    .home-screen::before {
        content: '';
        position: absolute;
        top: -10%;
        left: 50%;
        transform: translateX(-50%);
        width: 260px;
        height: 160px;
        background: radial-gradient(ellipse at center, rgba(92,13,12, 0.18) 0%, transparent 70%);
        pointer-events: none;
        z-index: 0;
    }

    /* Top Greeting Header */
    .home-header {
        position: relative;
        z-index: 1;
        text-align: center;
        flex-shrink: 0;
        padding: 0.1rem 0 0.3rem;
    }

    .table-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: rgba(92,13,12, 0.12);
        border: 1px solid rgba(92,13,12, 0.3);
        color: var(--primary-light);
        font-size: 0.7rem;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 50px;
        margin-bottom: 0.2rem;
    }

    .home-title {
        font-size: clamp(1.1rem, 4vw, 1.3rem);
        font-weight: 800;
        line-height: 1.2;
        color: #FFFFFF;
        margin-bottom: 2px;
    }

    .home-title span {
        background: linear-gradient(135deg, #FFE3DD 0%, #5C0D0C 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .home-subtitle {
        font-size: clamp(0.68rem, 2.5vw, 0.76rem);
        color: var(--text-muted);
        line-height: 1.3;
    }

    /* Category Cards Stack */
    .cards-stack {
        position: relative;
        z-index: 1;
        display: flex;
        flex-direction: column;
        gap: 0.55rem;
        flex: 1;
        min-height: 0;
        margin: 0.2rem 0;
    }

    /* Choice Card — compact for mobile */
    .choice-card {
        flex: 1;
        min-height: 0;
        max-height: 130px;
        text-decoration: none;
        color: inherit;
        border-radius: 16px;
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        padding: 0.7rem 0.9rem;
        gap: 0.75rem;
        box-sizing: border-box;
        transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.2s;
        cursor: pointer;
    }

    .choice-card:active {
        transform: scale(0.975);
    }

    /* Food Card Theme */
    .choice-card.food-card {
        background: linear-gradient(135deg, #A31A06 0%, #8F1805 100%);
        border: 1.5px solid rgba(92,13,12, 0.45);
        box-shadow: 0 6px 20px rgba(92, 13, 12, 0.2);
    }

    .choice-card.food-card::after {
        content: '';
        position: absolute;
        top: -30%;
        right: -5%;
        width: 110px;
        height: 110px;
        background: radial-gradient(circle, rgba(92,13,12, 0.22) 0%, transparent 70%);
        pointer-events: none;
    }

    /* Drink Card Theme */
    .choice-card.drink-card {
        background: linear-gradient(135deg, #101828 0%, #0D1520 100%);
        border: 1.5px solid rgba(59, 130, 246, 0.35);
        box-shadow: 0 6px 20px rgba(59, 130, 246, 0.1);
    }

    .choice-card.drink-card::after {
        content: '';
        position: absolute;
        top: -30%;
        right: -5%;
        width: 110px;
        height: 110px;
        background: radial-gradient(circle, rgba(59, 130, 246, 0.18) 0%, transparent 70%);
        pointer-events: none;
    }

    /* Card Icon Area */
    .card-icon-wrap {
        width: clamp(50px, 14vw, 64px);
        height: clamp(50px, 14vw, 64px);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: clamp(1.4rem, 5vw, 1.8rem);
        flex-shrink: 0;
        box-shadow: inset 0 2px 6px rgba(255,255,255,0.06), 0 6px 14px rgba(0,0,0,0.3);
    }

    .choice-card.food-card .card-icon-wrap {
        background: linear-gradient(135deg, rgba(92,13,12, 0.3) 0%, rgba(92, 13, 12, 0.2) 100%);
        border: 1px solid rgba(92,13,12, 0.4);
        color: #FFE3DD;
    }

    .choice-card.drink-card .card-icon-wrap {
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.25) 0%, rgba(147, 51, 234, 0.15) 100%);
        border: 1px solid rgba(59, 130, 246, 0.35);
        color: #93c5fd;
    }

    /* Card Details */
    .card-content {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 2px;
    }

    .card-top-meta {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .badge-category {
        font-size: 0.62rem;
        font-weight: 800;
        letter-spacing: 0.4px;
        text-transform: uppercase;
        padding: 2px 6px;
        border-radius: 4px;
    }

    .food-card .badge-category { background: rgba(92,13,12, 0.2); color: #FFE3DD; }
    .drink-card .badge-category { background: rgba(59, 130, 246, 0.2); color: #60a5fa; }

    .badge-count { font-size: 0.65rem; color: var(--text-muted); }

    .card-heading {
        font-size: clamp(1rem, 3.5vw, 1.2rem);
        font-weight: 800;
        color: #FFFFFF;
        line-height: 1.15;
    }

    .card-description {
        font-size: clamp(0.66rem, 2.2vw, 0.74rem);
        color: var(--text-muted);
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Action Pill */
    .card-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        margin-top: 3px;
        font-size: 0.7rem;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 50px;
        width: fit-content;
    }

    .food-card .card-action-btn { background: var(--primary); color: #fff; }
    .drink-card .card-action-btn { background: #3b82f6; color: #FFFFFF; }

    /* Bottom Info & Navigation */
    .home-bottom-bar {
        position: relative;
        z-index: 1;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 0.3rem;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
        font-size: 0.68rem;
        color: var(--text-muted);
    }

    .bottom-features {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .bottom-feat-item {
        display: flex;
        align-items: center;
        gap: 3px;
    }

    .bottom-feat-item i {
        color: var(--primary-light);
        font-size: 0.62rem;
    }

    .admin-link {
        color: var(--text-muted);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 0.68rem;
        padding: 2px 7px;
        border-radius: 5px;
        background: rgba(255, 255, 255, 0.04);
    }
    .admin-link:hover { color: var(--primary-light); }
</style>
@endpush

@section('content')
<div class="home-screen">
    <!-- Top Greeting Header -->
    <header class="home-header">
        <div class="table-pill">
            @if(session('table_number'))
                <i class="fas fa-chair"></i> Meja {{ session('table_number') }} &bull; Sensasi Coffe
            @else
                <i class="fas fa-mug-hot"></i> Selamat Datang di Sensasi Coffe
            @endif
        </div>
        <h1 class="home-title">
            Mau Pesan Apa <span>Hari Ini?</span>
        </h1>
        <p class="home-subtitle">
            Pesan langsung dari meja tanpa perlu mengantri
        </p>
    </header>

    <!-- The 2 Full Viewport Category Choice Cards -->
    <div class="cards-stack">
        <!-- Card 1: Makanan -->
        <a href="{{ route('customer.menu', 'food') }}" class="choice-card food-card" id="btn-makanan">
            <div class="card-icon-wrap">
                <i class="fas fa-utensils"></i>
            </div>
            <div class="card-content">
                <div class="card-top-meta">
                    <span class="badge-category">Kategori</span>
                    <span class="badge-count">{{ $foodCount ?? '12' }} Menu Tersedia</span>
                </div>
                <div class="card-heading">Makanan</div>
                <p class="card-description">
                    Aneka Nasi, Mie, Ayam, Snack gurih, Pasta &amp; Dessert lezat
                </p>
                <div class="card-action-btn">
                    <span>Pilih Makanan</span>
                    <i class="fas fa-arrow-right" style="font-size:0.6rem"></i>
                </div>
            </div>
        </a>

        <!-- Card 2: Minuman -->
        <a href="{{ route('customer.menu', 'drink') }}" class="choice-card drink-card" id="btn-minuman">
            <div class="card-icon-wrap">
                <i class="fas fa-mug-hot"></i>
            </div>
            <div class="card-content">
                <div class="card-top-meta">
                    <span class="badge-category">Kategori</span>
                    <span class="badge-count">{{ $drinkCount ?? '9' }} Menu Tersedia</span>
                </div>
                <div class="card-heading">Minuman</div>
                <p class="card-description">
                    Kopi Espresso, Kopi Susu Aren, Teh, Mocktail &amp; Jus Segar
                </p>
                <div class="card-action-btn">
                    <span>Pilih Minuman</span>
                    <i class="fas fa-arrow-right" style="font-size:0.6rem"></i>
                </div>
            </div>
        </a>
    </div>

    <!-- Bottom Info Bar -->
    <footer class="home-bottom-bar">
        <div class="bottom-features">
            <div class="bottom-feat-item">
                <i class="fas fa-bolt"></i>
                <span>Cepat</span>
            </div>
            <span>•</span>
            <div class="bottom-feat-item">
                <i class="fas fa-qrcode"></i>
                <span>QRIS &amp; Tunai</span>
            </div>
            <span>•</span>
            <div class="bottom-feat-item">
                <i class="fas fa-concierge-bell"></i>
                <span>Diantar ke Meja</span>
            </div>
        </div>

        <a href="{{ route('admin.login') }}" class="admin-link" title="Akses Admin / Kasir">
            <i class="fas fa-lock"></i> Kasir
        </a>
    </footer>
</div>
@endsection
