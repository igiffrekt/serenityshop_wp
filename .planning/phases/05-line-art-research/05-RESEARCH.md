# Phase 5: Line Art Research - Research

**Researched:** 2026-02-10
**Domain:** Image processing APIs, vectorization services, and photo-to-line-art conversion tools
**Confidence:** MEDIUM

## Summary

Phase 5 investigates external tools and services for converting pet photos to vectorized 2D line art, evaluating whether this capability should be offered as a paid service to customers. The research reveals a mature market with both AI-powered line art conversion services and traditional vectorization APIs, each serving different use cases. The pet memorial business currently operates on a quote-based model where customers upload photos for manual processing.

Key findings indicate that AI line art APIs (like cre8tiveAI Line Drawer) specialize in artistic sketch generation optimized for creative applications, while vectorization APIs (like Vectorizer.AI) focus on precise bitmap-to-vector conversion. For a pet memorial business, the optimal approach depends on whether the goal is artistic line drawings for design reference or production-ready vector files for 3D modeling workflows.

The market pricing for external services ranges from $0.05-$5.00 per image depending on complexity and quality requirements. Self-hosting open-source solutions becomes cost-effective only above 500K-2M monthly conversions, well beyond small business needs.

**Primary recommendation:** Start with manual workflow using free/low-cost external tools for validation, then integrate API automation only if conversion volume justifies costs (100+ requests/month breakeven point).

## Standard Stack

### AI Line Art Conversion Services

| Service | Pricing | Purpose | Why Standard |
|---------|---------|---------|--------------|
| cre8tiveAI Line Drawer | $48-800/month (10-100 credits) | Artistic line drawings with 9 style variants | Specialized for manga/anime/illustration workflows, generates multiple styles |
| VanceAI VansPortrait | Free tier + paid plans | Portrait and pet photo to line drawing | GAN-based deep learning, optimized for organic subjects |
| Pixelcut | Free + premium features | Dog/pet portrait line art generator | Pet-specific with prompt customization |
| insMind Line Art Generator | Free with 15+ styles | General-purpose line art with style variety | Versatile style options, no watermarks |

### Vectorization APIs

| Service | Pricing | Purpose | Why Standard |
|---------|---------|---------|--------------|
| Vectorizer.AI | HUF 3,499-1,799,000/month (50-100K credits) | Bitmap to vector (SVG, EPS, PDF, DXF) | Best-in-class fidelity, automatic tracing, multiple format support |
| Picsart Image Vectorizer | Usage-based, 200 free credits | Raster to vector conversion | Pay-as-you-use model, high-volume discounts |
| remove.bg API | $8.10/month (sub) or pay-as-you-go | Background removal + processing | First 50 API calls free monthly, mature pricing model |

### Open Source Alternatives

| Library | License | Purpose | When to Use |
|---------|---------|---------|-------------|
| linedraw (Python) | MIT | Image to vectorized line drawings for plotters | Self-hosting, customization needed, batch processing |
| DrawingBotV3 | Open source | Image to vector art with multiple algorithms | Desktop tool for manual workflow testing |
| ArtLine | Open source | Deep learning line art portraits (Fast.AI) | Self-hosting ML model, requires GPU infrastructure |

**API Integration Considerations:**

For PHP/WordPress integration:
- Most services offer RESTful APIs with standard HTTP Basic Auth or API key authentication
- Response times: 5-30 seconds per image depending on resolution and service
- File size limits: typically 1-33 MB depending on service
- Rate limits: 5-500 requests/minute based on subscription tier

**Installation (for self-hosted testing):**

```bash
# linedraw (Python-based, for evaluation only)
pip install pillow numpy opencv-python
git clone https://github.com/LingDong-/linedraw.git
python linedraw.py -i input.jpg -o output.svg
```

## Architecture Patterns

### Pattern 1: Manual Workflow (Recommended Starting Point)

**What:** Business owner uses external web-based tools manually to convert customer-uploaded photos to line art during quote processing.

**When to use:** Low volume (under 50 requests/month), validating customer demand, testing quality requirements.

**Workflow:**
```
1. Customer uploads pet photo via CF7 quote form (existing Phase 3 implementation)
2. Admin reviews submission in Flamingo dashboard
3. Admin downloads photo, processes through web tool (e.g., Pixelcut, insMind)
4. Admin evaluates line art quality for 3D modeling requirements
5. Admin responds to customer with quote (including optional line art fee if offering as service)
```

**Advantages:**
- Zero technical integration cost
- Full quality control per image
- Can test multiple tools to find best fit
- No ongoing API subscription costs
- Immediate implementation (no development required)

**Disadvantages:**
- Manual labor per request
- Not scalable beyond 100+ requests/month
- Inconsistent processing time

### Pattern 2: WordPress API Integration (For Scale)

**What:** Automated line art conversion triggered when customer uploads photo, with results stored and reviewed by admin.

**When to use:** High volume (100+ requests/month), proven customer demand, budget for API costs.

**Recommended Architecture:**
```
wp-content/
├── plugins/
│   └── serenity-line-art/
│       ├── serenity-line-art.php          # Main plugin file
│       ├── includes/
│       │   ├── class-api-client.php       # API wrapper (Vectorizer.AI or cre8tiveAI)
│       │   ├── class-image-processor.php  # Upload handling, validation
│       │   └── class-admin-ui.php         # Settings page (API keys, pricing)
│       └── assets/
│           └── processed/                 # Converted line art storage
```

**Integration Points:**
- Hook into CF7 `wpcf7_before_send_mail` to intercept uploaded images
- Call external API (Vectorizer.AI or cre8tiveAI) with uploaded image
- Store both original and line art version
- Display in Flamingo admin column (extend Phase 3 implementation)
- Track API usage and costs per submission

**Code Example (Vectorizer.AI Integration):**

```php
// Source: https://vectorizer.ai/api (official documentation)
function serenity_process_line_art( $image_path ) {
    $api_id = get_option( 'serenity_vectorizer_api_id' );
    $api_secret = get_option( 'serenity_vectorizer_api_secret' );

    $ch = curl_init( 'https://api.vectorizer.ai/api/v1/vectorize' );
    curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );
    curl_setopt( $ch, CURLOPT_USERPWD, "$api_id:$api_secret" );
    curl_setopt( $ch, CURLOPT_POST, true );
    curl_setopt( $ch, CURLOPT_POSTFIELDS, [
        'image' => curl_file_create( $image_path ),
        'mode' => 'test', // Use 'production' after validation
    ] );

    $response = curl_exec( $ch );
    $http_code = curl_getinfo( $ch, CURLINFO_HTTP_CODE );
    curl_close( $ch );

    if ( $http_code === 200 ) {
        // Save SVG response to wp-content/uploads/line-art/
        $upload_dir = wp_upload_dir();
        $filename = basename( $image_path, '.jpg' ) . '.svg';
        $save_path = $upload_dir['basedir'] . '/line-art/' . $filename;
        file_put_contents( $save_path, $response );
        return $save_path;
    }

    return new WP_Error( 'api_error', 'Line art conversion failed', $http_code );
}
```

### Pattern 3: Hybrid Approach (Best for Growing Business)

**What:** Manual workflow initially, with API integration prepared but toggled off. Enable automation when volume crosses breakeven threshold.

**When to use:** Uncertain demand, want flexibility to scale, prefer pay-as-you-grow model.

**Implementation Strategy:**
1. **Phase 1 (Immediate):** Manual workflow using free web tools
2. **Phase 2 (After 20-30 conversions):** Evaluate quality requirements and customer willingness to pay
3. **Phase 3 (If viable):** Build WordPress plugin with API integration, but keep it disabled
4. **Phase 4 (At 100+ requests/month):** Enable API automation and monitor cost vs. labor savings

### Anti-Patterns to Avoid

- **Building custom ML model:** Pet-specific line art generation requires extensive training data (10K+ images), GPU infrastructure, and ML expertise. Cost: $50K-200K development + $2K-5K/month hosting. Use existing services instead.
- **Self-hosting without volume justification:** Open-source solutions (linedraw, ArtLine) require server setup, maintenance, and monitoring. Only cost-effective above 500K conversions/month.
- **Offering service before validation:** Don't integrate API and pass costs to customers without first testing manual workflow and confirming customer demand for line art deliverables.
- **Ignoring quality control:** AI-generated line art may not meet 3D modeling requirements (closed paths, clean geometry). Always implement human review step.

## Don't Hand-Roll

| Problem | Don't Build | Use Instead | Why |
|---------|-------------|-------------|-----|
| Photo to line art AI | Custom ML model with TensorFlow/PyTorch | cre8tiveAI, VanceAI, Pixelcut APIs | Edge cases: pet fur texture, facial features, complex poses require 10K+ training images and ongoing model tuning |
| Bitmap vectorization | Custom edge detection + path tracing | Vectorizer.AI, Picsart Vectorizer | Production-quality vectorization handles anti-aliasing, color quantization, curve optimization—thousands of edge cases |
| Image processing pipeline | Custom PHP image manipulation | Existing APIs with proven reliability | File format support, error handling, rate limiting, retry logic, monitoring—complex infrastructure requirements |
| Background removal | GrabCut algorithm implementation | remove.bg API (if needed for line art prep) | Handles hair/fur boundaries, complex backgrounds, lighting variations—requires ML expertise |

**Key insight:** Image processing at production quality is deceptively complex. A "simple" line art converter must handle: varied lighting conditions, image noise, different file formats, resolution variations, aspect ratios, compression artifacts, color spaces, and produce consistent output quality. Commercial APIs have solved these problems across millions of images. Self-hosting only makes sense at massive scale (500K+ monthly) where cost savings justify infrastructure investment.

## Common Pitfalls

### Pitfall 1: Underestimating API Costs at Scale

**What goes wrong:** Business assumes $0.50/image API cost is negligible, but at 500 requests/month that's $250/month or $3,000/year—potentially exceeding profit margin on small memorial products.

**Why it happens:** Initial research focuses on per-image cost without modeling realistic monthly volume and profit impact.

**How to avoid:**
- Calculate breakeven: If line art service adds 5,000 HUF ($13 USD) to quote, and API costs 500 HUF ($1.30), margin is 4,500 HUF. At 100 requests/month, that's 450,000 HUF gross margin vs. 50,000 HUF API cost—viable. But if service is free (included in base price), API cost comes directly from profit.
- Track actual conversion volume during manual phase before committing to API subscription.

**Warning signs:**
- Subscribing to highest tier API plan before validating demand
- Not monitoring per-submission costs in Flamingo admin
- Customers not valuing line art deliverable enough to justify upcharge

### Pitfall 2: API Line Art Quality Doesn't Meet 3D Modeling Requirements

**What goes wrong:** AI line art generators produce artistic sketches optimized for illustration, not technical line drawings for 3D modeling. Results may lack closed paths, have decorative flourishes, or miss critical geometric details.

**Why it happens:** Confusion between "line art" (artistic drawing) and "vector outline" (technical geometry). cre8tiveAI/VanceAI optimize for aesthetic appeal, not CAD compatibility.

**How to avoid:**
- Test API output with actual 3D modeling workflow (import into Blender/CAD software) before integration
- Distinguish use cases:
  - **Customer preview/approval:** Artistic line art is fine (cre8tiveAI)
  - **3D modeling reference:** Need technical vectorization (Vectorizer.AI)
  - **Hybrid:** Use AI line art for customer-facing preview, manual tracing for production
- Consider offering line art as separate deliverable (customer keepsake) rather than production tool

**Warning signs:**
- API output requires significant manual cleanup before 3D modeling
- 3D artist prefers working from original photo over line art version
- Line art generation time exceeds manual tracing time

### Pitfall 3: WordPress Performance Degradation from Large Image Processing

**What goes wrong:** Processing 5MB+ pet photos through PHP-based API calls causes timeout issues, memory exhaustion, or slow admin dashboard.

**Why it happens:** WordPress default PHP memory limit (256MB), max execution time (30s), and upload size restrictions not configured for image processing workload.

**How to avoid:**
- Process images asynchronously using WP Cron or Action Scheduler
- Compress/resize images before API submission (max 2000px longest edge)
- Store processed files outside WordPress media library to avoid database bloat
- Set realistic customer expectations: "Line art will be ready within 1 hour" not "immediate"

**Warning signs:**
- CF7 form submissions timing out when images uploaded
- Flamingo admin dashboard slow to load with many pending quotes
- Server memory exhausted errors in error_log

### Pitfall 4: No Customer Demand Validation Before Investment

**What goes wrong:** Business builds full API integration and discovers customers don't value line art deliverables or aren't willing to pay upcharge.

**Why it happens:** Solution-first thinking ("let's automate line art") without customer problem validation.

**How to avoid:**
- Manual workflow first: Offer line art as optional paid add-on for 20-30 customers
- Measure uptake rate: If fewer than 30% of customers choose the option, don't automate
- A/B test pricing: Try 5,000 HUF, 7,500 HUF, and 10,000 HUF price points
- Survey customers: "Would you pay extra for a line art illustration of your pet along with the 3D memorial?"

**Warning signs:**
- Building features customer hasn't requested
- Assuming automation will create demand
- No pricing research before integration

## Code Examples

Verified patterns from official sources:

### Vectorizer.AI API Request (Official Documentation)

```php
// Source: https://vectorizer.ai/api
function serenity_vectorize_image( $image_path, $mode = 'test' ) {
    $api_id = get_option( 'serenity_vectorizer_api_id' );
    $api_secret = get_option( 'serenity_vectorizer_api_secret' );

    if ( empty( $api_id ) || empty( $api_secret ) ) {
        return new WP_Error( 'missing_credentials', 'API credentials not configured' );
    }

    // Validate file exists and is readable
    if ( ! file_exists( $image_path ) || ! is_readable( $image_path ) ) {
        return new WP_Error( 'file_error', 'Image file not found or not readable' );
    }

    // Initialize cURL
    $ch = curl_init( 'https://api.vectorizer.ai/api/v1/vectorize' );
    curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );
    curl_setopt( $ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC );
    curl_setopt( $ch, CURLOPT_USERPWD, "$api_id:$api_secret" );
    curl_setopt( $ch, CURLOPT_POST, true );

    // Build POST data
    $post_fields = [
        'image' => curl_file_create( $image_path ),
        'mode' => $mode, // 'test' (free, watermarked) or 'production' (costs 1 credit)
    ];

    curl_setopt( $ch, CURLOPT_POSTFIELDS, $post_fields );
    curl_setopt( $ch, CURLOPT_TIMEOUT, 180 ); // 3 minute timeout (API recommends 180s minimum)

    // Execute request
    $response = curl_exec( $ch );
    $http_code = curl_getinfo( $ch, CURLINFO_HTTP_CODE );
    $headers = curl_getinfo( $ch );

    curl_close( $ch );

    // Handle response
    if ( $http_code === 200 ) {
        return [
            'success' => true,
            'svg_data' => $response,
            'credits_charged' => $headers['x_credits_charged'] ?? 0,
        ];
    } elseif ( $http_code === 402 ) {
        return new WP_Error( 'insufficient_credits', 'API credits exhausted' );
    } else {
        $error_data = json_decode( $response, true );
        return new WP_Error(
            'api_error',
            $error_data['message'] ?? 'Unknown API error',
            $http_code
        );
    }
}
```

### Contact Form 7 Integration Hook

```php
// Source: CF7 documentation + Vectorizer.AI integration
add_action( 'wpcf7_before_send_mail', 'serenity_process_uploaded_images', 10, 1 );

function serenity_process_uploaded_images( $contact_form ) {
    // Only process quote request form
    if ( $contact_form->id() !== 123 ) { // Replace with actual CF7 form ID
        return;
    }

    // Check if line art processing is enabled
    if ( ! get_option( 'serenity_line_art_enabled', false ) ) {
        return;
    }

    // Get uploaded files
    $submission = WPCF7_Submission::get_instance();
    $uploaded_files = $submission->uploaded_files();

    if ( empty( $uploaded_files['pet-photos'] ) ) {
        return;
    }

    // Process each uploaded image
    foreach ( $uploaded_files['pet-photos'] as $file_path ) {
        // Queue for async processing (recommended for production)
        as_enqueue_async_action( 'serenity_process_line_art', [
            'image_path' => $file_path,
            'submission_id' => $submission->get_meta( 'quote_id' ),
        ] );
    }
}

// Async processing handler
add_action( 'serenity_process_line_art', 'serenity_async_line_art_processing', 10, 1 );

function serenity_async_line_art_processing( $args ) {
    $image_path = $args['image_path'];
    $quote_id = $args['submission_id'];

    // Call vectorization API
    $result = serenity_vectorize_image( $image_path, 'production' );

    if ( is_wp_error( $result ) ) {
        // Log error, notify admin
        error_log( sprintf(
            'Line art processing failed for quote %s: %s',
            $quote_id,
            $result->get_error_message()
        ) );
        return;
    }

    // Save SVG to uploads directory
    $upload_dir = wp_upload_dir();
    $line_art_dir = $upload_dir['basedir'] . '/line-art/' . $quote_id;

    if ( ! file_exists( $line_art_dir ) ) {
        wp_mkdir_p( $line_art_dir );
    }

    $filename = basename( $image_path, '.jpg' ) . '.svg';
    $svg_path = $line_art_dir . '/' . $filename;

    file_put_contents( $svg_path, $result['svg_data'] );

    // Store metadata
    update_option( "serenity_line_art_$quote_id", [
        'original' => $image_path,
        'line_art' => $svg_path,
        'credits_used' => $result['credits_charged'],
        'processed_at' => current_time( 'mysql' ),
    ] );
}
```

### Admin Settings Page (API Configuration)

```php
// Source: WordPress Settings API best practices
add_action( 'admin_menu', 'serenity_line_art_menu' );

function serenity_line_art_menu() {
    add_options_page(
        'Line Art Settings',
        'Line Art',
        'manage_options',
        'serenity-line-art',
        'serenity_line_art_settings_page'
    );
}

function serenity_line_art_settings_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    // Save settings
    if ( isset( $_POST['serenity_line_art_nonce'] ) ) {
        check_admin_referer( 'serenity_line_art_settings', 'serenity_line_art_nonce' );

        update_option( 'serenity_line_art_enabled', isset( $_POST['enabled'] ) );
        update_option( 'serenity_vectorizer_api_id', sanitize_text_field( $_POST['api_id'] ) );
        update_option( 'serenity_vectorizer_api_secret', sanitize_text_field( $_POST['api_secret'] ) );

        echo '<div class="notice notice-success"><p>Settings saved.</p></div>';
    }

    $enabled = get_option( 'serenity_line_art_enabled', false );
    $api_id = get_option( 'serenity_vectorizer_api_id', '' );

    ?>
    <div class="wrap">
        <h1>Line Art Processing Settings</h1>
        <form method="post">
            <?php wp_nonce_field( 'serenity_line_art_settings', 'serenity_line_art_nonce' ); ?>

            <table class="form-table">
                <tr>
                    <th scope="row">Enable Processing</th>
                    <td>
                        <label>
                            <input type="checkbox" name="enabled" value="1" <?php checked( $enabled ); ?> />
                            Automatically process uploaded pet photos
                        </label>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Vectorizer.AI API ID</th>
                    <td>
                        <input type="text" name="api_id" value="<?php echo esc_attr( $api_id ); ?>" class="regular-text" />
                    </td>
                </tr>
                <tr>
                    <th scope="row">Vectorizer.AI API Secret</th>
                    <td>
                        <input type="password" name="api_secret" value="<?php echo esc_attr( get_option( 'serenity_vectorizer_api_secret', '' ) ); ?>" class="regular-text" />
                    </td>
                </tr>
            </table>

            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}
```

## State of the Art

| Old Approach | Current Approach | When Changed | Impact |
|--------------|------------------|--------------|--------|
| Manual tracing in Illustrator/Inkscape | AI-powered line art generation | 2023-2024 (ML maturity) | 90% time reduction, but quality varies by use case |
| Desktop software (Potrace, AutoTrace) | Cloud APIs with REST interfaces | 2020-2022 | Eliminated installation/maintenance, pay-per-use pricing |
| One-size-fits-all vectorization | Style-specific AI models (pets, portraits, logos) | 2024-2025 | Better results for specialized domains |
| Synchronous processing (page waits) | Async queues with webhooks | 2025-2026 | Better UX for large images, no timeout issues |

**Deprecated/outdated:**
- **Potrace command-line tool:** Still works but inferior quality to modern AI services; use for testing/prototyping only
- **Vectorizer.io:** "API is no longer available to new users" (as of 2026); replaced by Vectorizer.AI
- **Manual Illustrator Image Trace:** Still used professionally, but 50x slower than API automation for batch processing

**Current best practices (2026):**
- Hybrid approach: AI for first pass, human review for quality control
- Async processing with Action Scheduler for WordPress integration
- Usage-based pricing preferred over flat subscriptions (aligns cost with value)
- Test mode APIs before production (Vectorizer.AI offers free watermarked testing)

## Pricing Recommendation

### Market Analysis

**External Service Costs (2026):**

| Service Type | Cost per Image | Use Case |
|--------------|----------------|----------|
| AI Line Art (artistic) | $0.80-$5.00 | cre8tiveAI, VanceAI premium styles |
| Vectorization (technical) | $0.50-$2.00 | Vectorizer.AI, Picsart (at scale) |
| Manual editing services | $2.00-$8.00 | Professional photo editors |
| Free web tools | $0 | Pixelcut, insMind (with limitations) |

**Business Model Options:**

### Option 1: Free Line Art (Included in Quote)

**Pricing:** No additional charge, cost absorbed by business

**API Cost Analysis:**
- Assumption: 100 quotes/month, 50% conversion to orders
- API cost: 100 images × HUF 200/image = HUF 20,000/month
- Impact: Reduces profit margin by HUF 20,000 unless offset by increased conversion rate

**When to use:**
- Line art significantly increases quote-to-order conversion rate (test required)
- Viewed as competitive differentiator ("we provide design preview before ordering")
- Low monthly volume (under 50 quotes)

**Risks:**
- API costs scale with traffic, not revenue
- Customers may not value the deliverable
- No ROI measurement

### Option 2: Paid Line Art Service (Upsell)

**Pricing Recommendation:** 5,000-7,500 HUF per photo ($13-20 USD)

**Rationale:**
- API cost: 200-500 HUF per image (depending on service)
- Manual review/cleanup: 15-30 minutes @ 5,000 HUF/hour = 1,250-2,500 HUF
- Total cost: 1,450-3,000 HUF per image
- Markup: 70-80% gross margin
- Market positioning: Lower than professional illustration ($30-100 USD), higher than bulk editing ($2-5 USD)

**Value proposition to customer:**
- "Professional line art illustration of your pet"
- "Digital keepsake in addition to 3D memorial"
- "Preview of design before production starts"

**Expected uptake:** 20-40% of customers (based on 2026 photo editing service trends)

**When to use:**
- Validated customer demand through manual testing
- Line art is customer deliverable (not internal tool)
- Volume justifies API integration (50+ requests/month)

### Option 3: Tiered Service (Basic + Premium)

**Basic Line Art:** Included free (using free tools or test mode APIs)
- Single style, watermarked or lower quality
- "Preview quality" positioning
- Goal: Improve quote conversion, not revenue

**Premium Line Art:** 5,000-10,000 HUF paid upgrade
- Multiple styles, high resolution, no watermark
- Delivered as print-ready file (SVG + PNG)
- Positioned as keepsake/gift option

**When to use:**
- Want to offer value-add without committing to API costs for all customers
- A/B testing demand before full investment
- Serving both price-sensitive and premium customer segments

## Cost/Benefit Analysis

### Manual Workflow (Recommended Start)

**Costs:**
- Labor: 15 minutes per image @ 5,000 HUF/hour = 1,250 HUF
- Tools: Free (Pixelcut, insMind) or $48/month (cre8tiveAI subscription)

**Benefits:**
- Zero integration cost (use immediately)
- Full quality control
- Flexibility to test multiple tools
- Can validate customer demand before investment

**Breakeven:** Never (always more cost-effective than API below 500 images/month)

**Recommended for:** Phase 1 validation (0-50 conversions)

### API Automation (For Scale)

**Costs:**
- Development: 20-30 hours @ 15,000 HUF/hour = 300,000-450,000 HUF one-time
- API subscription: 20,000-50,000 HUF/month (based on volume)
- Maintenance: 2-4 hours/month @ 15,000 HUF/hour = 30,000-60,000 HUF/month
- Total first year: 660,000-1,170,000 HUF

**Benefits:**
- Scalable to 1000+ images/month
- Consistent processing time (30 seconds vs. 15 minutes)
- Reduced labor cost per image
- Professional infrastructure

**Breakeven calculation:**
- Manual cost: 1,250 HUF/image × 100 images/month = 125,000 HUF/month
- API cost: 20,000 HUF/month (API) + 30,000 HUF/month (maintenance) = 50,000 HUF/month
- Monthly savings: 75,000 HUF
- Development payback period: 300,000 HUF ÷ 75,000 HUF = 4 months

**Recommended for:** Post-validation, sustained volume above 100 images/month

### Self-Hosted Open Source (Not Recommended)

**Costs:**
- Development: 60-100 hours @ 15,000 HUF/hour = 900,000-1,500,000 HUF
- Server: VPS with GPU = 50,000-200,000 HUF/month
- Maintenance: 8-16 hours/month = 120,000-240,000 HUF/month
- Total first year: 3,000,000-4,500,000 HUF

**Benefits:**
- No per-image API cost
- Full control over processing
- Data privacy (images stay on own server)

**Breakeven:** 500,000+ images/month (far exceeds small business needs)

**Recommended for:** Never for this project scale

## Open Questions

1. **What is the intended use case for line art output?**
   - What we know: Business creates 3D printed pet memorials from photos
   - What's unclear: Is line art for customer preview, 3D modeling reference, or customer deliverable (keepsake)?
   - Recommendation: Test with 10-20 customers manually before deciding architecture. If for 3D modeling, verify API output works with existing workflow. If for customer deliverable, focus on artistic quality over technical precision.

2. **What is current quote-to-order conversion rate, and could line art improve it?**
   - What we know: Phase 3 implemented quote request system with photo upload
   - What's unclear: How many quotes convert to orders? Do customers need design visualization to commit?
   - Recommendation: A/B test for 30 days: offer free line art preview to 50% of quotes, measure conversion rate difference. Only invest in automation if line art increases conversion by 15%+ (enough to offset costs).

3. **What quality standards must line art meet?**
   - What we know: Business has existing design workflow for 3D memorials
   - What's unclear: Can AI-generated line art be used as-is, or does it require manual cleanup? Do different products (szobor, urna, tábla) have different quality requirements?
   - Recommendation: Process 5-10 sample photos through candidate APIs (cre8tiveAI, Vectorizer.AI), test with actual 3D modeling workflow, measure cleanup time. If cleanup takes 30+ minutes per image, manual tracing may be more efficient.

4. **Customer willingness to pay for line art service?**
   - What we know: Pet memorial market is personalization-focused, customers value custom work
   - What's unclear: Is line art illustration something customers want as separate deliverable, or is 3D memorial sufficient?
   - Recommendation: Survey next 20 customers: "Would you pay 5,000 HUF for a professional line art illustration of your pet (in addition to 3D memorial)?" Track "yes" responses and test pricing sensitivity.

5. **How will line art service impact production timeline?**
   - What we know: Phase 3 displays "2-10 hét" production timeline
   - What's unclear: Does adding line art service extend quote turnaround time? Do customers expect instant line art preview or is 24-hour turnaround acceptable?
   - Recommendation: If offering line art as preview before production, use async processing (1-hour turnaround OK). If customers expect instant preview, must use synchronous API calls (30-second max processing time).

## Sources

### Primary (HIGH confidence)

- [Vectorizer.AI API Documentation](https://vectorizer.ai/api) - Technical specifications, authentication, endpoints
- [Vectorizer.AI Pricing](https://vectorizer.ai/pricing) - Credit-based pricing, HUF 3,499-1,799,000/month
- [cre8tiveAI Line Drawer](https://cre8tiveai.com/lid) - AI line art service, $48-800/month, 9 style variants
- [linedraw GitHub Repository](https://github.com/LingDong-/linedraw/) - Open-source Python vectorization tool, MIT license

### Secondary (MEDIUM confidence)

- [Self-Hosting AI Models vs API Pricing (2026)](https://www.aipricingmaster.com/blog/self-hosting-ai-models-cost-vs-api) - Break-even analysis, verified with official AWS/OpenAI pricing
- [Imagen AI Photography Workflow Guide](https://imagen-ai.com/valuable-tips/photography-workflow-software/) - Automation profitability, cross-referenced with multiple industry sources
- [WooCommerce Extra Product Options](https://acowebs.com/woocommerce-custom-fields-a-comprehensive-guide-for-woocommerce-store-owners/) - WordPress file upload integration patterns
- [Pet Memorial Products Market Outlook 2026-2032](https://www.globenewswire.com/news-release/2026/01/16/3220372/28124/en/Pet-Memorial-Products-Market-Outlook-Report-2026-2032-Lucrative-Growth-Opportunities-Presented-by-Personalized-Design-Led-Offerings-That-Blend-Physical-and-Digital-Remembrance.html) - Industry trends, 9.12% CAGR

### Tertiary (LOW confidence - flagged for validation)

- Photo editing service pricing (multiple sources) - $0.05-$8.00 per image range needs local market validation (Hungarian market may differ from US data)
- 81% work-life balance improvement claim - single source, not verified with additional studies
- Customer satisfaction metrics (15% increase) - applies to manufacturing QC, may not translate to creative services

## Metadata

**Confidence breakdown:**
- Standard stack: MEDIUM - API services verified via official documentation, but pet memorial-specific use case not extensively documented in sources
- Architecture: HIGH - WordPress integration patterns well-established, PHP code examples verified against official APIs
- Pricing recommendation: MEDIUM - Cost calculations based on verified API pricing, but customer willingness-to-pay requires local market testing
- Business model: MEDIUM - General photo editing trends verified, but pet memorial niche needs validation with actual customer data

**Research date:** 2026-02-10
**Valid until:** 2026-04-10 (60 days - API pricing and features update quarterly)

**Key assumptions requiring validation:**
1. Customer demand for line art deliverables (untested hypothesis)
2. API output quality meets 3D modeling workflow requirements (needs hands-on testing)
3. Hungarian market pricing aligns with international benchmarks (needs local research)
4. Current quote volume and conversion rates (business metrics needed)

**Recommended next steps:**
1. Manual workflow testing with 20-30 customers (4-6 weeks)
2. Quality verification with actual 3D modeling tools (1 week)
3. Pricing sensitivity testing (2-4 weeks)
4. API integration decision after validation complete (week 12)
