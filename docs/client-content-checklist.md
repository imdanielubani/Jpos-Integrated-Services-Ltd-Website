# Client content checklist

Items the website needs from Jpos Integrated Services before launch. Nothing on
this list has been invented: until each item is supplied, the site either
leaves it out or states that it is available on request.

## Company

- [ ] Office street address, if it should be published (`JPOS_ADDRESS`)
- [ ] Opening hours, if they should be published (`JPOS_HOURS`)
- [ ] Confirm the WhatsApp number used for every chat button (`JPOS_WHATSAPP`)
- [ ] Confirm both phone numbers and both email addresses
- [ ] Any company history, founding year or registration details you want shown on the About page
- [ ] Review the privacy policy and terms with your legal adviser

## Serviced apartments (`resources/data/apartments.php`)

Each apartment is marked `'verified' => false` until confirmed, which keeps it
out of search engine listing data.

- [ ] Confirm nightly, weekly and monthly rates, cleaning fees and caution deposits
- [ ] Confirm bedrooms, bathrooms and maximum guests
- [ ] Confirm the neighbourhood for each apartment, if it may be shown
- [ ] Confirm arrival and departure times and house rules
- [ ] Replace the sample blocked dates with real availability, or confirm they should be removed
- [ ] Confirm the direct booking line on the homepage
- [ ] A landscape video of the apartments (1920×1080) for the homepage hero; the current clip is portrait
- [ ] Apartments in Lagos and Benin City, if they should be listed

## Premium spirits (`resources/data/brands.php`)

- [ ] Written permission to use each producer's bottle photography (see `docs/asset-register.md`)
- [ ] A high resolution bottle photograph for Lord Ascalon (the current one is a small still from their Instagram)
- [ ] Exact expressions and pack sizes available in Nigeria
- [ ] Strength (ABV) where it is not yet shown
- [ ] NAFDAC or other regulatory text to display (`JPOS_REGULATORY_NOTICE`)
- [ ] Confirm the partnership wording for Enstore Nigeria Limited

## Real estate (`resources/data/properties.php`)

- [ ] Real listings with photographs taken for each property, using the format in the file header
- [ ] Replace the representative photography on the service tiles when your own is available

## Social proof (`resources/data/testimonials.php`)

- [ ] Real guest or client reviews, each with the person's permission to publish

## Insights (`resources/data/posts.php`)

- [ ] Review the four guides, then approve, edit or remove them

## Going live

- [ ] Decide when the enquiry forms should start sending (phase 2 backend). Apartment bookings are made on WhatsApp
- [ ] Turn off preview mode (`JPOS_PREVIEW_MODE=false`) only when forms really send
