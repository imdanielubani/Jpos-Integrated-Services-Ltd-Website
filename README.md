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
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
npm install
npm run build      # or: npm run dev
php artisan serve
```

Set `JPOS_ADMIN_PATH` in `.env` to switch the dashboard on, then create the
first account with `php artisan jpos:invite-admin you@example.com "Your Name" --show-link`,
or, on your own computer only, set `LOCAL_ADMIN_EMAIL` and `LOCAL_ADMIN_PASSWORD` in `.env`
and run `php artisan jpos:local-admin` to create a Super Admin you can sign in with straight away.
On the live server, `php artisan jpos:live-admin` does the same from `LIVE_ADMIN_EMAIL` and
`LIVE_ADMIN_PASSWORD` (see `docs/deployment.md`).
Locally, emails are written to `storage/logs/laravel.log` instead of being sent.

## Tests

```bash
php artisan test     # feature and unit tests
npm test             # browser logic: pricing, dates, consent, dashboard helpers
```

## What is built

**Public website**

| Area | Pages |
|------|-------|
| Home | Hero with video, divisions, apartments, spirits, real estate, about |
| Apartments | Listing with filters and sorting, detail with gallery and a WhatsApp booking panel with a live estimate |
| Spirits | Age check, landing, catalogue, brand pages, quote, distributor and trade account forms |
| Real estate | Landing, listings, property detail with enquiry, list your property |
| Company | About, contact, FAQ, insights and articles, privacy policy, terms, error pages |

All content is read from the database and cached. Every form saves the
enquiry, emails the right team inbox and sends the visitor a confirmation with
a reference. Apartment bookings are agreed on WhatsApp: the website records
the tap but never confirms a stay, and no payment is taken on the website.

**Dashboard**, at a private address set by `JPOS_ADMIN_PATH`:

| Area | What it does |
|------|--------------|
| Sign in | Invitation only, password reset, email verification, two step sign in, rate limits, device list |
| Overview and analytics | Enquiries over time and by division, conversion, reply times, sources, WhatsApp taps |
| Apartments | Listings, photos, blocked dates, WhatsApp booking enquiries with status tracking |
| Spirits | Brands, trade account approvals, quote requests |
| Real estate | Listings, owner submissions converted into draft listings |
| Leads | One inbox for every division with notes, assignment, status and CSV export |
| Content | Homepage sections, navigation, banners, insights, FAQs, testimonials, legal pages, media library |
| Branding | Colours and fonts with a contrast check, preview, publish and restore |
| Emails | Sixteen editable templates with preview, test send and a delivery log |
| Settings | Company and contact details, social links, WhatsApp booking, spirits notices, search, email inboxes, team, roles, audit log, backups and health checks |

Five roles (Super Admin, Apartments Manager, Spirits Manager, Property
Manager, Content Editor) can be adjusted, and nobody can give out more access
than they hold. Every change in the dashboard is recorded in the audit log.

## Documentation

- `docs/dashboard-guide.md`: everyday tasks in the dashboard, for the team
- `docs/deployment.md`: deploying, updating, backups and restoring
- `docs/client-content-checklist.md`: content needed from the company before launch
- `docs/security.md`: how accounts and data are protected, and the limits that remain
- `docs/asset-register.md`: the source and licence of every image and video
