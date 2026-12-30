# CarFind — B2B Automotive Directory & AI Matchmaker (WordPress Theme)

![CarFind Theme Preview](screenshot.png)

A standalone, custom-built WordPress theme for a **B2B Automotive Directory & Marketplace** (inspired by Clutch.co). Built without parent-theme dependencies or heavy page builders, combining structured WordPress Custom Post Types, Advanced Custom Fields (ACF), pure-SQL archive filtering, and a **Google Gemini (`gemini-2.5-flash`)** AI lead-matching engine.

---

## Why Only the Theme Is in This Repository

This repository intentionally contains **only the custom `carfind` theme** (`wp-content/themes/carfind/`) rather than WordPress core files, `wp-config.php`, or third-party plugin code. Reviewers can inspect 100% custom PHP, JavaScript, CSS, and AI integration logic without boilerplate noise.

---

## Key Features

- **Custom Post Types & Relational Architecture**
  - `car` (Vehicle Listings) and `dealer` (Verified Dealer Profiles)
  - 5 Custom Taxonomies: `car_brand`, `body_type`, `fuel_type`, `car_location` (shared across cars and dealers), and `car_feature`
  - Relational linking between vehicles and dealers via ACF (`associated_dealer`)
- **Pure PHP/SQL Archive Filtering (`pre_get_posts`)**
  - Fast multi-taxonomy filtering on `archive-car.php` and `archive-dealer.php` by brand, body type, fuel type, location, and keyword search — with zero AI overhead.
- **3-Step AI Lead Matchmaker Wizard (`template-get-matched.php`)**
  - Interactive 3-step funnel (Vehicle Solution → Location & Budget → Contact Details)
  - Queries matching `car` and `dealer` records via `WP_Query` over WordPress AJAX (`carfind_get_matched_ajax`)
  - Sends candidate listings + buyer requirements to **Google Gemini (`gemini-2.5-flash`)** to generate structured JSON `match_score` and `ai_reason` explanations
  - Displays live **Backend Execution Statistics** (SQL query count, Gemini API call count, latency in ms, and cache hit/miss status)
- **Performance & Reliability**
  - **12-Hour Transient Caching:** Caches AI + DB responses (`set_transient`) keyed by `md5($category . '_' . $location . '_' . $budget)` to eliminate redundant API calls and reduce latency.
  - **Graceful Fallback Engine:** If `GEMINI_API_KEY` is missing, times out (5s limit), or returns invalid JSON, a deterministic fallback scorer ensures the UI never breaks.
  - **Security:** Nonce verification (`carfind_ai_nonce`) and input sanitization (`sanitize_text_field`) on all AJAX and filter inputs.
- **4 Auto-Mapped Navigation Menus**
  - `primary_header_menu`, `footer_menu_1`, `footer_menu_2`, and `footer_menu_3` with `carfind_auto_assign_menus()` for portability across environments.

---

## Tech Stack

- **Backend:** WordPress, PHP (`WP_Query`, `pre_get_posts`, `wp_ajax`, WordPress Transients API, `wp_remote_post`)
- **AI Integration:** Google Gemini REST API (`gemini-2.5-flash`)
- **Frontend:** Bootstrap 5.3.3, Bootstrap Icons 1.11.3, Vanilla JavaScript (`fetch` + `FormData`), custom CSS (`style.css`)
- **Plugin Integrations:**
  - **Advanced Custom Fields (ACF):** Vehicle & dealer metadata (`car_price`, `model_year`, `mileage`, `vin_number`, `transmission_type`, `stock_status`, `associated_dealer`, `company_tagline`, `overall_rating`, `review_count`, `is_verified`, `min_order_price`, `hourly_rate`, `employee_count`, etc.)
  - **Contact Form 7:** Vehicle Quote Form (`single-car.php`) & Dealer Direct Inquiry Form (`single-dealer.php`)

---

## Theme Structure

```text
carfind/
├── functions.php               # CPTs, taxonomies, pre_get_posts filters, AJAX & Gemini AI engine
├── style.css                   # Theme header & custom UI styles
├── header.php                  # 3-part sticky Bootstrap navbar
├── footer.php                  # 4-column footer with 3 menu locations
├── front-page.php              # Landing page (hero, AI search, verified dealers, vehicles)
├── archive-car.php             # Vehicle marketplace with multi-taxonomy filters
├── archive-dealer.php          # Dealer directory with location & search filters
├── single-car.php              # Vehicle detail page + associated dealer + quote form
├── single-dealer.php           # Dealer profile + inventory + direct inquiry form
├── search.php                  # Global search results across cars & dealers
├── template-get-matched.php    # 3-step AI Lead Matchmaker Wizard
├── page.php                    # Standard page template
├── index.php                   # Fallback template
├── 404.php                     # Custom 404 page
└── screenshot.png              # Theme preview image
```

---

## Case Study Summary

### Architecture
The theme separates **high-frequency directory browsing** (handled natively via `pre_get_posts` and SQL `tax_query`) from **high-intent lead matching** (handled via `admin-ajax.php` + Gemini 2.5 Flash).

### Challenges & Development Decisions
1. **Controlling AI Latency & Cost:** Querying an LLM on every form submission adds latency and API cost. Caching responses in WordPress Transients for 12 hours makes repeat queries near-instant.
2. **Resilience Against External API Failures:** External REST calls can fail or time out. Wrapping `wp_remote_post` with a 5-second timeout and a deterministic fallback scorer guarantees users always receive ranked matches.
3. **Keeping Directory Search Fast:** Instead of routing standard archive filters through an LLM, `carfind_filter_archive_queries()` uses native WordPress taxonomy queries.

---

## Local Setup

1. Copy this folder into `wp-content/themes/carfind/` in a WordPress installation.
2. Activate the **CarFind B2B Marketplace** theme in **Appearance → Themes**.
3. Install & activate **Advanced Custom Fields (ACF)** and **Contact Form 7** (and optionally **CFDB7**, **CF7 Google Sheets Connector**, **Rank Math SEO**, **GTranslate**, and **AI Engine**).
4. Add your Gemini API key to `wp-config.php` (never commit `wp-config.php` to Git):
   ```php
   define('GEMINI_API_KEY', 'your-google-gemini-api-key');
   ```
5. Create a page using the **Get Matched AI Wizard** template (`template-get-matched.php`) with the slug `get-matched`.
