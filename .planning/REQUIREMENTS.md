# Requirements: Serenity — 3D Nyomtatott Kisállat Emlékek Webshop

**Defined:** 2026-02-09
**Core Value:** A vásárló egyszerűen és gyorsan tudjon személyre szabott kisállat emléket rendelni — képfeltöltéstől az árajánlatig — anélkül, hogy DM-ben kelljen egyeztetni.

## v1 Requirements

Requirements for initial release. Each maps to roadmap phases.

### Product Display (PROD)

- [ ] **PROD-01**: User can view product pages with photos, descriptions, and fixed prices for all 6 product types (szobor, urna, tábla, Funko Pop, kulcstartó, lámpa)
- [ ] **PROD-02**: User can see product options and surcharges (egyedi festés fix felár, lámpa hideg/meleg fény + szöveg, kulcstartó módosított opció)
- [ ] **PROD-03**: User can browse products in mobile-optimized gallery (Instagram közönség, 60%+ mobil)
- [ ] **PROD-04**: User can see whether a product is currently available or unavailable
- [ ] **PROD-05**: Admin can toggle product availability on/off from WordPress admin

### Quote & Ordering (QUOT)

- [ ] **QUOT-01**: User can submit quote request form with pet photo upload (multiple images)
- [ ] **QUOT-02**: User can select product type and options on the quote form
- [ ] **QUOT-03**: User can select urgency option with visible % surcharge on the form
- [ ] **QUOT-04**: User receives automatic confirmation email after form submission with quote ID
- [ ] **QUOT-05**: Admin receives notification email with all form data and uploaded images
- [ ] **QUOT-06**: User can see production timeline information (2-10 hét) on product/form pages

### Bilingual (LANG)

- [ ] **LANG-01**: User can view all content in Hungarian and English
- [ ] **LANG-02**: User can switch language via visible language switcher
- [ ] **LANG-03**: Each language version has SEO-friendly URLs (hu/en prefix or subdomain)

### Trust & Information (TRST)

- [ ] **TRST-01**: User can browse FAQ section with common questions and answers
- [ ] **TRST-02**: User can see payment information (előreutalás + Revolut részletek)
- [ ] **TRST-03**: User can read GDPR-compliant privacy policy and data handling notice
- [ ] **TRST-04**: User can click through to Instagram profile from the website
- [ ] **TRST-05**: User can contact via email link from the website

### Foundation (FNDN)

- [ ] **FNDN-01**: Website loads fast on mobile (PageSpeed 90+ mobile score)
- [ ] **FNDN-02**: Website has responsive design optimized for mobile-first (Instagram audience)
- [ ] **FNDN-03**: Image uploads are validated, compressed, and securely stored
- [ ] **FNDN-04**: Website has SSL certificate and basic security (Wordfence or equivalent)
- [ ] **FNDN-05**: Website has basic SEO setup (meta tags, sitemap, structured data)

### Line Art Research (LART)

- [ ] **LART-01**: Research report on external tools/services for converting pet photos to vectorized 2D line art
- [ ] **LART-02**: Pricing recommendation for offering photo-to-line-art as a paid service

## v2 Requirements

Deferred to future release. Tracked but not in current roadmap.

### Chatbot (CHAT)

- **CHAT-01**: User can ask pricing questions via chatbot and get instant answers
- **CHAT-02**: User can get FAQ answers via chatbot without searching
- **CHAT-03**: Chatbot supports both Hungarian and English

### Product Configurator (CONF)

- **CONF-01**: User can walk through step-by-step product selection (kiskedvenc típus → termék → opciók → képfeltöltés → árajánlat)
- **CONF-02**: Configurator shows real-time price updates based on selections
- **CONF-03**: Configurator works on mobile with progressive disclosure

### Custom Theme (CSTM)

- **CSTM-01**: Egyedi webdesign készítése (custom design)
- **CSTM-02**: Egyedi webdesign lefejlesztése (custom-built website replacing template)

### Enhanced Communication (COMM)

- **COMM-01**: User receives automated status update emails during production
- **COMM-02**: User can view testimonials and customer gallery (korábbi munkák)
- **COMM-03**: Design preview/approval workflow before production starts

## Out of Scope

Explicitly excluded. Documented to prevent scope creep.

| Feature | Reason |
|---------|--------|
| Online fizetés (kártyás/PayPal/Stripe) | Előreutalás és Revolut elegendő, nincs gateway költség |
| Mobilalkalmazás | Web-first megközelítés, mobil-optimalizált weboldal elegendő |
| Vásárlói fiók/regisztráció | Árajánlat-alapú modell, nem kosaras webshop |
| Rendelés státusz követés (önkiszolgáló) | Email kommunikáció elegendő v1-ben |
| ERP / automatikus rendeléskezelés | Túl komplex, kézi kezelés elég az indulásnál |
| AI line art integráció a weboldalba | Külső eszközként használják, nem webshop feature |
| 3D előnézet / AR | Túl komplex, nem szükséges az árajánlat-alapú modellhez |
| Kosár / checkout folyamat | Az üzleti modell árajánlat-alapú, nem azonnali vásárlás |

## Traceability

Which phases cover which requirements. Updated during roadmap creation.

| Requirement | Phase | Status |
|-------------|-------|--------|
| PROD-01 | Phase 2 | Pending |
| PROD-02 | Phase 2 | Pending |
| PROD-03 | Phase 2 | Pending |
| PROD-04 | Phase 2 | Pending |
| PROD-05 | Phase 2 | Pending |
| QUOT-01 | Phase 3 | Pending |
| QUOT-02 | Phase 3 | Pending |
| QUOT-03 | Phase 3 | Pending |
| QUOT-04 | Phase 3 | Pending |
| QUOT-05 | Phase 3 | Pending |
| QUOT-06 | Phase 3 | Pending |
| LANG-01 | Phase 2 | Pending |
| LANG-02 | Phase 2 | Pending |
| LANG-03 | Phase 1 | Pending |
| TRST-01 | Phase 4 | Pending |
| TRST-02 | Phase 4 | Pending |
| TRST-03 | Phase 4 | Pending |
| TRST-04 | Phase 4 | Pending |
| TRST-05 | Phase 4 | Pending |
| FNDN-01 | Phase 6 | Pending |
| FNDN-02 | Phase 1 | Pending |
| FNDN-03 | Phase 3 | Pending |
| FNDN-04 | Phase 1 | Pending |
| FNDN-05 | Phase 6 | Pending |
| LART-01 | Phase 5 | Pending |
| LART-02 | Phase 5 | Pending |

**Coverage:**
- v1 requirements: 26 total
- Mapped to phases: 26
- Unmapped: 0

---
*Requirements defined: 2026-02-09*
*Last updated: 2026-02-09 after roadmap creation*
