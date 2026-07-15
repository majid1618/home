# Majid A. Ramli — Personal Homepage

Personal portfolio and CV website for **Majid A. Ramli** (Majid A. Ibrahim), CEO & Co-Founder of **New Generation Engineering (NGE)**.

**Site:** [majid.nge.sd](https://majid.nge.sd)

---

## Overview

A single-page, horizontally-scrolling portfolio site built on the **Metromega** HTML5/CSS3 template (by Grozav), themed after the Windows 8 Metro UI with a tile-based layout.

### Sections

| Section | Description |
|---|---|
| **Welcome** | Landing hub with navigation tiles, photo slideshow, and partner links |
| **Services** | Software Development (.NET), Web Design (PHP), Graphic Design (PSD), Business Development |
| **About** | Bio, education (MBA + BSc Computer Science), skill bars, testimonials, employment history (2000–2013) |
| **Portfolio** | Filterable gallery — Software, Web Design, Graphic Design projects |
| **Contacts** | AJAX contact form (name, email, subject, message) |
| **Follow Me** | Google Play, GitHub, LinkedIn, About.me |

### Projects Featured

- **Ajmal MedSpa** — website
- **DermaShow** — website
- **Melon** — cafeteria order system
- **Guava** — reservation management system
- **Kiwi** — sales & inventory management system
- **Pearl & Coral** — membership management system
- **SSOWS** — sports society website
- **Dreams Hall** — website
- **Eagle** — small shop sales system (Flash)

---

## Tech Stack

| Layer | Technology |
|---|---|
| **Markup** | HTML5 |
| **Styling** | CSS3, Bootstrap 2/3, Font Awesome 4 |
| **JavaScript** | jQuery, Isotope (masonry layout), custom plugins (Tileshow, mLightbox, Lockscreen) |
| **Backend** | PHP (`mail()` — contact form handler) |
| **Analytics** | Google Analytics (legacy), Google AdWords, Webtrends, New Relic, MailChimp |

All JavaScript and CSS files are hand-edited — no build system, no package manager.

---

## File Structure

```
├── index.htm              # Main page
├── metromega.htm           # Older template version (includes Blog section)
├── a.htm                   # Lightbox placeholder stub
├── mail.php                # Contact form email handler
├── send_form_email.php     # Alternate form handler
├── ga.js                   # Google Analytics
├── goal.js                 # MailChimp conversion tracking
├── conversion.js           # Google AdWords conversion
├── webtrends.js            # Webtrends heatmap plugin
├── vendor_webtrends-*.js   # Webtrends SmartSource Data Collector
├── nr-397.js               # New Relic Browser agent
├── jquery.js               # jQuery (root copy)
├── full_screen_preview-*   # Full-screen preview assets (template source)
│
├── files/                  # Core assets (CSS, JS, images, fonts)
│   ├── style.css           # Main stylesheet (~2300 lines)
│   ├── script.js           # Master application JS
│   ├── tileshow.js         # Custom slideshow plugin
│   ├── mlightbox.js        # Custom lightbox plugin
│   ├── lockscreen.js       # Windows 8-style lockscreen
│   ├── bootstrap.css       # Bootstrap core
│   ├── bootstrap_002.css   # Bootstrap responsive
│   ├── font-awesome.css    # Font Awesome 4
│   ├── css.css             # Google Fonts (Open Sans)
│   └── ...                 # Images, thumbnails, jQuery plugins
│
├── imgs/                   # Full-size project screenshots
├── vids/                   # Video assets (Flash, MP4)
└── .well-known/            # Let's Encrypt ACME challenge
```

---

## Deployment

The site is served via Apache/PHP. No build step required — deploy files as-is.

### Requirements

- PHP-enabled web server with `mail()` function configured (for contact form)
- Let's Encrypt certificates (ACME challenge directory included)

### Linting

A [webhint](https://webhint.io/) configuration is provided:
```bash
npx hint .
```

---

## License

This project is built on the **Metromega** template by Grozav (ThemeForest). Personal content and customizations are © Majid A. Ramli.
