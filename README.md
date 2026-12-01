# Zxhi Bakes — Static Interactive Digital Brochure

A pure static, zero-backend, zero-database interactive digital brochure for **Zxhi Bakes**, ready to deploy directly to **GitHub Pages** (`https://pactorjr.github.io/zxhi-bakes/`).

Built to match the **Zxhi Bakes** mobile glassmorphism theme (`Baloo 2`, `Fredoka`, `#FFF5D2`, `#FDDE36`, `#2299D1`, `#6E340F`, `#442B1D`) with choreographed animations and fluid responsiveness across every device height and width.

## Features

- **Pure Static HTML + CSS + JS**: No Laravel, no PHP, no database, and no build step required.
- **Interactive Brochure Screens**:
  - **Cover (`#cover`)**: Glossy chocolate drip banner, frosted `Welcome` pill, tactile `OPEN` button, and floating hero cookie.
  - **Home Hub (`#hub`)**: Cookie stack + sliding frosted glass bottom sheet with 4 social buttons and 4 circular tiles (**PRICELIST**, **NOTES**, **ZXHI FAM**, **ADDRESS**).
  - **Pricelist (`#pricelist`)**: Sliding scalloped bakery awning, live category filter chips, product detail modal, and a `localStorage`-backed **Brochure Order Bag**.
  - **Notes (`#notes`)**: Dashed glass clipboard card with kawaii cookie bullets and ordering info.
  - **Zxhi Fam (`#family`)**: Bakery story card + customer reviews wall with local guest note posting.
  - **Address (`#address`)**: 3D clay storefront cards with 1-tap address copy & maps links, delivery area chips, `✦ SHOP NOW ✦` 2×2 channel links, and a **WhatsApp / Copyable Order Summary** builder.
- **Responsive to Both Width & Height**: Uses `100dvh`, CSS Container Queries (`cqw`, `cqh`), and `ResizeObserver` to adapt seamlessly to portrait phones, short landscape phones, tablets, and desktops.

## Easy Content Editing (No Build Needed)

Edit [assets/js/data.js](assets/js/data.js) directly (locally or right in GitHub's web editor) to update:
- Brand title, tagline, WhatsApp number, and minimum order text
- Menu items, prices, descriptions, flavor notes, and product photos
- Ordering notes, pickup addresses, delivery areas, social links, and featured reviews

## Deploy to GitHub Pages

1. Commit and push to `main`:
   ```powershell
   cd C:\jeshi\zxhi-bakes\zxhi-brochure
   git add -A
   git commit -m "Convert Zxhi Bakes brochure to static GitHub Pages site"
   git push origin main
   ```
2. On GitHub, open **Repository Settings → Pages**:
   - Under **Build and deployment → Source**, pick **GitHub Actions** (uses `.github/workflows/deploy-pages.yml`) **or** **Deploy from a branch** → `main` → `/ (root)`.
3. Your live brochure will publish at `https://pactorjr.github.io/zxhi-bakes/`.

## Preview Locally

Open `index.html` directly in your browser, or run any static server:
```powershell
cd C:\jeshi\zxhi-bakes\zxhi-brochure
npx serve .
```
