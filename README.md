# Jpos Integrated Services LTD Website

The public website for Jpos Integrated Services LTD, covering its three divisions:

- **Serviced Apartments**: short let and long stay accommodation
- **Premium Spirits**: B2B trade supply (no consumer sales)
- **Real Estate**: sales, rentals, land, commercial and off plan listings

## Stack

Laravel 13 · Blade · Tailwind CSS 4 · Alpine.js · GSAP + ScrollTrigger · Vite

## Local setup

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build      # or: npm run dev
php artisan serve
```

## Tests

```bash
php artisan test     # feature and unit tests
npx vitest run       # browser logic: pricing, dates, consent
```

## Project status

Phase 1, the complete public frontend, is built:

| Area | Pages |
|------|-------|
| Home | Hero with video and stay search, divisions, apartments, spirits, real estate, about |
| Apartments | Listing with filters and sorting, detail with gallery, booking request, review and status |
| Spirits | Age check, landing, catalogue, brand pages, quote, distributor and trade account forms |
| Real estate | Landing, listings, property detail with enquiry, list your property |
| Company | About, contact, FAQ, insights and articles, privacy policy, terms, error pages |

Content lives in `resources/data/` until the phase 2 backend replaces it with
database records behind the same repository methods.

While `JPOS_PREVIEW_MODE` is on, every form validates on the server and then
tells the visitor plainly that nothing was sent, offering WhatsApp and phone
instead. No payment is taken on the website.

## Documentation

- `docs/deployment-hostinger.md`: deploying and updating the site on Hostinger
- `docs/client-content-checklist.md`: content needed from the company before launch
- `docs/asset-register.md`: the source and licence of every image and video
