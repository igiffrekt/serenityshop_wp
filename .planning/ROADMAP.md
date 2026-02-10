# Roadmap: Serenity — 3D Nyomtatott Kisállat Emlékek Webshop

## Overview

This roadmap delivers a professional bilingual (HU+EN) WordPress-based webshop for custom 3D printed pet memorials, replacing Instagram DM-based ordering with a structured quote request system. The journey progresses from foundational infrastructure through product catalog and quote system, ending with trust-building content and research deliverables that enable future enhancements.

## Phases

**Phase Numbering:**
- Integer phases (1, 2, 3): Planned milestone work
- Decimal phases (2.1, 2.2): Urgent insertions (marked with INSERTED)

Decimal phases appear between their surrounding integers in numeric order.

- [x] **Phase 1: WordPress Foundation Setup** - Technical infrastructure and security
- [x] **Phase 2: Bilingual Product Catalog** - Product display with pricing and options
- [x] **Phase 3: Quote Request System** - Core conversion feature with image upload
- [x] **Phase 4: Trust & Support Content** - Information architecture for conversion
- [x] **Phase 5: Line Art Research** - Research deliverable for future automation
- [ ] **Phase 6: Launch Optimization** - Performance, SEO, and final polish

## Phase Details

### Phase 1: WordPress Foundation Setup
**Goal**: Professional hosting environment with WordPress, WooCommerce, and bilingual infrastructure ready for content
**Depends on**: Nothing (first phase)
**Requirements**: FNDN-01, FNDN-02, FNDN-04, LANG-03
**Success Criteria** (what must be TRUE):
  1. Website loads on domain with SSL certificate and basic security active
  2. Mobile viewport renders correctly on iOS and Android devices
  3. Language switcher toggles between Hungarian and English URLs
  4. Admin can log into WordPress and WooCommerce dashboards
  5. Polylang language system is configured before any content creation
**Plans**: 3 plans

Plans:
- [x] 01-01-PLAN.md — WordPress infrastructure: plugin installation, Polylang bilingual config, WP hardening, LiteSpeed Cache, admin roles
- [x] 01-02-PLAN.md — Child theme with Agntix-inspired design system + Elementor header/footer templates with language switcher
- [x] 01-03-PLAN.md — Homepage template (hero + placeholder sections) + Phase 1 verification checkpoint

### Phase 2: Bilingual Product Catalog
**Goal**: Users can browse all 6 product types with photos, descriptions, pricing, and options in both languages
**Depends on**: Phase 1
**Requirements**: PROD-01, PROD-02, PROD-03, PROD-04, PROD-05, LANG-01, LANG-02
**Success Criteria** (what must be TRUE):
  1. User can view all 6 products (szobor, urna, tábla, Funko Pop, kulcstartó, lámpa) with photos and descriptions in Hungarian
  2. User can view the same 6 products with translated content in English
  3. User can see product options and surcharges clearly displayed (egyedi festés felár, lámpa opciók, kulcstartó módosítás)
  4. User browsing on mobile sees optimized product gallery (not tiny desktop thumbnails)
  5. Admin can toggle product availability on/off and unavailable products display "Currently unavailable" to users
**Plans**: 3 plans

Plans:
- [x] 02-01-PLAN.md — Install Polylang for WooCommerce addon, configure WooCommerce quote-based model, install Product Add-ons plugin
- [x] 02-02-PLAN.md — Create all 6 Hungarian products with prices, descriptions, and product add-ons (options/surcharges)
- [x] 02-03-PLAN.md — Translate products to English, build Elementor Single Product template, mobile gallery CSS, Phase 2 verification

### Phase 3: Quote Request System
**Goal**: Users can submit quote requests with pet photos, and admin receives structured notifications
**Depends on**: Phase 2
**Requirements**: QUOT-01, QUOT-02, QUOT-03, QUOT-04, QUOT-05, QUOT-06, FNDN-03
**Success Criteria** (what must be TRUE):
  1. User can submit quote request form with product selection, options, urgency choice, and multiple pet photo uploads
  2. User receives automatic confirmation email immediately after submission with quote ID
  3. Admin receives notification email with all form data, uploaded images, and quote details
  4. Uploaded images are validated (file type, size), compressed, and securely stored
  5. User can see production timeline information (2-10 hét) on product pages and quote form
**Plans**: 3 plans

Plans:
- [x] 03-01-PLAN.md — Install CF7, Flamingo, WP Mail SMTP, Multilingual CF7 plugins + configure SMTP + PHP upload limits + quote ID infrastructure in functions.php
- [x] 03-02-PLAN.md — Build CF7 quote request form with all fields + admin/customer email templates + bilingual translations + production timeline on product pages
- [x] 03-03-PLAN.md — Custom Flamingo admin columns for quote overview + end-to-end Phase 3 verification checkpoint

### Phase 4: Trust & Support Content
**Goal**: Users can access trust-building information and support channels to make informed purchasing decisions
**Depends on**: Phase 3
**Requirements**: TRST-01, TRST-02, TRST-03, TRST-04, TRST-05
**Success Criteria** (what must be TRUE):
  1. User can browse FAQ section with common questions and answers in both languages
  2. User can view payment information page explaining bank transfer and Revolut options
  3. User can read GDPR-compliant privacy policy and data handling notice
  4. User can click Instagram profile link and email contact link from website
**Plans**: 2 plans

Plans:
- [x] 04-01-PLAN.md — Bilingual FAQ pages (15 accordion items, 4 categories) + Payment Information pages (bank transfer IBAN, Revolut details)
- [x] 04-02-PLAN.md — GDPR privacy policy (Hungarian enhancements, NAIH link) + Instagram and email contact links in navigation

### Phase 5: Line Art Research
**Goal**: Research report delivered on external tools/services for pet photo to line art conversion, with pricing recommendation
**Depends on**: Nothing (independent research task)
**Requirements**: LART-01, LART-02
**Success Criteria** (what must be TRUE):
  1. Research report exists documenting evaluated tools/services for pet photo to vectorized 2D line art conversion
  2. Report includes pricing recommendation for offering photo-to-line-art as paid service
  3. Report identifies recommended approach (external tool workflow vs API automation) with cost/benefit analysis
**Plans**: 1 plan

Plans:
- [x] 05-01-PLAN.md — Write line art research report: tool evaluation, pricing recommendation, and phased approach with cost/benefit analysis

### Phase 6: Launch Optimization
**Goal**: Website meets performance and SEO standards for professional launch
**Depends on**: Phase 4
**Requirements**: FNDN-01, FNDN-05
**Success Criteria** (what must be TRUE):
  1. Website achieves PageSpeed Insights mobile score of 90+ on product and quote pages
  2. Website has sitemap.xml, meta tags, and structured data for products
  3. Both language versions are indexed by Google with correct hreflang tags
**Plans**: 3 plans

Plans:
- [ ] 06-01-PLAN.md — LiteSpeed Cache performance optimization (mobile cache, async CSS, JS defer, WebP, QUIC.cloud)
- [ ] 06-02-PLAN.md — Rank Math SEO installation, Product schema with brand, XML sitemap, meta tags for all pages
- [ ] 06-03-PLAN.md — Bilingual hreflang verification, Product schema validation, PageSpeed 90+ confirmation, Search Console readiness

## Progress

**Execution Order:**
Phases execute in numeric order: 1 → 2 → 3 → 4 → 5 → 6

| Phase | Plans Complete | Status | Completed |
|-------|----------------|--------|-----------|
| 1. WordPress Foundation Setup | 3/3 | ✓ Complete | 2026-02-10 |
| 2. Bilingual Product Catalog | 3/3 | ✓ Complete | 2026-02-10 |
| 3. Quote Request System | 3/3 | ✓ Complete | 2026-02-10 |
| 4. Trust & Support Content | 2/2 | ✓ Complete | 2026-02-11 |
| 5. Line Art Research | 1/1 | ✓ Complete | 2026-02-10 |
| 6. Launch Optimization | 0/TBD | Not started | - |
