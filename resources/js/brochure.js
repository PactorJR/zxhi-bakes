/**
 * Zxhi Bakes Interactive Digital Brochure Controller
 * - Choreographed .mp4-inspired transitions (tap sky-blue pulse, sheet slide, awning drop, stagger bloom)
 * - Dynamic viewport width & height responsiveness via ResizeObserver + visualViewport
 * - Shareable History API routing (/ , /hub, /pricelist, /notes, /family, /address)
 * - Live Pricelist filtering, Product Detail modal, Brochure Order Bag & Inquiry submission
 * - Live Zxhi Fam customer review submission
 */

const VALID_PAGES = ['cover', 'hub', 'pricelist', 'notes', 'family', 'address'];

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

export function initBrochure() {
    const dataEl = document.getElementById('brochure-bootstrap');
    const stage = document.getElementById('brochure-stage');
    if (!dataEl || !stage) return;

    const payload = JSON.parse(dataEl.textContent || '{}');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const currency = payload.brand?.currency || '₱';

    const state = {
        currentPage: stage.dataset.initialPage || 'cover',
        isTransitioning: false,
        activeCategory: 'All',
        selectedProduct: null,
        modalQty: 1,
        bag: loadSavedBag(),
        reviews: Array.isArray(payload.reviews) ? [...payload.reviews] : [],
        toastTimer: null,
    };

    const pageEls = {};
    VALID_PAGES.forEach((key) => {
        const el = document.getElementById(`page-${key}`);
        if (el) pageEls[key] = el;
    });

    // =========================================================================
    // 1. Dynamic Viewport Width & Height Tracking
    // =========================================================================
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
    const ro = new ResizeObserver(syncViewportMetrics);
    ro.observe(stage);
    window.addEventListener('resize', syncViewportMetrics, { passive: true });
    if (window.visualViewport) {
        window.visualViewport.addEventListener('resize', syncViewportMetrics, { passive: true });
    }

    // =========================================================================
    // 2. Toast Helper
    // =========================================================================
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

    // =========================================================================
    // 3. Choreographed Page Navigation Engine (matching the .mp4 rhythm!)
    // =========================================================================
    const updateActiveNavPills = (targetPage) => {
        document.querySelectorAll('[data-nav-pill]').forEach((btn) => {
            const isActive = btn.dataset.navPill === targetPage;
            btn.classList.toggle('is-selected', isActive);
            btn.setAttribute('aria-current', isActive ? 'page' : 'false');
        });
    };

    const navigateTo = (targetPage, { triggerEl = null, pushHistory = true } = {}) => {
        if (!VALID_PAGES.includes(targetPage)) return;
        if (targetPage === state.currentPage || state.isTransitioning) return;

        state.isTransitioning = true;
        const fromPage = state.currentPage;
        const fromEl = pageEls[fromPage];
        const toEl = pageEls[targetPage];

        // Step A: Signature sky-blue tap highlight pulse (like 00:02 & 00:08 of .mp4!)
        const pulseDelay = triggerEl ? 150 : 0;
        if (triggerEl) {
            triggerEl.classList.add('is-tapping');
            setTimeout(() => triggerEl.classList.remove('is-tapping'), 360);
        }

        // Step B: If leaving Hub into a subpage, glide the Hub bottom glass sheet down smoothly!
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

                // Reset scroll inside target page before entering
                const scrollArea = toEl?.querySelector('.zb-subpage-scroll');
                if (scrollArea) scrollArea.scrollTop = 0;

                if (toEl) {
                    toEl.classList.remove('is-leaving', 'is-sheet-closing');
                    // Force reflow so enter transitions & staggers play freshly every time
                    void toEl.offsetWidth;
                    toEl.classList.add('is-active');
                }

                state.currentPage = targetPage;
                stage.dataset.page = targetPage;
                updateActiveNavPills(targetPage);

                if (pushHistory && payload.routes?.[targetPage]) {
                    try {
                        window.history.pushState({ page: targetPage }, '', payload.routes[targetPage]);
                    } catch {
                        // Ignore history restrictions in sandboxed embeds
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

    // Bind all navigation triggers
    document.querySelectorAll('[data-go-page]').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const target = btn.dataset.goPage;
            navigateTo(target, { triggerEl: btn });
        });
    });

    // Browser Back/Forward support
    window.addEventListener('popstate', (e) => {
        const target = e.state?.page || inferPageFromPath(window.location.pathname);
        if (VALID_PAGES.includes(target) && target !== state.currentPage) {
            navigateTo(target, { pushHistory: false });
        }
    });

    // Keyboard shortcuts (Esc -> Hub or close modal; Enter on Cover -> Hub)
    window.addEventListener('keydown', (e) => {
        const tag = (e.target?.tagName || '').toLowerCase();
        const typing = tag === 'input' || tag === 'textarea' || tag === 'select';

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

    // Activate initial page smoothly on first paint
    requestAnimationFrame(() => {
        const initialEl = pageEls[state.currentPage] || pageEls.cover;
        if (initialEl) {
            initialEl.classList.add('is-active');
            stage.dataset.page = state.currentPage;
            updateActiveNavPills(state.currentPage);
        }
    });

    // =========================================================================
    // 4. Pricelist Category Filtering & Product Detail Modal
    // =========================================================================
    const productsBySlug = {};
    (payload.products || []).forEach((p) => {
        productsBySlug[p.slug] = p;
    });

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

    // Product Detail Modal elements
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
            // If quick-add "+" button clicked, add directly to bag without opening modal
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

    // =========================================================================
    // 5. Dynamic Brochure Order Bag & Inquiry Drawer
    // =========================================================================
    const bagModal = document.getElementById('modal-bag');
    const bagListEl = document.getElementById('bag-items-list');
    const bagTotalEl = document.getElementById('bag-total-display');
    const bagEmptyHint = document.getElementById('bag-empty-hint');
    const inquiryForm = document.getElementById('zb-inquiry-form');
    const inquiryResultEl = document.getElementById('zb-inquiry-result');
    const inquiryRefEl = document.getElementById('zb-inquiry-ref');
    const inquiryWaBtn = document.getElementById('zb-inquiry-wa');

    function loadSavedBag() {
        try {
            const raw = sessionStorage.getItem('zb_brochure_bag');
            const parsed = raw ? JSON.parse(raw) : [];
            return Array.isArray(parsed) ? parsed : [];
        } catch {
            return [];
        }
    }

    function saveBag() {
        try {
            sessionStorage.setItem('zb_brochure_bag', JSON.stringify(state.bag));
        } catch {
            // Ignore storage errors
        }
    }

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
        saveBag();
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
        saveBag();
        renderBagUI();
    }

    function renderBagUI() {
        const { count, total, items } = bagMetrics();

        // Update all floating bag badges across pages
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
                            <button type="button" data-bag-dec="${escapeHtml(item.slug)}" class="w-7 h-7 rounded-full bg-zb-cream border border-zb-line text-zb-cocoa font-bold text-sm hover:bg-zb-lemon/60 transition">−</button>
                            <span class="w-6 text-center text-sm font-bold text-zb-ink">${item.qty}</span>
                            <button type="button" data-bag-inc="${escapeHtml(item.slug)}" class="w-7 h-7 rounded-full bg-zb-cream border border-zb-line text-zb-cocoa font-bold text-sm hover:bg-zb-lemon/60 transition">+</button>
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
        if (inquiryResultEl) inquiryResultEl.classList.add('hidden');
        if (inquiryForm) inquiryForm.classList.remove('hidden');
        bagModal?.classList.add('is-open');
    };

    document.querySelectorAll('[data-open-bag]').forEach((btn) => {
        btn.addEventListener('click', () => openBagModal());
    });

    // Submit Dynamic Order Inquiry to Laravel
    inquiryForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const submitBtn = inquiryForm.querySelector('button[type="submit"]');
        const formData = new FormData(inquiryForm);
        const { items } = bagMetrics();

        const body = {
            customer_name: formData.get('customer_name'),
            contact_info: formData.get('contact_info'),
            delivery_area: formData.get('delivery_area'),
            preferred_date: formData.get('preferred_date'),
            notes: formData.get('notes'),
            items: items.map((i) => ({ slug: i.slug, qty: i.qty })),
        };

        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.dataset.origText = submitBtn.textContent;
            submitBtn.textContent = 'Sending inquiry…';
        }

        try {
            const res = await fetch(payload.routes.inquiries, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify(body),
            });
            const json = await res.json();
            if (!res.ok) {
                const firstErr = json.errors ? Object.values(json.errors)[0]?.[0] : json.message;
                throw new Error(firstErr || 'Please check your order details.');
            }

            // Build prefilled WhatsApp message
            const ref = json.inquiry?.reference_code || 'ZB-NEW';
            const lines = [
                `Hi Zxhi Bakes! Order Inquiry (${ref})`,
                `Name: ${body.customer_name}`,
                `Area: ${body.delivery_area || 'Pickup'}`,
                body.preferred_date ? `Date: ${body.preferred_date}` : '',
                items.length
                    ? `Items: ${items.map((i) => `${i.qty}x ${i.name}`).join(', ')} (Est. ${json.inquiry?.estimated_total_display})`
                    : '',
                body.notes ? `Notes: ${body.notes}` : '',
            ]
                .filter(Boolean)
                .join('\n');

            if (inquiryRefEl) inquiryRefEl.textContent = ref;
            if (inquiryWaBtn && payload.brand?.whatsapp_number) {
                inquiryWaBtn.href = `https://wa.me/${payload.brand.whatsapp_number}?text=${encodeURIComponent(lines)}`;
            }

            inquiryForm.reset();
            state.bag = [];
            saveBag();
            renderBagUI();

            inquiryForm.classList.add('hidden');
            inquiryResultEl?.classList.remove('hidden');
            showToast(`Inquiry ${ref} saved!`);
        } catch (err) {
            showToast(err.message || 'Could not send inquiry right now.');
        } finally {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = submitBtn.dataset.origText || 'Send Order Inquiry';
            }
        }
    });

    // =========================================================================
    // 6. Live Zxhi Fam Review Submission (POST /brochure/reviews)
    // =========================================================================
    const reviewForm = document.getElementById('zb-review-form');
    const reviewListEl = document.getElementById('zb-reviews-list');
    const reviewToggleBtn = document.getElementById('zb-toggle-review-form');
    const reviewFormWrap = document.getElementById('zb-review-form-wrap');

    reviewToggleBtn?.addEventListener('click', () => {
        reviewFormWrap?.classList.toggle('hidden');
        const expanded = !reviewFormWrap?.classList.contains('hidden');
        reviewToggleBtn.textContent = expanded ? 'Close Form' : 'Leave a Sweet Note';
    });

    // Interactive star selector inside review form
    const ratingInput = document.getElementById('zb-review-rating');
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

    reviewForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const submitBtn = reviewForm.querySelector('button[type="submit"]');
        const formData = new FormData(reviewForm);

        const body = {
            customer_name: formData.get('customer_name'),
            location: formData.get('location'),
            favorite_treat: formData.get('favorite_treat'),
            rating: Number(formData.get('rating') || 5),
            message: formData.get('message'),
        };

        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Posting…';
        }

        try {
            const res = await fetch(payload.routes.reviews, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify(body),
            });
            const json = await res.json();
            if (!res.ok) {
                const firstErr = json.errors ? Object.values(json.errors)[0]?.[0] : json.message;
                throw new Error(firstErr || 'Please check your review fields.');
            }

            const r = json.review;
            if (r && reviewListEl) {
                const stars = '★'.repeat(r.rating) + '☆'.repeat(Math.max(0, 5 - r.rating));
                const cardHtml = `
                    <article class="zb-glass-panel p-4 rounded-[22px] animate-pulse-once">
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-9 h-9 rounded-full bg-zb-lemon/75 border border-white flex items-center justify-center font-extrabold text-xs text-zb-cocoa shrink-0">${escapeHtml(r.initials)}</span>
                                <div class="min-w-0">
                                    <p class="font-bold text-sm text-zb-ink truncate">${escapeHtml(r.customer_name)}</p>
                                    <p class="text-[11px] text-zb-muted truncate">${escapeHtml(r.location)} · ${escapeHtml(r.created_label)}</p>
                                </div>
                            </div>
                            <span class="text-amber-500 text-xs tracking-wider shrink-0" aria-label="${r.rating} stars">${stars}</span>
                        </div>
                        <p class="text-sm text-zb-ink/90 leading-relaxed mb-2.5">“${escapeHtml(r.message)}”</p>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-zb-ice/90 text-zb-blue-deep border border-white/80">
                            Loved: ${escapeHtml(r.favorite_treat)}
                        </span>
                    </article>`;
                reviewListEl.insertAdjacentHTML('afterbegin', cardHtml);
            }

            reviewForm.reset();
            if (ratingInput) ratingInput.value = '5';
            reviewFormWrap?.classList.add('hidden');
            if (reviewToggleBtn) reviewToggleBtn.textContent = 'Leave a Sweet Note';
            showToast(json.message || 'Sweet note posted!');
        } catch (err) {
            showToast(err.message || 'Could not post review right now.');
        } finally {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Post Sweet Note';
            }
        }
    });

    // =========================================================================
    // 7. Copy Address & Modal Closing Helpers
    // =========================================================================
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

function inferPageFromPath(pathname) {
    const clean = pathname.replace(/^\/+|\/+$/g, '');
    return VALID_PAGES.includes(clean) ? clean : 'cover';
}
