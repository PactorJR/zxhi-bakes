# Zhxi Bakes — Digital Bakery Brochure & Mobile App Catalog

A pure static, zero-backend interactive digital brochure for **Zhxi Bakes**, deployed on **GitHub Pages** (`https://pactorjr.github.io/zxhi-bakes/`).

Styled in the exact glassmorphism theme of the **Zxhi Bakes** Flutter mobile app (`Baloo 2`, `Fredoka`, `#FFF5D2`, `#FDDE36`, `#2299D1`, `#6E340F`, `#442B1D`, frosted `GlassCard` / `GlassPanel` / `IconTile` surfaces, and floating bottom navigation dock) while keeping the smooth interactive brochure flow (`Intro Splash → Cover → Home Hub → Pricelist / Notes / Zxhi Fam / Address`).

## Mobile App Connection (`catalog.json`)

This static brochure site is the **sole web connection** to the Zxhi Bakes Flutter mobile app (no separate admin backend or database required):

- **`catalog.json`** (served at `https://pactorjr.github.io/zxhi-bakes/catalog.json`) publishes pantry ingredients, saved brands, suppliers, Metro Manila delivery locations, costing presets, and starter recipes.
- In the Flutter mobile app, open **Import / Export → Zxhi Brochure Sync** and tap **Sync from Brochure** to pull updates directly into the local Sembast database without touching your mobile sales.

## Easy Content Editing

- **Brochure menu, notes, pickup addresses, socials & featured reviews:** edit [assets/js/data.js](assets/js/data.js).
- **Mobile app synced prices, recipes & costing presets:** edit [catalog.json](catalog.json) (increment `catalogVersion` when updating).

## Deploy to GitHub Pages

```powershell
cd C:\jeshi\zxhi-bakes\zxhi-brochure
git add -A
git commit -m "Align brochure strictly with Zxhi Bakes mobile theme and add app catalog.json"
git push origin main
```

Your brochure publishes at `https://pactorjr.github.io/zxhi-bakes/` and the mobile app catalog feed publishes at `https://pactorjr.github.io/zxhi-bakes/catalog.json`.
