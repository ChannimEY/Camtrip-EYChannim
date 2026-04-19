@extends('layouts.app')

@section('content')

<style>


    :root {
        --cream: #F5F0E8;
        --warm-white: #FDFAF4;
        --orange: #E8622A;
        --dark: #1A1A1A;
        --gray: #6B6B6B;
        --light-gray: #E8E3D8;
        --border: #DDD8CE;
    }

    body, .home-page {
        background-color: var(--warm-white);
        font-family: 'DM Sans', sans-serif;
        color: var(--dark);
    }

    .font-display { font-family: 'Playfair Display', serif; }

    /* ── HERO ── */
    .hero-section {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 3rem;
        align-items: center;
        padding: 5rem 0 4rem;
        max-width: 1200px;
        margin: 0 auto;
    }
    .hero-tag {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--light-gray);
        color: var(--gray);
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        padding: 6px 14px;
        border-radius: 50px;
        margin-bottom: 1.5rem;
    }
    .hero-tag span { width:6px; height:6px; background:var(--orange); border-radius:50%; display:inline-block; }
    .hero-title {
        font-family: 'Playfair Display', serif;
        font-size: clamp(2.8rem, 5vw, 4.2rem);
        font-weight: 900;
        line-height: 1.1;
        color: var(--dark);
        margin-bottom: 1.5rem;
    }
    .hero-title .accent { color: var(--orange); font-style: italic; }
    .hero-desc {
        color: var(--gray);
        font-size: 1.05rem;
        line-height: 1.75;
        max-width: 460px;
        margin-bottom: 2.5rem;
    }
    .hero-actions { display: flex; gap: 1rem; flex-wrap: wrap; }
    .btn-primary {
        background: var(--orange);
        color: #fff;
        padding: 14px 28px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.95rem;
        text-decoration: none;
        transition: background 0.2s, transform 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-primary:hover { background: #cf5220; transform: translateY(-2px); color: #fff; }
    .btn-outline {
        background: transparent;
        color: var(--dark);
        border: 1.5px solid var(--border);
        padding: 14px 28px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.95rem;
        text-decoration: none;
        transition: border-color 0.2s, background 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-outline:hover { border-color: var(--dark); background: var(--light-gray); color: var(--dark); }

    /* Hero images collage */
    .hero-images {
        position: relative;
        height: 480px;
    }
    .hero-img-main {
        position: absolute;
        top: 0; right: 0;
        width: 68%;
        height: 300px;
        border-radius: 20px;
        object-fit: cover;
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
    }
    .hero-img-sec {
        position: absolute;
        bottom: 0; left: 0;
        width: 58%;
        height: 240px;
        border-radius: 20px;
        object-fit: cover;
        box-shadow: 0 20px 60px rgba(0,0,0,0.12);
    }
    .hero-img-badge {
        position: absolute;
        top: 50%; right: 4%;
        transform: translateY(-50%);
        background: #fff;
        border-radius: 16px;
        padding: 14px 18px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        text-align: center;
        min-width: 100px;
    }
    .hero-img-badge .num { font-family: 'Playfair Display', serif; font-size: 1.6rem; font-weight: 700; color: var(--orange); display: block; }
    .hero-img-badge .lbl { font-size: 0.72rem; color: var(--gray); font-weight: 500; }
    .hero-plane {
        position: absolute;
        top: 30%; left: 30%;
        color: var(--orange);
        font-size: 1.8rem;
        opacity: 0.6;
        transform: rotate(-15deg);
        animation: float 3s ease-in-out infinite;
    }
    @keyframes float { 0%,100%{transform:rotate(-15deg) translateY(0)} 50%{transform:rotate(-15deg) translateY(-10px)} }

    /* ── STATS BAR ── */
    .stats-bar {
        background: var(--dark);
        border-radius: 20px;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        padding: 0;
        overflow: hidden;
        margin: 0 auto 5rem;
        max-width: 1200px;
    }
    .stat-item {
        padding: 2rem;
        text-align: center;
        border-right: 1px solid #2e2e2e;
        transition: background 0.2s;
    }
    .stat-item:last-child { border-right: none; }
    .stat-item:hover { background: #252525; }
    .stat-num { font-family: 'Playfair Display', serif; font-size: 2.2rem; font-weight: 700; color: #fff; display: block; }
    .stat-lbl { font-size: 0.82rem; color: #888; font-weight: 400; margin-top: 4px; }

    /* ── SECTION HEADER ── */
    .section-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        margin-bottom: 2.5rem;
    }
    .section-eyebrow {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        color: var(--orange);
        margin-bottom: 6px;
    }
    .section-title {
        font-family: 'Playfair Display', serif;
        font-size: 2.2rem;
        font-weight: 700;
        color: var(--dark);
        line-height: 1.2;
    }
    .view-all {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.88rem;
        font-weight: 600;
        color: var(--dark);
        text-decoration: none;
        border: 1.5px solid var(--border);
        padding: 8px 18px;
        border-radius: 50px;
        transition: border-color 0.2s, background 0.2s;
        white-space: nowrap;
    }
    .view-all:hover { border-color: var(--dark); background: var(--light-gray); color: var(--dark); }

    /* ── CATEGORY TABS ── */
    .category-tabs {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 2.5rem;
    }
    .cat-tab {
        padding: 7px 18px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 500;
        color: var(--gray);
        background: transparent;
        border: 1.5px solid var(--border);
        text-decoration: none;
        transition: all 0.2s;
    }
    .cat-tab:hover, .cat-tab.active {
        background: var(--dark);
        color: #fff;
        border-color: var(--dark);
    }

    /* ── DESTINATION CARDS ── */
    .destinations-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.5rem;
        margin-bottom: 5rem;
    }
    .dest-card {
        border-radius: 16px;
        overflow: hidden;
        background: #fff;
        border: 1px solid var(--border);
        transition: transform 0.25s, box-shadow 0.25s;
        text-decoration: none;
        display: block;
    }
    .dest-card:hover { transform: translateY(-6px); box-shadow: 0 20px 50px rgba(0,0,0,0.1); }
    .dest-card-img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        display: block;
    }
    .dest-card-img-placeholder {
        width: 100%;
        height: 200px;
        background: var(--light-gray);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .dest-card-body { padding: 1.1rem; }
    .dest-card-cat {
        font-size: 0.72rem;
        font-weight: 600;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: var(--orange);
        margin-bottom: 4px;
    }
    .dest-card-name {
        font-family: 'Playfair Display', serif;
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 4px;
        line-height: 1.3;
    }
    .dest-card-loc {
        font-size: 0.8rem;
        color: var(--gray);
        display: flex;
        align-items: center;
        gap: 5px;
        margin-bottom: 10px;
    }
    .dest-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .stars { display: flex; gap: 2px; align-items: center; }
    .stars i { font-size: 0.7rem; }
    .star-on { color: #F5A623; }
    .star-off { color: #DDD; }
    .rating-text { font-size: 0.78rem; color: var(--gray); margin-left: 5px; }

    .fav-btn {
        width: 32px; height: 32px;
        border-radius: 50%;
        border: 1.5px solid var(--border);
        background: #fff;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
        color: var(--gray);
        font-size: 0.8rem;
    }
    .fav-btn:hover, .fav-btn.active { background: #FFF0EC; border-color: var(--orange); color: var(--orange); }

    /* ── FEATURED (big card) + sidebar ── */
    .featured-layout {
        display: grid;
        grid-template-columns: 1.4fr 1fr;
        gap: 2rem;
        margin-bottom: 5rem;
        align-items: start;
    }
    .featured-big {
        border-radius: 20px;
        overflow: hidden;
        position: relative;
        height: 460px;
        text-decoration: none;
        display: block;
    }
    .featured-big img {
        width: 100%; height: 100%;
        object-fit: cover;
        transition: transform 0.4s;
    }
    .featured-big:hover img { transform: scale(1.04); }
    .featured-big-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, transparent 50%);
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 2rem;
    }
    .featured-big-tag {
        background: var(--orange);
        color: #fff;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        padding: 4px 12px;
        border-radius: 50px;
        width: fit-content;
        margin-bottom: 10px;
    }
    .featured-big-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.6rem;
        font-weight: 700;
        color: #fff;
        line-height: 1.3;
        margin-bottom: 8px;
    }
    .featured-big-loc { color: rgba(255,255,255,0.75); font-size: 0.85rem; display: flex; align-items: center; gap: 6px; }

    .featured-sidebar { display: flex; flex-direction: column; gap: 1.2rem; }
    .featured-small {
        display: grid;
        grid-template-columns: 110px 1fr;
        gap: 1rem;
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 14px;
        overflow: hidden;
        text-decoration: none;
        align-items: center;
        transition: box-shadow 0.2s, transform 0.2s;
    }
    .featured-small:hover { box-shadow: 0 8px 30px rgba(0,0,0,0.08); transform: translateX(4px); }
    .featured-small img { width: 110px; height: 90px; object-fit: cover; }
    .featured-small-img-placeholder { width: 110px; height: 90px; background: var(--light-gray); display: flex; align-items: center; justify-content: center; }
    .featured-small-body { padding: 0.8rem 1rem 0.8rem 0; }
    .featured-small-cat { font-size: 0.68rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; color: var(--orange); margin-bottom: 3px; }
    .featured-small-name { font-family: 'Playfair Display', serif; font-size: 0.95rem; font-weight: 700; color: var(--dark); line-height: 1.3; margin-bottom: 4px; }
    .featured-small-loc { font-size: 0.75rem; color: var(--gray); display: flex; align-items: center; gap: 4px; }

    /* ── CATEGORIES ── */
    .categories-section { margin-bottom: 5rem; }
    .categories-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; }
    .cat-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 18px;
        padding: 2rem 1.5rem;
        text-align: center;
        text-decoration: none;
        transition: all 0.25s;
        display: block;
    }
    .cat-card:hover { border-color: var(--orange); box-shadow: 0 8px 30px rgba(232,98,42,0.12); transform: translateY(-4px); }
    .cat-icon {
        width: 60px; height: 60px;
        border-radius: 16px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem;
        margin: 0 auto 1rem;
    }
    .cat-card-name { font-weight: 600; color: var(--dark); font-size: 0.95rem; margin-bottom: 4px; }
    .cat-card-count { font-size: 0.78rem; color: var(--gray); }

    /* ── HIGHLIGHTS / TESTIMONIALS ── */
    .highlights-section {
        background: var(--cream);
        border-radius: 24px;
        padding: 4rem;
        margin-bottom: 5rem;
    }
    .highlights-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: center; }
    .highlight-reviews { display: flex; flex-direction: column; gap: 1.5rem; }
    .review-card {
        background: #fff;
        border-radius: 16px;
        padding: 1.5rem;
        border: 1px solid var(--border);
    }
    .reviewer { display: flex; align-items: center; gap: 12px; margin-bottom: 10px; }
    .reviewer-avatar {
        width: 42px; height: 42px;
        border-radius: 50%;
        object-fit: cover;
        background: var(--light-gray);
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; color: var(--orange);
        font-size: 1rem;
    }
    .reviewer-name { font-weight: 600; font-size: 0.9rem; color: var(--dark); }
    .reviewer-loc { font-size: 0.75rem; color: var(--gray); }
    .review-title { font-family: 'Playfair Display', serif; font-size: 1rem; font-weight: 700; color: var(--dark); margin-bottom: 6px; }
    .review-body { font-size: 0.85rem; color: var(--gray); line-height: 1.65; }

    .highlight-visual { position: relative; border-radius: 20px; overflow: hidden; height: 340px; }
    .highlight-visual img { width: 100%; height: 100%; object-fit: cover; }
    .highlight-visual-placeholder { width: 100%; height: 100%; background: var(--light-gray); display: flex; align-items: center; justify-content: center; }
    .highlight-play {
        position: absolute;
        top: 50%; left: 50%;
        transform: translate(-50%, -50%);
        width: 60px; height: 60px;
        background: rgba(255,255,255,0.9);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.2rem;
        color: var(--orange);
        backdrop-filter: blur(4px);
        cursor: pointer;
        transition: transform 0.2s;
    }
    .highlight-play:hover { transform: translate(-50%, -50%) scale(1.1); }
    .highlight-caption {
        position: absolute;
        bottom: 0; left: 0; right: 0;
        padding: 1.5rem;
        background: linear-gradient(to top, rgba(0,0,0,0.55), transparent);
        color: #fff;
    }
    .highlight-caption p { font-size: 0.85rem; opacity: 0.85; }
    .highlight-caption strong { font-family: 'Playfair Display', serif; font-size: 1rem; display: block; }

    /* ── NEWSLETTER ── */
    .newsletter-section {
        position: relative;
        border-radius: 24px;
        overflow: hidden;
        margin-bottom: 5rem;
        min-height: 280px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
    }
    .newsletter-bg {
        position: absolute;
        inset: 0;
        object-fit: cover;
        width: 100%;
        height: 100%;
    }
    .newsletter-bg-placeholder {
        position: absolute;
        inset: 0;
        background: var(--dark);
    }
    .newsletter-overlay {
        position: absolute;
        inset: 0;
        background: rgba(20,15,10,0.6);
    }
    .newsletter-content {
        position: relative;
        z-index: 1;
        padding: 4rem 2rem;
        max-width: 580px;
    }
    .newsletter-content h2 {
        font-family: 'Playfair Display', serif;
        font-size: 2.2rem;
        font-weight: 700;
        color: #fff;
        margin-bottom: 0.75rem;
        line-height: 1.25;
    }
    .newsletter-content p { color: rgba(255,255,255,0.75); margin-bottom: 2rem; }
    .newsletter-form { display: flex; gap: 0; max-width: 420px; margin: 0 auto; border-radius: 50px; overflow: hidden; box-shadow: 0 8px 30px rgba(0,0,0,0.3); }
    .newsletter-form input {
        flex: 1;
        padding: 14px 20px;
        border: none;
        outline: none;
        font-size: 0.9rem;
        font-family: 'DM Sans', sans-serif;
    }
    .newsletter-form button {
        background: var(--orange);
        color: #fff;
        border: none;
        padding: 14px 22px;
        font-weight: 600;
        font-size: 0.9rem;
        cursor: pointer;
        font-family: 'DM Sans', sans-serif;
        transition: background 0.2s;
    }
    .newsletter-form button:hover { background: #cf5220; }
    .newsletter-privacy { font-size: 0.75rem; color: rgba(255,255,255,0.5); margin-top: 1rem; }
    .newsletter-privacy a { color: rgba(255,255,255,0.7); }

    /* ── TIPS SECTION ── */
    .tips-section { margin-bottom: 5rem; }
    .tips-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; }
    .tip-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 18px;
        padding: 2rem;
        transition: box-shadow 0.2s;
    }
    .tip-card:hover { box-shadow: 0 10px 40px rgba(0,0,0,0.08); }
    .tip-num {
        font-family: 'Playfair Display', serif;
        font-size: 3rem;
        font-weight: 900;
        color: var(--light-gray);
        line-height: 1;
        margin-bottom: 0.5rem;
    }
    .tip-title { font-family: 'Playfair Display', serif; font-size: 1.1rem; font-weight: 700; color: var(--dark); margin-bottom: 0.5rem; }
    .tip-body { font-size: 0.88rem; color: var(--gray); line-height: 1.7; }

    /* ── CTA ── */
    .cta-section {
        background: var(--dark);
        border-radius: 24px;
        padding: 4rem;
        text-align: center;
        margin-bottom: 3rem;
    }
    .cta-section h2 { font-family: 'Playfair Display', serif; font-size: 2.2rem; font-weight: 700; color: #fff; margin-bottom: 1rem; }
    .cta-section p { color: #888; max-width: 500px; margin: 0 auto 2rem; line-height: 1.7; }

    /* ── DIVIDER ── */
    .section-divider { height: 1px; background: var(--border); margin: 0 0 5rem; }

    /* ── PAGINATION ── */
    .pagination-wrap { margin-top: 2rem; }

    /* ── RESPONSIVE ── */
    @media (max-width: 1024px) {
        .hero-section { grid-template-columns: 1fr; }
        .hero-images { height: 280px; }
        .destinations-grid { grid-template-columns: repeat(2, 1fr); }
        .featured-layout { grid-template-columns: 1fr; }
        .highlights-grid { grid-template-columns: 1fr; }
        .tips-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 640px) {
        .stats-bar { grid-template-columns: repeat(2, 1fr); }
        .categories-grid { grid-template-columns: repeat(2, 1fr); }
        .destinations-grid { grid-template-columns: 1fr; }
        .highlights-section { padding: 2rem; }
        .cta-section { padding: 2.5rem 1.5rem; }
    }
</style>

<div class="home-page px-4 sm:px-6 lg:px-8" style="max-width:1240px;margin:0 auto;">

    {{-- ════════════════ HERO ════════════════ --}}
    <section class="hero-section">
        <div>
            <div class="hero-tag">
                <span></span>
                Kingdom of Wonder
            </div>
            <h1 class="hero-title">
                Discover the<br>
                <span class="accent">Hidden</span> Wonders<br>
                of Cambodia
            </h1>
            <p class="hero-desc">
                From ancient temples to pristine coastlines — we help you find the unique moments that turn every trip into a cherished story.
            </p>
            <div class="hero-actions">
                <a href="{{ route('explore') }}" class="btn-primary">
                    <i class="fas fa-compass"></i> Start Exploring
                </a>
                @auth
                    <a href="{{ route('trips.index') }}" class="btn-outline">
                        <i class="fas fa-suitcase"></i> Plan Your Trip
                    </a>
                @endauth
            </div>
        </div>
        <div class="hero-images">
            @php $heroPlaces = \App\Models\Place::with('images')->inRandomOrder()->limit(2)->get(); @endphp
            @if($heroPlaces->count() >= 1 && $heroPlaces[0]->images->first())
                <img src="{{ $heroPlaces[0]->images->first()->image_url }}" alt="{{ $heroPlaces[0]->name }}" class="hero-img-main">
            @else
                <div class="hero-img-main" style="background:var(--light-gray);display:flex;align-items:center;justify-content:center;">
                    <i class="fas fa-image text-4xl" style="color:var(--border)"></i>
                </div>
            @endif
            @if($heroPlaces->count() >= 2 && $heroPlaces[1]->images->first())
                <img src="{{ $heroPlaces[1]->images->first()->image_url }}" alt="{{ $heroPlaces[1]->name }}" class="hero-img-sec">
            @else
                <div class="hero-img-sec" style="background:var(--cream);display:flex;align-items:center;justify-content:center;border-radius:20px;">
                    <i class="fas fa-image text-4xl" style="color:var(--border)"></i>
                </div>
            @endif
            <div class="hero-img-badge">
                <span class="num">{{ \App\Models\Place::count() }}+</span>
                <span class="lbl">Destinations</span>
            </div>
            <div class="hero-plane"><i class="fas fa-paper-plane"></i></div>
        </div>
    </section>

    {{-- ════════════════ STATS BAR ════════════════ --}}
    <div class="stats-bar">
        <div class="stat-item">
            <span class="stat-num">{{ \App\Models\Place::count() }}</span>
            <span class="stat-lbl">Destinations</span>
        </div>
        <div class="stat-item">
            <span class="stat-num">{{ \App\Models\User::count() }}</span>
            <span class="stat-lbl">Travelers</span>
        </div>
        <div class="stat-item">
            <span class="stat-num">{{ \App\Models\Review::count() }}</span>
            <span class="stat-lbl">Reviews</span>
        </div>
        <div class="stat-item">
            <span class="stat-num">{{ \App\Models\Favorite::count() }}</span>
            <span class="stat-lbl">Favorites</span>
        </div>
    </div>

    {{-- ════════════════ TOP DESTINATIONS ════════════════ --}}
    <section style="margin-bottom:5rem;">
        <div class="section-header">
            <div>
                <p class="section-eyebrow">Explore Cambodia</p>
                <h2 class="section-title">Top Destinations</h2>
            </div>
            <a href="{{ route('explore') }}" class="view-all">Explore all <i class="fas fa-arrow-right"></i></a>
        </div>

        {{-- Category filter tabs --}}
        <div class="category-tabs">
            <a href="{{ route('explore') }}" class="cat-tab active">Popular</a>
            <a href="{{ route('explore', ['category' => 'Temple']) }}" class="cat-tab">Temples</a>
            <a href="{{ route('explore', ['category' => 'Beach']) }}" class="cat-tab">Beaches</a>
            <a href="{{ route('explore', ['category' => 'Mountain']) }}" class="cat-tab">Mountains</a>
            <a href="{{ route('explore', ['category' => 'City']) }}" class="cat-tab">Cities</a>
            <a href="{{ route('explore', ['category' => 'Nature']) }}" class="cat-tab">Nature</a>
        </div>

        <div class="destinations-grid">
            @forelse($places as $place)
                <div class="dest-card" style="position:relative;">
                    @if($place->images->first())
                        <img src="{{ $place->images->first()->image_url }}" alt="{{ $place->name }}" class="dest-card-img">
                    @else
                        <div class="dest-card-img-placeholder">
                            <i class="fas fa-image text-3xl" style="color:var(--border)"></i>
                        </div>
                    @endif

                    {{-- Fav button --}}
                    @auth
                        <form action="{{ route('favorites.toggle', $place) }}" method="POST" style="position:absolute;top:12px;right:12px;">
                            @csrf
                            <button type="submit" class="fav-btn {{ $place->isFavoritedBy(auth()->id()) ? 'active' : '' }}">
                                <i class="fas fa-heart"></i>
                            </button>
                        </form>
                    @endauth

                    <div class="dest-card-body">
                        <p class="dest-card-cat">{{ $place->category }}</p>
                        <h3 class="dest-card-name">{{ $place->name }}</h3>
                        <p class="dest-card-loc">
                            <i class="fas fa-map-marker-alt" style="color:var(--orange)"></i>
                            {{ $place->province }}
                        </p>
                        <div class="dest-card-footer">
                            @php $avg = $place->averageRating(); @endphp
                            <div class="stars">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= $avg ? 'star-on' : 'star-off' }}"></i>
                                @endfor
                                <span class="rating-text">{{ number_format($avg, 1) }}</span>
                            </div>
                            <a href="{{ route('places.show', $place) }}" style="font-size:0.82rem;font-weight:600;color:var(--orange);text-decoration:none;">
                                View <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div style="grid-column:1/-1;text-align:center;padding:4rem;color:var(--gray);">
                    <i class="fas fa-map-marked-alt" style="font-size:3rem;color:var(--border);display:block;margin-bottom:1rem;"></i>
                    No destinations yet.
                </div>
            @endforelse
        </div>

        <div class="pagination-wrap">{{ $places->links() }}</div>
    </section>

    {{-- ════════════════ FEATURED + SIDEBAR ════════════════ --}}
    @php
        $featured = \App\Models\Place::with('images')->withCount('reviews')->orderByDesc('reviews_count')->first();
        $sidePlaces = \App\Models\Place::with('images')->where('id', '!=', optional($featured)->id)->inRandomOrder()->limit(4)->get();
    @endphp
    @if($featured)
    <section style="margin-bottom:5rem;">
        <div class="section-header">
            <div>
                <p class="section-eyebrow">Editor's Pick</p>
                <h2 class="section-title">Must-Visit Places</h2>
            </div>
            <a href="{{ route('explore') }}" class="view-all">See more <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="featured-layout">
            <a href="{{ route('places.show', $featured) }}" class="featured-big">
                @if($featured->images->first())
                    <img src="{{ $featured->images->first()->image_url }}" alt="{{ $featured->name }}">
                @else
                    <div style="width:100%;height:100%;background:var(--light-gray);"></div>
                @endif
                <div class="featured-big-overlay">
                    <span class="featured-big-tag">{{ $featured->category }}</span>
                    <h3 class="featured-big-title">{{ $featured->name }}</h3>
                    <p class="featured-big-loc"><i class="fas fa-map-marker-alt"></i> {{ $featured->province }}</p>
                </div>
            </a>
            <div class="featured-sidebar">
                @foreach($sidePlaces as $sp)
                    <a href="{{ route('places.show', $sp) }}" class="featured-small">
                        @if($sp->images->first())
                            <img src="{{ $sp->images->first()->image_url }}" alt="{{ $sp->name }}">
                        @else
                            <div class="featured-small-img-placeholder"><i class="fas fa-image" style="color:var(--border)"></i></div>
                        @endif
                        <div class="featured-small-body">
                            <p class="featured-small-cat">{{ $sp->category }}</p>
                            <p class="featured-small-name">{{ $sp->name }}</p>
                            <p class="featured-small-loc"><i class="fas fa-map-marker-alt" style="color:var(--orange)"></i> {{ $sp->province }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ════════════════ CATEGORIES ════════════════ --}}
    <section class="categories-section">
        <div class="section-header">
            <div>
                <p class="section-eyebrow">Browse by Type</p>
                <h2 class="section-title">Explore by Category</h2>
            </div>
        </div>
        <div class="categories-grid">
            <a href="{{ route('explore', ['category' => 'Temple']) }}" class="cat-card">
                <div class="cat-icon" style="background:#FFF3EC;color:var(--orange)"><i class="fas fa-gopuram"></i></div>
                <p class="cat-card-name">Temples</p>
                <p class="cat-card-count">{{ \App\Models\Place::where('category','Temple')->count() }} places</p>
            </a>
            <a href="{{ route('explore', ['category' => 'Beach']) }}" class="cat-card">
                <div class="cat-icon" style="background:#EDF6FF;color:#3B9EE8"><i class="fas fa-umbrella-beach"></i></div>
                <p class="cat-card-name">Beaches</p>
                <p class="cat-card-count">{{ \App\Models\Place::where('category','Beach')->count() }} places</p>
            </a>
            <a href="{{ route('explore', ['category' => 'Mountain']) }}" class="cat-card">
                <div class="cat-icon" style="background:#F0FBF1;color:#4CAF6E"><i class="fas fa-mountain"></i></div>
                <p class="cat-card-name">Mountains</p>
                <p class="cat-card-count">{{ \App\Models\Place::where('category','Mountain')->count() }} places</p>
            </a>
            <a href="{{ route('explore', ['category' => 'City']) }}" class="cat-card">
                <div class="cat-icon" style="background:#FDF3FF;color:#9B59B6"><i class="fas fa-city"></i></div>
                <p class="cat-card-name">Cities</p>
                <p class="cat-card-count">{{ \App\Models\Place::where('category','City')->count() }} places</p>
            </a>
        </div>
    </section>

    <div class="section-divider"></div>

    {{-- ════════════════ TRAVELER HIGHLIGHTS ════════════════ --}}
    <section class="highlights-section">
        <div class="section-header" style="margin-bottom:2rem;">
            <div>
                <p class="section-eyebrow">Community</p>
                <h2 class="section-title">Traveler's Highlights</h2>
            </div>
            <a href="{{ route('explore') }}" class="view-all" style="border-color:#DDD8CE;">See all highlights <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="highlights-grid">
            <div class="highlight-reviews">
                @php $reviews = \App\Models\Review::with(['user','place'])->latest()->limit(2)->get(); @endphp
                @forelse($reviews as $review)
                    <div class="review-card">
                        <div class="reviewer">
                            <div class="reviewer-avatar">{{ strtoupper(substr($review->user->name ?? 'T', 0, 1)) }}</div>
                            <div>
                                <p class="reviewer-name">{{ $review->user->name ?? 'Traveler' }}</p>
                                <p class="reviewer-loc"><i class="fas fa-map-marker-alt" style="color:var(--orange);font-size:0.65rem;margin-right:3px;"></i>{{ optional($review->place)->province ?? 'Cambodia' }}</p>
                            </div>
                            <div class="stars" style="margin-left:auto;">
                                @for($i=1;$i<=5;$i++)
                                    <i class="fas fa-star {{ $i <= $review->rating ? 'star-on' : 'star-off' }}"></i>
                                @endfor
                            </div>
                        </div>
                        <p class="review-title">{{ optional($review->place)->name ?? 'Amazing Experience' }}</p>
                        <p class="review-body">{{ Str::limit($review->comment ?? $review->body ?? 'An unforgettable journey through the wonders of Cambodia.', 140) }}</p>
                    </div>
                @empty
                    <div class="review-card" style="text-align:center;padding:2rem;color:var(--gray);">
                        <i class="fas fa-star" style="font-size:2rem;color:var(--border);margin-bottom:0.5rem;display:block;"></i>
                        Reviews will appear here.
                    </div>
                @endforelse
            </div>

            <div>
                @php $highlightPlace = \App\Models\Place::with('images')->inRandomOrder()->first(); @endphp
                <div class="highlight-visual">
                    @if($highlightPlace && $highlightPlace->images->first())
                        <img src="{{ $highlightPlace->images->first()->image_url }}" alt="{{ $highlightPlace->name }}">
                    @else
                        <div class="highlight-visual-placeholder"><i class="fas fa-image" style="font-size:3rem;color:var(--border)"></i></div>
                    @endif
                    <div class="highlight-play"><i class="fas fa-play"></i></div>
                    @if($highlightPlace)
                        <div class="highlight-caption">
                            <strong>{{ $highlightPlace->name }}</strong>
                            <p>{{ $highlightPlace->province }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- ════════════════ TRAVEL TIPS ════════════════ --}}
    <section class="tips-section">
        <div class="section-header">
            <div>
                <p class="section-eyebrow">Travel Smart</p>
                <h2 class="section-title">Tips for Visiting Cambodia</h2>
            </div>
        </div>
        <div class="tips-grid">
            <div class="tip-card">
                <p class="tip-num">01</p>
                <p class="tip-title">Best Time to Visit</p>
                <p class="tip-body">November to March offers the coolest, driest weather — perfect for temple exploration and beach days. Avoid the peak monsoon in July–August for inland travel.</p>
            </div>
            <div class="tip-card">
                <p class="tip-num">02</p>
                <p class="tip-title">Visa & Entry</p>
                <p class="tip-body">Most nationalities can obtain an e-Visa online before arrival. The visa on arrival is also available at major entry points. Always keep your passport handy.</p>
            </div>
            <div class="tip-card">
                <p class="tip-num">03</p>
                <p class="tip-title">Local Currency</p>
                <p class="tip-body">The Cambodian Riel (KHR) and US Dollar are both widely accepted. USD is commonly used for most transactions; small riel notes are given as change.</p>
            </div>
        </div>
    </section>

    {{-- ════════════════ NEWSLETTER ════════════════ --}}
    <section class="newsletter-section">
        @php $nlPlace = \App\Models\Place::with('images')->inRandomOrder()->first(); @endphp
        @if($nlPlace && $nlPlace->images->first())
            <img src="{{ $nlPlace->images->first()->image_url }}" alt="Cambodia" class="newsletter-bg">
        @else
            <div class="newsletter-bg-placeholder"></div>
        @endif
        <div class="newsletter-overlay"></div>
        <div class="newsletter-content">
            <h2>Get Your Travel Inspiration Straight to Your Inbox</h2>
            <p>Subscribe to our newsletter and exclusive promotions.</p>
            <div class="newsletter-form">
                <input type="email" placeholder="Email address">
                <button type="button">Subscribe</button>
            </div>
            <p class="newsletter-privacy">By subscribing you agree to our <a href="#">Privacy Policy</a>.</p>
        </div>
    </section>

    {{-- ════════════════ CTA ════════════════ --}}
    <section class="cta-section">
        <h2>Ready to Start Your Adventure?</h2>
        <p>Join thousands of travelers who have discovered the magic of Cambodia. Create your account today.</p>
        @guest
            <a href="{{ route('register') }}" class="btn-primary" style="display:inline-flex;">
                <i class="fas fa-user-plus"></i> Get Started Free
            </a>
        @else
            <a href="{{ route('explore') }}" class="btn-primary" style="display:inline-flex;">
                <i class="fas fa-compass"></i> Explore Now
            </a>
        @endguest
    </section>

</div>
@endsection