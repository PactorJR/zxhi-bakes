<?php

namespace App\Http\Controllers;

use App\Models\BrochureInquiry;
use App\Models\BrochureLocation;
use App\Models\BrochureNote;
use App\Models\BrochureProduct;
use App\Models\BrochureReview;
use App\Models\BrochureSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BrochureController extends Controller
{
    private const VALID_PAGES = ['cover', 'hub', 'pricelist', 'notes', 'family', 'address'];

    public function show(Request $request, string $page = 'cover'): View
    {
        $initialPage = in_array($page, self::VALID_PAGES, true) ? $page : 'cover';
        $payload = $this->buildPayload();

        return view('brochure', [
            'initialPage' => $initialPage,
            'brochure' => $payload,
        ]);
    }

    public function data(): JsonResponse
    {
        return response()->json($this->buildPayload());
    }

    public function storeReview(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'min:2', 'max:80'],
            'location' => ['nullable', 'string', 'max:80'],
            'favorite_treat' => ['nullable', 'string', 'max:100'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'message' => ['required', 'string', 'min:6', 'max:400'],
        ]);

        $review = BrochureReview::create([
            'customer_name' => trim($validated['customer_name']),
            'location' => trim((string) ($validated['location'] ?? '')) ?: 'Metro Manila',
            'favorite_treat' => trim((string) ($validated['favorite_treat'] ?? '')) ?: 'Assorted Bakes',
            'rating' => (int) $validated['rating'],
            'message' => trim($validated['message']),
            'is_approved' => true,
        ]);

        return response()->json([
            'status' => 'ok',
            'message' => 'Thank you for sharing a sweet note with the Zxhi Fam!',
            'review' => $this->formatReview($review),
        ], 201);
    }

    public function storeInquiry(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'min:2', 'max:100'],
            'contact_info' => ['required', 'string', 'min:4', 'max:120'],
            'delivery_area' => ['nullable', 'string', 'max:80'],
            'preferred_date' => ['nullable', 'string', 'max:40'],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['nullable', 'array'],
            'items.*.slug' => ['required_with:items', 'string', 'max:80'],
            'items.*.qty' => ['required_with:items', 'integer', 'min:1', 'max:200'],
        ]);

        $requestedItems = $validated['items'] ?? [];
        $productsBySlug = BrochureProduct::query()
            ->where('is_available', true)
            ->get()
            ->keyBy('slug');

        $verifiedItems = [];
        $estimatedTotal = 0.0;

        foreach ($requestedItems as $item) {
            $product = $productsBySlug->get($item['slug']);
            if (! $product) {
                continue;
            }
            $qty = (int) $item['qty'];
            $subtotal = round($product->price * $qty, 2);
            $estimatedTotal += $subtotal;

            $verifiedItems[] = [
                'slug' => $product->slug,
                'name' => $product->name,
                'unit_label' => $product->unit_label,
                'unit_price' => $product->price,
                'qty' => $qty,
                'subtotal' => $subtotal,
            ];
        }

        $reference = 'ZB-' . now()->format('md') . '-' . strtoupper(Str::random(4));

        $inquiry = BrochureInquiry::create([
            'reference_code' => $reference,
            'customer_name' => trim($validated['customer_name']),
            'contact_info' => trim($validated['contact_info']),
            'delivery_area' => trim((string) ($validated['delivery_area'] ?? '')) ?: 'Pickup / TBD',
            'preferred_date' => trim((string) ($validated['preferred_date'] ?? '')) ?: 'Earliest available',
            'items_json' => $verifiedItems,
            'estimated_total' => round($estimatedTotal, 2),
            'notes' => trim((string) ($validated['notes'] ?? '')),
        ]);

        $currency = BrochureSetting::getValue('currency_symbol', '₱');

        return response()->json([
            'status' => 'ok',
            'message' => 'Your order inquiry has been saved! We will confirm shortly.',
            'inquiry' => [
                'reference_code' => $inquiry->reference_code,
                'customer_name' => $inquiry->customer_name,
                'delivery_area' => $inquiry->delivery_area,
                'preferred_date' => $inquiry->preferred_date,
                'items' => $verifiedItems,
                'estimated_total' => $inquiry->estimated_total,
                'estimated_total_display' => $currency . number_format($inquiry->estimated_total, 2),
            ],
        ], 201);
    }

    private function buildPayload(): array
    {
        $settingsMap = BrochureSetting::allAsMap();
        $currency = $settingsMap['currency_symbol'] ?? '₱';

        $products = BrochureProduct::query()
            ->where('is_available', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (BrochureProduct $p) => $p->toBrochureArray($currency))
            ->values()
            ->all();

        $categories = collect($products)
            ->pluck('category')
            ->unique()
            ->values()
            ->all();

        $notes = BrochureNote::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'title', 'detail', 'icon_variant'])
            ->toArray();

        $locations = BrochureLocation::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'name', 'badge', 'address_line_1', 'address_line_2', 'hours', 'map_url'])
            ->toArray();

        $reviews = BrochureReview::query()
            ->where('is_approved', true)
            ->latest('id')
            ->limit(16)
            ->get()
            ->map(fn (BrochureReview $r) => $this->formatReview($r))
            ->values()
            ->all();

        $deliveryAreas = json_decode($settingsMap['delivery_areas'] ?? '[]', true);
        if (! is_array($deliveryAreas)) {
            $deliveryAreas = [];
        }

        $socialLinks = json_decode($settingsMap['social_links'] ?? '[]', true);
        if (! is_array($socialLinks)) {
            $socialLinks = [];
        }

        return [
            'brand' => [
                'name' => $settingsMap['brand_name'] ?? 'Zxhi Bakes',
                'welcome_label' => $settingsMap['welcome_label'] ?? 'Welcome',
                'tagline' => $settingsMap['tagline'] ?? 'Come and take a lookie',
                'sub_tagline' => $settingsMap['sub_tagline'] ?? '',
                'currency' => $currency,
                'min_order_text' => $settingsMap['min_order_text'] ?? 'Min. Order 6 Pcs',
                'notes_badge' => $settingsMap['notes_badge'] ?? 'ZXHI BAKES · FRESH DAILY',
                'notes_cta' => $settingsMap['notes_cta'] ?? 'PLEASE CONTACT US FOR ANY OTHER QUESTIONS',
                'whatsapp_number' => $settingsMap['whatsapp_number'] ?? '',
                'story_headline' => $settingsMap['story_headline'] ?? 'Baked warm, shared with joy',
                'story_body' => $settingsMap['story_body'] ?? '',
                'logo_url' => asset('images/zxhi-logo.jpg'),
                'hero_cookie_url' => asset('images/hero-cookie.png'),
                'cookie_stack_url' => asset('images/cookie-stack.png'),
                'store_icon_url' => asset('images/store-icon.jpg'),
            ],
            'categories' => $categories,
            'products' => $products,
            'notes' => $notes,
            'locations' => $locations,
            'delivery_areas' => $deliveryAreas,
            'socials' => $socialLinks,
            'reviews' => $reviews,
            'routes' => [
                'cover' => route('brochure.cover'),
                'hub' => route('brochure.section', ['page' => 'hub']),
                'pricelist' => route('brochure.section', ['page' => 'pricelist']),
                'notes' => route('brochure.section', ['page' => 'notes']),
                'family' => route('brochure.section', ['page' => 'family']),
                'address' => route('brochure.section', ['page' => 'address']),
                'data' => route('brochure.data'),
                'reviews' => route('brochure.reviews.store'),
                'inquiries' => route('brochure.inquiries.store'),
            ],
        ];
    }

    private function formatReview(BrochureReview $review): array
    {
        $parts = preg_split('/\s+/', trim($review->customer_name)) ?: ['Z'];
        $initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));

        return [
            'id' => $review->id,
            'customer_name' => $review->customer_name,
            'initials' => $initials,
            'location' => $review->location ?: 'Metro Manila',
            'favorite_treat' => $review->favorite_treat ?: 'Assorted Bakes',
            'rating' => (int) $review->rating,
            'message' => $review->message,
            'created_label' => $review->created_at ? $review->created_at->diffForHumans() : 'Just now',
        ];
    }
}
