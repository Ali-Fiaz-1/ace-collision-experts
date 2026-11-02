# Build Prompt — Ace Collision Experts Website
Paste everything below into Claude Code (in the root of the Laravel repo) to have the agent build the site.

---

## 0. Read these first

Before changing anything, read `CLAUDE.md`, `AGENTS.md`, and `DEPLOYMENT.md` in this repo's root and follow whatever conventions they already define (folder structure, naming, deploy process). Also open `composer.json` / `package.json` to confirm the Laravel version, Blade vs. Livewire/Inertia usage, and the CSS build pipeline (Tailwind + Vite) before writing any view.

## 1. What this project is

This repo currently holds the front-end of a template/demo site (not Ace Collision content). **Do not rebuild the design from scratch.** Your job is to re-skin it:

1. Keep 100% of the existing UI/UX: layout structure, components, Tailwind classes, spacing system, color usage patterns, fonts, icons, and — most importantly — every animation/motion effect (scroll reveals, hover states, transitions, sliders/carousels, counters, parallax, etc.), exactly as they currently behave.
2. Strip out everything that is old-template content: placeholder business name/logo, dummy copy, stock testimonials, unrelated demo images, and any sample data that doesn't belong to Ace Collision.
3. Replace it with real Ace Collision Experts content, routes, and SEO metadata as specified below.
4. If any current page's *visual style* doesn't already resemble a professional auto body/collision-repair shop, use this theme as the visual reference for layout/tone (do not copy its code or assets, just match the polish/feel): https://demo.awaikenthemes.com/waxking/

If you find a `Tempa Auto Broker.zip` (or similar unrelated file) in the repo root, leave it untouched and flag it in your summary at the end — don't extract or reference it unless it turns out to be the actual template source, in which case tell me before using it.

## 2. Business information (use exactly, keep NAP consistent everywhere)

- **Business name:** Ace Collision Experts
- **Phone:** +1 239-219-5064 (make every phone mention a `tel:` click-to-call link)
- **Email:** office@acecollisionexperts.net
- **Address:** 2238 Hemingway Dr D, Fort Myers, FL 33912
- **Years in business:** 13 years
- **Hours:** Open 7 days a week, 9:00 AM – 6:00 PM, plus 24-hour emergency service
- **Get an Estimate / booking CTA:** https://daniellehudj.setmore.com/danielle (use as the primary CTA button site-wide — header, hero sections, footer, contact page)
- **Google Business Profile:** https://share.google/2Ids6JQQ5uDZiyYuX
- **Instagram:** https://www.instagram.com/acecollisionexperts/
- **Facebook:** https://www.facebook.com/p/Ace-Collision-Experts-61578469150994/
- **Existing/reference site (pull real copy, photos, service descriptions from here — it's the same business):** https://acecollision.net/
- **Primary service area / city for SEO:** Fort Myers, FL, plus the 10 target towns listed in section 4.

Add `LocalBusiness` (or `AutoRepair`) JSON-LD structured data sitewide (footer partial is fine) using the above NAP, hours, geo, and `sameAs` links to Facebook, Instagram, and the Google Business Profile.

## 3. Services (7 total)

1. Auto Paint Repair & Refinish
2. Dent Repair & Removal
3. Aluminum Repair
4. Bumper Repair
5. Diagnostic Scanning
6. Air Conditioning Services
7. Auto Glass Repair

## 4. Full route map

Build these as real Laravel routes/controllers/Blade views (not just anchor links). Note: the source spreadsheet had a double-slash typo in some URLs (`acecollision.net//services/...`) — use the corrected single-slash paths below.

| Page | Route (path) |
|---|---|
| Home | `/` |
| Services (hub/overview) | `/services/` |
| Auto Paint Repair & Refinish | `/services/auto-paint-repair-and-refinish` |
| Dent Repair & Removal | `/services/dent-repair-and-removal` |
| Aluminum Repair | `/services/aluminum-repair` |
| Bumper Repair | `/services/bumper-repair` |
| Diagnostic Scanning | `/services/diagnostic-scanning` |
| Air Conditioning Services | `/services/air-conditioning-services` |
| Auto Glass Repair | `/services/auto-glass-repair` |
| Service Areas (hub, links to all 10 area pages below) | `/service-areas` |
| About Us | `/about-us/` |
| Contact Us | `/contact-us` |
| Blog (index) | `/blogs` |
| FAQ | `/faqs` |
| Cape Coral, FL (area page) | `/cape-coral-fl` |
| Lehigh Acres, FL (area page) | `/lehigh-acres-fl` |
| Bonita Springs, FL (area page) | `/bonita-springs-fl` |
| North Fort Myers, FL (area page) | `/north-fort-myers-fl` |
| Estero, FL (area page) | `/estero-fl` |
| San Carlos Park, FL (area page) | `/san-carlos-park-fl` |
| Villas, FL (area page) | `/villas-fl` |
| Cypress Lake, FL (area page) | `/cypress-lake-fl` |
| Gateway, FL (area page) | `/gateway-fl` |
| Punta Gorda, FL (area page) | `/punta-gorda-fl` |

Every page needs a unique `<title>`, meta description, H1, and canonical URL — no duplicated metadata across pages.

## 5. Page-by-page content requirements

**Home (`/`)** — Hero with the shop name, "13 years serving Fort Myers, FL", primary CTA to the Setmore booking link, secondary CTA `tel:` link. A services grid linking to all 7 service pages. A trust/stats section (years in business, cars repaired, etc. — pull real numbers from https://acecollision.net/ if available, otherwise leave a clearly marked placeholder rather than inventing numbers). Service-area teaser linking to `/service-areas`. Testimonials section if the existing template has one (re-skin it, but only use real reviews — pull from Google Business Profile if accessible, otherwise leave placeholders marked `[NEEDS REAL REVIEW]`). Footer with full NAP, hours, socials, booking link.

**Services hub (`/services/`)** — Short intro + card grid linking to all 7 service detail pages, each with a 1-2 line description.

**Each of the 7 service detail pages** — Real description of the service (source from https://acecollision.net/ where possible), why choose Ace Collision, process/steps if the template has that pattern, a CTA to book an estimate, and 2-3 related keywords worked naturally into the H1/H2s/body copy from the keyword list in section 6 (full mapping is in the companion spreadsheet — see section 8).

**Service Areas hub (`/service-areas`)** — Intro paragraph + a card/list linking to all 10 area pages with the city name and a one-line service highlight.

**10 Area pages** — Each area page should read as a local landing page for the *whole business* (all 7 services, contact info, booking CTA) but lead with the specific service+city combination below as the H1/hero focus and primary keyword target, since that's the angle these pages are built to rank for:

| Area page | H1 / primary focus |
|---|---|
| `/cape-coral-fl` | Auto Paint Repair & Refinish in Cape Coral, FL |
| `/lehigh-acres-fl` | Dent Repair & Removal in Lehigh Acres, FL |
| `/bonita-springs-fl` | Aluminum Repair services in Bonita Springs, FL |
| `/north-fort-myers-fl` | Bumper Repair services in North Fort Myers, FL |
| `/estero-fl` | Diagnostic Scanning in Estero, FL |
| `/san-carlos-park-fl` | Air Conditioning Services in San Carlos Park, FL |
| `/villas-fl` | Auto Glass Repair in Villas, FL |
| `/cypress-lake-fl` | Bumper Repair services in Cypress Lake, FL |
| `/gateway-fl` | Auto Glass Repair in Gateway, FL |
| `/punta-gorda-fl` | Air Conditioning in Punta Gorda, FL |

Build one reusable Blade component/view for area pages driven by a data array (city name, focus service, slug) rather than 10 duplicated templates — keeps this maintainable.

**About Us (`/about-us/`)** — Company story, 13 years in business, mission/values, team if photos are available, service area map or list, why-choose-us section.

**Contact Us (`/contact-us`)** — Address with embedded Google map, phone (`tel:` link), email (`mailto:` link), hours, contact form (keep existing form functionality/validation if the template already has a working contact form — just restyle labels/copy, don't rebuild the backend unless there isn't one), booking CTA, social links.

**Blog (`/blogs`)** — Index/listing page using the template's existing blog/post structure if present. No posts need to be written now — just get the index and single-post Blade view working and ready to receive content, with one placeholder post so the layout can be reviewed.

**FAQ (`/faqs`)** — Build an accordion (use the template's existing accordion pattern/animation) with 8-12 real, useful Q&As about collision repair, insurance/estimates, turnaround time, warranty, and the 24-hour emergency service. Draft reasonable answers based on the business info above; mark anything you're unsure of as `[CONFIRM WITH JASON]`.

## 6. SEO keywords

A full spreadsheet mapping every service page (and general Fort Myers keywords) to its target keyword list is provided separately — see section 8. Use 1 keyword as the primary (matches the page's H1 closely) and work 4-6 more naturally into subheadings, body copy, image alt text, and the meta description for each service page. Don't keyword-stuff — every sentence must still read naturally.

## 7. Images

1. Check the existing template's current image path convention (e.g. `public/images/`, `public/assets/images/`, or `resources/images/` compiled via Vite) and keep using that same location/pattern — don't introduce a second images folder.
2. I'll drop the downloaded photos into that folder (or tell me the exact path and I'll add them there / via the file browser).
3. Replace every old-template stock/demo image with a real Ace Collision photo where one exists; otherwise keep the existing template image *only* as a temporary placeholder and flag it in your summary as `[PLACEHOLDER IMAGE — replace]`.
4. Give every image real, descriptive `alt` text (e.g. "Auto paint refinishing at Ace Collision Experts, Fort Myers FL") — never leave `alt` empty or generic.

## 8. Companion files

Along with this prompt I have a spreadsheet, **Ace-Collision-Content-SEO-Plan.xlsx**, with three tabs:
- `Sitemap` — the full route table from section 4
- `Service Keywords` — every service page mapped to its full keyword list
- `Area Pages` — the 10 area pages with their focus H1s

Use it as the source of truth for keyword lists (section 6 above only shows a summary).

## 9. Technical / QA checklist before you call this done

- [ ] `npm run build` (or the project's Vite build command) completes with no errors
- [ ] All 22 routes above resolve with a 200 and correct unique `<title>`/meta description
- [ ] No leftover old-template business name, logo, or placeholder Lorem Ipsum text anywhere
- [ ] Mobile responsive check on the home, one service page, and one area page
- [ ] All animations/interactions from the original template still work after the content swap
- [ ] Contact form still submits successfully (or note if it needs a mail driver / env var I need to supply)
- [ ] Phone numbers are `tel:` links and open Setmore booking link opens correctly
- [ ] Summary at the end listing: routes created, any content you flagged as placeholder/needs-confirmation, and the `Tempa Auto Broker.zip` question from section 1

Do not push to production or change deployment config — flag deployment steps and stop for my review once the build passes locally.
