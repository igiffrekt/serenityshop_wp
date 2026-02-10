# Elementor Header & Footer Template Setup

## Current State

**Theme Infrastructure**: Complete ✓
- Serenity Child theme active
- Language switcher shortcode `[serenity_lang_switcher]` ready
- Navigation menus created (HU & EN)
- Design system CSS loaded

**Templates**: Registered but need visual editing
- Header template ID: 23 (registered at 'header' location)
- Footer template ID: 24 (registered at 'footer' location)
- Both set to display on "Entire Site"

## Next Steps: Complete Templates in Elementor UI

### 1. Edit Header Template

**Access**: WP Admin > Templates > Theme Builder > Header > Serenity Header (Edit with Elementor)

**Structure** (replace current simple text):

```
[Container: Full Width, Flex Row, Space Between, Align Center]
  |
  ├── [Container: Logo Area]
  │   └── [Site Logo Widget OR Heading Widget]
  │       Text: "SERENITY"
  │       Font: Inter, 24px, 700 weight
  │       Letter-spacing: 0.15em
  │       Color: #141414
  │
  ├── [Container: Navigation Area]
  │   └── [Nav Menu Widget]
  │       Menu: Select "Main Menu HU" or "Main Menu EN" (Polylang will switch automatically)
  │       Layout: Horizontal
  │       Font: Inter, 13px, 600 weight, uppercase
  │       Letter-spacing: 0.05em
  │       Color: #141414, Hover: #6B6B6B
  │       Mobile: Hamburger at 1024px
  │
  └── [Container: Right Area, Flex Row, Gap 1.5rem]
      └── [Shortcode Widget]
          Shortcode: [serenity_lang_switcher]
```

**Styling**:
- Background: #FFFFFF
- Padding: 1.25rem 2rem (desktop), 1rem (mobile)
- Border bottom: 1px solid #E8E4DE
- Position: Sticky (stays on scroll)
- Max width: 1200px centered
- Z-index: 100

### 2. Edit Footer Template

**Access**: WP Admin > Templates > Theme Builder > Footer > Serenity Footer (Edit with Elementor)

**Structure** (replace current simple text):

```
[Container: Full Width, Flex Column, Background #141414, Padding 4rem 2rem]
  |
  ├── [Container: Top Footer, 3-Column Grid]
  │   ├── [Column 1: Brand]
  │   │   ├── [Heading] "SERENITY" — Inter, 20px, 700, #FFFFFF, letter-spacing 0.15em
  │   │   └── [Text] "Egyedi 3D nyomtatott kisállat emlékek" — Inter, 14px, #6B6B6B
  │   │
  │   ├── [Column 2: Links]
  │   │   ├── [Heading] "LINKEK" — Inter, 13px, 600, #FFFFFF, uppercase
  │   │   └── [Icon List]
  │   │       - Kezdőlap
  │   │       - Termékeink
  │   │       - Árajánlat
  │   │       - GYIK
  │   │       Color: #6B6B6B, Hover: #FFFFFF
  │   │
  │   └── [Column 3: Contact]
  │       ├── [Heading] "KAPCSOLAT" — Inter, 13px, 600, #FFFFFF, uppercase
  │       ├── [Icon + Text] Email: info@serenityshop.hu
  │       └── [Icon + Link] Instagram: @serenity
  │
  └── [Container: Bottom Footer]
      Border top: 1px solid #2E2D2D
      Padding top: 1.5rem
      └── [Text] "© 2026 Serenity. Minden jog fenntartva." — 13px, #6B6B6B
```

**Mobile**: Stack columns vertically, center-align text

### Phase 4 Footer Links (Trust & Contact)

**Updated footer link URLs** to use when editing the footer template:

**Column 2 (Links):**
- Kezdőlap / Home: `/` or `/en/`
- Termékeink / Products: `/shop/` or `/en/shop/`
- Árajánlat / Quote: Link to quote form page when created
- Adatvédelmi tájékoztató / Privacy Policy: `/adatvedelmi-tajekoztato/` or `/en/privacy-policy-2/`
- Fizetési információk / Payment Information: `/fizetesi-informaciok/` or `/en/payment-information/` (when created in Phase 4)
- GYIK / FAQ: `/gyik/` or `/en/faq/` (when created in Phase 4)

**Column 3 (Contact):**
- Email: `mailto:info@serenityhu.com` [placeholder - update with real email]
- Instagram: `https://instagram.com/serenity.memorials` [placeholder - update with real Instagram handle]

**Note**: Instagram URL and email are placeholders from research. Update with real business contact information before launch.

### 3. Polylang Menu Assignment

**Important**: The Nav Menu widget should automatically switch between HU/EN menus based on current language (Polylang handles this). If not working:

1. Go to Languages > Menus
2. Assign "Main Menu HU" to Hungarian
3. Assign "Main Menu EN" to English
4. Elementor Nav Menu widget will use the correct menu per language

### 4. Verify Language Switcher

1. Visit homepage
2. Click "EN" in language switcher
3. Should navigate to `/en/`
4. Click "HU" in language switcher
5. Should navigate to `/`

The switcher uses Polylang's `pll_the_languages()` function and outputs "HU / EN" text labels (not flags).

## Design System Reference

All CSS custom properties are available:

**Colors**:
- `--serenity-beige`: #F4F0EA
- `--serenity-white`: #FFFFFF
- `--serenity-charcoal`: #141414
- `--serenity-dark-gray`: #2E2D2D
- `--serenity-mid-gray`: #6B6B6B
- `--serenity-light-gray`: #E8E4DE

**Typography**: Inter font family, use in Elementor typography controls

**Spacing**: 8px grid (0.5rem, 1rem, 1.5rem, 2rem, 3rem, 4rem, 6rem, 8rem)

## Why Templates Need Manual Editing

Elementor templates require visual building in the Elementor editor. While the template infrastructure (post types, locations, conditions) is created programmatically, the actual widget layout and styling is best done in the visual editor where you can see real-time preview and use drag-and-drop.

The current templates have basic text placeholders to verify the location system works. Replace them with proper Elementor widgets following the structure above.
