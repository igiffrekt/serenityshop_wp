# Phase 1: WordPress Foundation Setup - Context

**Gathered:** 2026-02-10
**Status:** Ready for planning

<domain>
## Phase Boundary

Professional hosting environment with WordPress, WooCommerce, and bilingual infrastructure ready for content. Includes theme development based on reference site, Polylang bilingual setup, and basic security/admin configuration. No content creation — just the foundation.

</domain>

<decisions>
## Implementation Decisions

### Theme / Template
- Reference site: https://wp.aqlova.com/agntix/modern-shop/ (Agntix "Modern Shop" demo)
- All required plugins already owned and available
- Approach: Analyze the Agntix demo site's HTML/CSS/JS structure, then develop a custom WordPress theme with Elementor widgets that matches the style
- Keep the demo's beige/cream/charcoal color palette (#F4F0EA, white, #141414)
- Moderate customization: adjust hero section and rearrange sections for pet memorial context, but keep the general Agntix layout feel
- Homepage hero: single emotional hero image of a pet memorial piece with tagline + CTA to request quote (not carousel)

### Bilingual Setup
- Plugin: Polylang
- URL structure: subdirectory (serenityshop.hu/ = magyar, serenityshop.hu/en/ = English)
- Default language: Hungarian
- Language switcher: header/navbar, text labels ("HU / EN"), not flag icons

### Hosting & Domain
- Staging/dev: mm.wedopixels.hu (WordPress already installed, SSL active)
- Production: serenityshop.hu (registered, will migrate later)
- Server: VPS with full access (SSH + WP admin + database access)
- Web server: LiteSpeed — built-in caching via LiteSpeed Cache, no separate caching plugin needed
- All development happens on staging first

### Security & Admin
- No WordPress security plugin — site runs through Cloudflare (WAF, DDoS, DNS)
- Backups: server-level snapshots (VPS provider), no WordPress backup plugin
- Admin users: 2 — one full admin (owner), one editor role (content management only)

### Claude's Discretion
- Exact Elementor widget configuration and template structure
- LiteSpeed Cache optimization settings
- WordPress hardening best practices (wp-config, file permissions, etc.)
- Child theme structure and organization
- Database optimization settings

</decisions>

<specifics>
## Specific Ideas

- Use agents with frontend skills to analyze the Agntix demo site structure (HTML, CSS, JS) and replicate the design as a custom Elementor-based WordPress theme
- The Agntix "Modern Shop" demo has a specific aesthetic: generous whitespace, card-based product display, neutral palette, Inter font family, modern and clean feel — this should be preserved in the pet memorial adaptation

</specifics>

<deferred>
## Deferred Ideas

None — discussion stayed within phase scope

</deferred>

---

*Phase: 01-wordpress-foundation-setup*
*Context gathered: 2026-02-10*
