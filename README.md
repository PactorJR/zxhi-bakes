# Zxhi Bakes — Interactive Digital Brochure Website

A standalone, customer-facing **Laravel 12** dynamic brochure web app matching the **Zxhi Bakes** mobile theme (`Baloo 2`, `Fredoka`, `#FFF5D2`, `#FDDE36`, `#2299D1`, `#6E340F`, `#442B1D`) and frosted glassmorphism design. Completely separate from `admin/`.

## Highlights

- **Interactive Brochure Flow** (inspired by your reference screenshots & `.mp4`):
  - **Cover (`/`):** Glossy chocolate drip banner, frosted `Welcome` pill with the Zxhi Bakes emblem, display wordmark, tactile `OPEN` button, and floating hero cookie.
  - **Home Hub (`/hub`):** Floating cookie stack with a sliding frosted glass sheet containing 4 social quick-links and 4 circular interactive tiles (`PRICELIST`, `NOTES`, `ZXHI FAM`, `ADDRESS`) with sky-blue tap feedback.
  - **Pricelist (`/pricelist`):** Sliding scalloped cocoa/cream bakery awning, live category filters (`All Treats`, `Cookies`, `Bento Cakes`), dynamic product cards, product detail modal, and an interactive **Brochure Order Bag**.
  - **Notes (`/notes`):** Dashed cocoa pill header, folded-clip glass clipboard card with kawaii cookie bullets, ordering rules, and floating cookie stack.
  - **Zxhi Fam (`/family`):** Kitchen story card + live customer reviews wall with dynamic review posting (`POST /brochure/reviews`).
  - **Address (`/address`):** Curved top arch, 3D bakery storefront cards with one-tap address copy & maps links, Metro Manila delivery areas, `✦ SHOP NOW ✦` 2×2 channel buttons, and Quick Order Inquiry submission (`POST /brochure/inquiries`).
- **Fully Adjustable to Device Height & Width:** Built with `100dvh`, CSS Container Queries (`container-type: size`, `cqw`, `cqh`), `ResizeObserver`, and `visualViewport` tracking so it adapts seamlessly across portrait phones, rotated compact-landscape phones, tablets, and desktop screens.
- **SQLite Dynamic Backend:** Zero external DB setup required — runs out of the box with `database/database.sqlite` and seeded tables (`brochure_settings`, `brochure_products`, `brochure_notes`, `brochure_locations`, `brochure_reviews`, `brochure_inquiries`).

## Run Locally

```powershell
cd C:\jeshi\zxhi-bakes\website
php artisan serve --host=127.0.0.1 --port=8010
```

Then open [http://127.0.0.1:8010](http://127.0.0.1:8010) in your browser (or visit `/hub`, `/pricelist`, `/notes`, `/family`, or `/address` directly).

## Rebuild Assets & Test

```powershell
cd C:\jeshi\zxhi-bakes\website
npm run build
php artisan test
```
