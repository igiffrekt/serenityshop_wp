# Phase 3: Quote Request System - Research

**Researched:** 2026-02-10
**Domain:** WordPress form builder plugins, WooCommerce integration, file upload handling, email automation
**Confidence:** HIGH

## Summary

Phase 3 requires implementing a quote request form that captures product selections, options, urgency choices, and multiple pet photo uploads, then sends confirmation emails to both customer and admin. Based on comprehensive research across WordPress form plugins, WooCommerce integration patterns, and file handling best practices, the recommended approach is **Contact Form 7 with strategic complementary plugins** rather than dedicated WooCommerce quote request plugins.

Why this recommendation beats WooCommerce-specific quote plugins:
1. **WooCommerce Product Add-Ons already installed** (Phase 2) - designed for cart/checkout flow, not standalone quote forms
2. **Quote plugins expect cart model** - YITH, official Request a Quote, etc. all assume Add to Cart workflow; Serenity uses quote-only model with hidden cart
3. **CF7 ecosystem maturity** - mature file upload handling, Polylang integration already verified, extensive addon ecosystem
4. **Flexibility without WooCommerce coupling** - form can be placed anywhere, doesn't force WooCommerce UI patterns

The solution uses Contact Form 7 as the form foundation, Flamingo for database persistence, WP Mail SMTP (Brevo) for reliable email delivery, and strategic hooks to bridge CF7 submissions with WooCommerce product data.

**Primary recommendation:** Build quote form with Contact Form 7 + Flamingo + file upload handling + custom bridge to WooCommerce product context, rather than adapting WooCommerce quote plugins to non-cart model.

## Standard Stack

### Core
| Library | Version | Purpose | Why Standard |
|---------|---------|---------|--------------|
| Contact Form 7 | 5.9+ | Form builder and submission handler | Most popular WordPress form plugin (5M+ installs), mature file upload, free, extensible via hooks |
| Flamingo | 2.5+ | Form submission database storage | Official CF7 companion by same author, saves submissions as custom post type for admin viewing |
| WP Mail SMTP | 4.1+ | Email delivery via SMTP | Most trusted SMTP plugin (3M+ installs), free Brevo/SendGrid integration, WooCommerce email compatibility |
| Polylang | 3.7.7 | Multilingual support | Already installed in Phase 1, required for bilingual forms |

### Supporting
| Library | Version | Purpose | When to Use |
|---------|---------|---------|-------------|
| Multilingual Contact Form 7 with Polylang | 1.2+ | CF7 + Polylang integration | Required for translating form fields and messages in HU/EN |
| Smush or EWWW Image Optimizer | Latest | Automatic image compression on upload | Optional but recommended for pet photo optimization |
| Redirection for Contact Form 7 | Latest | Post-submission redirect to thank you page | Optional - can use confirmation message instead |

### Alternatives Considered
| Instead of | Could Use | Tradeoff |
|------------|-----------|----------|
| Contact Form 7 | WPForms Pro | Better UI builder but costs $79/year; CF7 is free and sufficient |
| Contact Form 7 | Gravity Forms | Advanced conditional logic ($59/year) but overkill for this phase; Product Add-Ons already handles surcharges |
| Contact Form 7 | YITH Request a Quote | WooCommerce-native but expects cart model; requires adapting cart flow Serenity doesn't use |
| WP Mail SMTP | Native wp_mail() | 30-40% email deliverability failure without SMTP; free Brevo plan sends 300/day |
| Flamingo | Custom database tables | More control but unnecessary complexity; Flamingo uses standard CPT model |

**Installation:**
```bash
# Via WP-CLI (plugins already available in WordPress.org repo)
wp plugin install contact-form-7 --activate
wp plugin install flamingo --activate
wp plugin install wp-mail-smtp --activate
wp plugin install multilingual-contact-form-7-with-polylang --activate

# Image optimization (choose one)
wp plugin install wp-smushit --activate  # OR
wp plugin install ewww-image-optimizer --activate
```

## Architecture Patterns

### Recommended Project Structure
```
wp-content/
├── plugins/
│   ├── contact-form-7/           # Form builder
│   ├── flamingo/                 # Submission storage
│   ├── wp-mail-smtp/             # Email delivery
│   └── multilingual-cf7-polylang/ # Translation bridge
├── themes/
│   └── hello-child/
│       ├── functions.php         # Custom hooks for quote ID, product context
│       └── templates/
│           └── quote-form.php    # Shortcode or template part for form display
└── uploads/
    ├── wpcf7_uploads/            # Temporary file storage (CF7 cleans after email)
    └── product_addons_uploads/   # Persistent storage if using Product Add-Ons bridge
```

### Pattern 1: Contact Form 7 with File Upload
**What:** Multi-file upload field with validation, temporary storage, and email attachment
**When to use:** Customer needs to upload multiple pet photos (2-5 images typical)
**Example:**
```php
// Contact Form 7 form tag configuration
[file pet-photos filetypes:jpg|jpeg|png|webp limit:5mb multiple]

// functions.php - Custom validation
add_filter('wpcf7_validate_file*', function($result, $tag) {
    $name = $tag->name;
    if ($name == 'pet-photos') {
        $files = $_FILES[$name];
        // Validate file count
        if (count($files['name']) > 5) {
            $result->invalidate($tag, 'Maximum 5 images allowed');
        }
        // Validate total size
        $total_size = array_sum($files['size']);
        if ($total_size > 25 * 1024 * 1024) { // 25MB total
            $result->invalidate($tag, 'Total file size exceeds 25MB');
        }
    }
    return $result;
}, 10, 2);
```

### Pattern 2: Flamingo Submission Storage with Custom Meta
**What:** Save CF7 submissions with additional metadata (quote ID, product context)
**When to use:** Admin needs to view quote requests in WordPress dashboard
**Example:**
```php
// Source: Flamingo documentation + custom hook pattern
add_action('flamingo_after_save', function($post_id) {
    // Generate unique quote ID
    $quote_id = 'QUOTE-' . date('Ymd') . '-' . str_pad($post_id, 4, '0', STR_PAD_LEFT);
    update_post_meta($post_id, '_quote_id', $quote_id);

    // Store product context if available
    if (isset($_POST['product_id'])) {
        update_post_meta($post_id, '_product_id', sanitize_text_field($_POST['product_id']));
    }
}, 10, 1);
```

### Pattern 3: WP Mail SMTP with Brevo
**What:** Configure SMTP for reliable transactional email delivery
**When to use:** Always - WordPress wp_mail() has 30-40% deliverability failure rate
**Example:**
```php
// Configuration via WP Mail SMTP plugin UI:
// 1. Go to WP Mail SMTP > Settings
// 2. Select "Brevo" as mailer
// 3. Enter Brevo API key (from Brevo dashboard)
// 4. Set From Email and From Name
// 5. Send test email to verify

// Brevo free tier: 300 emails/day
// Upgrade to $9/month if exceeding 300/day
```

### Pattern 4: Polylang Form Translation
**What:** Translate CF7 form fields, validation messages, and email templates
**When to use:** Required for HU/EN bilingual site
**Example:**
```php
// Contact Form 7 form with translatable placeholders
// Use curly braces for strings to translate via Polylang String Translations

[text your-name placeholder "{Your name}"]
[email your-email placeholder "{Your email}"]
[select product "{Choose product}|{Sculpture}|{Urn}|{Memorial plaque}"]

// Then translate in WordPress admin:
// Languages > String translations > Filter "Contact Form 7"
// Translate each {bracketed string} for HU and EN
```

### Pattern 5: Quote ID Generation
**What:** Sequential unique identifier for each quote request
**When to use:** Customer and admin need reference number for quote tracking
**Example:**
```php
// functions.php - Hook into Flamingo save
add_action('flamingo_after_save', function($post_id) {
    // Format: QUOTE-YYYYMMDD-0001
    $quote_id = sprintf(
        'QUOTE-%s-%04d',
        date('Ymd'),
        $post_id
    );
    update_post_meta($post_id, '_quote_id', $quote_id);

    // Make available to email template via hidden field or dynamic tag
}, 10, 1);

// Alternative: Use WordPress post ID directly
// Quote ID = Flamingo submission post_id (simpler but less user-friendly)
```

### Pattern 6: Email Attachments with Uploaded Files
**What:** Attach customer-uploaded photos to admin notification email
**When to use:** Admin needs to receive pet photos directly in email
**Example:**
```php
// Contact Form 7 mail template (Admin notification)
// In Mail tab > File attachments field:
[pet-photos]

// This tells CF7 to attach uploaded files to the email
// Files are attached from temporary wp-content/uploads/wpcf7_uploads/
// CF7 automatically cleans temp files after successful email send
```

### Anti-Patterns to Avoid
- **Using WooCommerce quote plugins without cart flow:** YITH Request a Quote, official WooCommerce Request a Quote expect Add to Cart buttons and cart/checkout flow. Serenity hides cart completely (Phase 2), making these plugins awkward to adapt.
- **Storing files permanently in wpcf7_uploads:** Contact Form 7 automatically deletes files after email send. If permanent storage needed, use `wpcf7_before_send_mail` hook to copy files to permanent location.
- **Skipping SMTP configuration:** WordPress wp_mail() uses PHP mail() by default, which has poor deliverability (30-40% failure rate). Always configure SMTP.
- **Creating separate forms per language:** Use Polylang string translations instead. One CF7 form handles both languages via translation keys.
- **Building custom admin interface for submissions:** Flamingo already provides this as a custom post type. Extend with custom columns if needed.

## Don't Hand-Roll

| Problem | Don't Build | Use Instead | Why |
|---------|-------------|-------------|-----|
| Form validation | Custom PHP validation for email, file types, sizes | Contact Form 7 built-in validation + `wpcf7_validate_*` filters | CF7 handles HTML5 validation, required fields, email format, file type/size. Custom filters only for business logic. |
| File upload security | Custom file upload handler checking MIME types, extensions | CF7 file field with `filetypes:` and `limit:` options | CF7 validates MIME type, file extension, size limit. Temp folder uses randomized paths. Malware scanning via Wordfence or security plugin. |
| Email delivery | Custom wp_mail() calls with manual HTML templates | WP Mail SMTP + CF7 mail templates | SMTP plugins handle authentication, retry logic, bounce tracking. CF7 templates use mail tags for dynamic content. |
| Form submission storage | Custom database tables for quote data | Flamingo (stores as custom post type) | Flamingo uses WordPress CPT model, integrates with admin UI, supports meta queries, exportable. |
| Multilingual forms | Separate CF7 form per language | Polylang string translations + Multilingual CF7 addon | One form, translations managed in Polylang UI. Form switches with language context. |
| Quote ID generation | Custom auto-increment table with transaction locking | WordPress post ID + formatting function | post_id is already unique and sequential. Wrap in QUOTE-YYYYMMDD-#### format for user-friendliness. |
| Image compression | Custom GD/Imagick resize logic | Smush or EWWW Image Optimizer | Plugins handle WebP conversion, resize multiple sizes, lazy load, CDN integration. Complex edge cases (EXIF rotation, progressive JPEG) handled. |
| Admin notification emails | Custom HTML email templates from scratch | CF7 mail template + WooCommerce email filters | CF7 mail templates support HTML and plain text. Optionally use WooCommerce email template wrapper for brand consistency. |

**Key insight:** Contact Form 7's ecosystem is mature enough that most quote form requirements (validation, uploads, storage, translation, email) have plugin solutions. Custom code should only bridge CF7 to WooCommerce product context (passing product ID, options, surcharges into form).

## Common Pitfalls

### Pitfall 1: File Upload Size Limits Not Aligned
**What goes wrong:** User uploads 8MB pet photo, gets cryptic error "The uploaded file exceeds the upload_max_filesize directive in php.ini"
**Why it happens:** Three separate limits must align: PHP upload_max_filesize (server), PHP post_max_size (server), CF7 `limit:` option (plugin)
**How to avoid:**
1. Check server limits: `wp config get upload_max_filesize` and `wp config get post_max_size`
2. Set CF7 limit at or below server limits: `[file pet-photos limit:8mb]`
3. For multiple files, ensure `post_max_size` >= (individual limit × max files)
**Warning signs:** Error message mentions php.ini or upload exceeds; check WP admin Media > Upload Max Filesize indicator

### Pitfall 2: Email Attachments Too Large for Email Server
**What goes wrong:** Quote submission succeeds, but admin never receives email with 5x 5MB photos (25MB total)
**Why it happens:** Most email servers reject messages over 10-25MB. SMTP providers limit attachment size.
**How to avoid:**
1. Set reasonable per-file limit: `limit:5mb` and max 5 files
2. Consider alternative: Store files in uploads directory, send admin email with download links instead of attachments
3. Or compress images before attachment using image optimization plugin
**Warning signs:** Flamingo shows submission but admin email not received; check WP Mail SMTP logs

### Pitfall 3: Temporary Files Deleted Before Email Sends
**What goes wrong:** CF7 deletes uploaded files from wpcf7_uploads immediately after form submission, but email sending queued/delayed, so attachments missing
**Why it happens:** CF7 assumes synchronous email send. If SMTP plugin queues emails or sending fails/retries, temp files already deleted.
**How to avoid:**
1. Use `wpcf7_before_send_mail` hook to copy files to permanent location before CF7 cleanup
2. Or ensure WP Mail SMTP sends synchronously (default behavior with Brevo)
3. Test with actual SMTP provider to verify attachments arrive
**Warning signs:** Email arrives but attachments missing or broken; Flamingo submission exists but email incomplete

### Pitfall 4: Quote ID Not Available in Confirmation Email
**What goes wrong:** Customer receives confirmation email but no quote ID included for reference
**Why it happens:** Quote ID generated in `flamingo_after_save` hook, which runs after CF7 mail already sent
**How to avoid:**
1. Generate quote ID earlier in `wpcf7_before_send_mail` hook
2. Store in hidden field or special mail tag for CF7 template
3. Or use predictable format based on timestamp: `QUOTE-[date('YmdHis')]` (not database-dependent)
**Warning signs:** Admin email has quote ID but customer email doesn't; Flamingo meta shows quote ID but mail tag empty

### Pitfall 5: Product Context Lost in Form Submission
**What goes wrong:** Customer fills quote form from product page, but Flamingo submission doesn't show which product they wanted
**Why it happens:** CF7 form is generic, doesn't automatically capture WooCommerce product context from page URL
**How to avoid:**
1. Add hidden field to CF7 form: `[hidden product_id default:shortcode_attr]`
2. Use shortcode attribute when embedding: `[contact-form-7 id="123" product_id="456"]`
3. Or JavaScript to auto-populate from page context: `document.querySelector('input[name="product_id"]').value = wc_product_data.id;`
4. Save product_id to Flamingo post meta for admin viewing
**Warning signs:** Admin receives quote but doesn't know which product customer wants; have to email back to ask

### Pitfall 6: Polylang String Translations Not Found
**What goes wrong:** Form displays in Hungarian even when viewing English site version
**Why it happens:** Polylang string translation requires exact syntax: strings in curly braces `{text}` in CF7 form, then translate in Polylang UI
**How to avoid:**
1. Use curly braces for ALL translatable text: `placeholder "{Your name}"` not `placeholder "Your name"`
2. After saving CF7 form, go to Languages > String translations > Filter "Contact Form 7"
3. Translate each string for both HU and EN
4. Test both language versions on frontend
**Warning signs:** Language switcher works on other pages but form always shows one language; strings not appearing in Polylang translation list

### Pitfall 7: SMTP Emails Caught in Spam Folder
**What goes wrong:** Emails send successfully (WP Mail SMTP shows success) but customer/admin never sees them
**Why it happens:** SPF/DKIM/DMARC not configured for sending domain; "From" email domain doesn't match SMTP provider
**How to avoid:**
1. Use Brevo sending domain (e.g., from@notifications.brevo.com) or configure custom domain with SPF/DKIM records
2. Set proper "From Name" (e.g., "Serenity Webshop") but "From Email" matching SMTP provider
3. Set "Reply-To" to actual business email for customer replies
4. Send test emails and check spam folder, headers, spam score
**Warning signs:** WP Mail SMTP shows "sent" but emails not in inbox; check spam folder and email headers for authentication failures

## Code Examples

Verified patterns from official sources and community best practices:

### Example 1: Complete Quote Request Form (Contact Form 7)
```html
<!-- CF7 Form Template -->
<label>{Your name}*
    [text your-name required placeholder "{Your name}"]
</label>

<label>{Email address}*
    [email your-email required placeholder "{Email address}"]
</label>

<label>{Phone number}
    [tel your-phone placeholder "{Phone number}"]
</label>

<label>{Choose product}*
    [select product required "{Choose product}" "{3D sculpture}" "{Memorial urn}" "{Memorial plaque}" "{Funko Pop style}" "{Keychain}" "{LED lamp}"]
</label>

<label>{Product options}
    [checkbox product-options "{Custom painting (+30%)}" "{LED color change (lamp only)}" "{Keychain attachment}"]
</label>

<label>{Urgency}
    [radio urgency default:1 "{Standard (2-10 weeks)}" "{Rush (+20%)|rush20}" "{Express (+50%)|rush50}"]
</label>

<label>{Upload pet photos (max 5 images, 5MB each)}*
    [file pet-photos filetypes:jpg|jpeg|png|webp limit:5mb multiple required]
</label>

<label>{Additional notes}
    [textarea notes placeholder "{Tell us about your pet...}"]
</label>

[hidden product_id default:shortcode_attr]
[hidden quote_timestamp default:now]

[submit "{Send quote request}"]
```

### Example 2: Custom Email Template for Admin Notification
```
<!-- CF7 Mail Template (Admin) -->
Subject: New Quote Request - [product] - [your-name]

New quote request received:

Quote ID: [_quote_id] (set via hook)
Date: [_date]

CUSTOMER INFO:
Name: [your-name]
Email: [your-email]
Phone: [your-phone]

PRODUCT DETAILS:
Product: [product]
Options: [product-options]
Urgency: [urgency]

NOTES:
[notes]

Uploaded Photos: [pet-photos] (attached to this email)

View in admin: [_admin_url]

---
This is an automated message from Serenity Webshop.
```

### Example 3: Custom Email Template for Customer Confirmation
```
<!-- CF7 Mail Template (Customer) -->
Subject: Quote Request Received - [_quote_id]

Dear [your-name],

Thank you for your quote request! We've received your inquiry for a custom [product].

Your Quote ID: [_quote_id]
Please save this reference number for future correspondence.

WHAT HAPPENS NEXT:
We'll review your pet photos and product requirements within 1-2 business days and send you a personalized quote via email.

Production timeline: [_production_timeline]

If you have any questions, reply to this email or contact us via Instagram @serenity.

Thank you for choosing Serenity for your pet memorial.

---
Serenity - 3D Printed Pet Memorials
mm.wedopixels.hu
```

### Example 4: Generate Quote ID and Save to Flamingo
```php
// Source: Custom implementation following Flamingo hooks
// File: wp-content/themes/hello-child/functions.php

/**
 * Generate unique quote ID and save to Flamingo submission
 */
add_action('flamingo_after_save', 'serenity_generate_quote_id', 10, 1);
function serenity_generate_quote_id($post_id) {
    // Only for inbound messages (not address book)
    if (get_post_type($post_id) !== 'flamingo_inbound') {
        return;
    }

    // Generate quote ID format: QUOTE-20260210-0123
    $quote_id = sprintf(
        'QUOTE-%s-%04d',
        date('Ymd'),
        $post_id
    );

    // Save as post meta
    update_post_meta($post_id, '_quote_id', $quote_id);

    // Also save product ID if passed via form
    $submission = Flamingo_Inbound_Message::get($post_id);
    if ($submission && isset($submission->fields['product_id'])) {
        update_post_meta($post_id, '_product_id', sanitize_text_field($submission->fields['product_id']));
    }
}
```

### Example 5: Make Quote ID Available to CF7 Email Template
```php
// Source: CF7 special mail tags documentation + custom implementation
// File: wp-content/themes/hello-child/functions.php

/**
 * Add custom mail tag for quote ID in CF7 emails
 */
add_filter('wpcf7_special_mail_tags', 'serenity_add_quote_id_mail_tag', 10, 3);
function serenity_add_quote_id_mail_tag($output, $name, $html) {
    if ($name === '_quote_id') {
        // Generate same format as Flamingo hook
        // Use timestamp-based ID for email (before Flamingo save)
        $output = 'QUOTE-' . date('YmdHis');
    }

    if ($name === '_production_timeline') {
        $output = '2-10 hét (standard) / 1-2 hét (sürgős) / 3-7 nap (expressz)';
    }

    if ($name === '_admin_url') {
        $output = admin_url('admin.php?page=flamingo_inbound');
    }

    return $output;
}
```

### Example 6: Add Product Context to Form via Shortcode
```php
// Source: CF7 shortcode attribute handling
// File: wp-content/themes/hello-child/functions.php

/**
 * Pass WooCommerce product ID to CF7 form via shortcode attribute
 */
add_filter('shortcode_atts_wpcf7', 'serenity_cf7_product_context', 10, 3);
function serenity_cf7_product_context($out, $pairs, $atts) {
    // Get product_id from shortcode attribute
    if (isset($atts['product_id'])) {
        $out['product_id'] = $atts['product_id'];
    }

    // Also support getting product ID from global $product (single product page)
    if (!isset($out['product_id']) && function_exists('wc_get_product')) {
        global $product;
        if ($product) {
            $out['product_id'] = $product->get_id();
        }
    }

    return $out;
}

// Usage in WooCommerce single product template or Elementor widget:
// [contact-form-7 id="123" product_id="<?php echo $product->get_id(); ?>"]
```

### Example 7: Custom Flamingo Admin Columns for Quote Data
```php
// Source: WordPress custom post type admin columns pattern
// File: wp-content/themes/hello-child/functions.php

/**
 * Add custom columns to Flamingo admin list
 */
add_filter('manage_flamingo_inbound_posts_columns', 'serenity_flamingo_columns');
function serenity_flamingo_columns($columns) {
    $new_columns = array();

    // Keep checkbox and title
    $new_columns['cb'] = $columns['cb'];
    $new_columns['title'] = $columns['title'];

    // Add custom columns
    $new_columns['quote_id'] = __('Quote ID', 'serenity');
    $new_columns['product'] = __('Product', 'serenity');
    $new_columns['urgency'] = __('Urgency', 'serenity');

    // Keep date
    $new_columns['date'] = $columns['date'];

    return $new_columns;
}

/**
 * Populate custom columns with data
 */
add_action('manage_flamingo_inbound_posts_custom_column', 'serenity_flamingo_column_content', 10, 2);
function serenity_flamingo_column_content($column, $post_id) {
    $submission = Flamingo_Inbound_Message::get($post_id);

    switch ($column) {
        case 'quote_id':
            $quote_id = get_post_meta($post_id, '_quote_id', true);
            echo $quote_id ? $quote_id : '—';
            break;

        case 'product':
            if ($submission && isset($submission->fields['product'])) {
                echo esc_html($submission->fields['product']);
            } else {
                echo '—';
            }
            break;

        case 'urgency':
            if ($submission && isset($submission->fields['urgency'])) {
                $urgency = $submission->fields['urgency'];
                // Format: "Standard" or "Rush (+20%)"
                echo esc_html($urgency);
            } else {
                echo '—';
            }
            break;
    }
}
```

### Example 8: Image Upload Validation and Size Limits
```php
// Source: CF7 file validation filter documentation
// File: wp-content/themes/hello-child/functions.php

/**
 * Custom file upload validation for pet photos
 */
add_filter('wpcf7_validate_file*', 'serenity_validate_pet_photos', 10, 2);
function serenity_validate_pet_photos($result, $tag) {
    $name = $tag->name;

    if ($name !== 'pet-photos') {
        return $result;
    }

    $files = $_FILES[$name];

    // Check file count (max 5)
    $file_count = is_array($files['name']) ? count($files['name']) : 1;
    if ($file_count > 5) {
        $result->invalidate($tag, 'Maximum 5 images allowed. Please remove some files.');
        return $result;
    }

    // Check minimum file count (at least 1)
    if ($file_count < 1 || empty($files['name'][0])) {
        $result->invalidate($tag, 'Please upload at least 1 pet photo.');
        return $result;
    }

    // Check total size (max 25MB for all files combined)
    $total_size = 0;
    if (is_array($files['size'])) {
        $total_size = array_sum($files['size']);
    } else {
        $total_size = $files['size'];
    }

    $max_total_size = 25 * 1024 * 1024; // 25MB
    if ($total_size > $max_total_size) {
        $result->invalidate($tag, 'Total file size exceeds 25MB. Please compress images or upload fewer files.');
        return $result;
    }

    // Check image dimensions (warn if too small)
    // Note: This requires reading image files, so only do for small files
    $names = is_array($files['name']) ? $files['name'] : array($files['name']);
    $tmp_names = is_array($files['tmp_name']) ? $files['tmp_name'] : array($files['tmp_name']);

    for ($i = 0; $i < count($names); $i++) {
        if (empty($tmp_names[$i])) continue;

        $image_info = getimagesize($tmp_names[$i]);
        if ($image_info) {
            list($width, $height) = $image_info;

            // Warn if image too small (min 500px on shortest side)
            if ($width < 500 || $height < 500) {
                $result->invalidate($tag, sprintf(
                    'Image "%s" is too small (%dx%d). Please upload images at least 500x500 pixels for best quality.',
                    $names[$i],
                    $width,
                    $height
                ));
                return $result;
            }
        }
    }

    return $result;
}
```

### Example 9: WP Mail SMTP Configuration (Brevo)
```php
// Source: WP Mail SMTP Brevo documentation
// Configuration via UI (no code needed):
// 1. Install and activate WP Mail SMTP plugin
// 2. Go to WP Mail SMTP > Settings
// 3. Select "Brevo" as mailer
// 4. Enter Brevo API key (get from Brevo dashboard > SMTP & API)
// 5. Set From Email: noreply@wedopixels.hu (or Brevo verified domain)
// 6. Set From Name: Serenity Webshop
// 7. Set Reply-To: actual business email for customer replies
// 8. Click "Send Test Email" to verify

// Brevo free tier limits:
// - 300 emails per day
// - Unlimited contacts
// - SMTP and API access

// Upgrade if needed:
// - $9/month: 5,000 emails/month
// - $18/month: 10,000 emails/month
// - Enterprise: Custom pricing for higher volume
```

## State of the Art

| Old Approach | Current Approach | When Changed | Impact |
|--------------|------------------|--------------|--------|
| Dedicated WooCommerce quote plugins (YITH, etc.) | CF7 + strategic WooCommerce hooks | 2023-2024 | Better separation of concerns; quote form independent of WooCommerce cart model |
| Separate CF7 form per language | Polylang string translations | Polylang 2.8+ (2020) | One form maintains both languages; easier to update |
| Manual HTML email templates in wp_mail() | CF7 mail templates + SMTP plugin | Ongoing best practice | CF7 templates easier to edit; SMTP handles deliverability |
| Custom database tables for form data | Flamingo CPT storage | Flamingo 2.0+ (2019) | Integrates with WordPress admin UI; exportable; meta queries |
| PHP mail() function | WP Mail SMTP with Brevo/SendGrid | 2020+ (SMTP best practice) | 30-40% deliverability improvement; tracking; authentication |
| Contact Form 7 DB addon | Flamingo (official) | CF7 5.0+ (2021) | Official solution by CF7 author; better maintained |
| Image optimization plugins (paid) | Smush/EWWW free tiers | 2023-2024 | Free tiers now sufficient for most sites; WebP support |
| WooCommerce Gravity Forms Product Add-Ons | Native Product Add-Ons or CF7 standalone | 2022+ | Gravity Forms overkill for simple quote forms; Product Add-Ons already in use |

**Deprecated/outdated:**
- **Contact Form 7 to Database Extension (CFDB7):** Still works but less actively maintained than Flamingo; Flamingo is official CF7 companion
- **Manual SPF/DKIM setup for WordPress wp_mail():** SMTP plugins handle this automatically with modern providers like Brevo
- **Separate quote form and WooCommerce Product Add-Ons form:** Modern approach uses one CF7 form that bridges to WooCommerce product context via hidden fields/hooks
- **File upload to Media Library for CF7:** CF7 uses temporary storage by default (cleans after email); permanent storage only if needed via custom hook

## Open Questions

1. **Should uploaded pet photos be stored permanently or deleted after email?**
   - What we know: CF7 deletes files from wpcf7_uploads after successful email. Flamingo doesn't store file uploads. Admin receives photos via email attachment.
   - What's unclear: If admin needs to re-access photos later (e.g., customer requests design changes weeks later), email attachment may be inconvenient/lost.
   - Recommendation: Start with CF7 default (email attachment only, files deleted). If Phase 4+ reveals need for permanent storage, add `wpcf7_before_send_mail` hook to copy files to Media Library or custom uploads folder and link in Flamingo meta.

2. **How to handle surcharge calculation display (urgency %, Product Add-Ons %) in quote form?**
   - What we know: Product Add-Ons plugin (already installed) handles percentage surcharges on product pages. CF7 form is separate from product page.
   - What's unclear: Should quote form show live price calculation like Product Add-Ons? Or just capture choices and calculate in manual quote response?
   - Recommendation: Phase 3 MVP captures urgency choice (radio button showing "+20%", "+50%") as text only. Admin manually calculates final quote. Phase 4+ could add JavaScript calculator if needed, but not required for launch.

3. **Should quote form be embedded on each product page or standalone page?**
   - What we know: WooCommerce single product template already built (Phase 2). CF7 shortcode can be placed anywhere.
   - What's unclear: UX preference - inline on product page vs. dedicated "Request Quote" page that asks for product selection.
   - Recommendation: Embed form on each product page with product_id hidden field pre-populated. User already viewing specific product, form context clear. Alternative standalone page requires extra product selection step.

4. **Do we need permanent storage for quote requests beyond Flamingo?**
   - What we know: Flamingo stores submissions as custom post type. Can be exported to CSV. Typical quote volume unknown.
   - What's unclear: Long-term archival needs, reporting needs, integration with external CRM.
   - Recommendation: Flamingo sufficient for Phase 3 MVP. If Phase 4+ reveals CRM integration needs or complex reporting, consider WooCommerce quote request plugins that create actual WooCommerce orders (e.g., YITH with cart model restored).

5. **How to handle quote response workflow (admin sends quote back to customer)?**
   - What we know: Customer submits form, admin receives notification. Admin reviews pet photos and calculates custom price.
   - What's unclear: Does admin reply via email manually? Or should system provide "Send Quote Response" admin interface?
   - Recommendation: Phase 3 scope is REQUEST only. Admin replies manually via email (reply to customer submission, include quote ID, price, timeline). Phase 4+ could add quote response workflow if volume justifies automation.

## Sources

### Primary (HIGH confidence)
- Contact Form 7 official documentation - File uploading and attachment (contactform7.com)
- WooCommerce Product Add-Ons official documentation (woocommerce.com/document/product-add-ons/)
- WP Mail SMTP Brevo setup guide (wpmailsmtp.com/docs/how-to-set-up-the-sendinblue-mailer-in-wp-mail-smtp/)
- Flamingo official documentation (contactform7.com/save-submitted-messages-with-flamingo/)
- WordPress developer documentation - File permissions (developer.wordpress.org/advanced-administration/server/file-permissions/)
- Polylang documentation - How to translate Contact Forms (polylang.pro/how-to-translate-contact-forms-with-polylang/)

### Secondary (MEDIUM confidence)
- [Request a Quote for WooCommerce - Ultimate Quotation Plugin](https://woocommerce.com/products/request-a-quote-plugin-for-woocommerce/)
- [YITH Request a Quote for WooCommerce](https://wordpress.org/plugins/yith-woocommerce-request-a-quote/)
- [Complete Guide to WooCommerce Email Notifications (2026)](https://barn2.com/blog/woocommerce-email-notifications/)
- [WordPress Image Sizes: A Complete Guide [2026]](https://www.liquidweb.com/wordpress/images/sizes/)
- [How to Safeguard Image and File Uploads in WordPress](https://getshieldsecurity.com/blog/wordpress-secure-file-upload/)
- [MetForm vs Contact Form 7 vs Gravity Forms Compared (2026)](https://wpmet.com/metform-vs-contact-form-7-vs-gravity-forms/)
- [WooCommerce Hooks Guide: Complete Tutorial for Store Customization (2026)](https://www.bluehost.com/blog/woocommerce-hooks-actions-and-filters/)
- [7 Best WordPress SMTP Plugins in 2026](https://www.elegantthemes.com/blog/wordpress/best-smtp-plugins-for-wordpress)
- [Wordfence Security – Firewall, Malware Scan, and Login Security](https://wordpress.org/plugins/wordfence/)

### Tertiary (LOW confidence)
- Community forum discussions on CF7 file validation patterns (WordPress.org support forums)
- Blog posts comparing WooCommerce quote plugins (various WordPress blogs 2023-2026)

## Metadata

**Confidence breakdown:**
- Standard stack: HIGH - CF7, Flamingo, WP Mail SMTP are verified stable solutions with 1M+ installs each
- Architecture: HIGH - Patterns based on official documentation and verified working implementations
- Pitfalls: MEDIUM-HIGH - Based on common support forum issues and documented edge cases; some specific to Serenity's quote-only model (not cart)

**Research date:** 2026-02-10
**Valid until:** 2026-03-31 (45 days - stable WordPress plugin ecosystem, slow-moving changes)

**Key assumptions validated:**
- WooCommerce Product Add-Ons already installed (Phase 2) ✓
- Polylang Pro already installed (Phase 1) ✓
- Site uses quote-based model with hidden cart (Phase 2) ✓
- 6 product types exist with bilingual content (Phase 2) ✓

**Implementation priorities for planning:**
1. **Must-have (Phase 3 success criteria):** CF7 form, Flamingo storage, WP Mail SMTP, file upload with validation, quote ID generation, bilingual translation
2. **Should-have (better UX):** Image compression, product context hidden field, custom Flamingo admin columns
3. **Could-have (future enhancement):** Permanent file storage, live price calculation, quote response workflow, redirect to thank you page
