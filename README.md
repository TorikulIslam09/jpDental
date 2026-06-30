# ProServe — WordPress Theme

A multipurpose professional services theme. Drop-in ready for any service business.

---

## File Structure

```
proserve-theme/
├── style.css                        ← Theme header (required by WP)
├── functions.php                    ← Setup, CPTs, meta, customizer
├── theme.json                       ← Block editor settings
├── index.php                        ← Fallback loop
├── front-page.php                   ← Home page (static front page)
├── home.php                         ← Blog archive
├── page.php                         ← Default page
├── single.php                       ← Blog post
├── single-service.php               ← Single service CPT
├── single-location.php              ← Single location CPT
├── archive.php                      ← Archives
├── search.php                       ← Search results
├── 404.php                          ← Not found
├── header.php
├── footer.php
├── page-templates/
│   ├── template-about.php           ← About Us page
│   ├── template-services.php        ← Services listing page
│   ├── template-locations.php       ← Locations grid page
│   ├── template-service-area.php    ← Service Area map page
│   └── template-contact.php        ← Contact Us page
├── template-parts/
│   └── content-card.php             ← Blog card partial
└── assets/
    ├── css/main.css                 ← All theme styles
    └── js/main.js                   ← Theme JS (menu, scroll, reveal)
```

---

## Installation

1. Zip the `proserve-theme/` folder.
2. Go to **Appearance → Themes → Add New → Upload Theme**.
3. Upload the zip and click **Activate**.
4. Go to **Appearance → Menus** and create a **Primary Navigation** menu.
5. Go to **Settings → Reading** and set a static front page (or leave Posts as home page).

---

## Pages Setup

Create one page per template:

| Page Title    | Template to select          |
|---------------|-----------------------------|
| Home          | *(Set as front page)*        |
| About Us      | About Us                    |
| Services      | Services                    |
| Locations     | Locations                   |
| Service Area  | Service Area                |
| Blog          | *(Set as Posts page)*        |
| Contact       | Contact Us                  |

---

## Custom Post Types

### Services
Add via **Services → Add New**. Fields:
- **Title** — Service name
- **Content** — Full description
- **Featured Image** — Service image
- **Short Tagline** — One-line summary (shown on home page cards)
- **Feature Tags** — Comma-separated tags, e.g. `Market Analysis, Strategy`
- **SVG Icon** — Optional inline SVG for the card icon
- **Menu Order** — Controls display order

### Locations
Add via **Locations → Add New**. Fields:
- **Title** — Location name (e.g. "Chicago")
- **Content** — Location description
- **Featured Image** — Location photo or map image
- Address, City, State, ZIP, Phone, Email, Hours, Google Maps Embed URL

### Team Members
Add via **Team → Add New**. Fields:
- **Title** — Full name
- **Content** — Bio
- **Featured Image** — Headshot
- Job Title, Email, LinkedIn URL, Display Order

### Testimonials
Add via **Testimonials → Add New**. Fields:
- **Title** — Testimonial headline (optional)
- **Content** — The quote text
- **Featured Image** — Client photo (optional)
- Client Name, Company / Title, Rating (1–5)

---

## Customizer Options

Go to **Appearance → Customize**:

- **Theme Colors** — Primary (navy), Accent (gold), Link/Icon (cobalt)
- **Header Settings** — CTA button text and URL
- **Homepage Hero** — Badge, headline, subheadline, button text/URLs, 4 stats
- **Contact Information** — Phone, email, address, hours, Google Maps embed URL
- **Footer Settings** — Description, copyright, column headings
- **Custom Logo** — Upload in **Site Identity**

---

## Contact Form

The contact page template detects **Contact Form 7** automatically:
1. Install Contact Form 7 plugin.
2. Create a form in **Contact → Add New**.
3. Copy the form ID.
4. Edit the Contact page → add custom field `_proserve_cf7_id` with the form ID.

If CF7 is not installed, a built-in HTML form sends emails to the WordPress admin email.

---

## Menus

Register 4 menus in **Appearance → Menus**:

| Location      | Description              |
|---------------|--------------------------|
| Primary Navigation | Main nav in header |
| Footer Column 1    | Footer links col 1 |
| Footer Column 2    | Footer links col 2 |
| Footer Column 3    | Footer links col 3 |

To add the header CTA button, add a menu item to Primary Navigation and give it the CSS class `nav-cta`.

---

## Customizing Per Client

1. **Colors** — Change `--navy`, `--gold`, `--cobalt` in `assets/css/main.css` or via Customizer.
2. **Logo** — Upload via Customizer → Site Identity.
3. **Trust logos** — Filter `proserve_trust_logos` in your child theme or `functions.php`.
4. **Timeline** — Filter `proserve_about_timeline` to customize the About page milestones.
5. **Service areas** — Filter `proserve_service_areas` to update state/region list.
6. **Why-us features** — Filter `proserve_why_us_features` for the home page checklist.

---

## Child Theme (Recommended for Client Deployments)

Create a `proserve-child/` folder with:

```php
/* style.css */
/*
 Theme Name:   ProServe Child
 Template:     proserve-theme
*/
```

```php
/* functions.php */
<?php
add_action('wp_enqueue_scripts', function() {
    wp_enqueue_style('proserve-child', get_stylesheet_uri());
});
```

---

## Requirements

- WordPress 6.0+
- PHP 8.0+
- Optional: Contact Form 7 for the contact page form
