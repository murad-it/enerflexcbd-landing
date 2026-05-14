# EnerflexCBD Landing

Production-ready single-page landing for EnerflexCBD with local lead API integration.

## What was done

- Replaced product naming/content to **EnerflexCBD** across the page.
- Updated all order forms to submit to local `api.php`.
- Fixed form field consistency (`name`, `phone`) in all visible order forms.
- Replaced product image with the provided asset (`landing/product.png`).
- Removed external and noisy injected artifacts from the HTML export.
- Cleaned navigation links to internal page anchors.
- Hardened `api.php` response handling and validation for stable frontend behavior.

## Project structure

- `landing/index.html` — main landing page
- `landing/api.php` — local lead submission endpoint
- `landing/input.js` — client-side form behavior
- `landing/*` — static assets (images, styles, scripts)

## Run locally

```bash
cd landing
php -S 127.0.0.1:8080
```

Then open:

- `http://127.0.0.1:8080/index.html`

## Notes

- `lead.txt` is generated at runtime and excluded from git.
- API token and offer settings are configured in `landing/api.php`.
