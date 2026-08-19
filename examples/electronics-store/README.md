# ElectroPart electronics store sample

A standalone RTL Persian storefront concept for electronic components. The example now includes a PHP-powered catalog flow rather than only a static mockup.

## Features

- responsive modern landing page, searchable catalog, category filter, product cards, and cart summary;
- server-side product filtering with escaped output for Persian and English product text;
- CSRF-protected add-to-cart forms backed by a PHP session;
- nonce-based Content Security Policy headers, referrer policy, clickjacking protection, and content-type hardening;
- lightweight assets with no external CDN dependency.

## Run locally

```bash
php -S 127.0.0.1:8123 -t examples/electronics-store
```

Then open <http://127.0.0.1:8123/index.php>.
