# Phase 4: Trust & Support Content - Research

**Researched:** 2026-02-10
**Domain:** WordPress static content pages + GDPR compliance + FAQ architecture
**Confidence:** HIGH

## Summary

Phase 4 requires building trust-building and support content pages: FAQ section, payment information page, GDPR-compliant privacy policy, and contact links (Instagram, email). This is primarily a **content strategy and page architecture** task, not a complex technical implementation. The infrastructure is already in place: Elementor Pro for page templates, Polylang Pro for bilingual translations, and WordPress core includes a built-in privacy policy generator (since version 4.9.6).

The key decisions are: (1) **FAQ structure** — accordion-based vs dedicated FAQ plugin with schema markup, (2) **Privacy policy approach** — WordPress built-in generator vs premium plugin like WP Legal Pages, (3) **Contact integration** — Social Icons widget vs custom footer links. Research shows dedicated FAQ plugins with schema markup provide significant SEO benefits (20-40% CTR improvement in 2026 AI-powered search), while WordPress's built-in privacy policy generator provides a solid GDPR foundation that can be enhanced with manual customization for Hungarian-specific requirements.

Payment information is straightforward static content (bank transfer details + Revolut account info), requiring no specialized plugins. The architecture follows a simple pattern: create pages in WordPress, build with Elementor, translate with Polylang, add to site navigation.

**Primary recommendation:** Use Elementor's native Accordion widget or a lightweight FAQ plugin (Helpie FAQ) with schema markup support for SEO, leverage WordPress's built-in privacy policy generator with manual GDPR enhancements for Hungary, create payment information as a standard Elementor page, and integrate contact links using Elementor's Social Icons and Contact widgets in the header/footer templates.

## Standard Stack

### Core
| Library | Version | Purpose | Why Standard |
|---------|---------|---------|--------------|
| **Elementor Pro** | 3.x+ | Page builder for content pages | Already installed, supports static page templates, accordion widgets, social icons, mobile-responsive design |
| **Polylang Pro** | 3.7.7+ | Bilingual content translation | Already installed, translates pages and static strings, SEO-friendly URLs |
| **WordPress Core** | 6.5+ | Privacy policy generator (since 4.9.6) | Built-in feature, auto-generates GDPR-compliant privacy policy template based on active plugins/theme |
| **Contact Form 7** | 5.x+ | Email contact form | Already installed, works with Multilingual CF7 with Polylang for bilingual forms |

### Supporting
| Library | Version | Purpose | When to Use |
|---------|---------|---------|-------------|
| **Helpie FAQ** | 2.x+ | FAQ plugin with schema markup | If dedicated FAQ post type + schema.org FAQPage markup is desired for SEO (free version sufficient) |
| **WP Legal Pages** | 3.x+ | Privacy policy generator (premium) | If WordPress built-in generator insufficient, provides 30+ legal templates including GDPR, CCPA, cookie policies (free version available) |
| **Rank Math SEO** | 1.x+ | Schema markup management | Planned for Phase 6, supports FAQPage schema in free version |

### Alternatives Considered
| Instead of | Could Use | Tradeoff |
|------------|-----------|----------|
| Elementor Accordion widget | Dedicated FAQ plugin (Ultimate FAQ, Helpie FAQ) | Accordion is simpler/faster, FAQ plugin provides dedicated post type + admin management + schema markup for SEO (20-40% CTR improvement) |
| WordPress built-in privacy policy | WP Legal Pages premium (€39/year) | Built-in is free and adequate for GDPR basics, WP Legal Pages offers 30+ templates + automatic updates for changing laws + cookie consent banner |
| Elementor Social Icons widget | Manual footer HTML links | Widget is visual/no-code, supports icon styling, mobile-responsive; manual HTML requires theme editing |

**Installation:**
```bash
# Optional: Helpie FAQ (if choosing dedicated FAQ plugin)
wp plugin install helpie-faq --activate

# Optional: WP Legal Pages (if choosing premium privacy policy solution)
# Free version: wp plugin install wplegalpages --activate
# Pro version: manual upload from https://wplegalpages.com/

# Core dependencies already installed:
# - Elementor Pro ✓
# - Polylang Pro ✓
# - Contact Form 7 ✓
```

## Architecture Patterns

### Recommended Page Structure
```
WordPress Pages/
├── FAQ (HU: GYIK)
│   ├── Accordion sections or FAQ posts
│   ├── Categories: Rendelés, Fizetés, Szállítás, Termékek
│   └── Bilingual: HU + EN translations
├── Payment Information (HU: Fizetési információk)
│   ├── Bank transfer details (számlaszám, név, közlemény)
│   ├── Revolut account details (@username or link)
│   ├── Payment timeline expectations
│   └── Bilingual static content
├── Privacy Policy (HU: Adatvédelmi tájékoztató)
│   ├── Generated via WordPress Settings > Privacy
│   ├── Manual GDPR enhancements for Hungary
│   ├── Cookie policy section
│   └── Bilingual translations
└── Contact (integrated into header/footer)
    ├── Email link (mailto:)
    ├── Instagram profile link
    └── Quote request form link (already exists from Phase 3)

Navigation/
├── Main menu: FAQ, Payment Info, Privacy Policy
└── Footer: Social icons (Instagram), email contact, privacy policy link
```

### Pattern 1: FAQ Section with Accordion
**What:** User-friendly collapsible FAQ sections organized by category
**When to use:** When simplicity and performance are priorities over advanced SEO

**Elementor Accordion Widget Approach:**
```
Elementor Page: FAQ (HU) / FAQ (EN)
1. Drag Accordion widget onto page
2. Add FAQ items with Title (question) + Content (answer)
3. Group by categories using Headings between accordions:
   - Rendelés / Ordering
   - Fizetés / Payment
   - Szállítás / Delivery
   - Termékek / Products
4. Translate entire page in Polylang (duplicate page structure)
5. Style accordion with brand colors (#F4F0EA beige, #141414 charcoal)
```

**Pros:** Fast setup, no plugin needed, full visual control, mobile-responsive
**Cons:** No schema markup (unless added manually), FAQs not reusable, harder to manage 30+ questions

**Source:** [Elementor Accordion Widget](https://elementor.com/help/accordion-widget/), [Building Fast FAQs in Elementor](https://medium.com/@morillasofi415_5848/building-fast-structured-faqs-in-elementor-with-questionar-dd5d2b7a0723)

### Pattern 2: FAQ Plugin with Schema Markup
**What:** Dedicated FAQ post type with schema.org FAQPage structured data
**When to use:** When SEO is critical and FAQ list will grow beyond 20+ items

**Helpie FAQ Plugin Approach:**
```
1. Install Helpie FAQ plugin
2. Create FAQ posts (CPT: helpie_faq)
   - Assign categories (Rendelés, Fizetés, etc.)
   - Assign tags for cross-referencing
3. Translate FAQ posts via Polylang (CPT support)
4. Insert FAQ section using:
   - Shortcode: [helpie_faq]
   - Elementor widget: Drag "Helpie FAQ" widget
   - Display mode: Accordion, Toggle, or List
5. Schema markup automatically added to <head>
```

**Schema.org FAQPage Benefits (2026):**
- Rich snippets in Google search (dropdown FAQ answers)
- 20-40% CTR improvement from enhanced search appearance
- AI-powered search optimization (Google AI Overviews, ChatGPT, Perplexity rely on schema)
- E-E-A-T signal boost for authority and trustworthiness

**Pros:** Semantic structure, schema markup, admin-friendly for 30+ FAQs, reusable content, SEO benefits
**Cons:** Additional plugin dependency, slightly more complex setup

**Source:** [Helpie FAQ Elementor Widget](https://helpiewp.com/elementor-accordion-faq-widget/), [Schema Markup 2026 Guide](https://almcorp.com/blog/schema-markup-detailed-guide-2026-serp-visibility/), [FAQ Schema Benefits](https://www.clickrank.ai/schema-markup/)

### Pattern 3: WordPress Built-in Privacy Policy Generator
**What:** WordPress core feature (since 4.9.6) that auto-generates privacy policy template
**When to use:** For GDPR compliance with manual customization for Hungary

**Setup Workflow:**
```
WordPress Admin:
1. Navigate to Settings > Privacy
2. Click "Create New Page" (if no privacy policy exists)
3. WordPress auto-generates template with sections based on:
   - Active theme (data collection points)
   - Active plugins (WooCommerce, CF7, LiteSpeed Cache, etc.)
4. Review auto-generated content:
   - WooCommerce: customer data, order data, cookies
   - Contact Form 7: form submission data storage
   - Polylang: language preference cookies
5. Manual enhancements for Hungary GDPR:
   - Data controller contact info (email, address)
   - Legal basis for processing (contract, consent, legitimate interest)
   - Data retention periods
   - Data subject rights (access, rectification, erasure, portability)
   - Cookie policy section
   - Link to Hungarian Data Protection Authority (NAIH)
6. Translate to English via Polylang
7. Set page in Settings > Privacy > "Privacy Policy Page"
```

**Hungarian GDPR Requirements:**
- Data controller identification
- Purpose specification (no broad purposes like "HR management")
- Legal basis per purpose
- Data retention timeline
- User rights explanation (GDPR Articles 15-22)
- Cookie consent (ePrivacy Directive)
- Link to supervisory authority: [NAIH.hu](https://naih.hu/)

**Pros:** Free, integrated, auto-updates based on plugin changes, adequate for basic GDPR
**Cons:** Generic content requires manual customization, no automatic legal updates

**Source:** [WordPress Privacy Tools](https://www.wpbeginner.com/beginners-guide/how-to-add-a-privacy-policy-in-wordpress/), [Hungary GDPR Overview](https://www.dlapiperdataprotection.com/index.html?t=law&c=HU), [GDPR Requirements Hungary](https://iclg.com/practice-areas/data-protection-laws-and-regulations/hungary)

### Pattern 4: Payment Information Page
**What:** Static Elementor page with bank transfer and Revolut payment details
**When to use:** For Hungarian e-commerce bank transfer payment option

**Content Structure:**
```
Elementor Page: Fizetési információk / Payment Information

Section 1: Előreutalás / Bank Transfer
- Heading: "Banki átutalás" / "Bank Transfer"
- Text: "Kérjük, a megrendelt összeg előre utalása..."
- List widget:
  • Bank name: [Bank neve]
  • Account holder: [Számlatulajdonos neve]
  • Account number (IBAN): HU12 3456 7890 1234 5678 9012 3456
  • Reference (közlemény): Quote ID (received in confirmation email)
- Timeline: "Az átutalás feldolgozása 1-2 munkanap" / "Processing time 1-2 business days"

Section 2: Revolut
- Heading: "Revolut fizetés" / "Revolut Payment"
- Text: "Revolut felhasználók számára..."
- Revolut details:
  • Revolut username: @serenity_memorials (example)
  • Or: Revolut.Me link for instant payment
  • Or: QR code for mobile payment
- Timeline: "Revolut fizetés azonnal feldolgozódik" / "Instant settlement"

Section 3: Payment Confirmation
- Text: "Kérjük, email értesítsen az utalásról..."
- Contact email link: info@example.com
```

**Revolut Business Integration Options:**
1. **Simple:** Display Revolut username (@username) for manual transfer
2. **Link:** Revolut.Me payment link (e.g., https://revolut.me/username)
3. **Advanced:** Revolut Pay API integration (deferred to future, requires Grow plan €25/month)

**Hungarian Payment Preferences:**
- Bank transfer is popular for larger purchases due to simplicity/security
- Instant Payment System (HIPS) available 24/7 with instant confirmation
- No specific regulatory requirements for displaying payment details

**Pros:** Simple static content, no plugin needed, easy to update, bilingual via Polylang
**Cons:** Manual payment processing, no automated confirmation

**Source:** [Revolut Business Hungary](https://www.revolut.com/en-HU/business/revolut-pay/), [Hungary Payment Methods](https://stripe.com/resources/more/payments-in-hungary), [Hungarian Payment Rails](https://www.transfi.com/blog/hungarys-payment-rails-how-they-work---giro-sepa-real-time-transfers)

### Pattern 5: Contact Links Integration
**What:** Instagram and email contact links in header, footer, and contact page
**When to use:** For social proof and direct communication channels

**Elementor Social Icons Widget:**
```
Header/Footer Template (Elementor):
1. Drag Social Icons widget
2. Add icons:
   - Instagram: Link to https://instagram.com/serenity.memorials
     Icon: Instagram (FontAwesome or custom icon)
   - Email: mailto:info@serenityhu.com
     Icon: Envelope
3. Style:
   - Icon color: #141414 charcoal (brand)
   - Hover color: #F4F0EA beige
   - Size: 24px (mobile), 28px (desktop)
   - Spacing: 16px gap
4. Mobile responsive: Stack vertically on mobile breakpoint
```

**Contact Page (Optional):**
```
Elementor Page: Contact / Kapcsolat
1. Section: Email contact
   - Heading: "Email cím" / "Email Address"
   - Email link widget: info@serenityhu.com (mailto: link)
2. Section: Instagram profile
   - Heading: "Kövess Instagramon" / "Follow on Instagram"
   - Instagram link widget: https://instagram.com/serenity.memorials
   - Optional: Instagram Feed widget (requires plugin)
3. Section: Quote request form
   - Link to existing CF7 quote form (Phase 3)
   - Button: "Árajánlat kérése" / "Request a Quote"
```

**Email Best Practices:**
- Use `mailto:` links for instant email client opening
- Include subject line: `mailto:info@example.com?subject=Érdeklődés`
- Mobile-friendly: tappable links with min 44px touch target

**Instagram Integration:**
- Simple link: Just hyperlink to profile (no plugin needed)
- Advanced: Instagram Feed plugin (displays posts on website)
  - Not recommended for Phase 4 (adds complexity, performance overhead)
  - Consider for future if social proof gallery is needed

**Pros:** Native Elementor widgets, mobile-responsive, visual editing, no code
**Cons:** None for basic link integration

**Source:** [Elementor Social Icons Widget](https://elementor.com/help/social-icons-widget/), [Elementor Contact Widget](https://elementor.com/help/contact-widget/)

## Don't Hand-Roll

| Problem | Don't Build | Use Instead | Why |
|---------|-------------|-------------|-----|
| Privacy policy content | Custom GDPR text from scratch | WordPress built-in generator + manual review | WordPress auto-generates based on installed plugins (WooCommerce, CF7, etc.), covers 80% of requirements, reduces legal risk of missing critical sections |
| FAQ schema markup | Manual JSON-LD in footer | Helpie FAQ or Rank Math schema | Schema syntax errors break rich snippets, plugins handle validation and updates as Google changes requirements |
| Cookie consent banner | Custom JavaScript modal | WP Cookie Consent plugin (if needed) | GDPR cookie consent requires script blocking, consent logging, geo-targeting — complex legal/technical requirements better handled by specialized plugins |
| Email obfuscation | JavaScript-based email hiding | WordPress `antispambot()` or `mailto:` links | Modern spam bots parse JavaScript, email hiding often breaks accessibility, `mailto:` links with honeypot protection are sufficient |

**Key insight:** Content pages seem simple but have hidden complexity in GDPR compliance (legal requirements), SEO optimization (schema markup), and accessibility (semantic HTML, keyboard navigation). WordPress core + established plugins handle edge cases better than custom solutions.

## Common Pitfalls

### Pitfall 1: GDPR Privacy Policy Too Generic
**What goes wrong:** Using default WordPress privacy policy template without customization fails Hungarian GDPR requirements
**Why it happens:** WordPress auto-generates generic content; Hungarian law requires specific disclosures (data controller, retention periods, legal basis per purpose)
**How to avoid:**
- Add data controller contact information (email, physical address)
- Specify data retention periods per data type (order data: 7 years for tax, form submissions: 1 year, cookies: session/30 days)
- List legal basis per processing purpose (contract, consent, legitimate interest)
- Link to Hungarian Data Protection Authority: https://naih.hu/
- Include cookie policy section with non-essential cookie opt-in
**Warning signs:** Generic phrases like "we collect data to improve services" without specific purposes or legal basis

**Source:** [Hungary Data Protection Overview](https://www.dataguidance.com/notes/hungary-data-protection-overview), [GDPR Guide Hungary](https://www.whitecase.com/insight-our-thinking/gdpr-guide-national-implementation-hungary)

### Pitfall 2: FAQ Section Without Schema Markup
**What goes wrong:** Missing 20-40% CTR improvement from rich snippets in search results
**Why it happens:** Elementor Accordion widget doesn't automatically add schema.org FAQPage markup, only semantic HTML
**How to avoid:**
- Use dedicated FAQ plugin with schema support (Helpie FAQ free version)
- Or add schema manually via Rank Math (planned Phase 6)
- Or add JSON-LD script to page template (advanced)
**Warning signs:** FAQs don't appear as dropdown snippets in Google search, Google Search Console doesn't show FAQPage rich results

**Source:** [Schema Markup 2026 SERP Visibility](https://almcorp.com/blog/schema-markup-detailed-guide-2026-serp-visibility/), [FAQ Schema Structured Data](https://developers.google.com/search/docs/appearance/structured-data/faqpage)

### Pitfall 3: Polylang String Translation Missing for FAQ/Privacy
**What goes wrong:** FAQ questions or privacy policy strings display in wrong language after page translation
**Why it happens:** Polylang translates page content, but plugin-generated strings (FAQ post titles, privacy policy template text) may not auto-translate
**How to avoid:**
- For FAQ plugin: Enable custom post type translation in Polylang settings (Settings > Languages > Custom post types)
- For privacy policy: Manually duplicate page and translate in WordPress editor, don't rely on auto-translation
- For dynamic strings: Use Polylang String Translations (Languages > String translations) to translate plugin-generated text
**Warning signs:** Language switcher toggles URL but content remains in original language, mixed Hungarian/English text on same page

**Source:** [Polylang Custom Post Types](https://polylang.pro/documentation/support/guides/multilingual-custom-post-types-and-taxonomies/), [Polylang Translating Pages](https://polylang.pro/documentation/support/getting-started/translating-pages-posts-categories-and-tags/)

### Pitfall 4: Mobile Contact Links Too Small or Non-Tappable
**What goes wrong:** Users on mobile can't click Instagram/email links in footer due to small touch targets
**Why it happens:** Desktop-sized icons (16px) copied to mobile without responsive adjustments
**How to avoid:**
- Set minimum touch target size: 44x44px (Apple HIG, Material Design)
- Use Elementor responsive controls to increase icon size on mobile
- Add padding around icons: min 8px spacing
- Test on real devices (iOS Safari, Android Chrome)
**Warning signs:** Users report "can't click Instagram link on phone", high bounce rate on mobile contact page

**Source:** [Elementor Mobile Responsive Design](https://elementor.com/blog/web-design-best-practices/), [Web Design Best Practices 2026](https://elementor.com/blog/web-design-best-practices/)

### Pitfall 5: Payment Page Missing Critical Details
**What goes wrong:** Customers don't know how to complete bank transfer (missing reference code, account number format unclear)
**Why it happens:** Assuming users understand payment process without explicit instructions
**How to avoid:**
- Display full IBAN format: HU + 24 digits, spaced for readability
- Highlight reference/közlemény field: "IMPORTANT: Include your Quote ID as reference"
- Add payment confirmation instructions: "Email us after transfer with transaction screenshot"
- Show expected processing timeline: "1-2 business days for bank transfer, instant for Revolut"
- Include fallback contact: "Questions? Email info@serenityhu.com"
**Warning signs:** Support emails asking "how do I pay?", delayed payments due to missing reference codes

**Source:** [Hungary Payment Methods](https://norbr.com/library/payworldtour/payment-methods-in-hungary/), [Revolut Business Hungary](https://www.revolut.com/en-HU/business/business-api/)

## Code Examples

Verified patterns from official sources:

### Elementor Accordion Widget Setup
```php
// No code needed - visual Elementor editor
// Source: https://elementor.com/help/accordion-widget/

Steps in Elementor Editor:
1. Search for "Accordion" widget in left panel
2. Drag onto page
3. Add items:
   - Item 1 Title: "Mennyi időbe telik a rendelés elkészítése?"
   - Item 1 Content: "A gyártási idő 2-10 hét..."
   - Item 2 Title: "Milyen fizetési módokat fogadnak el?"
   - Item 2 Content: "Banki átutalás és Revolut..."
4. Style > Accordion:
   - Border Color: #141414 (charcoal)
   - Background: #F4F0EA (beige)
   - Typography: Inter font
5. Advanced > Responsive: Adjust for mobile
```

### WordPress Privacy Policy Auto-Generation
```php
// WordPress core function - no custom code needed
// Source: https://developer.wordpress.org/reference/functions/wp_add_privacy_policy_content/

// WordPress auto-calls this for installed plugins
// Example: WooCommerce adds its privacy content automatically

// To access in admin:
// Settings > Privacy > "Select a page for your privacy policy"
// WordPress suggests content from active plugins in right panel

// Manual enhancement example for Hungary:
Data Controller: Serenity 3D Memorials
Email: info@serenityhu.com
Address: [Your business address]

Legal Basis for Processing:
- Customer orders: Contract performance (GDPR Article 6(1)(b))
- Marketing emails: Consent (GDPR Article 6(1)(a))
- Quote requests: Legitimate interest (GDPR Article 6(1)(f))

Data Retention:
- Order data: 7 years (Hungarian tax law)
- Form submissions: 1 year
- Session cookies: Until browser close
- Analytics cookies: 30 days

Data Subject Rights:
- Right to access (Article 15)
- Right to rectification (Article 16)
- Right to erasure (Article 17)
- Right to data portability (Article 20)
Contact: info@serenityhu.com

Supervisory Authority:
Hungarian National Authority for Data Protection and Freedom of Information (NAIH)
Website: https://naih.hu/
```

### Polylang FAQ Translation (Custom Post Type)
```php
// Enable FAQ post type translation in functions.php
// Source: https://polylang.pro/documentation/support/guides/multilingual-custom-post-types-and-taxonomies/

// If using Helpie FAQ plugin, Polylang auto-detects CPT
// No code needed - enable in Settings > Languages > Custom post types

// Alternative: Manual CPT registration filter
add_filter('pll_get_post_types', function($post_types) {
    $post_types['helpie_faq'] = 'helpie_faq'; // FAQ plugin CPT
    return $post_types;
});

// Translation workflow:
// 1. Create FAQ in Hungarian (default language)
// 2. Save FAQ post
// 3. In FAQ list, click "+" icon in EN language column
// 4. Polylang duplicates structure, translate title/content
// 5. Save English version
// 6. Categories and tags translate separately
```

### Schema.org FAQPage Markup (Manual)
```html
<!-- If not using plugin, add to page template -->
<!-- Source: https://developers.google.com/search/docs/appearance/structured-data/faqpage -->

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "Mennyi időbe telik a rendelés elkészítése?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "A gyártási idő 2-10 hét, a termék összetettségétől és a sürgősségi opciótól függően."
      }
    },
    {
      "@type": "Question",
      "name": "Milyen fizetési módokat fogadnak el?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Elfogadunk banki átutalást és Revolut fizetést. Az árajánlatban megadjuk a pontos fizetési részleteket."
      }
    }
  ]
}
</script>
```

### Elementor Social Icons Widget Configuration
```php
// No code needed - visual Elementor editor
// Source: https://elementor.com/help/social-icons-widget/

Steps in Elementor Header/Footer Template:
1. Edit Header template: Templates > Theme Builder > Header
2. Drag "Social Icons" widget to header right
3. Add icons:
   - Instagram:
     URL: https://instagram.com/serenity.memorials
     Icon: Instagram (fab fa-instagram)
   - Email:
     URL: mailto:info@serenityhu.com?subject=Érdeklődés
     Icon: Envelope (fas fa-envelope)
4. Style > Icon:
   - Primary Color: #141414 (charcoal)
   - Secondary Color: #F4F0EA (beige on hover)
   - Size: 28px (desktop), 24px (mobile via responsive control)
   - Spacing: 16px
5. Advanced > Motion Effects: None (performance)
```

### Contact Form 7 Polylang Translation Syntax
```
// CF7 form markup with Polylang curly brace syntax
// Source: https://wordpress.org/plugins/multilingual-contact-form-7-with-polylang/

<label> {Your Name}
    [text your-name] </label>

<label> {Email Address}
    [email your-email] </label>

<label> {Message}
    [textarea your-message] </label>

[submit "{Send}"]

// Translation workflow:
// 1. Languages > String Translations
// 2. Filter by "Contact Form 7" group
// 3. Translate strings:
//    - "Your Name" → "Neved"
//    - "Email Address" → "Email címed"
//    - "Message" → "Üzenet"
//    - "Send" → "Küldés"
```

## State of the Art

| Old Approach | Current Approach | When Changed | Impact |
|--------------|------------------|--------------|--------|
| Custom GDPR privacy policy from scratch | WordPress built-in generator + manual enhancement | WordPress 4.9.6 (May 2018) | Reduces legal risk, auto-updates based on plugins, 80% content auto-generated |
| FAQ as static HTML list | Accordion widgets or dedicated FAQ CPT with schema | 2020-2021 (schema adoption) | 20-40% CTR improvement from rich snippets, AI search optimization in 2026 |
| FAQ on separate pages per category | Single page with accordion/toggle UI | 2019-2020 (UX best practices) | Reduces clicks, improves mobile UX, better for low-volume FAQ (under 50 questions) |
| Email as plain text (spam risk) | `mailto:` links with anti-spam measures | Ongoing | Balances usability (one-click email) with spam protection (WordPress `antispambot()` function) |
| Instagram widget/feed on every page | Simple profile link in header/footer | 2023-2024 (performance focus) | Reduces HTTP requests, avoids Instagram API rate limits, faster page load |
| WPML for multilingual | Polylang for simpler sites | 2015-2020 | Lower cost (€99 vs €199), simpler UI, adequate for 2-language sites without machine translation |
| Cookie consent manual | Cookie consent plugins with geo-targeting | GDPR 2018, ePrivacy updates 2023 | Legal compliance, automatic script blocking, consent logging, geo-targeting EU-only |

**Deprecated/outdated:**
- **Email obfuscation via JavaScript:** Modern spam bots parse JavaScript, breaks accessibility, `mailto:` with server-side obfuscation is sufficient
- **Flash-based FAQ accordions:** Deprecated with Flash EOL (2020), use CSS/JavaScript accordions
- **HTTP links:** All external links must use HTTPS (2018+ Google ranking factor)
- **Non-responsive mobile layouts:** Google mobile-first indexing (2019), desktop-only designs penalized

## Open Questions

1. **FAQ Volume Estimate**
   - What we know: 5 requirements (TRST-01 to TRST-05), common e-commerce FAQ categories (ordering, payment, delivery, products)
   - What's unclear: Expected number of FAQ items (10? 30? 50+?)
   - Recommendation: Start with 15-20 core FAQs, use Elementor Accordion for simplicity. If FAQ grows beyond 30 items or SEO becomes priority, migrate to Helpie FAQ plugin with schema markup. Monitor Google Search Console for rich snippet opportunities.

2. **Cookie Consent Banner Requirement**
   - What we know: GDPR requires cookie consent for non-essential cookies (analytics, marketing). Hungary follows EU ePrivacy Directive.
   - What's unclear: Does Phase 4 include cookie consent banner, or deferred to Phase 6 (Launch Optimization)?
   - Recommendation: Privacy policy page alone is insufficient for GDPR cookie compliance. If using Google Analytics, Facebook Pixel, or marketing cookies, cookie consent banner is legally required. Defer to Phase 6 if no tracking cookies in Phase 4. If needed now, use free plugin: Cookie Notice & Compliance (https://wordpress.org/plugins/cookie-notice/).

3. **Revolut Business Account Setup**
   - What we know: Revolut offers payment options for Hungary (Revolut Pay, Revolut.Me links, manual transfer)
   - What's unclear: Does client already have Revolut Business account? What integration method is preferred (username, payment link, API)?
   - Recommendation: Start with simplest option: display Revolut username or Revolut.Me link on payment page. Revolut Pay API integration requires Grow plan (€25/month) and technical setup — defer to future unless client requests.

4. **Instagram Profile URL**
   - What we know: TRST-04 requires Instagram link
   - What's unclear: What is the actual Instagram profile URL?
   - Recommendation: Placeholder `https://instagram.com/serenity.memorials` in planning. Update with actual URL during implementation. Verify profile is public before linking.

5. **Email Address for Contact**
   - What we know: TRST-05 requires email contact link
   - What's unclear: What is the primary contact email address?
   - Recommendation: Placeholder `info@serenityhu.com` in planning. Confirm with client during implementation. Ensure email is monitored and replies expected within 24-48 hours (GDPR Article 12 requires "without undue delay").

## Sources

### Primary (HIGH confidence)
- [Elementor Accordion Widget Documentation](https://elementor.com/help/accordion-widget/)
- [Elementor Social Icons Widget Documentation](https://elementor.com/help/social-icons-widget/)
- [Polylang Custom Post Types Guide](https://polylang.pro/documentation/support/guides/multilingual-custom-post-types-and-taxonomies/)
- [Polylang Translating Pages Guide](https://polylang.pro/documentation/support/getting-started/translating-pages-posts-categories-and-tags/)
- [WordPress Privacy Policy Generator](https://www.wpbeginner.com/beginners-guide/how-to-add-a-privacy-policy-in-wordpress/)
- [Google FAQPage Structured Data](https://developers.google.com/search/docs/appearance/structured-data/faqpage)
- [Hungary GDPR Data Protection Overview](https://www.dlapiperdataprotection.com/index.html?t=law&c=HU)

### Secondary (MEDIUM confidence)
- [Schema Markup 2026 SERP Visibility Guide](https://almcorp.com/blog/schema-markup-detailed-guide-2026-serp-visibility/) - Verified with Google structured data docs
- [FAQ Page UX Best Practices 2026](https://www.revechat.com/blog/best-faq-page-examples/) - Cross-referenced with multiple UX sources
- [Helpie FAQ Elementor Integration](https://helpiewp.com/elementor-accordion-faq-widget/) - Verified with plugin documentation
- [WP Legal Pages Privacy Policy Generator](https://wordpress.org/plugins/wplegalpages/) - Verified with WordPress.org plugin directory
- [Multilingual Contact Form 7 Polylang](https://wordpress.org/plugins/multilingual-contact-form-7-with-polylang/) - Verified with official plugin repo
- [Hungary Data Protection Laws 2025-2026](https://iclg.com/practice-areas/data-protection-laws-and-regulations/hungary) - Cross-referenced with DLA Piper data protection guide
- [Revolut Business Hungary](https://www.revolut.com/en-HU/business/revolut-pay/) - Official Revolut documentation

### Tertiary (LOW confidence)
- [FAQ Section Design Examples](https://www.sliderrevolution.com/design/faq-section-design-examples/) - Design inspiration, not technical
- [Hungarian Payment Methods Overview](https://norbr.com/library/payworldtour/payment-methods-in-hungary/) - General overview, not regulatory source
- [Elementor Web Design Best Practices 2026](https://elementor.com/blog/web-design-best-practices/) - Marketing content, not technical docs

## Metadata

**Confidence breakdown:**
- Standard stack: **HIGH** - Elementor Pro, Polylang Pro, WordPress core privacy generator are verified installed and documented
- Architecture: **HIGH** - Elementor accordion, page creation, Polylang translation workflows are well-established patterns
- GDPR compliance: **MEDIUM** - WordPress privacy generator provides foundation, but Hungarian-specific requirements require manual legal review
- FAQ schema: **HIGH** - Schema.org FAQPage structured data is documented by Google, benefits verified by multiple 2026 SEO sources
- Payment methods: **MEDIUM** - Revolut business features verified on official site, but Hungarian payment regulation specifics not deeply researched
- Pitfalls: **MEDIUM** - Based on WebSearch and cross-referenced sources, not first-hand experience

**Research date:** 2026-02-10
**Valid until:** 2026-04-10 (60 days for stable WordPress/GDPR domain; schema standards stable, privacy laws slow-changing)
