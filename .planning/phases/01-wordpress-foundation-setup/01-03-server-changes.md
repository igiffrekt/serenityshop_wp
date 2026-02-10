# Plan 01-03 Server Changes

## Task 1: Homepage Creation

Created Elementor homepage templates directly on mm.wedopixels.hu server via WP-CLI and PHP scripts.

### WordPress Pages Created

- **Page ID 25**: "Kezdőlap" (Hungarian homepage)
  - URL: https://mm.wedopixels.hu/
  - Language: Hungarian (HU)
  - Set as site front page

- **Page ID 26**: "Home" (English homepage)
  - URL: https://mm.wedopixels.hu/en/home/
  - Language: English (EN)
  - Linked as Polylang translation of page 25

### Homepage Structure

Both pages contain Elementor-built sections:

1. **Hero Section** (80vh height, gradient background #2E2D2D to #141414)
   - H1 heading: "Egyedi Kisállat Emlékek" (HU) / "Custom Pet Memorials" (EN)
   - Subtext: Premium 3D printed description
   - CTA button: "Árajánlat Kérés" / "Request Quote" → /arajanlat/

2. **Values Section** (3-column grid)
   - Személyre Szabott / Personalized
   - Prémium Minőség / Premium Quality
   - Emlék Örökre / Memory Forever

3. **Products Section** (beige background #F4F0EA)
   - Heading: "Termékeink" / "Our Products"
   - 3 placeholder product cards (gray #D9D9D9, 300px height)
   - Labels: Szobor/Statue, Urna/Urn, Emléktábla/Memorial Plaque
   - Button: "Összes termék" / "All Products" → /termekek/

4. **CTA Section**
   - Heading: "Kérjen Árajánlatot" / "Request a Quote"
   - Description: 24-hour quote promise
   - Button: "Árajánlat Kérés" / "Request Quote" → /arajanlat/

### Technical Details

- Elementor version: 3.35.3
- Container-based layout (modern Elementor, not legacy sections)
- Mobile responsive with flexbox
- All text inline-styled for typography consistency
- Page titles hidden via `_elementor_page_settings`
- Polylang translation linking active

### Notes

- Language switcher not yet visible (header template needs visual editing in Elementor UI per TEMPLATE-SETUP.md from Plan 01-02)
- Hero background is gradient placeholder (user will replace with actual pet memorial photo)
- Product cards are placeholders (real products come in Phase 2)
- CTA links point to `/arajanlat/` which will be created in Phase 3
