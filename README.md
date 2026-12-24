# Jpos Integrated Services LTD — Website

The public website for Jpos Integrated Services LTD, covering its three divisions:

- **Serviced Apartments** — short-let and long-stay accommodation
- **Premium Spirits** — B2B trade supply (no consumer sales)
- **Real Estate** — sales, rentals, land, commercial and off-plan listings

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

## Project status

Phase 1 (public frontend) is in progress. Listing and catalogue content is held in
`resources/data/` until the Phase 2 backend replaces it with database records.

See `docs/` for the deployment guide, the asset register and the client content checklist.
