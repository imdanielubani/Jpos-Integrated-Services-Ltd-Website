# Client content checklist

Items the website needs from Jpos Integrated Services before launch. Nothing on
this list has been invented: until each item is supplied, the site either
leaves it out or states that it is available on request.

Everything below is now entered in the dashboard; the screen for each item is
shown in brackets. The files in `resources/data/` only provide the starting
content the first time the database is filled.

## Before the dashboard goes live

- [ ] Hosting: the answers to section 1 of `docs/deployment.md` from HostBeak
- [ ] A company mailbox for sending website email, with its SMTP host, port, username and password (given to whoever deploys, for the server `.env` only)
- [ ] Which inbox should receive each division's enquiries (Settings → Email delivery)
- [ ] The name and email address of the first Super Admin
- [ ] Everyone else who needs dashboard access, with the role each should have (Settings → Team)

## Company

- [ ] Office street address, if it should be published (Settings → Contact details)
- [ ] Business hours, if they should be published (Settings → Contact details)
- [ ] Confirm the WhatsApp number used for every chat button (Settings → WhatsApp booking)
- [ ] Confirm both phone numbers and both email addresses (Settings → Contact details)
- [ ] Any company history, founding year or registration details you want shown on the About page
- [ ] Review the privacy policy and terms with your legal adviser (Content → Legal pages)
- [ ] Review the wording of the sixteen emails the website sends (Emails → Templates)

## Serviced apartments (Apartments)

Each apartment stays unverified until confirmed, which keeps it out of search
engine listing data.

- [ ] Confirm nightly, weekly and monthly rates, cleaning fees and caution deposits
- [ ] Confirm bedrooms, bathrooms and maximum guests
- [ ] Confirm the neighbourhood for each apartment, if it may be shown
- [ ] Confirm arrival and departure times and house rules
- [ ] Replace the sample blocked dates with real availability, or remove them
- [ ] Confirm the book direct line on the homepage (Settings → WhatsApp booking)
- [ ] A landscape video of the apartments (1920×1080) for the homepage hero; the current clip is portrait
- [ ] Apartments in Lagos and Benin City, if they should be listed

## Premium spirits (Spirits → Brands)

- [ ] Written permission to use each producer's bottle photography (see `docs/asset-register.md`)
- [ ] A high resolution bottle photograph for Lord Ascalon (the current one is a small still from their Instagram)
- [ ] Exact expressions and pack sizes available in Nigeria
- [ ] Strength (ABV) where it is not yet shown
- [ ] NAFDAC or other regulatory text to display (Settings → Spirits notices)
- [ ] Confirm the partnership wording for Enstore Nigeria Limited

## Real estate (Real estate → Listings)

- [ ] Real listings with photographs taken for each property
- [ ] Replace the representative photography on the service tiles when your own is available

## Social proof (Content → Testimonials)

- [ ] Real guest or client reviews; a review can only be published once the person's permission is recorded

## Insights (Content → Insights)

- [ ] Review the four guides, then approve, edit or remove them

## Going live

- [ ] Send a test message from each form and confirm the emails arrive
- [ ] Turn off preview mode (`JPOS_PREVIEW_MODE=false`) when the content above is complete, so search engines can list the site
