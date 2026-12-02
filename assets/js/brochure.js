/**
 * Zxhi Bakes — Static Interactive Digital Brochure Engine
 * Zero backend/database required — ready for GitHub Pages!
 * - Renders products, notes, locations, socials & reviews from window.ZXHI_BROCHURE
 * - Hash routing (#cover, #hub, #pricelist, #notes, #family, #address)
 * - Choreographed smooth transitions, sky-blue tap pulses & fluid viewport adaptation
 * - LocalStorage-backed Brochure Order Bag, WhatsApp / Copyable Order Summary & Guest Notes
 */
(function () {
    'use strict';

    const VALID_PAGES = ['cover', 'hub', 'pricelist', 'notes', 'family', 'address'];
    const BAG_STORAGE_KEY = 'zxhi_bakes_brochure_bag_v1';
    const REVIEWS_STORAGE_KEY = 'zxhi_bakes_brochure_reviews_v1';

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function formatMoney(amount, currency = '₱') {
        const num = Number(amount) || 0;
        return `${currency}${num.toLocaleString('en-PH', {
            minimumFractionDigits: num % 1 === 0 ? 0 : 2,
            maximumFractionDigits: 2,
        })}`;
    }

    function getInitials(name) {
        const parts = String(name || 'Z')
            .trim()
            .split(/\s+/)
            .filter(Boolean);
        if (!parts.length) return 'ZB';
        return (parts[0][0] + (parts[1] ? parts[1][0] : '')).toUpperCase();
    }

    function socialIconSvg(platform, className) {
        const cls = escapeHtml(className || 'w-5 h-5');
        switch (platform) {
            case 'whatsapp':
                return `<svg class="${cls}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/><path d="M9.5 9.3c.2-.5.4-.5.7-.5h.5c.2 0 .4.1.5.4l.7 1.6c.1.2.1.5-.1.7l-.5.6c-.1.1-.2.3-.1.5.4.8 1.2 1.6 2 2 .2.1.4 0 .5-.1l.6-.5c.2-.2.5-.2.7-.1l1.6.7c.3.1.4.3.4.5v.5c0 .3 0 .5-.5.7-.6.3-1.9.3-3.5-.4-1.6-.7-3-2.1-3.7-3.7-.7-1.6-.7-2.9-.4-3.5z" fill="currentColor" stroke="none"/></svg>`;
            case 'instagram':
                return `<svg class="${cls}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2.5" y="2.5" width="19" height="19" rx="5.5"/><circle cx="12" cy="12" r="4.2"/><circle cx="17.5" cy="6.5" r="1.1" fill="currentColor" stroke="none"/></svg>`;
            case 'shopee':
                return `<svg class="${cls}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 8.5h12l-1 11.5a2 2 0 0 1-2 1.8H9a2 2 0 0 1-2-1.8L6 8.5z"/><path d="M9 8.5V6.8a3 3 0 0 1 6 0v1.7"/><path d="M13.6 12.6c-.4-.5-1-.7-1.6-.7-1 0-1.7.5-1.7 1.3 0 1.6 3.5 1.1 3.5 2.9 0 .9-.8 1.5-1.9 1.5-.8 0-1.5-.3-2-.8"/></svg>`;
            case 'tiktok':
                return `<svg class="${cls}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"/></svg>`;
            default:
                return `<svg class="${cls}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M8 12h8"/></svg>`;
        }
    }

    function noteIconSvg(index) {
        const icons = [
            `<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8h12l-1 12a2 2 0 0 1-2 1.8H9a2 2 0 0 1-2-1.8L6 8Z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg>`,
            `<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M4 13h16l-1.5 7h-13L4 13Z"/><path d="M6 13c0-3.2 2.7-6 6-6s6 2.8 6 6"/><circle cx="12" cy="5" r="1.4" fill="currentColor" stroke="none"/></svg>`,
            `<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>`,
            `<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>`,
            `<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s7-6.2 7-11.5a7 7 0 1 0-14 0C5 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.2"/></svg>`,
        ];
        return icons[index % icons.length];
    }

    function readHashPage() {
        const raw = (window.location.hash || '').replace(/^#\/?/, '').trim().toLowerCase();
        return VALID_PAGES.includes(raw) ? raw : 'cover';
    }

    function generateReferenceCode() {
        const now = new Date();
        const mm = String(now.getMonth() + 1).padStart(2, '0');
        const dd = String(now.getDate()).padStart(2, '0');
        const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        let rand = '';
        for (let i = 0; i < 4; i += 1) {
            rand += chars[Math.floor(Math.random() * chars.length)];
        }
        return `ZB-${mm}${dd}-${rand}`;
    }

    function loadJsonStorage(key, fallback) {
        try {
            const raw = localStorage.getItem(key);
            if (!raw) return fallback;
            const parsed = JSON.parse(raw);
            return Array.isArray(parsed) ? parsed : fallback;
        } catch {
            return fallback;
        }
    }

    function saveJsonStorage(key, value) {
        try {
            localStorage.setItem(key, JSON.stringify(value));
        } catch {
            // Ignore private-browsing quota issues
        }
    }

    function initBrochure() {
        const payload = window.ZXHI_BROCHURE;
        const stage = document.getElementById('brochure-stage');
        if (!payload || !stage) return;

        const brand = payload.brand || {};
        const currency = brand.currency || '₱';
        const products = (payload.products || []).map((p) => ({
            ...p,
            price_display: `${formatMoney(p.price, currency)}/${p.unit_label || 'pc'}`,
        }));
        const productsBySlug = {};
        products.forEach((p) => {
            productsBySlug[p.slug] = p;
        });

        const categories = Array.from(new Set(products.map((p) => p.category).filter(Boolean)));
        const savedUserReviews = loadJsonStorage(REVIEWS_STORAGE_KEY, []);

        const state = {
            currentPage: readHashPage(),
            isTransitioning: false,
            activeCategory: 'All',
            selectedProduct: null,
            modalQty: 1,
            bag: loadJsonStorage(BAG_STORAGE_KEY, []),
            reviews: [...savedUserReviews, ...(payload.reviews || [])],
            lastSummaryText: '',
            toastTimer: null,
        };

        // =====================================================================
        // 1. Hydrate Static Content From window.ZXHI_BROCHURE (data.js)
        // =====================================================================
        document.querySelectorAll('[data-brand-text]').forEach((el) => {
            const key = el.dataset.brandText;
            if (brand[key] !== undefined) el.textContent = brand[key];
        });
        document.querySelectorAll('[data-brand-src]').forEach((el) => {
            const key = el.dataset.brandSrc;
            if (brand[key]) el.setAttribute('src', brand[key]);
        });

        // Hub 4 Social Squares
        const hubSocialsEl = document.getElementById('hub-social-row');
        if (hubSocialsEl) {
            hubSocialsEl.innerHTML = (payload.socials || [])
                .map(
                    (s, idx) => `
                    <a
                        href="${escapeHtml(s.url)}"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="${escapeHtml(s.label)} (${escapeHtml(s.handle || '')})"
                        title="${escapeHtml(s.label)}${s.handle ? ' · ' + escapeHtml(s.handle) : ''}"
                        class="zb-social-square zb-stagger"
                        style="--stagger-delay: ${120 + idx * 45}ms;"
                    >
                        ${socialIconSvg(s.platform, 'w-5 h-5')}
                    </a>`
                )
                .join('');
        }

        // Pricelist Category Filter Chips
        const categoryFilterEl = document.getElementById('pricelist-category-filters');
        if (categoryFilterEl) {
            categoryFilterEl.innerHTML = [
                `<button type="button" data-category-filter="All" class="zb-chip is-selected">All Treats</button>`,
                ...categories.map(
                    (cat) =>
                        `<button type="button" data-category-filter="${escapeHtml(cat)}" class="zb-chip">${escapeHtml(cat)}</button>`
                ),
            ].join('');
        }

        // Pricelist Product Cards
        const productGridEl = document.getElementById('pricelist-product-grid');
        if (productGridEl) {
            productGridEl.innerHTML = products
                .map(
                    (product, idx) => `
                    <article
                        class="zb-product-card zb-stagger"
                        style="--stagger-delay: ${110 + idx * 55}ms;"
                        data-product-card="${escapeHtml(product.slug)}"
                        data-product-category="${escapeHtml(product.category)}"
                        tabindex="0"
                        role="button"
                        aria-label="Inspect ${escapeHtml(product.name)} (${escapeHtml(product.price_display)})"
                    >
                        <div class="zb-product-img-wrap">
                            <img src="${escapeHtml(product.image_url)}" alt="${escapeHtml(product.name)}" loading="lazy" decoding="async">
                            ${
                                product.badge
                                    ? `<span class="absolute top-2 left-2 px-2.5 py-0.5 rounded-full text-[10px] sm:text-[11px] font-extrabold tracking-wide bg-zb-lemon/92 text-zb-cocoa border border-white shadow-sm">${escapeHtml(product.badge)}</span>`
                                    : ''
                            }
                            <button
                                type="button"
                                data-quick-add="${escapeHtml(product.slug)}"
                                title="Quick add 1 to bag"
                                aria-label="Quick add ${escapeHtml(product.name)} to bag"
                                class="absolute bottom-2 right-2 w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-zb-cocoa/92 hover:bg-zb-blue text-white flex items-center justify-center shadow-md border border-white/75 transition active:scale-90 cursor-pointer"
                            >
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8"><path d="M12 5v14M5 12h14"/></svg>
                            </button>
                        </div>
                        <div class="pt-2.5 px-1 pb-1 text-center flex-1 flex flex-col justify-between gap-1">
                            <h3 class="zb-heading text-[0.82rem] sm:text-base uppercase tracking-wide text-zb-cocoa-dark leading-tight">
                                ${escapeHtml(product.name)}
                            </h3>
                            <div class="flex items-center justify-center gap-1.5 flex-wrap">
                                <span class="font-extrabold text-sm sm:text-base text-zb-cocoa">
                                    ${escapeHtml(product.price_display)}
                                </span>
                                ${
                                    product.weight_size
                                        ? `<span class="text-[10px] sm:text-[11px] font-medium text-zb-muted bg-zb-cream/85 px-2 py-0.5 rounded-full">${escapeHtml(product.weight_size)}</span>`
                                        : ''
                                }
                            </div>
                        </div>
                    </article>`
                )
                .join('');
        }

        // Notes List (Flutter IconTile squircle badges in pastel washes)
        const notesListEl = document.getElementById('notes-items-list');
        if (notesListEl) {
            const tileTones = ['zb-tile-lemon', 'zb-tile-ice', 'zb-tile-peach', 'zb-tile-cream', 'zb-tile-ice'];
            notesListEl.innerHTML = (payload.notes || [])
                .map(
                    (note, idx) => `
                    <li class="zb-stagger zb-note-item flex items-start gap-3 p-3" style="--stagger-delay: ${170 + idx * 55}ms;">
                        <span class="zb-flutter-icon-tile ${tileTones[idx % tileTones.length]} zb-tile-md shrink-0 mt-0.5" aria-hidden="true">
                            ${noteIconSvg(idx)}
                        </span>
                        <div class="min-w-0">
                            <p class="font-bold text-sm sm:text-[15px] text-zb-cocoa-dark leading-snug">${escapeHtml(note.title)}</p>
                            ${note.detail ? `<p class="text-xs text-zb-muted leading-relaxed mt-0.5">${escapeHtml(note.detail)}</p>` : ''}
                        </div>
                    </li>`
                )
                .join('');
        }

        // Review Favorite Treat Select Options
        const favSelectEl = document.getElementById('zb-review-treat-select');
        if (favSelectEl) {
            favSelectEl.innerHTML = products
                .map((p) => `<option value="${escapeHtml(p.name)}">${escapeHtml(p.name)}</option>`)
                .join('');
        }

        // Delivery Area Select Options inside Inquiry Form
        const deliverySelectEl = document.getElementById('zb-inquiry-area-select');
        if (deliverySelectEl) {
            const pickupOptions = (payload.locations || []).map(
                (loc) => `<option value="Pickup — ${escapeHtml(loc.name)}">Pickup — ${escapeHtml(loc.name)}</option>`
            );
            const deliveryOptions = (payload.delivery_areas || []).map(
                (area) => `<option value="Delivery — ${escapeHtml(area)}">Delivery — ${escapeHtml(area)}</option>`
            );
            deliverySelectEl.innerHTML = [...pickupOptions, ...deliveryOptions].join('');
        }

        // Address Storefront Location Cards
        const locationsListEl = document.getElementById('address-locations-list');
        if (locationsListEl) {
            locationsListEl.innerHTML = (payload.locations || [])
                .map((loc, idx) => {
                    const fullAddr = `${loc.address_line_1}, ${loc.address_line_2}`;
                    return `
                    <article class="zb-stagger flex items-center gap-3 sm:gap-4" style="--stagger-delay: ${100 + idx * 75}ms;">
                        <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-[22px] overflow-hidden border-2 border-white shadow-md bg-zb-cream shrink-0">
                            <img src="${escapeHtml(brand.store_icon_url)}" alt="${escapeHtml(loc.name)} storefront" class="w-full h-full object-cover" loading="lazy">
                        </div>
                        <div class="zb-glass-panel flex-1 min-w-0 p-3.5 sm:p-4 rounded-[24px]">
                            ${
                                loc.badge
                                    ? `<span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-zb-lemon/65 text-zb-cocoa mb-1">${escapeHtml(loc.badge)}</span>`
                                    : ''
                            }
                            <p class="font-extrabold text-sm sm:text-base text-zb-cocoa-dark leading-snug">${escapeHtml(loc.address_line_1)}</p>
                            <p class="font-semibold text-xs sm:text-sm text-zb-ink/85">${escapeHtml(loc.address_line_2)}</p>
                            ${loc.hours ? `<p class="text-[11px] text-zb-muted mt-1">${escapeHtml(loc.hours)}</p>` : ''}
                            <div class="flex flex-wrap items-center gap-2 mt-2">
                                <button type="button" data-copy-text="${escapeHtml(fullAddr)}" class="inline-flex items-center gap-1 text-[11px] font-bold text-zb-cocoa bg-zb-cream/90 hover:bg-zb-lemon/70 px-2.5 py-1 rounded-full border border-white transition cursor-pointer">
                                    Copy Address
                                </button>
                                ${
                                    loc.map_url
                                        ? `<a href="${escapeHtml(loc.map_url)}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-[11px] font-bold text-zb-blue-deep bg-zb-ice/90 hover:bg-zb-ice px-2.5 py-1 rounded-full border border-white transition">Open Map →</a>`
                                        : ''
                                }
                            </div>
                        </div>
                    </article>`;
                })
                .join('');
        }

        // Delivery Coverage Chips
        const deliveryChipsEl = document.getElementById('address-delivery-chips');
        if (deliveryChipsEl) {
            deliveryChipsEl.innerHTML = (payload.delivery_areas || [])
                .map(
                    (area) =>
                        `<span class="px-3 py-1 rounded-full text-xs font-semibold bg-white/85 text-zb-ink border border-white shadow-2xs">${escapeHtml(area)}</span>`
                )
                .join('');
        }

        // Address 2x2 Shop Now Channel Buttons
        const channelGridEl = document.getElementById('address-channel-grid');
        if (channelGridEl) {
            channelGridEl.innerHTML = (payload.socials || [])
                .map(
                    (social) => `
                    <a href="${escapeHtml(social.url)}" target="_blank" rel="noopener noreferrer" class="zb-channel-pill">
                        ${socialIconSvg(social.platform, 'w-4 h-4 sm:w-5 sm:h-5 text-zb-cocoa shrink-0')}
                        <span class="truncate">${escapeHtml(social.label)}</span>
                    </a>`
                )
                .join('');
        }

        // Render Reviews List
        const reviewListEl = document.getElementById('zb-reviews-list');
        function renderReviews() {
            if (!reviewListEl) return;
            reviewListEl.innerHTML = state.reviews
                .map((r) => {
                    const rating = Math.max(1, Math.min(5, Number(r.rating) || 5));
                    const stars = '★'.repeat(rating) + '☆'.repeat(5 - rating);
                    return `
                    <article class="zb-glass-panel p-4 rounded-[22px]">
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-9 h-9 rounded-full bg-zb-lemon/75 border border-white flex items-center justify-center font-extrabold text-xs text-zb-cocoa shrink-0">
                                    ${escapeHtml(r.initials || getInitials(r.customer_name))}
                                </span>
                                <div class="min-w-0">
                                    <p class="font-bold text-sm text-zb-ink truncate">${escapeHtml(r.customer_name)}</p>
                                    <p class="text-[11px] text-zb-muted truncate">${escapeHtml(r.location || 'Metro Manila')} · ${escapeHtml(r.created_label || 'Just now')}</p>
                                </div>
                            </div>
                            <span class="text-amber-500 text-xs tracking-wider shrink-0" aria-label="${rating} stars">${stars}</span>
                        </div>
                        <p class="text-sm text-zb-ink/90 leading-relaxed mb-2.5">“${escapeHtml(r.message)}”</p>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-zb-ice/90 text-zb-blue-deep border border-white/80">
                            Loved: ${escapeHtml(r.favorite_treat || 'Assorted Bakes')}
                        </span>
                    </article>`;
                })
                .join('');
        }
        renderReviews();

        // =====================================================================
        // 2. Dynamic Viewport Width & Height Tracking
        // =====================================================================
        const pageEls = {};
        VALID_PAGES.forEach((key) => {
            const el = document.getElementById(`page-${key}`);
            if (el) pageEls[key] = el;
        });

        const syncViewportMetrics = () => {
            const vv = window.visualViewport;
            const w = Math.round(vv ? vv.width : window.innerWidth);
            const h = Math.round(vv ? vv.height : window.innerHeight);
            document.documentElement.style.setProperty('--app-w', `${w}px`);
            document.documentElement.style.setProperty('--app-h', `${h}px`);

            const rect = stage.getBoundingClientRect();
            stage.style.setProperty('--stage-w', `${Math.round(rect.width)}px`);
            stage.style.setProperty('--stage-h', `${Math.round(rect.height)}px`);

            let mode = 'portrait';
            if (rect.height <= 540 && rect.width > rect.height) {
                mode = 'compact-landscape';
            } else if (rect.width >= 760) {
                mode = 'wide';
            }
            stage.dataset.layout = mode;
        };

        syncViewportMetrics();
        if (typeof ResizeObserver !== 'undefined') {
            const ro = new ResizeObserver(syncViewportMetrics);
            ro.observe(stage);
        }
        window.addEventListener('resize', syncViewportMetrics, { passive: true });
        if (window.visualViewport) {
            window.visualViewport.addEventListener('resize', syncViewportMetrics, { passive: true });
        }

        // =====================================================================
        // 3. Toast Helper
        // =====================================================================
        const toastEl = document.getElementById('zb-toast');
        const toastTextEl = document.getElementById('zb-toast-text');

        const showToast = (message) => {
            if (!toastEl || !toastTextEl) return;
            toastTextEl.textContent = message;
            toastEl.classList.add('is-visible');
            clearTimeout(state.toastTimer);
            state.toastTimer = setTimeout(() => {
                toastEl.classList.remove('is-visible');
            }, 2800);
        };

        // =====================================================================
        // 4. Choreographed Page Navigation Engine (GitHub Pages Hash Routing!)
        // =====================================================================
        const updateActiveNavPills = (targetPage) => {
            document.querySelectorAll('[data-nav-pill]').forEach((btn) => {
                const isActive = btn.dataset.navPill === targetPage;
                btn.classList.toggle('is-selected', isActive);
                btn.setAttribute('aria-current', isActive ? 'page' : 'false');
            });
        };

        const navigateTo = (targetPage, { triggerEl = null, updateHash = true } = {}) => {
            if (!VALID_PAGES.includes(targetPage)) return;
            if (targetPage === state.currentPage || state.isTransitioning) return;

            state.isTransitioning = true;
            const fromPage = state.currentPage;
            const fromEl = pageEls[fromPage];
            const toEl = pageEls[targetPage];

            const pulseDelay = triggerEl ? 150 : 0;
            if (triggerEl) {
                triggerEl.classList.add('is-tapping');
                setTimeout(() => triggerEl.classList.remove('is-tapping'), 360);
            }

            const leavingHub = fromPage === 'hub' && targetPage !== 'cover';
            setTimeout(() => {
                if (leavingHub && fromEl) {
                    fromEl.classList.add('is-sheet-closing');
                }

                const swapDelay = leavingHub ? 210 : 70;
                setTimeout(() => {
                    if (fromEl) {
                        fromEl.classList.remove('is-active');
                        fromEl.classList.add('is-leaving');
                    }

                    const scrollArea = toEl?.querySelector('.zb-subpage-scroll');
                    if (scrollArea) scrollArea.scrollTop = 0;

                    if (toEl) {
                        toEl.classList.remove('is-leaving', 'is-sheet-closing');
                        void toEl.offsetWidth;
                        toEl.classList.add('is-active');
                    }

                    state.currentPage = targetPage;
                    stage.dataset.page = targetPage;
                    updateActiveNavPills(targetPage);

                    if (updateHash) {
                        const nextHash = targetPage === 'cover' ? '#cover' : `#${targetPage}`;
                        if (window.location.hash !== nextHash) {
                            try {
                                window.history.pushState({ page: targetPage }, '', nextHash);
                            } catch {
                                window.location.hash = nextHash;
                            }
                        }
                    }

                    setTimeout(() => {
                        if (fromEl) {
                            fromEl.classList.remove('is-leaving', 'is-sheet-closing');
                        }
                        state.isTransitioning = false;
                    }, 460);
                }, swapDelay);
            }, pulseDelay);
        };

        document.querySelectorAll('[data-go-page]').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                navigateTo(btn.dataset.goPage, { triggerEl: btn });
            });
        });

        window.addEventListener('hashchange', () => {
            const target = readHashPage();
            if (target !== state.currentPage) {
                navigateTo(target, { updateHash: false });
            }
        });

        window.addEventListener('keydown', (e) => {
            const tag = (e.target?.tagName || '').toLowerCase();
            const typing = tag === 'input' || tag === 'textarea' || tag === 'select';

            if (!introDismissed && (e.key === 'Escape' || e.key === ' ' || e.key === 'Enter')) {
                e.preventDefault();
                dismissIntroSplash();
                return;
            }

            if (e.key === 'Escape') {
                if (closeAnyOpenModal()) return;
                if (state.currentPage !== 'cover' && state.currentPage !== 'hub') {
                    navigateTo('hub');
                }
                return;
            }
            if (typing) return;

            if (state.currentPage === 'cover' && (e.key === 'Enter' || e.key === ' ')) {
                e.preventDefault();
                navigateTo('hub', { triggerEl: document.getElementById('btn-open-brochure') });
            } else if (state.currentPage === 'hub') {
                if (e.key === '1') navigateTo('pricelist');
                if (e.key === '2') navigateTo('notes');
                if (e.key === '3') navigateTo('family');
                if (e.key === '4') navigateTo('address');
            }
        });

        // =====================================================================
        // 4A. Opening MP4 Splash Animation + Flutter _SplashLoadingBar Sync
        // =====================================================================
        const introSplash = document.getElementById('zb-intro-splash');
        const introVideo = document.getElementById('zb-intro-video');
        const introSkipBtn = document.getElementById('zb-intro-skip');
        const introProgressBar = document.getElementById('zb-intro-progress-bar');
        const introPercentEl = document.getElementById('zb-intro-percent');
        const introStatusEl = document.getElementById('zb-intro-status');

        let introDismissed = false;
        let introFailsafe = null;

        const splashStatusText = (pct) => {
            if (pct < 24) return 'Warming up the kitchen…';
            if (pct < 55) return 'Prepping the pastry bench…';
            if (pct < 85) return 'Opening your brochure…';
            if (pct < 98) return 'Finishing touches…';
            return 'Ready to bake!';
        };

        const setSplashProgress = (pct) => {
            const clamped = Math.max(0, Math.min(100, Math.round(pct)));
            if (introProgressBar) introProgressBar.style.width = `${clamped}%`;
            if (introPercentEl) introPercentEl.textContent = `${clamped}%`;
            if (introStatusEl) introStatusEl.textContent = splashStatusText(clamped);
        };

        const revealInitialBrochurePage = () => {
            const initialEl = pageEls[state.currentPage] || pageEls.cover;
            if (!initialEl) return;
            initialEl.classList.remove('is-active');
            void initialEl.offsetWidth;
            initialEl.classList.add('is-active');
            stage.dataset.page = state.currentPage;
            updateActiveNavPills(state.currentPage);
        };

        const dismissIntroSplash = () => {
            if (introDismissed) return;
            introDismissed = true;
            clearTimeout(introFailsafe);
            setSplashProgress(100);
            if (introSplash) {
                introSplash.classList.add('is-exiting');
                setTimeout(() => {
                    introSplash.classList.add('is-hidden');
                    try {
                        introVideo?.pause();
                    } catch {
                        // Ignore pause errors
                    }
                }, 520);
            }
            revealInitialBrochurePage();
        };

        const startIntroSplash = () => {
            if (!introSplash || !introVideo) {
                revealInitialBrochurePage();
                return;
            }
            const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (reducedMotion) {
                introSplash.classList.add('is-hidden');
                introDismissed = true;
                revealInitialBrochurePage();
                return;
            }

            introDismissed = false;
            introSplash.classList.remove('is-hidden', 'is-exiting');
            setSplashProgress(0);

            try {
                introVideo.currentTime = 0;
                introVideo.muted = true;
                const playPromise = introVideo.play();
                if (playPromise && typeof playPromise.catch === 'function') {
                    playPromise.catch(() => {
                        setSplashProgress(100);
                        clearTimeout(introFailsafe);
                        introFailsafe = setTimeout(dismissIntroSplash, 1400);
                    });
                }
            } catch {
                dismissIntroSplash();
                return;
            }

            clearTimeout(introFailsafe);
            introFailsafe = setTimeout(dismissIntroSplash, 4400);
        };

        introVideo?.addEventListener('timeupdate', () => {
            if (!introVideo.duration) return;
            const pct = Math.min(99, (introVideo.currentTime / introVideo.duration) * 100);
            setSplashProgress(pct);
        });
        introVideo?.addEventListener('ended', dismissIntroSplash);
        introVideo?.addEventListener('error', dismissIntroSplash);
        introSkipBtn?.addEventListener('click', dismissIntroSplash);
        introSplash?.addEventListener('click', (e) => {
            if (e.target === introSplash || e.target === introVideo) {
                dismissIntroSplash();
            }
        });

        document.querySelectorAll('[data-replay-intro]').forEach((btn) => {
            btn.addEventListener('click', () => startIntroSplash());
        });

        // Start opening MP4 animation immediately on page load!
        startIntroSplash();

        // =====================================================================
        // 5. Pricelist Category Filtering & Product Detail Modal
        // =====================================================================
        const filterChips = document.querySelectorAll('[data-category-filter]');
        const productCards = document.querySelectorAll('[data-product-card]');

        filterChips.forEach((chip) => {
            chip.addEventListener('click', () => {
                const category = chip.dataset.categoryFilter || 'All';
                state.activeCategory = category;

                filterChips.forEach((c) => c.classList.toggle('is-selected', c === chip));

                let visibleIndex = 0;
                productCards.forEach((card) => {
                    const match = category === 'All' || card.dataset.productCategory === category;
                    card.style.display = match ? '' : 'none';
                    if (match) {
                        card.style.setProperty('--stagger-delay', `${visibleIndex * 45}ms`);
                        visibleIndex += 1;
                    }
                });
            });
        });

        const productModal = document.getElementById('modal-product');
        const pmImg = document.getElementById('pm-img');
        const pmBadge = document.getElementById('pm-badge');
        const pmName = document.getElementById('pm-name');
        const pmPrice = document.getElementById('pm-price');
        const pmSize = document.getElementById('pm-size');
        const pmDesc = document.getElementById('pm-desc');
        const pmFlavor = document.getElementById('pm-flavor');
        const pmAllergens = document.getElementById('pm-allergens');
        const pmQtyDisplay = document.getElementById('pm-qty-display');
        const pmSubtotal = document.getElementById('pm-subtotal');

        const updateProductModalQty = (qty) => {
            if (!state.selectedProduct) return;
            state.modalQty = Math.max(1, Math.min(100, qty));
            if (pmQtyDisplay) pmQtyDisplay.textContent = String(state.modalQty);
            if (pmSubtotal) {
                pmSubtotal.textContent = formatMoney(state.selectedProduct.price * state.modalQty, currency);
            }
        };

        const openProductModal = (slug) => {
            const product = productsBySlug[slug];
            if (!product || !productModal) return;
            state.selectedProduct = product;
            if (pmImg) {
                pmImg.src = product.image_url;
                pmImg.alt = product.name;
            }
            if (pmBadge) {
                pmBadge.textContent = product.badge || product.category;
                pmBadge.style.display = product.badge ? '' : 'none';
            }
            if (pmName) pmName.textContent = product.name;
            if (pmPrice) pmPrice.textContent = product.price_display;
            if (pmSize) pmSize.textContent = product.weight_size || '';
            if (pmDesc) pmDesc.textContent = product.short_description || '';
            if (pmFlavor) pmFlavor.textContent = product.flavor_notes || '';
            if (pmAllergens) pmAllergens.textContent = product.allergens || 'Wheat, Dairy, Eggs';

            updateProductModalQty(product.min_qty || 1);
            productModal.classList.add('is-open');
        };

        productCards.forEach((card) => {
            card.addEventListener('click', (e) => {
                const quickAdd = e.target.closest('[data-quick-add]');
                const slug = card.dataset.productCard;
                if (quickAdd && slug) {
                    e.stopPropagation();
                    addToBag(slug, 1);
                    return;
                }
                if (slug) openProductModal(slug);
            });
            card.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    const slug = card.dataset.productCard;
                    if (slug) openProductModal(slug);
                }
            });
        });

        document.getElementById('pm-qty-minus')?.addEventListener('click', () => updateProductModalQty(state.modalQty - 1));
        document.getElementById('pm-qty-plus')?.addEventListener('click', () => updateProductModalQty(state.modalQty + 1));
        document.getElementById('pm-add-bag')?.addEventListener('click', () => {
            if (!state.selectedProduct) return;
            addToBag(state.selectedProduct.slug, state.modalQty);
            productModal?.classList.remove('is-open');
        });

        // =====================================================================
        // 6. Static Brochure Order Bag & WhatsApp / Copyable Order Summary
        // =====================================================================
        const bagModal = document.getElementById('modal-bag');
        const bagListEl = document.getElementById('bag-items-list');
        const bagTotalEl = document.getElementById('bag-total-display');
        const bagEmptyHint = document.getElementById('bag-empty-hint');
        const inquiryForm = document.getElementById('zb-inquiry-form');
        const inquiryResultEl = document.getElementById('zb-inquiry-result');
        const inquiryRefEl = document.getElementById('zb-inquiry-ref');
        const inquirySummaryEl = document.getElementById('zb-inquiry-summary');
        const inquiryWaBtn = document.getElementById('zb-inquiry-wa');
        const inquiryCopyBtn = document.getElementById('zb-inquiry-copy');

        function bagMetrics() {
            let count = 0;
            let total = 0;
            const enriched = [];
            state.bag.forEach((entry) => {
                const prod = productsBySlug[entry.slug];
                if (!prod || entry.qty <= 0) return;
                count += entry.qty;
                const subtotal = prod.price * entry.qty;
                total += subtotal;
                enriched.push({ ...prod, qty: entry.qty, subtotal });
            });
            return { count, total, items: enriched };
        }

        function addToBag(slug, qty = 1) {
            const prod = productsBySlug[slug];
            if (!prod) return;
            const existing = state.bag.find((i) => i.slug === slug);
            if (existing) {
                existing.qty = Math.min(200, existing.qty + qty);
            } else {
                state.bag.push({ slug, qty });
            }
            saveJsonStorage(BAG_STORAGE_KEY, state.bag);
            renderBagUI();
            showToast(`Added ${qty}× ${prod.name} to your brochure bag`);
        }

        function setBagQty(slug, nextQty) {
            if (nextQty <= 0) {
                state.bag = state.bag.filter((i) => i.slug !== slug);
            } else {
                const existing = state.bag.find((i) => i.slug === slug);
                if (existing) existing.qty = Math.min(200, nextQty);
            }
            saveJsonStorage(BAG_STORAGE_KEY, state.bag);
            renderBagUI();
        }

        function renderBagUI() {
            const { count, total, items } = bagMetrics();

            document.querySelectorAll('[data-bag-badge]').forEach((badge) => {
                badge.textContent = count > 0 ? `${count} · ${formatMoney(total, currency)}` : 'Order Bag';
            });
            document.querySelectorAll('[data-bag-dot]').forEach((dot) => {
                dot.textContent = String(count);
                dot.style.display = count > 0 ? 'inline-flex' : 'none';
            });

            if (bagTotalEl) bagTotalEl.textContent = formatMoney(total, currency);
            if (bagEmptyHint) bagEmptyHint.style.display = items.length === 0 ? '' : 'none';

            if (bagListEl) {
                bagListEl.innerHTML = items
                    .map(
                        (item) => `
                        <div class="flex items-center gap-3 p-2.5 rounded-2xl bg-white/80 border border-zb-line/80">
                            <img src="${escapeHtml(item.image_url)}" alt="${escapeHtml(item.name)}" class="w-12 h-12 rounded-xl object-cover shrink-0">
                            <div class="min-w-0 flex-1">
                                <p class="font-bold text-sm text-zb-ink truncate">${escapeHtml(item.name)}</p>
                                <p class="text-xs text-zb-muted">${escapeHtml(item.price_display)} · <strong class="text-zb-cocoa">${escapeHtml(formatMoney(item.subtotal, currency))}</strong></p>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <button type="button" data-bag-dec="${escapeHtml(item.slug)}" class="w-7 h-7 rounded-full bg-zb-cream border border-zb-line text-zb-cocoa font-bold text-sm hover:bg-zb-lemon/60 transition cursor-pointer">−</button>
                                <span class="w-6 text-center text-sm font-bold text-zb-ink">${item.qty}</span>
                                <button type="button" data-bag-inc="${escapeHtml(item.slug)}" class="w-7 h-7 rounded-full bg-zb-cream border border-zb-line text-zb-cocoa font-bold text-sm hover:bg-zb-lemon/60 transition cursor-pointer">+</button>
                            </div>
                        </div>`
                    )
                    .join('');

                bagListEl.querySelectorAll('[data-bag-dec]').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        const slug = btn.dataset.bagDec;
                        const cur = state.bag.find((x) => x.slug === slug)?.qty || 0;
                        setBagQty(slug, cur - 1);
                    });
                });
                bagListEl.querySelectorAll('[data-bag-inc]').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        const slug = btn.dataset.bagInc;
                        const cur = state.bag.find((x) => x.slug === slug)?.qty || 0;
                        setBagQty(slug, cur + 1);
                    });
                });
            }
        }

        const openBagModal = () => {
            renderBagUI();
            inquiryResultEl?.classList.add('hidden');
            inquiryForm?.classList.remove('hidden');
            bagModal?.classList.add('is-open');
        };

        document.querySelectorAll('[data-open-bag]').forEach((btn) => {
            btn.addEventListener('click', () => openBagModal());
        });

        inquiryForm?.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(inquiryForm);
            const { total, items } = bagMetrics();

            const customerName = String(formData.get('customer_name') || '').trim();
            const contactInfo = String(formData.get('contact_info') || '').trim();
            const deliveryArea = String(formData.get('delivery_area') || 'Pickup').trim();
            const preferredDate = String(formData.get('preferred_date') || '').trim();
            const notes = String(formData.get('notes') || '').trim();

            if (customerName.length < 2 || contactInfo.length < 3) {
                showToast('Please enter your name and contact details.');
                return;
            }

            const ref = generateReferenceCode();
            const itemLines = items.length
                ? items.map((i) => `• ${i.qty}× ${i.name} (${formatMoney(i.subtotal, currency)})`).join('\n')
                : '• Custom order / general inquiry';

            const summary = [
                `Hi ${brand.name || 'Zxhi Bakes'}! Order Inquiry (${ref})`,
                `Name: ${customerName}`,
                `Contact: ${contactInfo}`,
                `Method: ${deliveryArea}`,
                preferredDate ? `Preferred Date: ${preferredDate}` : '',
                '',
                'Order Items:',
                itemLines,
                items.length ? `Estimated Total: ${formatMoney(total, currency)}` : '',
                notes ? `Notes: ${notes}` : '',
            ]
                .filter((line, idx, arr) => line !== '' || (idx > 0 && arr[idx - 1] !== ''))
                .join('\n');

            state.lastSummaryText = summary;
            if (inquiryRefEl) inquiryRefEl.textContent = ref;
            if (inquirySummaryEl) inquirySummaryEl.textContent = summary;
            if (inquiryWaBtn && brand.whatsapp_number) {
                inquiryWaBtn.href = `https://wa.me/${brand.whatsapp_number}?text=${encodeURIComponent(summary)}`;
            }

            inquiryForm.reset();
            state.bag = [];
            saveJsonStorage(BAG_STORAGE_KEY, state.bag);
            renderBagUI();

            inquiryForm.classList.add('hidden');
            inquiryResultEl?.classList.remove('hidden');
            showToast(`Order summary ${ref} is ready to send!`);
        });

        inquiryCopyBtn?.addEventListener('click', async () => {
            if (!state.lastSummaryText) return;
            try {
                await navigator.clipboard.writeText(state.lastSummaryText);
                showToast('Order summary copied! Paste it into IG, Messenger, or WhatsApp.');
            } catch {
                showToast('Select & copy the summary box above.');
            }
        });

        // =====================================================================
        // 7. Static Zxhi Fam Review Form (Saved Locally in Browser)
        // =====================================================================
        const reviewForm = document.getElementById('zb-review-form');
        const reviewToggleBtn = document.getElementById('zb-toggle-review-form');
        const reviewFormWrap = document.getElementById('zb-review-form-wrap');
        const ratingInput = document.getElementById('zb-review-rating');

        reviewToggleBtn?.addEventListener('click', () => {
            reviewFormWrap?.classList.toggle('hidden');
            const expanded = !reviewFormWrap?.classList.contains('hidden');
            reviewToggleBtn.textContent = expanded ? 'Close Form' : 'Leave a Sweet Note';
        });

        document.querySelectorAll('[data-star-value]').forEach((starBtn) => {
            starBtn.addEventListener('click', () => {
                const val = Number(starBtn.dataset.starValue || 5);
                if (ratingInput) ratingInput.value = String(val);
                document.querySelectorAll('[data-star-value]').forEach((btn) => {
                    const active = Number(btn.dataset.starValue) <= val;
                    btn.classList.toggle('text-amber-400', active);
                    btn.classList.toggle('text-zb-line', !active);
                });
            });
        });

        reviewForm?.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(reviewForm);
            const customerName = String(formData.get('customer_name') || '').trim();
            const message = String(formData.get('message') || '').trim();
            if (customerName.length < 2 || message.length < 4) {
                showToast('Please enter your name and sweet note.');
                return;
            }

            const newReview = {
                customer_name: customerName,
                initials: getInitials(customerName),
                location: String(formData.get('location') || '').trim() || 'Metro Manila',
                favorite_treat: String(formData.get('favorite_treat') || '').trim() || 'Assorted Bakes',
                rating: Math.max(1, Math.min(5, Number(formData.get('rating') || 5))),
                message,
                created_label: 'Just now',
            };

            const existingLocal = loadJsonStorage(REVIEWS_STORAGE_KEY, []);
            saveJsonStorage(REVIEWS_STORAGE_KEY, [newReview, ...existingLocal].slice(0, 20));
            state.reviews.unshift(newReview);
            renderReviews();

            reviewForm.reset();
            if (ratingInput) ratingInput.value = '5';
            document.querySelectorAll('[data-star-value]').forEach((btn) => {
                btn.classList.add('text-amber-400');
                btn.classList.remove('text-zb-line');
            });
            reviewFormWrap?.classList.add('hidden');
            if (reviewToggleBtn) reviewToggleBtn.textContent = 'Leave a Sweet Note';
            showToast('Thank you for sharing a sweet note with the Zxhi Fam!');
        });

        // =====================================================================
        // 8. Copy Address & Modal Closing Helpers
        // =====================================================================
        document.querySelectorAll('[data-copy-text]').forEach((btn) => {
            btn.addEventListener('click', async () => {
                const text = btn.dataset.copyText || '';
                if (!text) return;
                try {
                    await navigator.clipboard.writeText(text);
                    showToast('Address copied to clipboard!');
                } catch {
                    showToast(text);
                }
            });
        });

        function closeAnyOpenModal() {
            let closed = false;
            [productModal, bagModal].forEach((m) => {
                if (m?.classList.contains('is-open')) {
                    m.classList.remove('is-open');
                    closed = true;
                }
            });
            return closed;
        }

        document.querySelectorAll('[data-close-modal]').forEach((btn) => {
            btn.addEventListener('click', () => closeAnyOpenModal());
        });

        [productModal, bagModal].forEach((backdrop) => {
            backdrop?.addEventListener('click', (e) => {
                if (e.target === backdrop) backdrop.classList.remove('is-open');
            });
        });

        renderBagUI();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initBrochure);
    } else {
        initBrochure();
    }
})();
