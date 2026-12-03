# Bridge of Minds — landing page redesign

## Files
- `Bridge of Minds.dc.html` — the full front-end experience (markup, inline styles, vanilla JS logic). Opens directly in a browser.
- `api/contact.php` — AJAX contact endpoint: server-side validation, honeypot, `mail()` to info@bridgeofminds.com. Returns JSON (`422` with field errors).
- `api/project.php` — portfolio endpoint. `GET` → all projects, `?id=N` → one. Reads `data/projects.json`.
- `data/projects.json` — portfolio data (titles/categories/descriptions are placeholders).

## Libraries (CDN, no build step)
three.js r149 · GSAP 3.13 + ScrollTrigger + SplitText · Lenis 1.1 · Google Fonts (Archivo, Instrument Serif, JetBrains Mono).
For offline hosting, download these into `assets/js/vendor/` and `assets/fonts/` and update the `<script>`/`<link>` URLs.

## Local testing
```
php -S localhost:8000
```
Open http://localhost:8000/Bridge%20of%20Minds.dc.html. Set the `demoSubmit` tweak to `false` to post the form to `api/contact.php` (needs a working `mail()`; locally, use something like Mailpit).

## Deployment (Apache shared hosting, PHP 7.4+)
Upload the folder to `public_html/`. Rename or route the page as `index` as preferred. Confirm the host allows `mail()` or swap it for SMTP (PHPMailer).

## Placeholders to replace
- Portfolio names, categories, descriptions → `data/projects.json` (and the `PROJECTS` list in the page logic).
- Founder portrait → the striped block in the Founder section.
- Service list and descriptions → `SERVICES` in the page logic (not listed on the current site; confirm with the team).
- LinkedIn URL (current site links to linkedin.com root).
- Images and logos are hot-linked from bridgeofminds.com; download them to `assets/images/` and convert to WebP/AVIF before launch.
