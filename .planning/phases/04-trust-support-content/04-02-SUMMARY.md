# Phase 04 Plan 02: Privacy Policy & Contact Links Summary

## Result: COMPLETE

**Phase:** 04-trust-support-content
**Plan:** 02 — GDPR-compliant bilingual privacy policy and Instagram + email contact links
**Completed:** 2026-02-10
**Duration:** ~7 minutes

## One-liner

Comprehensive Hungarian GDPR privacy policy (HU + EN) with data controller, legal basis, retention periods, NAIH supervisory authority, and Instagram/email contact links in navigation menus.

## What Was Built

Complete trust and contact infrastructure:
- **2 Privacy Policy pages** (HU: ID 53 at /adatvedelmi-tajekoztato/, EN: ID 54 at /en/privacy-policy-2/)
- **Hungarian GDPR compliance** with all required sections: data controller info, legal basis per purpose (contract/legitimate interest/consent/legal obligation), retention periods (7 years for orders, 1 year for quotes), data subject rights (Articles 15-22), NAIH supervisory authority, cookie policy, data security measures, data transfer disclosures
- **WordPress privacy policy setting** configured to HU page (ID 53)
- **Navigation menu integration** for privacy policy pages (both HU and EN menus)
- **Instagram contact link** (https://instagram.com/serenity.memorials) in HU and EN menus [placeholder]
- **Email contact link** (mailto:info@serenityhu.com) in HU and EN menus [placeholder]
- **Polylang trust content strings** registered in functions.php (privacy-policy-label, payment-info-label, faq-label, contact-email-label, contact-instagram-label, follow-instagram, contact-us)
- **TEMPLATE-SETUP.md updated** with Phase 4 footer link URLs for Elementor template completion

## Tasks Completed

| # | Task | Commit | Status |
|---|------|--------|--------|
| 1 | Create bilingual GDPR privacy policy pages | 5c7be7e | ✓ |
| 2 | Add Instagram and email contact links to site navigation and footer | 7e3c748 | ✓ |

## Key Files

### Created

- Privacy Policy page HU (ID 53) - server-side via WP-CLI
- Privacy Policy page EN (ID 54) - server-side via WP-CLI

### Modified

- `wp-theme-build/hello-child/functions.php` — Added `serenity_register_trust_content_strings()` function to register Polylang strings for trust content labels (7 strings for footer/nav use)
- `wp-theme-build/TEMPLATE-SETUP.md` — Added Phase 4 footer links section with privacy policy, payment info, FAQ URLs, and Instagram/email contact URLs with placeholder notes

### Server-side

- Privacy policy pages created and linked via Polylang (HU↔EN)
- WordPress privacy policy setting (wp_page_for_privacy_policy) set to HU page
- Navigation menu items added: privacy policy, Instagram, email (HU and EN menus)

## Technical Decisions

| Decision | Rationale | Impact |
|----------|-----------|--------|
| GDPR-specific content for Hungary | Legal requirement for EU/Hungary businesses processing personal data | Privacy policy includes Hungarian-specific legal references: NAIH supervisory authority, 7-year retention for accounting, Hungarian legal basis explanations |
| Privacy policy in both languages | Bilingual site requires bilingual legal documentation | Users can read privacy policy in their preferred language, improves trust for international customers |
| Placeholder contact info | Real business email and Instagram handle not yet available | Instagram (serenity.memorials) and email (info@serenityhu.com) marked as placeholders in TEMPLATE-SETUP.md for update before launch |
| WordPress privacy policy setting | WordPress core feature for GDPR compliance | Enables "Privacy Policy" link in WordPress admin, integrates with plugins like WooCommerce for consent flows |
| Polylang string registration | Footer/nav labels need translation | Registered 7 trust content strings (privacy-policy-label, payment-info-label, faq-label, contact-email-label, contact-instagram-label, follow-instagram, contact-us) for use in Elementor footer template |

## Deviations from Plan

None - plan executed exactly as written.

## Privacy Policy Coverage

The privacy policy includes all GDPR-required elements for Hungarian businesses:

1. **Data Controller Information** (GDPR Article 13(1)(a))
   - Business name: Serenity 3D Memorials [placeholder]
   - Email: info@serenityhu.com [placeholder]
   - Address: [placeholder]

2. **Purpose and Legal Basis** (GDPR Article 13(1)(c))
   - Quote request: Pre-contractual measures (Article 6(1)(b))
   - Customer communication: Legitimate interest (Article 6(1)(f))
   - Marketing emails: Consent (Article 6(1)(a))
   - Invoicing: Legal obligation (Article 6(1)(c))

3. **Data Collected** (GDPR Article 13(1)(c))
   - Quote form: name, email, phone, pet photos (max 5, 25MB total), product selection, notes
   - Payment: bank transfer details (no credit card storage)
   - Cookies: session cookie, Polylang language preference (30 days)

4. **Retention Periods** (GDPR Article 13(2)(a))
   - Order data: 7 years (Hungarian accounting/tax law)
   - Quote requests: 1 year
   - Session cookies: Until browser close
   - Language preference cookie: 30 days

5. **Data Subject Rights** (GDPR Article 13(2)(b))
   - Right of access (Article 15)
   - Right to rectification (Article 16)
   - Right to erasure (Article 17)
   - Right to data portability (Article 20)
   - Right to object (Article 21)
   - Contact email provided for exercising rights

6. **Supervisory Authority** (GDPR Article 13(2)(d))
   - Nemzeti Adatvédelmi és Információszabadság Hatóság (NAIH)
   - Website: https://naih.hu/
   - Address: 1055 Budapest, Falk Miksa utca 9-11.
   - Email: ugyfelszolgalat@naih.hu
   - Phone: +36 1 391 1400

7. **Cookie Policy**
   - Necessary cookies: session, Polylang language preference
   - Third-party cookies: None currently (analytics may be added in Phase 6 with consent)

8. **Data Security**
   - HTTPS encryption, regular backups, access restriction, password-protected admin

9. **Data Transfer**
   - Email provider: Brevo (Sendinblue)
   - Hosting provider: [placeholder]
   - Accountant: Billing data only
   - No data sharing for marketing purposes

## Verification Results

All success criteria met:

- ✓ Privacy Policy pages accessible at /adatvedelmi-tajekoztato/ (HU) and /en/privacy-policy-2/ (EN)
- ✓ Privacy policy includes GDPR-required sections: data controller, legal basis, retention, rights, NAIH
- ✓ WordPress Settings > Privacy points to the HU privacy policy page (ID 53)
- ✓ Instagram and email links in both HU and EN navigation menus
- ✓ Polylang strings registered for trust content labels (7 strings)
- ✓ TEMPLATE-SETUP.md updated with Phase 4 footer URLs
- ✓ No PHP errors on any page
- ✓ HU privacy policy contains 10 GDPR references and 1 NAIH reference
- ✓ EN privacy policy contains NAIH reference
- ✓ Both privacy pages return HTTP 200 status

## Notes

- **Placeholder contact information**: Instagram URL (serenity.memorials) and email (info@serenityhu.com) are placeholders from Phase 4 research. Update with real business contact information before launch.
- **Privacy policy placeholders**: Data controller name, business address, and hosting provider name are placeholders. Update with real business information before launch.
- **English privacy policy slug**: Created as "privacy-policy-2" because page ID 3 already has slug "privacy-policy" (no Polylang assignment, likely leftover from WordPress default page).
- **Footer template editing**: TEMPLATE-SETUP.md now includes concrete footer link URLs. Footer Column 2 (Links) and Column 3 (Contact) sections ready for Elementor visual editing.
- **Future trust pages**: Payment Information and FAQ pages referenced in TEMPLATE-SETUP.md will be created in subsequent Phase 4 plans.

## Self-Check: PASSED

All verification checks completed successfully:
- ✓ Privacy policy pages exist (IDs 53, 54)
- ✓ Pages accessible via public URLs (HTTP 200)
- ✓ GDPR content present (data controller, legal basis, retention, rights, NAIH)
- ✓ WordPress privacy policy setting configured
- ✓ Navigation menus include privacy policy and contact links
- ✓ No PHP errors
- ✓ functions.php deployed with trust content string registration
- ✓ TEMPLATE-SETUP.md updated with Phase 4 footer links
