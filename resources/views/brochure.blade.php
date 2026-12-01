<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#FFF5D2">
    <meta name="description" content="{{ $brochure['brand']['name'] }} — {{ $brochure['brand']['sub_tagline'] }}">

    <title>{{ $brochure['brand']['name'] }} · Digital Bakery Brochure</title>
    <link rel="icon" type="image/jpeg" href="{{ $brochure['brand']['logo_url'] }}">

    @include('brochure.partials.fonts')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased selection:bg-zb-lemon/65 selection:text-zb-cocoa">
    {{-- Exact Zxhi Bakes Mobile Ambient Orb Glassmorphism Canvas --}}
    <div class="zb-canvas" aria-hidden="true">
        <div class="zb-orb zb-orb-1"></div>
        <div class="zb-orb zb-orb-2"></div>
        <div class="zb-orb zb-orb-3"></div>
        <div class="zb-orb zb-orb-4"></div>
    </div>

    <div class="zb-viewport">
        <main
            id="brochure-stage"
            class="zb-stage"
            data-initial-page="{{ $initialPage }}"
            data-page="{{ $initialPage }}"
            aria-label="{{ $brochure['brand']['name'] }} Interactive Brochure"
        >
            {{-- ================================================================
                 PAGE 0: WELCOME COVER ("OPEN" SPLASH)
                 ================================================================ --}}
            <section id="page-cover" class="zb-page" aria-label="Welcome Cover">
                @include('brochure.partials.chocolate-drip', ['variant' => 'cover'])

                <div class="zb-cover-grid">
                    <div class="zb-cover-content">
                        {{-- Frosted Welcome Pill with Zxhi Bakes Emblem --}}
                        <div class="zb-stagger zb-glass-panel inline-flex items-center gap-2.5 !rounded-full px-4 py-1.5" style="--stagger-delay: 40ms;">
                            <img
                                src="{{ $brochure['brand']['logo_url'] }}"
                                alt="{{ $brochure['brand']['name'] }} logo"
                                class="w-7 h-7 sm:w-8 sm:h-8 rounded-full object-cover border-2 border-white shadow-sm"
                            >
                            <span class="zb-heading text-base sm:text-xl tracking-wide text-zb-cocoa">
                                {{ $brochure['brand']['welcome_label'] }}
                            </span>
                        </div>

                        {{-- Big Chunky Display Wordmark --}}
                        <h1 class="zb-stagger zb-brand-display zb-cover-title uppercase" style="--stagger-delay: 90ms;">
                            {{ $brochure['brand']['name'] }}
                        </h1>

                        {{-- Playful Tagline --}}
                        <p class="zb-stagger zb-cover-tagline" style="--stagger-delay: 140ms;">
                            {{ $brochure['brand']['tagline'] }}
                        </p>

                        {{-- Tactile OPEN Button --}}
                        <div class="zb-stagger pt-1" style="--stagger-delay: 190ms;">
                            <button
                                id="btn-open-brochure"
                                type="button"
                                data-go-page="hub"
                                class="zb-open-btn"
                            >
                                <span>OPEN</span>
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- Giant Hero Cookie peeking cleanly from bottom --}}
                    <div class="zb-cover-cookie-stage">
                        <img
                            src="{{ $brochure['brand']['hero_cookie_url'] }}"
                            alt="Freshly baked chunky chocolate chip cookie"
                            class="zb-cover-cookie-img"
                            decoding="async"
                        >
                    </div>
                </div>
            </section>

            {{-- ================================================================
                 PAGE 1: HOME HUB (FLOATING COOKIE STACK + SLIDING GLASS SHEET)
                 ================================================================ --}}
            <section id="page-hub" class="zb-page" aria-label="Brochure Home Hub">
                @include('brochure.partials.chocolate-drip', ['variant' => 'hub'])

                {{-- Subtle Top-Corner Glass Utility Pills --}}
                <div class="absolute top-3 right-3 sm:top-4 sm:right-5 z-20 flex items-center gap-2">
                    <button
                        type="button"
                        data-go-page="cover"
                        title="Back to Welcome Cover"
                        class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold text-zb-cocoa bg-white/75 hover:bg-white border border-white/90 backdrop-blur-md shadow-sm transition cursor-pointer"
                    >
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M15 18l-6-6 6-6"/></svg>
                        <span>Cover</span>
                    </button>
                    <button
                        type="button"
                        data-open-bag
                        title="Open Brochure Order Bag"
                        class="relative inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold text-white bg-zb-cocoa/90 hover:bg-zb-cocoa border border-white/40 backdrop-blur-md shadow-sm transition cursor-pointer"
                    >
                        <svg class="w-3.5 h-3.5 text-zb-lemon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M6 8h12l-1 12a2 2 0 0 1-2 1.8H9a2 2 0 0 1-2-1.8L6 8Z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg>
                        <span>Bag</span>
                        <span data-bag-dot class="hidden items-center justify-center min-w-[18px] h-[18px] px-1 rounded-full bg-zb-lemon text-zb-cocoa text-[10px] font-extrabold">0</span>
                    </button>
                </div>

                <div class="zb-hub-layout">
                    {{-- Upper Hero Showcase --}}
                    <div class="zb-hub-hero">
                        <img
                            src="{{ $brochure['brand']['cookie_stack_url'] }}"
                            alt="Stack of freshly baked chunky cookies"
                            class="zb-hub-cookie-stack"
                            decoding="async"
                        >
                        <div class="flex items-center justify-center gap-2">
                            <img
                                src="{{ $brochure['brand']['logo_url'] }}"
                                alt="{{ $brochure['brand']['name'] }}"
                                class="w-8 h-8 sm:w-9 sm:h-9 rounded-full object-cover border-2 border-white shadow-sm"
                            >
                            <h2 class="zb-brand-display zb-hub-title uppercase">
                                {{ $brochure['brand']['name'] }}
                            </h2>
                        </div>
                        <p class="zb-cover-tagline">{{ $brochure['brand']['tagline'] }}</p>
                    </div>

                    {{-- Sliding Frosted Glass Bottom Sheet --}}
                    <div class="zb-hub-sheet">
                        {{-- 4 Social Quick Icons --}}
                        <div class="zb-social-row">
                            @foreach($brochure['socials'] as $i => $social)
                                <a
                                    href="{{ $social['url'] }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    aria-label="{{ $social['label'] }} ({{ $social['handle'] }})"
                                    title="{{ $social['label'] }} · {{ $social['handle'] }}"
                                    class="zb-social-square zb-stagger"
                                    style="--stagger-delay: {{ 120 + ($i * 45) }}ms;"
                                >
                                    @include('brochure.partials.social-icon', ['platform' => $social['platform'], 'class' => 'w-5 h-5'])
                                </a>
                            @endforeach
                        </div>

                        {{-- 2x2 (or 4-across on wide desktop) Circular Brochure Buttons --}}
                        <nav class="zb-hub-grid" aria-label="Brochure Sections">
                            {{-- 1. PRICELIST --}}
                            <button
                                type="button"
                                data-go-page="pricelist"
                                class="zb-hub-circle-btn zb-stagger"
                                style="--stagger-delay: 160ms;"
                            >
                                <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M25.5 23.5a15.5 15.5 0 1 0 15.5 15.5c0-1.2-.2-2.4-.5-3.5-2.6.2-5-1.4-5.7-3.9-2.5-.2-4.6-2-5.1-4.5-1.3-.3-2.7-1.6-4.2-3.6Z"/>
                                    <circle cx="19" cy="37" r="1.8" fill="currentColor" stroke="none"/>
                                    <circle cx="25" cy="45" r="2.1" fill="currentColor" stroke="none"/>
                                    <circle cx="32" cy="40" r="1.7" fill="currentColor" stroke="none"/>
                                    <circle cx="23" cy="31" r="1.6" fill="currentColor" stroke="none"/>
                                    <path d="M31 24.5A14 14 0 1 1 46.5 39"/>
                                    <circle cx="42" cy="21" r="1.8" fill="currentColor" stroke="none"/>
                                    <circle cx="48" cy="27" r="1.7" fill="currentColor" stroke="none"/>
                                    <circle cx="37" cy="18" r="1.5" fill="currentColor" stroke="none"/>
                                </svg>
                                <span class="zb-hub-circle-label">PRICELIST</span>
                            </button>

                            {{-- 2. NOTES --}}
                            <button
                                type="button"
                                data-go-page="notes"
                                class="zb-hub-circle-btn zb-stagger"
                                style="--stagger-delay: 220ms;"
                            >
                                <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="13" y="14" width="32" height="38" rx="4"/>
                                    <path d="M20 10v8M26 10v8M32 10v8M38 10v8"/>
                                    <path d="M19 26h14M19 33h11M19 40h16"/>
                                    <path d="M36 39l13-13a3 3 0 0 1 4.2 4.2L40.2 43.2 34 45l2-6Z" fill="#FFF5D2"/>
                                </svg>
                                <span class="zb-hub-circle-label">NOTES</span>
                            </button>

                            {{-- 3. ZXHI FAM (Reviews & Our Story) --}}
                            <button
                                type="button"
                                data-go-page="family"
                                class="zb-hub-circle-btn zb-stagger"
                                style="--stagger-delay: 280ms;"
                            >
                                <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M32 10l2.1 4.3 4.7.7-3.4 3.3.8 4.7-4.2-2.2-4.2 2.2.8-4.7-3.4-3.3 4.7-.7L32 10Z" fill="#FDDE36"/>
                                    <path d="M17 15l1.5 3 3.3.5-2.4 2.3.6 3.3-3-1.6-3 1.6.6-3.3-2.4-2.3 3.3-.5L17 15Z"/>
                                    <path d="M47 15l1.5 3 3.3.5-2.4 2.3.6 3.3-3-1.6-3 1.6.6-3.3-2.4-2.3 3.3-.5L47 15Z"/>
                                    <circle cx="32" cy="34" r="5.5"/>
                                    <path d="M22 50c0-5 4.5-8.5 10-8.5s10 3.5 10 8.5"/>
                                    <circle cx="17.5" cy="37" r="4"/>
                                    <path d="M10.5 50c0-3.8 3-6.5 7-6.5 1.5 0 2.9.4 4 1.1"/>
                                    <circle cx="46.5" cy="37" r="4"/>
                                    <path d="M53.5 50c0-3.8-3-6.5-7-6.5-1.5 0-2.9.4-4 1.1"/>
                                </svg>
                                <span class="zb-hub-circle-label">ZXHI FAM</span>
                            </button>

                            {{-- 4. ADDRESS --}}
                            <button
                                type="button"
                                data-go-page="address"
                                class="zb-hub-circle-btn zb-stagger"
                                style="--stagger-delay: 340ms;"
                            >
                                <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M32 51s14-12.6 14-24a14 14 0 1 0-28 0c0 11.4 14 24 14 24Z"/>
                                    <circle cx="32" cy="27" r="5.5" fill="#DFF1F6"/>
                                    <ellipse cx="32" cy="53" rx="13" ry="3.2"/>
                                </svg>
                                <span class="zb-hub-circle-label">ADDRESS</span>
                            </button>
                        </nav>
                    </div>
                </div>
            </section>

            {{-- ================================================================
                 PAGE 2: PRICELIST (AWNING BANNER + DYNAMIC PRODUCT GRID)
                 ================================================================ --}}
            <section id="page-pricelist" class="zb-page" aria-label="Pricelist">
                {{-- Scalloped Cocoa & Cream Bakery Awning (matching 00:03 of .mp4!) --}}
                <div class="zb-awning" aria-hidden="true">
                    <svg class="zb-awning-svg" viewBox="0 0 1000 110" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                        @for($i = 0; $i < 10; $i++)
                            @php
                                $x = $i * 100;
                                $isCocoa = $i % 2 === 0;
                                $fill = $isCocoa ? '#6E340F' : '#FFE8B8';
                                $shine = $isCocoa ? '#87451A' : '#FFF6DC';
                            @endphp
                            <path d="M{{ $x }},0 H{{ $x + 100 }} V62 A50,42 0 0 1 {{ $x }},62 Z" fill="{{ $fill }}"/>
                            <path d="M{{ $x + 10 }},0 H{{ $x + 34 }} V66 A42,30 0 0 1 {{ $x + 10 }},62 Z" fill="{{ $shine }}" fill-opacity="0.35"/>
                        @endfor
                    </svg>
                </div>

                <header class="zb-subpage-header">
                    <div class="zb-stagger zb-title-pill" style="--stagger-delay: 40ms;">
                        PRICELIST
                    </div>

                    @include('brochure.partials.subpage-nav')

                    <div class="zb-stagger w-full max-w-[980px] flex flex-wrap items-center justify-center sm:justify-between gap-2 pt-0.5" style="--stagger-delay: 90ms;">
                        <p class="text-xs sm:text-sm font-bold text-zb-cocoa bg-zb-lemon/40 border border-white/85 rounded-full px-3.5 py-1">
                            {{ $brochure['brand']['min_order_text'] }}
                        </p>

                        <div class="flex flex-wrap items-center gap-1.5" role="group" aria-label="Filter menu by category">
                            <button type="button" data-category-filter="All" class="zb-chip is-selected">All Treats</button>
                            @foreach($brochure['categories'] as $category)
                                <button type="button" data-category-filter="{{ $category }}" class="zb-chip">{{ $category }}</button>
                            @endforeach
                        </div>
                    </div>
                </header>

                <div class="zb-subpage-scroll">
                    <div class="zb-product-grid">
                        @foreach($brochure['products'] as $idx => $product)
                            <article
                                class="zb-product-card zb-stagger"
                                style="--stagger-delay: {{ 110 + ($idx * 55) }}ms;"
                                data-product-card="{{ $product['slug'] }}"
                                data-product-category="{{ $product['category'] }}"
                                tabindex="0"
                                role="button"
                                aria-label="Inspect {{ $product['name'] }} ({{ $product['price_display'] }})"
                            >
                                <div class="zb-product-img-wrap">
                                    <img
                                        src="{{ $product['image_url'] }}"
                                        alt="{{ $product['name'] }}"
                                        loading="lazy"
                                        decoding="async"
                                    >
                                    @if(!empty($product['badge']))
                                        <span class="absolute top-2 left-2 px-2.5 py-0.5 rounded-full text-[10px] sm:text-[11px] font-extrabold tracking-wide bg-zb-lemon/92 text-zb-cocoa border border-white shadow-sm">
                                            {{ $product['badge'] }}
                                        </span>
                                    @endif
                                    <button
                                        type="button"
                                        data-quick-add="{{ $product['slug'] }}"
                                        title="Quick add 1 to bag"
                                        aria-label="Quick add {{ $product['name'] }} to bag"
                                        class="absolute bottom-2 right-2 w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-zb-cocoa/92 hover:bg-zb-blue text-white flex items-center justify-center shadow-md border border-white/75 transition active:scale-90 cursor-pointer"
                                    >
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8"><path d="M12 5v14M5 12h14"/></svg>
                                    </button>
                                </div>

                                <div class="pt-2.5 px-1 pb-1 text-center flex-1 flex flex-col justify-between gap-1">
                                    <h3 class="zb-heading text-[0.82rem] sm:text-base uppercase tracking-wide text-zb-cocoa-dark leading-tight">
                                        {{ $product['name'] }}
                                    </h3>
                                    <div class="flex items-center justify-center gap-1.5 flex-wrap">
                                        <span class="font-extrabold text-sm sm:text-base text-zb-cocoa">
                                            {{ $product['price_display'] }}
                                        </span>
                                        @if(!empty($product['weight_size']))
                                            <span class="text-[10px] sm:text-[11px] font-medium text-zb-muted bg-zb-cream/85 px-2 py-0.5 rounded-full">
                                                {{ $product['weight_size'] }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>

                @include('brochure.partials.home-footer')
            </section>

            {{-- ================================================================
                 PAGE 3: NOTES (DASHED GLASS CLIPBOARD CARD + COOKIE BULLETS)
                 ================================================================ --}}
            <section id="page-notes" class="zb-page" aria-label="Ordering Notes">
                <header class="zb-subpage-header pt-4 sm:pt-5">
                    <div class="zb-stagger zb-title-pill-dashed" style="--stagger-delay: 40ms;">
                        <span>NOTES</span>
                    </div>
                    @include('brochure.partials.subpage-nav')
                </header>

                <div class="zb-subpage-scroll">
                    <div class="zb-notes-clipboard zb-stagger" style="--stagger-delay: 110ms;">
                        {{-- Folded Cocoa Top Ribbon Clip --}}
                        <div class="zb-notes-clip-tab">
                            <svg class="w-7 h-7 text-zb-lemon shrink-0" viewBox="0 0 36 36" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 15h26l-2.5 14h-21L5 15Z" fill="rgba(255,245,210,0.18)"/>
                                <path d="M3 15l5-6h20l5 6"/>
                                <circle cx="13" cy="12" r="3" fill="#DBAC6D"/>
                                <circle cx="22" cy="11.5" r="3" fill="#DBAC6D"/>
                                <path d="M12 22h12"/>
                            </svg>
                            <span class="font-extrabold text-[11px] sm:text-xs tracking-[0.14em] uppercase">
                                {{ $brochure['brand']['notes_badge'] }}
                            </span>
                        </div>

                        {{-- Dashed Inner Frame --}}
                        <div class="zb-notes-dashed">
                            <ul class="zb-notes-grid">
                                @foreach($brochure['notes'] as $idx => $note)
                                    <li class="zb-stagger flex items-start gap-3 p-2.5 rounded-2xl bg-zb-cream/45 border border-white/80" style="--stagger-delay: {{ 170 + ($idx * 55) }}ms;">
                                        {{-- Cute Kawaii Cookie Bullet Icon (homage to Image 3!) --}}
                                        <span class="w-9 h-9 rounded-full bg-zb-cream border border-zb-caramel/45 flex items-center justify-center shrink-0 shadow-xs mt-0.5" aria-hidden="true">
                                            <svg class="w-7 h-7" viewBox="0 0 32 32" fill="none">
                                                <circle cx="16" cy="16" r="13" fill="#E3A857" stroke="#6E340F" stroke-width="1.6"/>
                                                <circle cx="10.5" cy="10.5" r="1.7" fill="#5A280A"/>
                                                <circle cx="21.5" cy="10" r="1.5" fill="#5A280A"/>
                                                <circle cx="9.5" cy="19.5" r="1.6" fill="#5A280A"/>
                                                <circle cx="22.5" cy="20" r="1.8" fill="#5A280A"/>
                                                <circle cx="16" cy="24" r="1.4" fill="#5A280A"/>
                                                <!-- Cute eyes & smile -->
                                                <circle cx="13" cy="15.2" r="1.1" fill="#442B1D"/>
                                                <circle cx="19" cy="15.2" r="1.1" fill="#442B1D"/>
                                                <path d="M14.3 17.7c.9.9 2.5.9 3.4 0" stroke="#442B1D" stroke-width="1.3" stroke-linecap="round"/>
                                            </svg>
                                        </span>

                                        <div class="min-w-0">
                                            <p class="font-bold text-sm sm:text-[15px] text-zb-cocoa-dark leading-snug">
                                                {{ $note['title'] }}
                                            </p>
                                            @if(!empty($note['detail']))
                                                <p class="text-xs text-zb-muted leading-relaxed mt-0.5">
                                                    {{ $note['detail'] }}
                                                </p>
                                            @endif
                                        </div>
                                    </li>
                                @endforeach
                            </ul>

                            <div class="mt-6 pt-4 border-t border-dashed border-zb-cocoa/25 flex flex-col sm:flex-row items-center justify-between gap-3 text-center sm:text-left">
                                <div class="max-w-md">
                                    <p class="zb-heading text-xs sm:text-sm tracking-wider text-zb-cocoa-dark uppercase">
                                        {{ $brochure['brand']['notes_cta'] }}
                                    </p>
                                    <button
                                        type="button"
                                        data-open-bag
                                        class="mt-2.5 inline-flex items-center gap-2 rounded-full bg-zb-cocoa hover:bg-[#57270A] text-white text-xs font-bold px-4 py-2 shadow transition active:scale-95 cursor-pointer"
                                    >
                                        <span>Ask About Custom Orders</span>
                                        <svg class="w-3.5 h-3.5 text-zb-lemon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
                                    </button>
                                </div>

                                {{-- Floating Cookie Stack peeking playfully in the corner (Image 3!) --}}
                                <img
                                    src="{{ $brochure['brand']['cookie_stack_url'] }}"
                                    alt="Zxhi Bakes cookie stack"
                                    class="w-28 sm:w-36 h-auto drop-shadow-md shrink-0 -mb-2 sm:-mr-3 pointer-events-none select-none"
                                    loading="lazy"
                                >
                            </div>
                        </div>
                    </div>
                </div>

                @include('brochure.partials.home-footer')
            </section>

            {{-- ================================================================
                 PAGE 4: ZXHI FAM (OUR STORY + LIVE CUSTOMER REVIEWS WALL)
                 ================================================================ --}}
            <section id="page-family" class="zb-page" aria-label="Zxhi Fam Story and Reviews">
                <header class="zb-subpage-header pt-4 sm:pt-5">
                    <div class="zb-stagger zb-title-pill" style="--stagger-delay: 40ms;">
                        <span class="text-amber-500 text-base">★</span>
                        <span>ZXHI FAM</span>
                        <span class="text-amber-500 text-base">★</span>
                    </div>
                    @include('brochure.partials.subpage-nav')
                </header>

                <div class="zb-subpage-scroll">
                    <div class="max-w-[960px] mx-auto zb-family-split">
                        {{-- Brand Story Glass Card --}}
                        <div class="zb-stagger zb-glass-cream rounded-[28px] p-5 sm:p-6 space-y-4" style="--stagger-delay: 100ms;">
                            <div class="flex items-center gap-3.5">
                                <img
                                    src="{{ $brochure['brand']['logo_url'] }}"
                                    alt="{{ $brochure['brand']['name'] }}"
                                    class="w-16 h-16 rounded-[20px] object-cover border-2 border-white shadow-md shrink-0"
                                >
                                <div>
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-zb-lemon/75 text-zb-cocoa mb-1">
                                        Home-Baked Craft
                                    </span>
                                    <h3 class="zb-heading text-xl sm:text-2xl text-zb-cocoa-dark">
                                        {{ $brochure['brand']['story_headline'] }}
                                    </h3>
                                </div>
                            </div>

                            <p class="text-sm text-zb-ink/90 leading-relaxed">
                                {{ $brochure['brand']['story_body'] }}
                            </p>

                            <div class="grid grid-cols-3 gap-2 pt-1">
                                <div class="rounded-2xl bg-white/75 border border-white p-2.5 text-center">
                                    <p class="zb-heading text-lg text-zb-cocoa">100%</p>
                                    <p class="text-[11px] font-semibold text-zb-muted">Baked Fresh</p>
                                </div>
                                <div class="rounded-2xl bg-white/75 border border-white p-2.5 text-center">
                                    <p class="zb-heading text-lg text-zb-blue-deep">90g+</p>
                                    <p class="text-[11px] font-semibold text-zb-muted">Chunky Size</p>
                                </div>
                                <div class="rounded-2xl bg-white/75 border border-white p-2.5 text-center">
                                    <p class="zb-heading text-lg text-amber-600">5.0 ★</p>
                                    <p class="text-[11px] font-semibold text-zb-muted">Fam Rated</p>
                                </div>
                            </div>
                        </div>

                        {{-- Dynamic Customer Reviews Wall + Live Submission --}}
                        <div class="zb-stagger space-y-3" style="--stagger-delay: 170ms;">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <h3 class="zb-heading text-lg sm:text-xl text-zb-cocoa-dark">Sweet Love from Customers</h3>
                                    <p class="text-xs text-zb-muted">Tried our cookies or bento cakes? Drop a note below!</p>
                                </div>
                                <button
                                    id="zb-toggle-review-form"
                                    type="button"
                                    class="inline-flex items-center gap-1.5 rounded-full bg-zb-lemon hover:bg-[#F4D01C] text-zb-cocoa font-bold text-xs px-4 py-2 border border-white shadow-sm transition active:scale-95 cursor-pointer"
                                >
                                    Leave a Sweet Note
                                </button>
                            </div>

                            {{-- Collapsible Dynamic Review Form --}}
                            <div id="zb-review-form-wrap" class="hidden zb-glass-panel p-4 rounded-[22px]">
                                <form id="zb-review-form" class="space-y-3">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                        <input type="text" name="customer_name" required maxlength="80" placeholder="Your Name *" class="zb-input !py-2 !text-xs">
                                        <input type="text" name="location" maxlength="80" placeholder="City (e.g. Quezon City)" class="zb-input !py-2 !text-xs">
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 items-center">
                                        <select name="favorite_treat" class="zb-input !py-2 !text-xs">
                                            @foreach($brochure['products'] as $p)
                                                <option value="{{ $p['name'] }}">{{ $p['name'] }}</option>
                                            @endforeach
                                        </select>
                                        <div class="flex items-center justify-between px-3 py-1.5 rounded-2xl bg-white/80 border border-zb-line">
                                            <span class="text-xs font-bold text-zb-cocoa">Rating</span>
                                            <input type="hidden" id="zb-review-rating" name="rating" value="5">
                                            <div class="flex items-center gap-0.5">
                                                @for($s = 1; $s <= 5; $s++)
                                                    <button type="button" data-star-value="{{ $s }}" class="text-lg text-amber-400 leading-none cursor-pointer" aria-label="{{ $s }} stars">★</button>
                                                @endfor
                                            </div>
                                        </div>
                                    </div>
                                    <textarea name="message" required rows="2" maxlength="400" placeholder="Tell us what you loved about your Zxhi Bakes box..." class="zb-input !py-2 !text-xs resize-none"></textarea>
                                    <button type="submit" class="w-full rounded-full bg-zb-cocoa hover:bg-[#57270A] text-white text-xs font-bold py-2.5 shadow transition cursor-pointer">
                                        Post Sweet Note
                                    </button>
                                </form>
                            </div>

                            {{-- Reviews Grid --}}
                            <div id="zb-reviews-list" class="grid grid-cols-1 gap-3">
                                @foreach($brochure['reviews'] as $review)
                                    <article class="zb-glass-panel p-4 rounded-[22px]">
                                        <div class="flex items-center justify-between gap-2 mb-2">
                                            <div class="flex items-center gap-2.5 min-w-0">
                                                <span class="w-9 h-9 rounded-full bg-zb-lemon/75 border border-white flex items-center justify-center font-extrabold text-xs text-zb-cocoa shrink-0">
                                                    {{ $review['initials'] }}
                                                </span>
                                                <div class="min-w-0">
                                                    <p class="font-bold text-sm text-zb-ink truncate">{{ $review['customer_name'] }}</p>
                                                    <p class="text-[11px] text-zb-muted truncate">{{ $review['location'] }} · {{ $review['created_label'] }}</p>
                                                </div>
                                            </div>
                                            <span class="text-amber-500 text-xs tracking-wider shrink-0" aria-label="{{ $review['rating'] }} stars">
                                                {{ str_repeat('★', $review['rating']) . str_repeat('☆', max(0, 5 - $review['rating'])) }}
                                            </span>
                                        </div>
                                        <p class="text-sm text-zb-ink/90 leading-relaxed mb-2.5">“{{ $review['message'] }}”</p>
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-zb-ice/90 text-zb-blue-deep border border-white/80">
                                            Loved: {{ $review['favorite_treat'] }}
                                        </span>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                @include('brochure.partials.home-footer')
            </section>

            {{-- ================================================================
                 PAGE 5: ADDRESS (CURVED ARCH + 3D STORE CARDS + SHOP NOW PILLS)
                 ================================================================ --}}
            <section id="page-address" class="zb-page" aria-label="Address and Shop Now">
                {{-- Top Curved Dark-Cocoa Arch Accent (honoring Image 2 / 00:11!) --}}
                <div class="zb-arch-top" aria-hidden="true">
                    <svg class="w-full h-full block" viewBox="0 0 1000 80" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M0,0 H1000 V68 Q500,-18 0,68 Z" fill="#442B1D" fill-opacity="0.90"/>
                        <path d="M0,74 Q500,-10 1000,74" fill="none" stroke="#6E340F" stroke-width="3" stroke-opacity="0.45"/>
                    </svg>
                </div>

                <header class="zb-subpage-header pt-7 sm:pt-8">
                    <div class="zb-stagger zb-title-pill" style="--stagger-delay: 40ms;">
                        ADDRESS
                    </div>
                    @include('brochure.partials.subpage-nav')
                </header>

                <div class="zb-subpage-scroll">
                    <div class="max-w-[920px] mx-auto zb-address-split pt-1">
                        {{-- Storefront Location Cards --}}
                        <div class="space-y-3.5">
                            @foreach($brochure['locations'] as $idx => $loc)
                                @php
                                    $fullAddr = $loc['address_line_1'] . ', ' . $loc['address_line_2'];
                                @endphp
                                <article class="zb-stagger flex items-center gap-3 sm:gap-4" style="--stagger-delay: {{ 100 + ($idx * 75) }}ms;">
                                    {{-- Cute 3D Isometric Clay Bakery Storefront Tile --}}
                                    <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-[22px] overflow-hidden border-2 border-white shadow-md bg-zb-cream shrink-0">
                                        <img
                                            src="{{ $brochure['brand']['store_icon_url'] }}"
                                            alt="{{ $loc['name'] }} storefront"
                                            class="w-full h-full object-cover"
                                            loading="lazy"
                                        >
                                    </div>

                                    {{-- Frosted Glass Address Pill Card --}}
                                    <div class="zb-glass-panel flex-1 min-w-0 p-3.5 sm:p-4 rounded-[24px]">
                                        @if(!empty($loc['badge']))
                                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-zb-lemon/65 text-zb-cocoa mb-1">
                                                {{ $loc['badge'] }}
                                            </span>
                                        @endif
                                        <p class="font-extrabold text-sm sm:text-base text-zb-cocoa-dark leading-snug">
                                            {{ $loc['address_line_1'] }}
                                        </p>
                                        <p class="font-semibold text-xs sm:text-sm text-zb-ink/85">
                                            {{ $loc['address_line_2'] }}
                                        </p>
                                        @if(!empty($loc['hours']))
                                            <p class="text-[11px] text-zb-muted mt-1">{{ $loc['hours'] }}</p>
                                        @endif

                                        <div class="flex flex-wrap items-center gap-2 mt-2">
                                            <button
                                                type="button"
                                                data-copy-text="{{ $fullAddr }}"
                                                class="inline-flex items-center gap-1 text-[11px] font-bold text-zb-cocoa bg-zb-cream/90 hover:bg-zb-lemon/70 px-2.5 py-1 rounded-full border border-white transition cursor-pointer"
                                            >
                                                Copy Address
                                            </button>
                                            @if(!empty($loc['map_url']))
                                                <a
                                                    href="{{ $loc['map_url'] }}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    class="inline-flex items-center gap-1 text-[11px] font-bold text-zb-blue-deep bg-zb-ice/90 hover:bg-zb-ice px-2.5 py-1 rounded-full border border-white transition"
                                                >
                                                    Open Map →
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </article>
                            @endforeach

                            {{-- Delivery Coverage Areas --}}
                            @if(!empty($brochure['delivery_areas']))
                                <div class="zb-stagger zb-glass-ice rounded-[22px] p-3.5 sm:p-4" style="--stagger-delay: 250ms;">
                                    <p class="text-xs font-extrabold uppercase tracking-wider text-zb-blue-deep mb-2">
                                        Local Delivery Coverage
                                    </p>
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach($brochure['delivery_areas'] as $area)
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-white/85 text-zb-ink border border-white shadow-2xs">
                                                {{ $area }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>

                        {{-- SHOP NOW Ribbon & 2x2 Channel Buttons (honoring Image 2!) --}}
                        <div class="zb-stagger zb-glass-panel p-5 rounded-[28px] flex flex-col items-center text-center gap-4" style="--stagger-delay: 220ms;">
                            <div class="zb-shop-ribbon">
                                <span aria-hidden="true">✦</span>
                                <span>SHOP NOW</span>
                                <span aria-hidden="true">✦</span>
                            </div>

                            <p class="text-xs sm:text-sm text-zb-muted max-w-xs">
                                Order fresh cookie boxes & bento cakes through your favorite channel, or send an instant brochure inquiry.
                            </p>

                            <div class="w-full grid grid-cols-2 gap-2.5 sm:gap-3">
                                @foreach($brochure['socials'] as $social)
                                    <a
                                        href="{{ $social['url'] }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="zb-channel-pill"
                                    >
                                        @include('brochure.partials.social-icon', ['platform' => $social['platform'], 'class' => 'w-4 h-4 sm:w-5 sm:h-5 text-zb-cocoa shrink-0'])
                                        <span class="truncate">{{ $social['label'] }}</span>
                                    </a>
                                @endforeach
                            </div>

                            <button
                                type="button"
                                data-open-bag
                                class="w-full mt-1 inline-flex items-center justify-center gap-2 rounded-full bg-zb-cocoa hover:bg-[#57270A] text-white font-bold text-sm py-3 px-5 shadow-lg transition active:scale-95 cursor-pointer"
                            >
                                <span>Send Quick Order Inquiry</span>
                                <svg class="w-4 h-4 text-zb-lemon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                @include('brochure.partials.home-footer')
            </section>
        </main>
    </div>

    @include('brochure.partials.modals')

    {{-- Dynamic Bootstrap JSON from Laravel SQLite Database --}}
    <script id="brochure-bootstrap" type="application/json">{!! json_encode($brochure, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
</body>
</html>
