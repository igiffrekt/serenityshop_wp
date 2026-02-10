# Serenity — 3D Nyomtatott Kisallat Emlekek Webshop

## What This Is

Egyedi, premium ketnylelvu (HU+EN) WordPress webshop 3D nyomtatott kisallat szobrok es kapcsolodo emlekek (urna, tabla, lampa, Funko Pop babu, kulcstarto) ertekesitesere. Arajanlat-alapu rendelesi modell kepfeltoltessel, kivaaltva az Instagram DM-alapu folyamatot. Agntix-inspired premium megjelenessel, Rank Math SEO-val es ketnytelvu hreflang indexelessel.

## Core Value

A vasarlo egyszeruen es gyorsan tudjon szemelyre szabott kisallat emleket rendelni — kepfeloltestol az arajanllatig — anelkul, hogy DM-ben kelljen egyeztetni.

## Current State

**Version:** v1.0 MVP — shipped 2026-02-11
**URL:** https://mm.wedopixels.hu/
**Status:** Launch-ready (WooCommerce coming-soon mode still active)

**Tech stack:**
- WordPress + WooCommerce (quote-based model, no cart/checkout)
- Elementor page builder + Hello child theme
- Polylang Pro 3.7.7 (bilingual HU+EN)
- LiteSpeed Cache + QUIC.cloud
- Rank Math SEO (Product schema, XML sitemap)
- Contact Form 7 + Flamingo (quote system)
- Brevo SMTP (transactional email)
- WooCommerce Product Add-Ons (options/surcharges)

**Codebase:** 1,282 LOC (PHP/CSS/JS) in wp-theme-build/hello-child/

**Pre-launch manual tasks remaining:**
- Complete Elementor header/footer templates visually
- Upload product images (no featured images yet)
- Replace placeholder contact info (Instagram, email)
- Replace placeholder payment info (bank name, IBAN, Revolut)
- Replace placeholder privacy policy info (business name, address)
- Verify/adjust product prices (only szobor 63,000 Ft confirmed)
- Translate Polylang string: "Currently unavailable"
- Disable WooCommerce coming-soon mode

## Requirements

### Validated

- ✓ WordPress bilingual webshop with HU+EN support — v1.0
- ✓ 6 product types with fixed prices, options, and surcharges — v1.0
- ✓ Mobile-optimized product gallery — v1.0
- ✓ Product availability toggle (admin) with "Currently unavailable" display — v1.0
- ✓ Quote request form with pet photo upload (max 5, 25MB) — v1.0
- ✓ Urgency surcharge option on quote form — v1.0
- ✓ Auto-confirmation email with quote ID (QUOTE-YYYYMMDDHHmmss) — v1.0
- ✓ Admin notification email with form data and images — v1.0
- ✓ Production timeline (2-10 het) on product and form pages — v1.0
- ✓ Language switcher (text "HU / EN") — v1.0
- ✓ SEO-friendly bilingual URLs (/en/ prefix) — v1.0
- ✓ FAQ section (15 items, 4 categories, accordion) — v1.0
- ✓ Payment information page (bank transfer + Revolut) — v1.0
- ✓ GDPR privacy policy with NAIH link — v1.0
- ✓ Instagram and email contact links — v1.0
- ✓ PageSpeed 90+ mobile score — v1.0
- ✓ SEO setup: Rank Math, Product schema, XML sitemap, meta tags — v1.0
- ✓ Bilingual hreflang (hu/en/x-default) indexing — v1.0
- ✓ SSL certificate and basic security — v1.0
- ✓ Image upload validation and secure storage — v1.0
- ✓ Line art research report with pricing recommendation — v1.0

### Active

(None — define with `/gsd:new-milestone`)

### Out of Scope

- Online fizetes (kartyas/PayPal/Stripe) — eloreutalas es Revolut elegendo
- Mobilalkalmazas — web-first megkozelites
- Vasarloi fiok/regisztracio — arajanlat-alapu modell
- Rendeles statusz kovetes (onkiszolgalo) — email elegendo
- ERP / automatikus rendeleskezeles — tul komplex, kezi kezeles eleg
- AI line art integracio a weboldalba — kulso eszkozkent hasznaljak
- 3D elonezet / AR — tul komplex
- Kosar / checkout folyamat — az uzleti modell arajanlat-alapu

## Context

- **v1.0 shipped:** 6 phases, 14 plans executed in ~3 hours across 2 days
- **Infrastructure:** mm.wedopixels.hu on LiteSpeed hosting, WP-CLI available
- **SSH:** `ssh -i ~/.ssh/id_rsa wedopixe1@152.53.66.114`
- **WP-CLI path:** `/var/www/180b5e24-212c-47e2-b464-84cfc5107a3e/mm.wedopixels.hu/`
- **Line art research:** Phased approach recommended — manual first, API after >100 req/month
- **Known limitations:** Polylang Pro 3.7.7 lacks WooCommerce integration (manual filters), Rank Math free lacks sitemap hreflang (HTML head tags sufficient)

## Key Decisions

| Decision | Rationale | Outcome |
|----------|-----------|---------|
| Fokozatos fejlesztes (alap > bovitett) | Gyorsabban piacra kerul az alap webshop | ✓ Good — v1.0 shipped in 2 days |
| WordPress sablon alap fazisban | Koltseghatekony indulas | ✓ Good — Hello theme + Elementor works |
| Arajanlat-alapu modell (nem kosar) | Termekek szemelyre szabottak | ✓ Good — CF7 + Flamingo handles quotes |
| Agntix-inspired design system | Premium megjelenes | ✓ Good — consistent branding |
| Polylang Pro for bilingual | Ketnytelvu URL-ek, hreflang | ⚠ Revisit — lacks WC integration, needed manual filters |
| WooCommerce Product Add-Ons ($79/yr) | Options/surcharges on products | ✓ Good — works with quote model |
| Brevo SMTP (free 300/day) | Reliable email delivery | ✓ Good — sufficient for launch volume |
| Rank Math SEO (free) | Product schema + sitemap | ✓ Good — better free features than Yoast |
| CF7 + Flamingo for quotes | Form + admin tracking | ✓ Good — quote ID, admin columns work |
| LiteSpeed Cache + QUIC.cloud | Performance optimization | ✓ Good — PageSpeed 90+ achieved |

---
*Last updated: 2026-02-11 after v1.0 milestone*
