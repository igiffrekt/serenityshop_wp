# Project Research Summary

**Project:** Serenity - 3D Printed Pet Memorial Webshop
**Domain:** Premium custom e-commerce with quote-based ordering
**Researched:** 2026-02-09
**Confidence:** MEDIUM-HIGH

## Executive Summary

Serenity is a bilingual (HU/EN) custom pet memorial webshop requiring quote-based ordering for 3D printed products. Research reveals the optimal approach is a phased WordPress + WooCommerce build starting with template-based rapid launch, then progressively enhancing with custom development. This domain requires exceptional attention to emotional UX (memorial products demand compassionate design), mobile-first architecture (Instagram-driven audience), and bilingual implementation from day one.

The recommended stack is WordPress 7.0 with WooCommerce 9.x, Polylang Pro for bilingual support, YITH Request a Quote for quote workflow, and WPForms Pro for file uploads. This provides a battle-tested foundation that can handle the quote-based custom product flow while maintaining WooCommerce's proven order management. Later phases should add custom configurator (step-by-step product builder), AI chatbot for FAQ automation, and optionally AI line art generation for plaque products.

Key risks center on three areas: (1) bilingual implementation creating theme lock-in if not architected correctly from start, (2) file upload security and storage chaos without proper validation and optimization, and (3) template-to-custom migration destroying functionality if separation of concerns isn't maintained. These risks are mitigated by installing Polylang before content creation, implementing server-side file validation immediately, and keeping business logic in plugins (not themes) from Phase 1.

## Key Findings

### Recommended Stack

WordPress + WooCommerce provides the industry-standard foundation for custom product e-commerce with proven quote management plugins, robust multilingual support, and massive ecosystem. Research confirms this is the dominant approach for custom product businesses (43% of websites run WordPress, WooCommerce has 5M+ installations).

**Core technologies:**
- **WordPress 6.7+/7.0 + WooCommerce 9.x** — CMS/e-commerce platform with mature plugin ecosystem, proven custom product workflows, and native bilingual support integrations
- **PHP 8.3 + MySQL 8.0/MariaDB 10.6** — WooCommerce official requirements for performance and security (PHP 8.3 offers significant gains over 7.4)
- **Polylang Pro** — Bilingual HU/EN support with superior performance (5% overhead vs WPML's 15-30% database bloat), lower cost ($99/year flat), native taxonomy architecture
- **YITH Request a Quote Premium** — Quote-based ordering replacing "Add to Cart" with "Request Quote", 100K+ installations, hides prices, handles file uploads, integrates with form builders
- **WPForms Pro** — Quote form handling with drag-and-drop builder, multi-file upload, conditional logic, SMTP integration
- **Kadence theme (free → Pro)** — Performance-focused, WooCommerce-optimized, block-based, mobile-responsive foundation

**Critical version requirements:**
- PHP 8.3 (WooCommerce official recommendation for 2026)
- WordPress 7.0 (planned April 2026, raises minimum PHP to 7.4 but recommends 8.3)
- Minimum 4GB RAM hosting for WooCommerce + image uploads + bilingual queries

**Hosting:** SiteGround or Hostinger recommended (99.9% uptime, WooCommerce-optimized, $12-40/month range). Avoid GoDaddy shared hosting (poor WooCommerce performance).

### Expected Features

Research into premium pet memorial shops (PawSculpt, 3D PetShop, PrintMorphPet) and WooCommerce custom product best practices reveals clear feature tiers.

**Must have (table stakes):**
- Multi-file photo upload system (pet photos are core input)
- Quote request form with product customization options
- Bilingual HU/EN support for all content, checkout, emails
- Product gallery/portfolio showcasing previous work
- Transparent base pricing display ("from X HUF")
- Mobile-responsive design (60%+ traffic from Instagram)
- Customer testimonials (high-trust memorial products)
- Clear production timeline expectations (2-10 weeks)
- FAQ section (reduces support load by ~40%)

**Should have (competitive differentiators):**
- 48-hour design preview approval workflow (eliminates "not what I expected" complaints)
- Real-time pricing calculator showing estimates as options selected
- Interactive step-by-step product configurator (94% higher conversion vs basic forms)
- AI chatbot for FAQ/pricing (handles 60-70% of support inquiries)
- Production stage tracking (visual timeline of modeling → printing → painting → QC → shipping)
- Email/SMS order status notifications at production milestones

**Defer (v2+):**
- AI line art generation for plaques (complex, only valuable at scale)
- Custom painting color matching AI (premium feature, defer until painting option popular)
- Instagram Shopping tags (valuable but not blocking)
- AR product preview (high cost, limited value for memorial products)
- Multi-currency support (only if significant international orders)

### Architecture Approach

WordPress plugin-based architecture with strict separation of concerns: theme handles presentation, site-specific plugin handles business logic, WooCommerce manages product/order data structures. This pattern ensures functionality survives theme changes (critical for Phase 1 template → Phase 3 custom migration).

**Major components:**

1. **Theme Layer (Phase 1: template child theme → Phase 3: custom theme)** — Visual presentation, template structure, responsive design. Start with Kadence or Astra parent + child theme for customizations. Later migrate to custom theme incrementally using "Strangler Fig" pattern.

2. **WooCommerce Core + Quote Handler** — Product management, order/quote data structures. YITH Request a Quote plugin replaces cart workflow with quote request. Quotes stored as WooCommerce orders with custom status OR custom post type with product relationships.

3. **Translation Engine (Polylang Pro)** — Bilingual content as separate posts/products with language relationships managed via taxonomies. Must be installed BEFORE content creation. Filters all WordPress queries to return current language only.

4. **Site-Specific Plugin (serenity-helpers → serenity-core)** — ALL business logic lives here, not in theme. Custom post types, REST API endpoints, quote handling, configurator logic, chatbot integration, admin interfaces. Ensures functionality persists across theme changes.

5. **Product Configurator (Later Phase)** — Step-by-step customization with visual preview, real-time pricing, REST API backend. Built on WooCommerce product system (not alongside it) to maintain order flow integration.

6. **File Upload Manager** — Pet photo uploads via WPForms, stored in WordPress Media Library with quote association, server-side validation (MIME type, size, extension), automatic WebP conversion and compression.

**Key architectural patterns:**
- Child theme progressive enhancement (Phase 1)
- Plugin-based business logic (all phases)
- WooCommerce product meta extension for custom fields
- REST API controller pattern for custom endpoints (later phases)
- Translation content duplication (Polylang/WPML)
- Incremental theme migration "Strangler Fig" (Phase 3)

### Critical Pitfalls

1. **Emotional product insensitivity in UX design** — Memorial products require compassionate language, clear product descriptions, authentic imagery. Treating this like generic e-commerce destroys trust during customers' grief. **Mitigation:** Use clear compassionate copy, show real memorial examples, provide detailed FAQs, test with actual pet owners. Address in Phase 1 (cannot be retrofitted).

2. **File upload vulnerability and storage chaos** — WordPress doesn't validate uploads by default, creating security risks. Uploaded 5MB RAW photos multiply storage costs. No systematic naming means manual hunting for customer photos. **Mitigation:** Server-side validation (wp_check_filetype, 5MB limit, JPG/PNG/WebP only), automatic WebP conversion/compression, descriptive naming {order_id}_{customer}_{timestamp}, .htaccess restrictions, automated cleanup for abandoned quotes. Address in Phase 1.

3. **Quote workflow lacks context for manual processing** — Email arrives with incomplete info, designer hunts for photos, no tracking creates duplicate work and dropped quotes. **Mitigation:** Comprehensive quote form capturing all options, structured email notifications with quote ID + direct photo links + timestamp, basic tracking system (spreadsheet → WooCommerce dashboard), 24-48h SLA with automated reminders. Address in Phase 1, enhance in Phase 2-4.

4. **Bilingual implementation creates theme lock-in** — Polylang/WPML modify WordPress core (permalinks, queries, post types). Template theme choices constrain later custom development. Migration can break translations, permalinks, product sync. **Mitigation:** Complete Polylang setup wizard before content creation, choose translation-compatible theme (no proprietary page builders), test language switching immediately, document plugin dependencies, export translation mapping before Phase 3 migration. Address in Phase 1, plan carefully for Phase 3.

5. **Mobile-first ignored despite Instagram audience** — Site designed on desktop then "made responsive" as afterthought. Instagram audience (60%+ mobile) encounters unusable experience: tiny images, unclickable buttons, slow loading. **Mitigation:** Design mobile-first (60% screen for product preview, large touch targets, minimize typing), optimize images (WebP, <1MB, lazy loading), test on real iOS/Android at 3G speed, Lighthouse mobile >90. Address in all phases.

## Implications for Roadmap

Based on research, suggested phase structure balances speed-to-market with sustainable architecture:

### Phase 1: WordPress Foundation + Quote MVP
**Rationale:** Fastest path to launch (2-4 weeks) using proven WordPress + WooCommerce + plugins stack. Validates core business model (quote-based custom pet memorials) with minimal technical risk. Establishes critical bilingual architecture and mobile-first UX foundation that cannot be easily retrofitted later.

**Delivers:**
- Professional website replacing Instagram-only presence
- Bilingual HU/EN product catalog
- Quote request form with multi-file photo upload
- Email-based quote workflow (admin manually processes)
- Bank transfer + Revolut payment instructions
- Product gallery, testimonials, FAQ
- Mobile-responsive design

**Addresses features:** Photo upload system, quote request form, bilingual support, product pages with base pricing, product gallery, FAQ, testimonials, mobile-responsive theme, contact/support page (all from FEATURES.md table stakes)

**Avoids pitfalls:** Emotional UX insensitivity (Phase 1 only), file upload security, bilingual theme lock-in (if architected correctly), mobile-first ignored

**Stack:** WordPress 6.7+, WooCommerce 9.x, Polylang (free → Pro), YITH Request a Quote, WPForms Lite → Pro, Kadence theme (free), hosting with 4GB+ RAM, SSL/HTTPS

**Research flag:** STANDARD PATTERNS — well-documented WordPress setup, no additional research needed. Follow STACK.md recommendations directly.

---

### Phase 2: Email/DM Workflow Automation
**Rationale:** After launch, manual quote processing becomes bottleneck. Automating email notifications, status updates, and improving quote tracking reduces admin overhead and customer anxiety (memorial product buyers need regular updates during 2-10 week production).

**Delivers:**
- Automated quote confirmation emails (immediate "we got your request")
- Admin notification system with structured quote data
- Email/SMS status updates at production milestones
- Quote tracking system (spreadsheet or WooCommerce status integration)
- SMTP email deliverability configuration
- Instagram bio link optimization

**Addresses features:** Email/SMS order notifications, order tracking/status updates

**Avoids pitfalls:** Quote workflow lacks context (enhances Phase 1 foundation)

**Stack:** WP Mail SMTP + SendGrid/Mailgun, WooCommerce order status customization, basic automation hooks

**Research flag:** STANDARD PATTERNS — email automation well-documented, no additional research needed.

---

### Phase 3: Chatbot for FAQ + Pricing Support
**Rationale:** As order volume grows, repetitive customer questions (materials, sizing, pricing estimates, production time) drain support resources. AI chatbot handles 60-70% of FAQ inquiries, particularly valuable for Instagram DM traffic. Independent feature that doesn't depend on configurator complexity, so can be built in parallel with other work.

**Delivers:**
- 24/7 AI chatbot widget on website
- FAQ knowledge base integration
- Basic pricing guidance
- Bilingual HU/EN chatbot responses
- Instagram DM inquiry handling guidance

**Addresses features:** AI chatbot for FAQ/pricing (from FEATURES.md differentiators)

**Stack:** Tidio (easier setup) or WPBot Pro (one-time license + OpenAI integration for RAG), bilingual response configuration

**Research flag:** STANDARD PATTERNS — chatbot integrations well-documented, plugin options verified in STACK.md. No additional research needed.

---

### Phase 4: Product Configurator (Step-by-Step)
**Rationale:** Quote form works but conversion rate suffers from decision paralysis. Interactive configurator with visual preview, progressive disclosure (mobile-friendly), and real-time pricing increases quote completion rate by up to 94% (verified in FEATURES.md). Complex feature requiring custom development, so comes after business model validated.

**Delivers:**
- Step-by-step product configuration wizard
- Progressive disclosure for mobile (one option group at a time)
- Real-time pricing calculator
- Visual preview rendering
- Configuration saved to session (resume if interrupted)
- Product availability/inventory integration

**Addresses features:** Interactive product configurator, real-time pricing calculator (from FEATURES.md differentiators)

**Avoids pitfalls:** Configurator assumes desktop space, configurator ignores inventory/option compatibility

**Stack:** Custom WordPress blocks + REST API endpoints, or WP Configurator Pro plugin extended with custom logic, conditional option logic, inventory tracking integration

**Research flag:** NEEDS DEEPER RESEARCH — Configurator implementation complex, needs phase-specific research for:
- Configurator plugin evaluation (WP Configurator Pro vs custom build)
- Mobile progressive disclosure patterns
- Real-time pricing calculation architecture
- Visual preview rendering approach (layered images vs 3D models)
- Session/localStorage state persistence
- WooCommerce product variation integration

---

### Phase 5: Admin Dashboard + Product Availability Toggle
**Rationale:** As product catalog grows, admin needs centralized control. Product availability toggle addresses capacity constraints (can't handle 7 product types simultaneously). Quote management dashboard reduces manual email hunting and duplicate work.

**Delivers:**
- Admin product availability toggle (show/hide products based on capacity)
- Centralized quote management dashboard
- Quote conversion tracking (quote → order)
- Production capacity planning interface
- Quote assignment system (multi-team member support)

**Addresses features:** Admin product toggle, quote management dashboard (from FEATURES.md custom dev phase)

**Avoids pitfalls:** Quote workflow lacks context (final enhancement)

**Stack:** Custom WordPress admin pages, WooCommerce product meta extension, custom order status columns

**Research flag:** STANDARD PATTERNS — WordPress admin customization well-documented, no additional research needed.

---

### Phase 6: Custom Theme Migration (Optional)
**Rationale:** Only if Phase 1 template theme becomes limiting (bloat, inflexibility, performance issues). Can incrementally migrate using "Strangler Fig" pattern. Not required if Kadence theme + custom plugin architecture meets needs.

**Delivers:**
- Custom theme with exact features needed (no bloat)
- Performance optimization (faster mobile load)
- Full design control
- Template-based architecture to custom architecture

**Avoids pitfalls:** Template-to-custom migration destroys functionality (if planned carefully)

**Stack:** Custom WordPress theme (forked child or from scratch), maintain serenity-core plugin for business logic

**Research flag:** NEEDS DEEPER RESEARCH ONLY IF PURSUED — Migration strategy, testing plan, rollback procedure. Otherwise skip this phase entirely.

---

### Phase 7: AI Line Art Generation (Future)
**Rationale:** Automates plaque design workflow, but only valuable once plaque order volume justifies development cost. Complex feature with low research confidence (no turnkey WordPress solution exists), so defer until later.

**Delivers:**
- Internal admin tool for converting pet photos to line art
- External API integration (Replicate.ai, Stability.ai, or custom)
- Generated line art storage in media library
- Quality control workflow

**Addresses features:** AI-powered line art generation (from FEATURES.md differentiators)

**Stack:** Custom WordPress admin tool + external image processing API OR pre-processing workflow with external tools

**Research flag:** NEEDS SIGNIFICANT RESEARCH — Low confidence in STACK.md, no WordPress plugins offer true vectorization. Requires phase-specific research for:
- Image-to-line-art API evaluation (Replicate, Stability AI, OpenAI DALL-E)
- WordPress admin tool architecture
- Quality control workflow (AI output requires human review)
- Cost/benefit analysis (external tool workflow vs automation)

---

### Phase Ordering Rationale

**Dependency-driven order:**
- Phase 1 establishes foundation (bilingual, WooCommerce, quote workflow) — ALL later phases depend on this
- Phase 2 enhances Phase 1 quote workflow with automation — depends on quote data structure from Phase 1
- Phase 3 (chatbot) is independent, can happen before/after Phase 4
- Phase 4 (configurator) builds on quote workflow but adds sophisticated UI — requires Phase 1/2 working smoothly first
- Phase 5 (admin dashboard) enhances quote management — depends on Phase 1/2 quote structure
- Phase 6 (custom theme) only if needed — depends on all features being defined first
- Phase 7 (AI line art) deferred to later — completely independent, only valuable at scale

**Risk mitigation order:**
- Phase 1 addresses all "must fix immediately" pitfalls: emotional UX, file security, bilingual architecture, mobile-first
- Phase 2-5 address operational efficiency pitfalls: quote workflow chaos, support load
- Phase 6 addresses technical debt if it becomes constraining
- Phase 7 addresses "nice to have" automation

**Business value order:**
- Phase 1: Launch business (critical)
- Phase 2: Reduce manual work, improve customer experience (high value, low complexity)
- Phase 3: Reduce support load (medium value, medium complexity, independent)
- Phase 4: Increase conversion rate (high value, high complexity)
- Phase 5: Admin efficiency (medium value, low complexity)
- Phase 6-7: Optional enhancements (defer until earlier phases validated)

### Research Flags

**Phases likely needing deeper research during planning:**
- **Phase 4 (Product Configurator):** Complex custom development, multiple implementation approaches, mobile progressive disclosure patterns need validation, real-time pricing architecture, WooCommerce integration strategy
- **Phase 7 (AI Line Art):** Low confidence in STACK.md, no turnkey WordPress solution, external API evaluation needed, cost/benefit analysis required

**Phases with standard patterns (skip research-phase):**
- **Phase 1 (WordPress Foundation):** Well-documented setup, all plugins verified in STACK.md with official documentation
- **Phase 2 (Email Automation):** Standard WordPress email patterns, WooCommerce order status hooks documented
- **Phase 3 (Chatbot):** Plugin options thoroughly researched in STACK.md, integration patterns standard
- **Phase 5 (Admin Dashboard):** WordPress admin customization well-documented, WooCommerce meta extension patterns standard
- **Phase 6 (Custom Theme Migration):** Only research if/when pursued — WordPress theme migration documented but not needed unless Phase 1 theme limiting

## Confidence Assessment

| Area | Confidence | Notes |
|------|------------|-------|
| Stack | HIGH | Core WordPress + WooCommerce + Polylang + YITH Quote verified with official documentation (wordpress.org, woocommerce.com, plugin docs). Hosting requirements from WooCommerce official specs. Theme recommendations from multiple 2026 roundups. |
| Features | MEDIUM | Table stakes validated across multiple premium pet memorial competitors (PawSculpt, 3D PetShop, PrintMorphPet). E-commerce best practices verified. Configurator conversion rates from industry studies. AI features lower confidence (sparse WordPress-specific info). |
| Architecture | MEDIUM | WordPress plugin-based architecture from official WordPress/WooCommerce documentation. Quote workflow patterns from plugin docs. Bilingual architecture from Polylang official docs. Custom development patterns from WordPress developer handbook. Lower confidence on configurator-specific integration (needs phase research). |
| Pitfalls | MEDIUM | WordPress/WooCommerce pitfalls well-documented (security, theme migration, bilingual setup). File upload vulnerabilities from Wordfence + official WordPress security docs. Mobile-first issues from e-commerce studies. Domain-specific pitfalls (emotional UX, memorial product considerations) inferred from pet memorial reviews and emotional design research. |

**Overall confidence:** MEDIUM-HIGH

Research provides strong foundation for Phase 1-3 (WordPress setup, email automation, chatbot) with verified stack and clear patterns. Phase 4+ (configurator, AI features) flagged for additional research due to implementation complexity and multiple approach options.

### Gaps to Address

**During Phase 1 planning:**
- Exact hosting provider selection (SiteGround vs Hostinger vs other) — need budget consideration and feature comparison
- Polylang Free vs Polylang Pro timing — can start with Free, upgrade to Pro when ready for full WooCommerce integration
- YITH Request a Quote free trial vs immediate Premium purchase — test workflow with free version first

**During Phase 4 planning (configurator):**
- Configurator implementation approach: WP Configurator Pro plugin ($149-299) vs fully custom build — needs cost/benefit analysis and feature gap assessment
- Visual preview strategy: layered image composition (simpler) vs 3D model rendering (complex, likely overkill)
- Real-time pricing calculation: client-side JavaScript vs server-side API — needs performance and accuracy trade-off evaluation
- Mobile progressive disclosure: step-by-step wizard implementation pattern, state persistence approach

**During Phase 7 planning (AI line art) IF PURSUED:**
- Image processing API evaluation: Replicate.ai vs Stability.ai vs OpenAI DALL-E vs custom model — needs quality testing, cost analysis, API reliability assessment
- Alternative approach validation: external tool workflow (Adobe Illustrator Image Trace, Vector Magic) + manual upload may be more cost-effective than full automation
- Quality control workflow: AI-generated line art requires human review — need to design admin approval process

**Cross-cutting concerns:**
- Performance monitoring strategy: establish baseline PageSpeed Insights mobile score in Phase 1, track degradation as features added
- Backup and staging workflow: confirm hosting provider includes staging environment, establish backup frequency (daily recommended)
- Security audit schedule: quarterly plugin updates, monthly security scans with Wordfence, annual penetration testing if handling payment data

## Sources

### Primary (HIGH confidence)

**Official Documentation:**
- [WooCommerce Server Requirements](https://woocommerce.com/document/server-requirements/) — PHP 8.3, MySQL 8.0, hosting specs
- [WordPress Requirements](https://wordpress.org/about/requirements/) — WordPress 7.0 planning
- [Polylang Pro Documentation](https://polylang.pro/) — Bilingual architecture, WooCommerce integration
- [YITH Request a Quote Plugin](https://wordpress.org/plugins/yith-woocommerce-request-a-quote/) — Quote workflow features
- [WordPress Developer Handbook](https://developer.wordpress.org/) — Theme/plugin architecture patterns
- [WooCommerce Developer Documentation](https://developer.woocommerce.com/) — Product meta extension, data structure

**Verified Plugins:**
- WPForms, WP Rocket, Wordfence, UpdraftPlus, Rank Math (all from wordpress.org with installation counts, update frequency verified)

### Secondary (MEDIUM confidence)

**Feature Research:**
- Premium pet memorial competitor analysis: PawSculpt, 3D PetShop, PrintMorphPet, My3dSelfie (pricing, features, timelines)
- E-commerce best practices: Product configurator conversion studies, mobile e-commerce patterns, order tracking optimization
- Quote-based ordering workflows: B2B e-commerce patterns adapted to custom B2C products
- Multilingual e-commerce guides: BigCommerce, TranslatePress, Weglot documentation

**Architecture Research:**
- WordPress child theme patterns (WordPress Theme Handbook)
- Plugin-based business logic separation (WordPress plugin development best practices)
- WooCommerce custom field implementation (WooCommerce docs + community tutorials)
- Translation plugin comparison (Polylang vs WPML from multiple 2026 sources)

**Pitfall Research:**
- WordPress security vulnerabilities (Wordfence blog, The Admin Bar)
- Theme migration issues (White Label Coders, WP SitePlan)
- File upload security (WordPress security guides, WPForms documentation)
- Mobile e-commerce mistakes (Shopify blog, Mobiloud best practices)
- Pet memorial UX considerations (MeasuringU, emotional design research)

### Tertiary (LOW confidence, needs validation)

**AI Features:**
- AI line art generation: No WordPress plugins offer true vectorization, research based on external API options (Replicate, Stability AI) and pre-processing workflow alternatives
- AI color matching: Referenced in PawSculpt marketing but implementation approach unclear

**Later Phase Features:**
- Instagram Shopping integration: Meta Commerce setup documented but in-app checkout phased out, drives to website via bio link
- AR product preview: High development cost cited but limited domain-specific examples for memorial products

---

*Research completed: 2026-02-09*
*Ready for roadmap: YES*
*Synthesized from: STACK.md, FEATURES.md, ARCHITECTURE.md, PITFALLS.md*
