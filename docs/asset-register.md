# Asset register

Every image, font and brand file used on the website, where it came from and how it may be used.
Update this register whenever an asset is added, replaced or removed.

## Brand

| Asset | Path | Source | Notes |
|---|---|---|---|
| Logo (inline SVG) | `resources/views/components/brand/logo.blade.php` | Vector recreation of the official logo shown on the company Instagram account (@jpos_apartments) | Geometry traced from the flat brown-on-cream version. Colour follows the surrounding text colour: brass on dark surfaces, cask brown on light. **Replace with the original vector file once supplied.** |
| Logo renders | `public/images/branding/logo-on-dark.png`, `logo-on-light.png` | Rendered from the vector above | 2400px wide, for documents and partners |
| App icon | `public/images/branding/icon-512.png`, `public/apple-touch-icon.png`, `public/favicon.ico`, `public/favicon.svg` | Rendered from the wordmark | Brass on ink |
| Social sharing image | `public/images/branding/og-default.jpg` | Logo over company photograph `hero-grey-lounge-wide` | 1200 × 630 |

## Photography: serviced apartments

All apartment photographs are company-owned images published by Jpos Integrated Services on Instagram
(post of 4 December 2026, location tagged Abuja, Nigeria). Originals are stored outside the repository.
Derivatives are WebP at 480, 800, 1200 and 1800px wide (wide crops at 800, 1280, 1920 and 2560px).

| File stem | Subject |
|---|---|
| `living-room-grey-lounge` | Living room with grey modular sofa, lounge chair and gold artwork |
| `living-room-media-wall` | Living room with media wall and display shelving |
| `kitchen-gloss` | Fitted kitchen with gloss cabinetry and integrated appliances |
| `bedroom-glass-ensuite` | Bedroom with glass-walled en-suite shower |
| `bedroom-sculpted-headboard` | Bedroom with sculpted upholstered headboard |
| `bedroom-slatted-headboard` | Bedroom with lit timber-slat headboard wall |
| `bedroom-burgundy-suite` | Bedroom with burgundy upholstered bed |
| `living-room-green-lounge` | Lounge with green modular sofa and staircase |
| `living-room-green-media-wall` | Lounge with media wall and pendant lighting |
| `dining-nook` | Dining table and kitchenette counter |
| `stair-landing-skylight` | Stair landing with illuminated tree ceiling |
| `upper-lounge-skylight` | Upper lounge with illuminated tree ceiling and game table |
| `hallway-wardrobe` | Hallway with lit wardrobe and media unit |
| `bathroom-walk-in-shower` | Bathroom with walk-in glass shower |
| `hero-grey-lounge-wide` | 16:9 crop of `living-room-grey-lounge` for the homepage hero |
| `band-green-lounge-wide` | 16:9 crop of `living-room-green-media-wall` |
| `band-skylight-wide` | 21:9 crop of `upper-lounge-skylight` |

Photographs of guests and events published on the same account are **not** used on the website.

## Photography: real estate and spirits

No company photographs of property listings or spirits products have been supplied yet.
Until they are, these sections use typographic and architectural treatments rather than
third-party photography, so that no image misrepresents a real listing or product.
See `docs/client-content-checklist.md`.

## Fonts

| Font | Files | Licence |
|---|---|---|
| Fraunces 500, 500 italic, 600 | `public/fonts/fraunces-*.woff2` | SIL Open Font License 1.1 (`public/fonts/LICENSE-Fraunces.txt`) |
| Inter 400, 500, 600 | `public/fonts/inter-*.woff2` | SIL Open Font License 1.1 (`public/fonts/LICENSE-Inter.txt`) |

## Spirits bottle photography

Official product images published by each producer on its own website, used
to present brands Jpos supplies to the trade. Confirm with each brand owner or
the supply partner that Jpos may use them, or replace them with supplied
artwork. Files: `public/images/spirits/` (transparent WebP, trimmed to a common
3:4 frame). Originals: `jpos-source-assets/spirits-official/`.

| File stem | Brand | Source |
|---|---|---|
| bd-vsop, bd-xo | Bisquit & Dubouché | bisquitdubouche.com |
| neft-vodka | NEFT Vodka (studio background removed) | shop.neftvodka.com |
| padre-azul-anejo, padre-azul-blanco, padre-azul-reposado | Padre Azul | padreazul.com |
| xiaman-mezcal | Xiaman | padreazul.com/xiaman-mezcal |
| teeling-whiskey | Teeling Whiskey | teelingwhiskey.com |
| buen-amigo | Tequila Buen Amigo | tequilabuenamigo.com |
| band-teeling-bar | Teeling Small Batch bar scene (division card) | teelingwhiskey.com |
| band-neft-pour | NEFT pour scene (reserved for the spirits landing page) | shop.neftvodka.com |

Lord Ascalon: a still frame from the brand's own Instagram reel
(instagram.com/lordascalon, reel CnpIHHXK_Iu, 20 January 2023), with the
black background removed. The source is only 480 pixels square, so ask the
brand or the supply partner for a high resolution bottle photograph and
permission to use it.

## Video

| File | Source | Use |
|---|---|---|
| public/videos/jpos-apartment-walkthrough.mp4 | Jpos Instagram reel DRxFLKDjNUL (@jpos_apartments, company walkthrough). Two segments (0.2 to 8.2 s and 19 to 26.6 s), re-encoded silent H.264, 720 × 1280, 2.4 MB | Homepage hero background. Paused for reduced motion and data saver; a pause button is provided |

The reel is portrait, so desktop screens show a cropped view. A landscape
1080p walkthrough from the apartments team would give a sharper desktop hero.

## Real estate photography (representative)

Free photos from Unsplash under the Unsplash License (commercial use allowed,
attribution not required). They illustrate the property services only and
are not specific listings; the homepage says so under the section. Replace
them with photographs of real Jpos listings as they arrive. Files:
`public/images/real-estate/`. Originals: `jpos-source-assets/unsplash-real-estate/`.

| File stem | Shows | Unsplash page |
|---|---|---|
| for-sale-abuja-tower | Residential tower with curved balconies, Abuja | unsplash.com/photos/4tNLIlHD9Yw |
| for-rent-apartment-block | Apartment block with red balconies | unsplash.com/photos/-W9baa2VIBU |
| land-estate-plots | Laid out estate plots, Ibadan | unsplash.com/photos/wy6mtEJ_qeE |
| commercial-abuja-offices | Office buildings, Abuja | unsplash.com/photos/-n9_5JHoLyg |
| off-plan-modern-home | Design visual of a modern two storey home | unsplash.com/photos/7W6O8y7U30s |
| band-aerial-neighbourhood | Aerial view of Bodija, Ibadan (reserved for the real estate landing page) | unsplash.com/photos/Cur3u-P22Uo |
