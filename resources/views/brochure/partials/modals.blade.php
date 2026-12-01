{{-- Product Detail Glass Modal --}}
<div id="modal-product" class="zb-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="pm-name">
    <div class="zb-modal-card p-5 sm:p-6">
        <div class="flex items-start justify-between gap-3 mb-3">
            <span id="pm-badge" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-zb-lemon/75 text-zb-cocoa border border-white"></span>
            <button type="button" data-close-modal aria-label="Close product details" class="w-9 h-9 rounded-full bg-white/80 border border-zb-line flex items-center justify-center text-zb-cocoa hover:bg-zb-cream transition cursor-pointer">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 6 6 18M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="grid grid-cols-12 gap-3.5 sm:gap-4 items-center mb-4">
            <div class="col-span-5">
                <div class="aspect-square rounded-[20px] overflow-hidden border-2 border-white shadow-md bg-zb-cream">
                    <img id="pm-img" src="" alt="" class="w-full h-full object-cover">
                </div>
            </div>
            <div class="col-span-7 space-y-1.5 sm:space-y-2">
                <h3 id="pm-name" class="zb-heading text-lg sm:text-2xl text-zb-cocoa-dark leading-tight"></h3>
                <div class="flex flex-wrap items-center gap-1.5">
                    <span id="pm-price" class="inline-flex items-center px-2.5 py-0.5 sm:px-3 sm:py-1 rounded-full text-xs sm:text-sm font-extrabold bg-zb-cocoa text-white"></span>
                    <span id="pm-size" class="inline-flex items-center px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full text-[11px] sm:text-xs font-semibold bg-zb-ice text-zb-blue-deep border border-white"></span>
                </div>
                <p id="pm-desc" class="text-xs sm:text-sm text-zb-ink/90 leading-snug sm:leading-relaxed"></p>
            </div>
        </div>

        <div class="rounded-2xl bg-white/75 border border-zb-line/90 p-3.5 space-y-2 mb-4 text-xs sm:text-sm">
            <p class="text-zb-ink"><strong class="text-zb-cocoa">Tasting notes:</strong> <span id="pm-flavor"></span></p>
            <p class="text-zb-muted"><strong class="text-zb-cocoa">Allergens:</strong> <span id="pm-allergens"></span></p>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
            <div class="flex items-center gap-2 bg-white/85 border border-zb-line rounded-full p-1">
                <button type="button" id="pm-qty-minus" aria-label="Decrease quantity" class="w-9 h-9 rounded-full bg-zb-cream text-zb-cocoa font-extrabold text-lg hover:bg-zb-lemon/70 transition cursor-pointer">−</button>
                <span id="pm-qty-display" class="w-8 text-center font-extrabold text-base text-zb-ink">1</span>
                <button type="button" id="pm-qty-plus" aria-label="Increase quantity" class="w-9 h-9 rounded-full bg-zb-cream text-zb-cocoa font-extrabold text-lg hover:bg-zb-lemon/70 transition cursor-pointer">+</button>
            </div>

            <button type="button" id="pm-add-bag" class="flex-1 min-w-[180px] inline-flex items-center justify-center gap-2 rounded-full bg-zb-cocoa hover:bg-[#55260A] text-white font-bold text-sm px-5 py-3 shadow-lg transition active:scale-95 cursor-pointer">
                <span>Add to Bag</span>
                <span class="px-2 py-0.5 rounded-full bg-zb-lemon text-zb-cocoa text-xs font-extrabold" id="pm-subtotal">₱0</span>
            </button>
        </div>
    </div>
</div>

{{-- Brochure Order Bag & Dynamic Inquiry Modal --}}
<div id="modal-bag" class="zb-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="bag-modal-title">
    <div class="zb-modal-card p-5 sm:p-6">
        <div class="flex items-center justify-between gap-3 mb-4">
            <div>
                <h3 id="bag-modal-title" class="zb-heading text-2xl text-zb-cocoa-dark">Your Brochure Bag</h3>
                <p class="text-xs text-zb-muted">Build your treat box & send a quick order inquiry directly to Zxhi Bakes.</p>
            </div>
            <button type="button" data-close-modal aria-label="Close order bag" class="w-9 h-9 rounded-full bg-white/80 border border-zb-line flex items-center justify-center text-zb-cocoa hover:bg-zb-cream transition cursor-pointer">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 6 6 18M6 6l12 12"/></svg>
            </button>
        </div>

        <div id="bag-empty-hint" class="rounded-2xl bg-zb-cream/80 border border-dashed border-zb-cocoa/35 p-4 text-center text-xs sm:text-sm text-zb-muted mb-4">
            Your bag is empty right now — tap any treat in <strong>Pricelist</strong> to add items, or send a custom cake/box message below!
        </div>

        <div id="bag-items-list" class="space-y-2 mb-3"></div>

        <div class="flex items-center justify-between px-4 py-2.5 rounded-2xl bg-zb-lemon/35 border border-white mb-4">
            <span class="text-xs sm:text-sm font-bold text-zb-cocoa">Estimated Total</span>
            <span id="bag-total-display" class="zb-heading text-xl text-zb-cocoa-dark">₱0</span>
        </div>

        <form id="zb-inquiry-form" class="space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-zb-cocoa mb-1">Your Name *</label>
                    <input type="text" name="customer_name" required maxlength="100" placeholder="e.g. Bianca Cruz" class="zb-input">
                </div>
                <div>
                    <label class="block text-xs font-bold text-zb-cocoa mb-1">Phone / IG / WhatsApp *</label>
                    <input type="text" name="contact_info" required maxlength="120" placeholder="0917-xxx-xxxx or @handle" class="zb-input">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-zb-cocoa mb-1">Delivery Area / Pickup</label>
                    <select name="delivery_area" class="zb-input">
                        <option value="Home Kitchen Pickup (QC)">Home Kitchen Pickup (QC)</option>
                        <option value="Weekend Pop-Up Pickup (Makati)">Weekend Pop-Up Pickup (Makati)</option>
                        @foreach($brochure['delivery_areas'] as $area)
                            <option value="Delivery - {{ $area }}">Delivery — {{ $area }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-zb-cocoa mb-1">Preferred Date</label>
                    <input type="date" name="preferred_date" class="zb-input">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-zb-cocoa mb-1">Box Notes / Cake Dedication</label>
                <textarea name="notes" rows="2" maxlength="500" placeholder="Custom message card, bento frosting color, or bulk inquiry..." class="zb-input resize-none"></textarea>
            </div>

            <button type="submit" class="w-full rounded-full bg-zb-cocoa hover:bg-[#55260A] text-white font-bold text-sm py-3 px-5 shadow-lg transition active:scale-95 cursor-pointer">
                Send Order Inquiry
            </button>
        </form>

        <div id="zb-inquiry-result" class="hidden text-center space-y-3 py-3">
            <div class="w-12 h-12 rounded-full bg-zb-lemon/75 border-2 border-white mx-auto flex items-center justify-center text-zb-cocoa">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <h4 class="zb-heading text-xl text-zb-cocoa-dark">Sweet! Inquiry Received</h4>
            <p class="text-xs sm:text-sm text-zb-muted">
                Reference Code: <strong id="zb-inquiry-ref" class="text-zb-cocoa bg-zb-cream px-2.5 py-0.5 rounded-full"></strong>
            </p>
            <div class="flex flex-wrap justify-center gap-2 pt-1">
                <a id="zb-inquiry-wa" href="#" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full bg-zb-cocoa text-white text-xs sm:text-sm font-bold px-5 py-2.5 shadow hover:bg-[#55260A] transition">
                    Chat on WhatsApp
                </a>
                <button type="button" data-close-modal class="inline-flex items-center rounded-full bg-white border border-zb-line text-zb-cocoa text-xs sm:text-sm font-bold px-5 py-2.5 hover:bg-zb-cream transition cursor-pointer">
                    Back to Brochure
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Toast Notification --}}
<div id="zb-toast" class="zb-toast" role="status" aria-live="polite">
    <span class="w-2.5 h-2.5 rounded-full bg-zb-lemon shrink-0"></span>
    <span id="zb-toast-text"></span>
</div>
