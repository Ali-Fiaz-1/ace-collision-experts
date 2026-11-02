<?php

/*
|--------------------------------------------------------------------------
| Ace Collision Experts - site content
|--------------------------------------------------------------------------
| Single source of truth for NAP, services, service-area pages, FAQs and
| per-page SEO metadata. config/broker.php aliases 'business' and 'services'
| from here so the admin/dealer panels stay branded consistently.
|
| Copy sourced from https://acecollision.net/ (same business).
| Anything unverified is tagged [CONFIRM WITH JASON] in the value itself so
| it shows up in a grep and cannot silently ship as fact.
*/

return [

    'business' => [
        'name' => 'Ace Collision Experts',
        'short_name' => 'Ace Collision Experts',
        'owner' => 'Jason',
        'tagline' => 'We don\'t just restore cars, we restore confidence',
        'phone' => '(239) 219-5064',
        'phone_href' => 'tel:+12392195064',
        'email' => 'office@acecollisionexperts.net',
        'email_alt' => null,
        'street' => '2238 Hemingway Dr D',
        'city' => 'Fort Myers',
        'state' => 'FL',
        'state_full' => 'Florida',
        'postal_code' => '33912',
        'country' => 'US',
        'address' => '2238 Hemingway Dr D, Fort Myers, FL 33912',
        'hours' => '9:00 AM - 6:00 PM, 7 days a week',
        'hours_short' => '7 days a week, 9AM-6PM',
        'hours_note' => 'Plus 24-hour emergency service',
        'years' => 13,
        'service_area' => 'Fort Myers and Southwest Florida',

        // Primary CTA everywhere: header, hero, footer, contact.
        'booking_url' => 'https://daniellehudj.setmore.com/danielle',
        'booking_label' => 'Get an Estimate',

        'google_business' => 'https://share.google/2Ids6JQQ5uDZiyYuX',
        'instagram' => 'https://www.instagram.com/acecollisionexperts/',
        'facebook' => 'https://www.facebook.com/p/Ace-Collision-Experts-61578469150994/',

        // Google figure confirmed live against the GMB listing itself
        // (4.8 stars, 41 reviews). Yelp/Facebook are from the earlier site
        // scrape and worth re-checking periodically. [CONFIRM WITH JASON: re-verify Yelp/Facebook counts periodically]
        'ratings' => [
            ['platform' => 'Google', 'score' => '4.8', 'count' => 41],
            ['platform' => 'Yelp', 'score' => '4.9', 'count' => 33],
            ['platform' => 'Facebook', 'score' => '5.0', 'count' => 27],
        ],

        // Confirmed against the Ace Collision Experts Google Business Profile listing.
        'geo' => ['lat' => 26.5336152, 'lng' => -81.856307],

        // Official Google Maps embed for the confirmed GMB listing (place id
        // 0x88db47c40364bc15:0x8a7056d147966eeb), used for every map embed
        // on the site so it always points at the real pin, not an address search.
        'map_embed_src' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3569.5804325993777!2d-81.856307!3d26.5336152!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x88db47c40364bc15%3A0x8a7056d147966eeb!2sAce%20Collision%20Experts!5e0!3m2!1sen!2s!4v1789493729778!5m2!1sen!2s',

        // Direct link to the Google Business Profile listing (same place as
        // the embed above), used for "view on Google Maps" links.
        'map_place_url' => 'https://www.google.com/maps/place/Ace+Collision+Experts/@26.5336152,-81.856307,17z/data=!3m1!4b1!4m6!3m5!1s0x88db47c40364bc15:0x8a7056d147966eeb!8m2!3d26.5336152!4d-81.856307!16s%2Fg%2F11rhqcjxl1',

        'logo' => 'images/ace-collision-experts-logo.jpg',
        'logo_alt' => 'Ace Collision Experts auto body shop logo, Fort Myers FL',
    ],

    /*
    | The 7 services. Slug is the route segment under /services/.
    | 'keywords' come from the Service Keywords tab of the SEO plan and are
    | worked into H2s, body copy, alt text and the meta description.
    */
    'services' => [

        'auto-paint-repair-and-refinish' => [
            'title' => 'Auto Paint Repair & Refinish',
            'icon' => 'spray',
            'h1' => 'Auto Paint Repair in Fort Myers, FL',
            'meta_title' => 'Auto Paint Repair in Fort Myers, FL | Ace Collision Experts',
            'meta_description' => 'Factory-quality auto paint repair and refinishing in Fort Myers, FL. Scratch repair, panel blending and full refinish with advanced color matching, backed by a lifetime guarantee.',
            'primary_keyword' => 'Auto Paint Repair in Fort Myers FL',
            'keywords' => [
                'Auto Paint Refinishing in Fort Myers FL',
                'Car Paint Repair Fort Myers FL',
                'Automotive Paint Repair Fort Myers',
                'Auto Body Paint Repair Fort Myers',
                'Car Scratch Repair Fort Myers FL',
                'Car Paint Touch Up Fort Myers',
                'Automotive Refinishing Services Fort Myers',
                'Auto Body Shop in Fort Myers FL',
                'Car Body Paint Repair Fort Myers',
            ],
            'short' => 'From small scratches to full-panel refinishing, we deliver factory-quality paint repair that restores your vehicle\'s original beauty and value.',
            'intro' => [
                'Your vehicle\'s paint does more than make it look good. It seals the bodywork against Florida sun, salt air and summer storms, and it carries a real share of the car\'s resale value. Once that finish is chipped, scratched or faded, the metal underneath starts working against you.',
                'Ace Collision Experts provides complete automotive paint repair in Fort Myers, from a single door ding through to a full respray. Our certified technicians work with premium paint systems and advanced color-matching technology, so the repaired panel leaves looking like the rest of the car, not like a repair.',
                'Every refinish starts with matching, not spraying. We read the factory paint code, then account for how much the original has aged in the Florida sun, because a panel matched to the code alone will read as a slightly different shade next to a car that has spent years outdoors. Once the match is confirmed, the panel is stripped back, straightened, primed and sealed before any color goes on.',
                'Most paint work runs through an insurance claim, and we deal with that side directly with your carrier, including the photographs and documentation adjusters ask for. Whether it is covered or you are paying out of pocket, the estimate is free and the workmanship is backed by our written lifetime guarantee for as long as you own the vehicle.',
            ],
            'includes' => [
                ['Scratch & Chip Repair', 'Car scratch repair in Fort Myers, FL for everyday scuffs, key marks, stone chips and parking-lot damage before they turn into rust.'],
                ['Spot & Panel Blending', 'Localized car paint touch up in Fort Myers blended into the surrounding panels so there is no visible edge between old and new paint.'],
                ['Full Refinish & Restoration', 'Complete automotive refinishing services in Fort Myers for sun-faded, oxidized or heavily damaged finishes.'],
                ['Custom Finishes', 'Specialty colors, metallics, pearls and custom work on everyday vehicles, exotics and collector cars alike.'],
            ],
            'process' => [
                ['Assessment & color match', 'We read the factory paint code and use color-matching technology to account for age and sun fade, then confirm the match on a test card before anything is sprayed.'],
                ['Surface preparation', 'Detailed sanding, priming and sealing. This is the step that decides whether auto body paint repair lasts, and it is the one most commonly rushed.'],
                ['Paint & clear coat', 'High-quality base layers and clear coat applied in a controlled environment for a consistent, factory-quality result.'],
                ['Finishing & inspection', 'Cut, polish and a final inspection against the adjacent panels before we hand the vehicle back.'],
            ],
            'guarantee' => 'Every paint job is backed by our lifetime guarantee, ensuring your vehicle looks stunning and stays protected for years to come.',
            'image' => 'images/hero-image.jpg',
            'image_alt' => 'Technician refinishing a red vehicle panel during auto paint repair at Ace Collision Experts, Fort Myers FL',
        ],

        'dent-repair-and-removal' => [
            'title' => 'Dent Repair & Removal',
            'icon' => 'wrench',
            'h1' => 'Dent Repair in Fort Myers, FL',
            'meta_title' => 'Dent Repair & Removal in Fort Myers, FL | Ace Collision Experts',
            'meta_description' => 'Professional dent repair in Fort Myers, FL, including paintless dent removal for dings, creases and hail damage. Fast, cost-effective auto dent repair with a lifetime guarantee.',
            'primary_keyword' => 'Dent repair in Fort Myers, FL',
            'keywords' => [
                'Dent removal in Fort Myers FL',
                'Auto dent repair Fort Myers',
                'Car dent repair Fort Myers FL',
                'Paintless dent repair Fort Myers',
                'Vehicle dent removal Fort Myers',
                'Auto body dent repair Fort Myers',
                'Car body repair Fort Myers',
                'Minor dent repair Fort Myers',
                'Door dent repair Fort Myers',
                'Bumper dent repair Fort Myers',
            ],
            'short' => 'We specialize in professional dent repair and paintless dent removal (PDR) when possible, restoring your vehicle\'s smooth finish quickly and cost-effectively.',
            'intro' => [
                'Dents are rarely just cosmetic. A crease along a door or quarter panel breaks the paint seal, invites corrosion, and quietly takes money off the vehicle\'s value every month it is left alone.',
                'Our technicians handle car dent repair in Fort Myers, FL using both traditional bodywork and paintless dent removal. Where the paint surface is still intact, PDR is usually faster and cheaper, and it keeps your factory finish completely original.',
                'Which method we use depends on what the metal and the paint are doing. We check whether the paint has cracked, how sharp the crease is, and whether there is a brace or a panel behind the damage, because all three decide whether a dent can be worked out from the back or has to be filled and refinished.',
                'Hail and parking-lot damage usually means several small dents at once. We quote the vehicle as a whole rather than dent by dent, work with your insurer if a claim is involved, and back the repair with our written lifetime guarantee.',
            ],
            'includes' => [
                ['Paintless Dent Removal (PDR)', 'Paintless dent repair in Fort Myers for small dings, creases and hail damage, with no sanding, filler or repainting required.'],
                ['Traditional Dent Repair', 'Auto body dent repair for deeper or more severe impacts where the metal has stretched or the paint has broken.'],
                ['Panel Restoration & Refinishing', 'Full panel restoration and refinishing when repainting is the right call, colour-matched to the surrounding bodywork.'],
                ['Complete Vehicle Inspections', 'Every vehicle dent removal starts with a check for hidden structural or mechanical damage behind the visible dent.'],
            ],
            'process' => [
                ['Thorough inspection', 'Our process begins with a thorough inspection to determine the best repair method and to rule out damage behind the panel.'],
                ['Paintless dent removal', 'For minor dent repair where the paint is intact, we massage the metal back into place from behind the panel, preserving the original factory finish.'],
                ['Traditional repair', 'For larger dents, certified technicians use advanced tools to reshape and rebuild the panel with precision.'],
                ['Refinish & blend', 'If refinishing is needed, the panel is prepared, painted and blended so the repair is invisible.'],
            ],
            'guarantee' => 'Backed by our lifetime guarantee, we combine skill, technology and craftsmanship to restore your vehicle\'s beauty and value.',
            'image' => 'images/collision-damage-repair-fort-myers.jpg',
            'image_alt' => 'Dented vehicle panels after a collision, assessed for dent repair at Ace Collision Experts, Fort Myers FL',
        ],

        'aluminum-repair' => [
            'title' => 'Aluminum Repair',
            'icon' => 'shield',
            'h1' => 'Aluminum Auto Repair in Fort Myers, FL',
            'meta_title' => 'Aluminum Auto Repair in Fort Myers, FL | Ace Collision Experts',
            'meta_description' => 'Aluminum auto repair in Fort Myers, FL with dedicated aluminum stations, OEM procedures and specialist welding and bonding. Professional aluminum body repair, lifetime guarantee.',
            'primary_keyword' => 'Aluminum auto repair in Fort Myers FL',
            'keywords' => [
                'Aluminum body repair Fort Myers FL',
                'Aluminum vehicle repair',
                'Aluminum car repair services',
                'Aluminum auto body repair',
                'Aluminum Dent Repair',
                'Aluminum automotive repair services',
                'Emergency Aluminum Auto Repair',
                'Professional aluminum auto repair',
                'Local aluminum auto repair',
            ],
            'short' => 'We\'re equipped with dedicated aluminum repair stations and advanced techniques to properly restore strength, safety and appearance.',
            'intro' => [
                'Aluminum is lighter and stronger than steel, which is why it is used in so many modern vehicles, luxury cars and high-performance models. It also behaves nothing like steel when it is damaged, and it cannot be repaired with the same tools or in the same workspace.',
                'Aluminum auto body repair demands specialist expertise, isolated equipment and strict adherence to manufacturer procedures. Cross-contamination between steel and aluminum dust alone is enough to cause corrosion later. Our shop runs dedicated aluminum repair stations so professional aluminum auto repair is done properly the first time.',
                'Aluminum also work-hardens as it is shaped, which means it cracks where steel would simply stretch. Panels often have to be brought up to a controlled temperature before they can be moved at all, and the manufacturer sets both that temperature and how long the panel may sit at it. We follow those procedures rather than working by feel.',
                'Many aluminum panels are bonded and riveted rather than welded, so a correct repair depends on the right adhesives, rivets and fasteners for that specific vehicle. We source those to specification, restore the corrosion protection disturbed during the repair, and guarantee the workmanship for as long as you own the car.',
            ],
            'includes' => [
                ['Aluminum Panel Replacement & Restoration', 'Aluminum body repair in Fort Myers, FL for hoods, doors, tailgates and full panel sections.'],
                ['Structural Aluminum Repair', 'Structural aluminum vehicle repair carried out to OEM specification to maintain crash performance.'],
                ['Corrosion Prevention', 'Correct isolation, sealing and treatment to prevent the galvanic corrosion that follows an improper aluminum repair.'],
                ['Advanced Paint Refinishing', 'Aluminum dent repair finished with the same color-matched refinishing standard as the rest of our bodywork.'],
            ],
            'process' => [
                ['Isolated assessment', 'The vehicle is assessed and worked in a dedicated aluminum area, away from steel dust and contamination.'],
                ['OEM-specified repair', 'We use specialized welding, riveting and bonding techniques designed specifically for aluminum, following OEM procedures.'],
                ['Structural verification', 'Measurements are checked back against factory specification so structural integrity and safety are genuinely restored.'],
                ['Refinish & protect', 'Corrosion protection is reapplied and the panel is refinished and blended to match.'],
            ],
            'guarantee' => 'All aluminum automotive repair services are backed by our lifetime guarantee.',
            'image' => 'images/collision-damage-repair-fort-myers.jpg',
            'image_alt' => 'Aluminum vehicle panel damage assessed for aluminum auto repair at Ace Collision Experts, Fort Myers FL',
        ],

        'bumper-repair' => [
            'title' => 'Bumper Repair',
            'icon' => 'car',
            'h1' => 'Bumper Repair in Fort Myers, FL',
            'meta_title' => 'Bumper Repair in Fort Myers, FL | Ace Collision Experts',
            'meta_description' => 'Bumper repair in Fort Myers, FL for scratches, cracks and dents, including sensor and camera recalibration and OEM bumper replacement. Color-matched refinishing, lifetime guarantee.',
            'primary_keyword' => 'Bumper repair Fort Myers FL',
            'keywords' => [
                'Auto Bumper Repair Fort Myers',
                'Front bumper repair Fort Myers',
                'Car bumper repair Fort Myers',
                'Bumper replacement Fort Myers FL',
                'Bumper damage repair Fort Myers',
                'Cracked bumper repair Fort Myers',
                'Bumper scratch repair Fort Myers',
                'Professional bumper repair',
            ],
            'short' => 'Your bumper absorbs impact and protects everything behind it. We repair scratches, cracks and dents, and recalibrate the sensors built into it.',
            'intro' => [
                'Your vehicle\'s bumper is designed to absorb impact and protect you, your passengers and the rest of the vehicle during a collision. That job is structural, not decorative.',
                'Modern bumpers also house parking sensors, cameras and radar for collision detection. Even minor bumper damage can compromise those safety systems, which is why professional bumper repair in Fort Myers starts with an inspection for hidden damage behind the surface rather than a quick cosmetic fix.',
                'The cover is only the visible part. Behind it sits an energy absorber, a reinforcement bar and the brackets holding everything in alignment. We take the cover off and inspect all of it, because a cover that looks repairable can be sitting on a cracked absorber or a bent bar that would leave the car with less protection than it left the factory with.',
                'If your vehicle has parking sensors, a reversing camera or blind-spot radar mounted in the bumper, each has to go back in exactly the right position and be recalibrated afterwards. We handle that as part of the repair, then color-match and blend the finish so the bumper reads as part of the car rather than a replacement part.',
            ],
            'includes' => [
                ['Scratch & Scuff Removal', 'Bumper scratch repair in Fort Myers for parking scrapes, curb rash and everyday scuffs.'],
                ['Dent & Crack Repair', 'Cracked bumper repair and reshaping for impact damage, restoring the original contour.'],
                ['Sensor & Camera Recalibration', 'Parking sensors, cameras and collision-detection hardware recalibrated so the safety systems work as designed.'],
                ['Full Bumper Replacement', 'Bumper replacement in Fort Myers, FL using OEM parts when damage is beyond safe repair.'],
                ['Professional Paint Refinishing', 'Color-matching technology so the finished bumper matches the panels either side of it.'],
            ],
            'process' => [
                ['Inspect for hidden damage', 'Technicians inspect behind the bumper cover for damage to the absorber, reinforcement bar, brackets and sensor mounts.'],
                ['Repair or replace', 'We use OEM-approved methods and premium materials, and recommend replacement only when the damage genuinely warrants it.'],
                ['Recalibrate safety technology', 'Sensors and cameras are reset and recalibrated so driver-assistance features read correctly.'],
                ['Precision refinishing', 'Final color-matched refinishing for a showroom-quality appearance.'],
            ],
            'guarantee' => 'Bumper damage repair is restored to pre-accident condition and backed by our lifetime guarantee.',
            'image' => 'images/collision-damage-repair-fort-myers.jpg',
            'image_alt' => 'Rear bumper damage from a collision, ready for bumper repair at Ace Collision Experts, Fort Myers FL',
        ],

        'diagnostic-scanning' => [
            'title' => 'Diagnostic Scanning',
            'icon' => 'gauge',
            'h1' => 'Diagnostic Scanning Services in Fort Myers, FL',
            'meta_title' => 'Diagnostic Scanning Services in Fort Myers, FL | Ace Collision Experts',
            'meta_description' => 'Pre- and post-repair diagnostic scanning services in Fort Myers, FL. Airbag, ADAS, engine and electrical module scans using manufacturer tools, documented for your insurer.',
            'primary_keyword' => 'Diagnostic scanning services in Fort Myers FL',
            'keywords' => [
                'Car diagnostic scanning',
                'Vehicle diagnostic testing Fort Myers FL',
                'Computerized car diagnostics Fort Myers FL',
                'Engine Diagnostic Scan',
                'Car computer scanning Fort Myers FL',
                'Professional auto diagnostics',
                'Vehicle system diagnostics',
                'Digital vehicle inspection',
                'Auto repair diagnostic testing',
                'Emergency Diagnostic Scanning',
            ],
            'short' => 'We perform pre- and post-repair diagnostic scans to identify hidden issues, reset safety systems and ensure every repair meets factory standards.',
            'intro' => [
                'Modern vehicles run dozens of computer modules managing everything from airbag deployment to lane keeping. After an accident, a car can look straight and still be carrying fault codes that never light up the dashboard.',
                'Ace Collision Experts performs both pre-repair and post-repair car diagnostic scanning to find trouble codes, system faults and hidden damage, then to confirm every system functions correctly once the repair is finished. It is the difference between a vehicle that looks repaired and one that is repaired.',
                'The pre-repair scan runs before anything is touched. It shows which modules are reporting faults, which often points to damage that is not visible from the outside, and it puts that evidence in front of your insurer at the start of the claim rather than halfway through the repair.',
                'The post-repair scan confirms the fix. Anything disconnected during the repair is checked back in, driver-assistance cameras and sensors are recalibrated to manufacturer specification, and you receive documentation showing every system was verified before the vehicle left the shop.',
            ],
            'includes' => [
                ['Airbag & Safety Systems', 'Confirming proper deployment readiness and clearing fault codes.'],
                ['ADAS (Advanced Driver Assistance Systems)', 'Ensuring lane departure, parking sensors, collision detection and cameras are recalibrated.'],
                ['Engine & Transmission Systems', 'Engine diagnostic scan work checking for any internal faults caused by the accident.'],
                ['Electrical & Computer Modules', 'Detecting and resolving issues that may impact vehicle performance.'],
                ['Warning Lights & Alerts', 'Ensuring your dashboard reflects accurate, up-to-date system status.'],
            ],
            'process' => [
                ['Pre-repair scan', 'A full vehicle system diagnostics pass before work starts, so hidden damage is found and documented up front rather than discovered late.'],
                ['Manufacturer-specific tooling', 'We use manufacturer-specific scan tools and follow OEM procedures for accurate results.'],
                ['Repair & recalibrate', 'Faults are corrected and driver-assistance systems recalibrated to factory standard.'],
                ['Post-repair scan & documentation', 'A final computerized car diagnostics pass, documented for your insurance provider.'],
            ],
            'guarantee' => 'This restores your vehicle\'s safety and reliability, and gives you peace of mind knowing everything has been fully inspected, corrected and documented for your insurance provider.',
            'image' => 'images/hero-image.jpg',
            'image_alt' => 'Technician running post-repair diagnostic scanning on a vehicle at Ace Collision Experts, Fort Myers FL',
        ],

        'air-conditioning-services' => [
            'title' => 'Air Conditioning Services',
            'icon' => 'snow',
            'h1' => 'Air Conditioning Repair in Fort Myers, FL',
            'meta_title' => 'Auto Air Conditioning Repair in Fort Myers, FL | Ace Collision Experts',
            'meta_description' => 'Auto air conditioning repair in Fort Myers, FL. A/C diagnostics, leak detection, refrigerant recharge and compressor replacement, OEM-approved and backed by a lifetime workmanship guarantee.',
            'primary_keyword' => 'Air conditioning repair in Fort Myers FL',
            'keywords' => [
                'Auto AC Repair',
                'Car AC Repair',
                'Automotive AC Repair',
                'Vehicle AC Repair',
                'Air conditioner repair Fort Myers',
                'AC maintenance in Fort Myers FL',
                'AC service near me',
            ],
            // NOTE: the SEO sheet also lists home-HVAC terms for this page
            // (HVAC maintenance, AC installation, AC replacement, ductless AC
            // services, HVAC services, AC system installation). Those describe
            // residential HVAC, not automotive A/C, and are deliberately not
            // used here. [CONFIRM WITH JASON]
            'excluded_keywords' => [
                'HVAC maintenance Fort Myers FL',
                'AC installation in Fort Myers FL',
                'AC replacement in Fort Myers FL',
                'HVAC services in Fort Myers FL',
                'Ductless AC services Fort Myers FL',
                'AC system installation Fort Myers',
            ],
            'short' => 'We provide complete A/C diagnostics, recharge and repair services to keep your system running at peak performance.',
            'intro' => [
                'In Florida\'s heat, a reliable air conditioning system isn\'t just about comfort, it\'s about safety and peace of mind. A failing system also fogs glass in summer storms, which makes it a visibility problem as much as a comfort one.',
                'Our technicians handle car A/C repair in Fort Myers from diagnosis through to component replacement. We look for the root cause rather than topping up refrigerant and sending you back out, because a recharge on a leaking system is a temporary fix you will pay for twice.',
                'Most A/C faults here come down to a leak somewhere in the system. Refrigerant is not consumed in normal operation, so if the system is low, it is escaping somewhere. We pressure-test and use leak detection to find exactly where, whether that is a hose, a seal, the condenser or the compressor shaft.',
                'Florida humidity is also hard on the parts nobody thinks about: cabin filters, evaporator drains and blower motors. If the air smells musty, or cooling fades in stop-start traffic and returns at highway speed, those are usually the cause, and they cost a fraction of what a compressor does.',
            ],
            'includes' => [
                ['System diagnostics & performance evaluation', 'Full automotive A/C repair diagnostics with scan tools, pressure readings and visual inspection.'],
                ['Leak detection & repair', 'Finding and fixing the leak itself, not just replacing the refrigerant that escaped through it.'],
                ['Refrigerant recharge', 'Recharge for both R-134a and R-1234yf systems to manufacturer specification.'],
                ['Component replacement', 'Compressors, condensers and related vehicle A/C repair parts replaced as needed.'],
                ['Electrical & control system repairs', 'Blower motors, controls and electrical faults behind an A/C system that runs intermittently.'],
                ['Cabin air quality service', 'Cabin filter and air quality service for the musty smell that comes with Florida humidity.'],
            ],
            'process' => [
                ['Comprehensive diagnostics', 'We begin with scan tools, pressure measurements and visual inspection to identify the root cause.'],
                ['Transparent estimate', 'You get a clear estimate before work starts, along with insurance documentation where the fault is collision-related.'],
                ['OEM-approved repair', 'Air conditioner repair carried out using OEM-approved methods and parts.'],
                ['Performance verification', 'System performance is retested against specification before the vehicle goes back to you.'],
            ],
            'guarantee' => 'Every A/C repair at Ace Collision Experts is completed using OEM-approved methods and backed by our lifetime workmanship guarantee.',
            'image' => 'images/hero-image.jpg',
            'image_alt' => 'Technician servicing a vehicle air conditioning system at Ace Collision Experts, Fort Myers FL',
        ],

        'auto-glass-repair' => [
            'title' => 'Auto Glass Repair',
            'icon' => 'windshield',
            'h1' => 'Auto Glass Repair in Fort Myers, FL',
            'meta_title' => 'Auto Glass & Windshield Repair in Fort Myers, FL | Ace Collision Experts',
            'meta_description' => 'Auto glass repair in Fort Myers, FL. Windshield chip and crack repair, OEM-quality windshield replacement, side and rear glass, plus camera recalibration and insurance coordination.',
            'primary_keyword' => 'Auto Glass Repair Fort Myers FL',
            'keywords' => [
                'Car Glass Repair in Fort Myers',
                'Windshield Repair Fort Myers',
                'Windshield Replacement Fort Myers',
                'Car Windshield Repair',
                'Auto Glass Replacement Fort Myers',
                'Windshield Replacement Service',
                'Car Window Glass Repair',
                'Vehicle Glass Repair Services',
                'Emergency Auto Glass Repair',
                'Professional Windshield Repair',
                'Windshield Glass Replacement',
            ],
            'short' => 'We provide fast, reliable windshield and auto glass repair or replacement using high-quality materials and precise installation.',
            'intro' => [
                'Vehicle glass does more than let you see out. A bonded windshield is a structural component: it supports the roof in a rollover and provides the backstop the passenger airbag deploys against. Damaged glass compromises all of that.',
                'A chip that seems harmless will spread across the driver\'s line of sight the first hot afternoon it sits in a Fort Myers parking lot. Our professional windshield repair catches it early, and where replacement is the safer call we handle it with OEM-quality glass and full camera recalibration.',
                'Whether a chip can be repaired comes down to its size, depth and position. As a rule, damage smaller than a coin and outside the driver\'s direct line of sight can be filled with resin, which restores the strength of the glass and stops the crack travelling. Left alone, Florida heat cycles will run it across the screen.',
                'Where replacement is the safer option, the glass has to be bonded correctly and given its proper cure time before the vehicle is driven, because the windshield is part of the body structure. On vehicles with a forward-facing camera behind the glass, that camera has to be recalibrated afterwards or lane keeping and automatic braking will read the road incorrectly. We coordinate the claim with your insurer where the work is covered.',
            ],
            'includes' => [
                ['Windshield chip & crack repair', 'Car windshield repair using advanced resin technology to restore strength and stop the crack spreading.'],
                ['Full windshield replacement', 'Windshield glass replacement with OEM-quality glass that fits precisely and maintains factory safety standards.'],
                ['Side & rear window replacement', 'Car window glass repair and replacement for door, quarter and rear glass.'],
                ['Glass & seal inspections', 'Checks for leaks and water intrusion, a common and expensive follow-on problem in Florida.'],
                ['Safety system calibration', 'Recalibration for windshield-mounted cameras and sensors after any glass replacement.'],
            ],
            'process' => [
                ['Damage assessment', 'We start with a thorough assessment to determine whether repair or replacement is the safer option.'],
                ['Resin repair', 'Minor chips and cracks are addressed using advanced resin technology to restore strength and prevent spreading.'],
                ['OEM-quality replacement', 'For larger cracks or shattered glass, our technicians perform full glass replacement using OEM-quality parts.'],
                ['Calibration & insurance', 'Cameras and sensors are recalibrated, and we coordinate with your insurer to reduce out-of-pocket cost.'],
            ],
            'guarantee' => 'Auto glass replacement in Fort Myers is backed by our lifetime workmanship guarantee, and we assist with insurance coordination to reduce your out-of-pocket expense.',
            'image' => 'images/collision-damage-repair-fort-myers.jpg',
            'image_alt' => 'Vehicle glass and body damage after a collision, repaired at Ace Collision Experts, Fort Myers FL',
        ],
    ],

    /*
    | Service-area landing pages. Each reads as a local landing page for the
    | whole business, but leads with the service+city combination it targets.
    | 'county' is factual (all Lee County except Punta Gorda, Charlotte County).
    */
    'areas' => [
        'cape-coral-fl' => [
            'city' => 'Cape Coral',
            'county' => 'Lee County',
            'focus' => 'auto-paint-repair-and-refinish',
            'h1' => 'Auto Paint Repair & Refinish in Cape Coral, FL',
            'meta_title' => 'Auto Paint Repair & Refinish in Cape Coral, FL | Ace Collision Experts',
            'meta_description' => 'Auto paint repair and refinishing for Cape Coral, FL drivers. Color-matched scratch repair, panel blending and full refinish from a Fort Myers auto body shop with 13 years of experience.',
            'local' => 'Cape Coral\'s canal network and coastal air are hard on paint. Salt carries, and once the clear coat is broken a small chip turns into a corroded panel faster here than it would inland.',
            'detail' => 'Cape Coral is a straight run over the bridge to our shop on Hemingway Drive. Most paint work we do for Cape Coral drivers starts with a free estimate so we can read the factory paint code and judge how far the original has faded before quoting. If the car is not safe to drive, we will arrange towing.',
            'extra' => [
                'You are entitled to choose your own repair shop, whatever your insurer suggests. If you are filing a claim, bring us the claim number and we will deal with the adjuster directly, send the photographs and supplements they ask for, and keep you updated rather than leaving you to chase both sides.',
                'Paint is only part of what we do for Cape Coral. The same visit can cover dent removal, bumper repair, auto glass, A/C service and pre- and post-repair diagnostic scans, so a car that picked up several problems at once does not need three separate trips across the bridge.',
            ],
        ],
        'lehigh-acres-fl' => [
            'city' => 'Lehigh Acres',
            'county' => 'Lee County',
            'focus' => 'dent-repair-and-removal',
            'h1' => 'Dent Repair & Removal in Lehigh Acres, FL',
            'meta_title' => 'Dent Repair & Removal in Lehigh Acres, FL | Ace Collision Experts',
            'meta_description' => 'Dent repair and paintless dent removal for Lehigh Acres, FL. Dings, creases, door dents and hail damage repaired cost-effectively with a lifetime guarantee. Book an estimate today.',
            'local' => 'Lehigh Acres drivers cover a lot of miles on open roads to get anywhere, which means loose stones, gravel and the occasional storm-driven debris strike. Most of what we see from Lehigh is exactly the kind of damage paintless dent removal handles well.',
            'detail' => 'We see a lot of Lehigh Acres vehicles for door dings, creases and hail damage. Where the paint is unbroken we can usually work the panel from behind and keep your original factory finish, which is faster and cheaper than refinishing. Estimates are free and the workmanship is guaranteed for as long as you own the car.',
            'extra' => [
                'Not every dent can be worked from behind. If the paint has cracked, if the metal has stretched, or if the damage sits on a panel edge or a brace, the honest answer is that it needs filling and refinishing. We tell you which it is at the estimate rather than starting one way and changing the price later.',
                'Dent work is only part of what we handle for Lehigh Acres drivers. Paint and refinishing, bumper repair, auto glass, A/C service and diagnostic scanning all run out of the same shop, so several issues can be dealt with in one booking instead of repeated trips into Fort Myers.',
            ],
        ],
        'bonita-springs-fl' => [
            'city' => 'Bonita Springs',
            'county' => 'Lee County',
            'focus' => 'aluminum-repair',
            'h1' => 'Aluminum Repair services in Bonita Springs, FL',
            'meta_title' => 'Aluminum Repair Services in Bonita Springs, FL | Ace Collision Experts',
            'meta_description' => 'Aluminum auto body repair for Bonita Springs, FL. Dedicated aluminum stations, OEM procedures and specialist welding and bonding for luxury and late-model vehicles. Lifetime guarantee.',
            'local' => 'Bonita Springs has a high concentration of luxury and late-model vehicles, and those are exactly the cars built with aluminum panels and structures. They need a shop with isolated aluminum equipment rather than a general body bay.',
            'detail' => 'Aluminum repair is not something every shop in the area is equipped for. Panels have to be worked in an isolated bay with dedicated tools, brought to a controlled temperature before they will move, and bonded or riveted to the manufacturer\'s specification. Bonita Springs owners bring us the cars other shops turn away for exactly that reason.',
            'extra' => [
                'Aluminum work usually takes longer than the equivalent steel repair, and we would rather say so up front than promise a date we cannot hold. Panels have to be handled to the manufacturer\'s procedure and some parts have to come in to order, so you get a realistic timeframe at the estimate.',
                'Bonita Springs cars often need more than bodywork. We also cover paint and refinishing, bumper repair with sensor recalibration, auto glass with camera calibration, A/C service and full pre- and post-repair diagnostic scanning, all documented for your insurer.',
            ],
        ],
        'north-fort-myers-fl' => [
            'city' => 'North Fort Myers',
            'county' => 'Lee County',
            'focus' => 'bumper-repair',
            'h1' => 'Bumper Repair services in North Fort Myers, FL',
            'meta_title' => 'Bumper Repair Services in North Fort Myers, FL | Ace Collision Experts',
            'meta_description' => 'Bumper repair for North Fort Myers, FL. Scratch, scuff and crack repair, OEM bumper replacement and sensor recalibration, color-matched and backed by a lifetime guarantee.',
            'local' => 'North Fort Myers sits right across the river from us, so it is one of the shortest runs to the shop of anywhere we serve. Most bumper work comes in from low-speed traffic knocks on US-41 and the Caloosahatchee bridges.',
            'detail' => 'Because the drive is short, most North Fort Myers bumper jobs start with a free walk-in estimate. We pull the cover to check the absorber, reinforcement bar and brackets behind it, recalibrate any parking sensors or cameras mounted in the bumper, and blend the paint into the surrounding panels.',
            'extra' => [
                'Not every damaged bumper needs replacing. Scuffs, scrapes and many cracks can be repaired and refinished for less than a new cover, and it keeps the original fit. We only recommend replacement when the damage would leave the bumper unable to do its job in the next impact, and then we use OEM parts.',
                'While the car is with us we can also handle paint and refinishing, dent removal, auto glass, A/C service and diagnostic scanning. For North Fort Myers drivers the run over the river is short enough that most people wait for the estimate rather than booking a second visit.',
            ],
        ],
        'estero-fl' => [
            'city' => 'Estero',
            'county' => 'Lee County',
            'focus' => 'diagnostic-scanning',
            'h1' => 'Diagnostic Scanning in Estero, FL',
            'meta_title' => 'Vehicle Diagnostic Scanning in Estero, FL | Ace Collision Experts',
            'meta_description' => 'Pre- and post-repair diagnostic scanning for Estero, FL drivers. Airbag, ADAS, engine and electrical module scans with manufacturer tools, fully documented for your insurer.',
            'local' => 'Estero sits on the I-75 corridor, and highway-speed incidents are far more likely to leave electronic faults behind than a parking-lot bump. Those are the repairs where a pre- and post-repair scan matters most.',
            'detail' => 'For Estero drivers we run a pre-repair scan before any work starts and a post-repair scan before the car goes back, using manufacturer scan tools. You get the documentation for your insurer either way, which matters on a highway-speed claim where the visible damage rarely tells the whole story.',
            'extra' => [
                'A scan is not only for cars that have been in a crash. Warning lights, intermittent electrical faults and driver-assistance systems behaving oddly all trace back to the same modules, and reading them properly is faster and cheaper than replacing parts to see what changes.',
                'Estero vehicles come to us for the full range of work as well: paint and refinishing, dent removal, bumper repair, aluminum panels, auto glass and A/C. Whatever the repair, the scans and the documentation come as part of it rather than as an extra you have to ask for.',
            ],
        ],
        'san-carlos-park-fl' => [
            'city' => 'San Carlos Park',
            'county' => 'Lee County',
            'focus' => 'air-conditioning-services',
            'h1' => 'Air Conditioning Services in San Carlos Park, FL',
            'meta_title' => 'Auto Air Conditioning Services in San Carlos Park, FL | Ace Collision Experts',
            'meta_description' => 'Auto air conditioning repair for San Carlos Park, FL. A/C diagnostics, leak detection, refrigerant recharge and compressor replacement, backed by a lifetime workmanship guarantee.',
            'local' => 'San Carlos Park is a short drive down US-41 from the shop. In this climate an A/C fault is not something to schedule around, so we diagnose the cause rather than sell a recharge that leaks back out.',
            'detail' => 'We start with a proper diagnosis: pressure readings, leak detection and a check of the cabin filter, drain and blower before anything is replaced. If it is a leak, we fix the leak. San Carlos Park is close enough that most A/C work is a same-day drop-off.',
            'extra' => [
                'If the air is cold at highway speed but warm at a standstill, that usually points to airflow across the condenser rather than the refrigerant itself. If it is warm all the time, a leak or the compressor is more likely. Either way we test before quoting, so you are not paying for parts the car did not need.',
                'A/C is only one of the things we cover for San Carlos Park drivers. Collision work, paint and refinishing, dent removal, bumper repair, aluminum panels, auto glass and diagnostic scanning all run from the same Fort Myers shop, and everything carries the same written lifetime workmanship guarantee.',
            ],
        ],
        'villas-fl' => [
            'city' => 'Villas',
            'county' => 'Lee County',
            'focus' => 'auto-glass-repair',
            'h1' => 'Auto Glass Repair in Villas, FL',
            'meta_title' => 'Auto Glass & Windshield Repair in Villas, FL | Ace Collision Experts',
            'meta_description' => 'Auto glass repair for Villas, FL. Windshield chip and crack repair, OEM-quality replacement, side and rear glass, plus camera recalibration and insurance coordination.',
            'local' => 'Villas is close enough to the shop that a chip caught early is usually a same-visit repair. Leave it through a hot week and it becomes a full windshield replacement instead.',
            'detail' => 'Bring a chip in early and there is a good chance it can be filled with resin rather than replaced. If the screen does need replacing, we use OEM-quality glass, allow the adhesive its full cure time, and recalibrate any forward-facing camera behind it. We will coordinate the claim with your insurer where the work is covered.',
            'extra' => [
                'Insurance often covers glass with little or no deductible, depending on your policy. We check that with your carrier before the work starts so you know where you stand, and we handle the paperwork rather than leaving you to file it yourself.',
                'Glass is only part of what Villas drivers bring us. Paint and refinishing, dent removal, bumper repair, aluminum panels, A/C service and diagnostic scanning all happen at the same shop, so a car with a cracked screen and a scraped bumper can be dealt with in a single booking.',
            ],
        ],
        'cypress-lake-fl' => [
            'city' => 'Cypress Lake',
            'county' => 'Lee County',
            'focus' => 'bumper-repair',
            'h1' => 'Bumper Repair services in Cypress Lake, FL',
            'meta_title' => 'Bumper Repair Services in Cypress Lake, FL | Ace Collision Experts',
            'meta_description' => 'Bumper repair for Cypress Lake, FL. Cracked bumper repair, scuff removal, OEM replacement and parking sensor recalibration, finished with color-matched refinishing.',
            'local' => 'Cypress Lake driving is mostly shopping centers, school runs and tight parking, which is where bumpers take their damage. On newer vehicles that also means parking sensors and cameras needing recalibration afterwards.',
            'detail' => 'Most Cypress Lake bumper repairs are scuffs, cracks and low-speed impacts that look cosmetic but sit on top of an absorber and reinforcement bar worth checking. We inspect behind the cover, repair rather than replace wherever it is safe to, and recalibrate the sensors before the car goes back.',
            'extra' => [
                'Repair beats replacement more often than people expect. A scuffed or cracked cover can usually be repaired and refinished for less than a new part, and it keeps the original fit. We only recommend replacing a bumper when the damage would stop it protecting the car in the next impact.',
                'The same visit can cover paint and refinishing, dent removal, auto glass, aluminum panels, A/C service and diagnostic scanning. For Cypress Lake drivers that usually means one trip rather than several, and one written lifetime guarantee covering all of it.',
            ],
        ],
        'gateway-fl' => [
            'city' => 'Gateway',
            'county' => 'Lee County',
            'focus' => 'auto-glass-repair',
            'h1' => 'Auto Glass Repair in Gateway, FL',
            'meta_title' => 'Auto Glass & Windshield Repair in Gateway, FL | Ace Collision Experts',
            'meta_description' => 'Auto glass repair for Gateway, FL. Windshield chip and crack repair, OEM-quality windshield replacement and ADAS camera recalibration, with insurance coordination.',
            'local' => 'Gateway is one of our closest neighborhoods, a few minutes from the shop off Daniels Parkway. Airport-run traffic and construction on that corridor throw up plenty of stone chips.',
            'detail' => 'Gateway drivers usually catch us early on windshield chips, which is exactly when they are cheapest to fix. If a replacement is the safer call, we handle the glass, the bonding and the camera recalibration in one visit, and deal with the insurance side for you.',
            'extra' => [
                'A windshield is not just glass. It is bonded into the body, carries part of the roof\'s strength in a rollover, and on most late-model cars there is a camera behind it driving lane keeping and automatic braking. That is why we allow the adhesive its full cure time and recalibrate the camera rather than handing the car straight back.',
                'Gateway drivers also bring us paint and refinishing, dent removal, bumper repair, aluminum panels, A/C service and diagnostic scanning. Being only a few minutes from the shop, most people drop the car off in the morning and we keep them updated rather than making them chase us.',
            ],
        ],
        'punta-gorda-fl' => [
            'city' => 'Punta Gorda',
            'county' => 'Charlotte County',
            'focus' => 'air-conditioning-services',
            'h1' => 'Air Conditioning in Punta Gorda, FL',
            'meta_title' => 'Auto Air Conditioning Repair in Punta Gorda, FL | Ace Collision Experts',
            'meta_description' => 'Auto air conditioning repair for Punta Gorda, FL drivers. Full A/C diagnostics, leak detection, recharge and component replacement with a lifetime workmanship guarantee.',
            'local' => 'Punta Gorda is the furthest north we regularly serve, straight down I-75 to the shop. Coastal humidity here is brutal on A/C components and on the cabin air quality that comes with them.',
            'detail' => 'The drive down I-75 is worth it for a diagnosis that actually finds the fault. We pressure-test the system, trace the leak, and check the evaporator drain and cabin filter that coastal humidity tends to clog. Estimates are free and every repair carries our written lifetime workmanship guarantee.',
            'extra' => [
                'Refrigerant is not consumed in normal use, so a system that needs topping up every season has a leak somewhere. We would rather find it than sell you the same recharge twice. Testing takes a little longer up front and saves a second trip down I-75.',
                'Punta Gorda vehicles come to us for collision work too: paint and refinishing, dent removal, bumper repair, aluminum panels, auto glass and diagnostic scanning. Estimates are free whatever the job, and the workmanship carries our written lifetime guarantee.',
            ],
        ],
    ],

    /*
    | Google reviews widget embed.
    |
    | Paste the snippet from your review-widget provider (Featurable,
    | Trustindex, Elfsight, EmbedSocial...) between the <<<HTML markers below.
    | When this is set, the testimonials section renders the widget - showing
    | ALL of your Google reviews - instead of the built-in slider.
    |
    | Leave it empty to keep the built-in slider, which uses the Places API
    | when GOOGLE_PLACES_API_KEY is set, and 'fallback_reviews' otherwise.
    |
    | This is rendered as raw HTML, so only ever put a snippet from a provider
    | you trust in here - it is not a place for user-supplied input.
    */
    'reviews_widget' => <<<'HTML'
HTML,

    /*
    | Fallback reviews for the testimonials slider.
    |
    | Used only when the Google Places API is not configured or is
    | unreachable - see App\Services\GoogleReviewsService. Once
    | GOOGLE_PLACES_API_KEY is set in .env the slider shows live Google
    | reviews instead and these are never rendered.
    |
    | Both were transcribed verbatim from the live Google Business Profile
    | listing (place id 0x88db47c40364bc15:0x8a7056d147966eeb), trimmed to a
    | complete-sentence excerpt so they fit the fixed-height card.
    */
    'fallback_reviews' => [
        ['Nailah Nv', 'Google review', 5, 'I had an absolutely fantastic experience with Ace Collision Experts in Fort Myers! They worked on my car recently and went completely above and beyond my expectations...'],
        ['Jack', 'Google review', 5, 'Just picked up my Cadillac and the work is phenomenal. Had a fender and bumper that needed serious attention, and Enrique and his team knocked it out of the park...'],
    ],

    /*
    | FAQ page. Answers drafted from verified business information; anything
    | not confirmed on the live site is tagged [CONFIRM WITH JASON].
    */
    'faqs' => [
        [
            'Do you work with my insurance company?',
            'Yes. We handle insurance claims and work with all major carriers, including the documentation side. Our diagnostic scans and repair records are prepared specifically so your insurer has what it needs, which is usually what keeps a claim from stalling. You are entitled to choose your own repair shop regardless of where your insurer suggests you go.',
        ],
        [
            'How much does an estimate cost?',
            'Estimates are free. You can book one online through our scheduling link, call us at (239) 219-5064, or bring the vehicle in during opening hours. We will walk you through what the damage actually involves before any work is authorized.',
        ],
        [
            'How long will my repair take?',
            'It depends entirely on the damage. A paintless dent removal or a windshield chip repair is often same-day. A bumper repair with refinishing typically runs a few days. Structural or aluminum repair on a late-model vehicle takes longer, particularly when we are waiting on OEM parts. We give you a realistic timeframe at the estimate rather than an optimistic one. [CONFIRM WITH JASON: typical turnaround ranges worth quoting publicly]',
        ],
        [
            'What does your warranty cover?',
            'Every repair we perform is backed by our written lifetime guarantee for as long as you own your vehicle. That covers our workmanship. Manufacturer parts carry their own separate warranties.',
        ],
        [
            'Do you offer 24-hour emergency service?',
            'Yes. Our shop hours are 9:00 AM to 6:00 PM, seven days a week, and we offer 24-hour emergency service outside those hours. If you have been in an accident, call (239) 219-5064. [CONFIRM WITH JASON: exactly what the 24-hour service covers, i.e. towing and vehicle recovery only, or emergency glass and drivability repairs as well]',
        ],
        [
            'Can you match my car\'s paint exactly?',
            'Yes. We read your vehicle\'s factory paint code and use advanced color-matching technology, then account for age and sun fade, which in Florida is significant. On a repair to a single panel we blend into the surrounding panels so there is no visible edge between old and new paint.',
        ],
        [
            'Why does my car need a diagnostic scan after a collision?',
            'Because modern vehicles hide their faults. Airbag systems, ADAS cameras, parking sensors and control modules can all be knocked out of calibration by an impact without ever lighting up your dashboard. We scan before the repair to find hidden damage and again afterwards to confirm every system is functioning and correctly recalibrated.',
        ],
        [
            'Do you repair aluminum vehicles?',
            'Yes. We have dedicated aluminum repair stations, which matters more than it sounds. Aluminum cannot be repaired with the same tools or in the same space as steel, because cross-contamination between the two causes corrosion later. We use specialized welding, riveting and bonding techniques and follow OEM procedures throughout.',
        ],
        [
            'Should I repair or replace a chipped windshield?',
            'If the chip is small and outside the driver\'s direct line of sight, repair is usually the better option, and it is faster and cheaper. Once a crack spreads past a certain length, or sits in the driver\'s view, replacement is the safer call. Bring it in early, because Florida heat turns a repairable chip into a full replacement quickly.',
        ],
        [
            'Do you work on exotic and high-end vehicles?',
            'Yes. Our team is trained and certified to handle everything from everyday fender benders to high-end, exotic and collector vehicles. We have customers who bring us Bentleys and Porsches alongside daily drivers, and both get the same process.',
        ],
        [
            'What areas do you serve?',
            'We are based at 2238 Hemingway Dr D in Fort Myers and serve the surrounding Southwest Florida communities, including Cape Coral, Lehigh Acres, Bonita Springs, North Fort Myers, Estero, San Carlos Park, Villas, Cypress Lake, Gateway and Punta Gorda.',
        ],
        [
            'Do you provide towing?',
            'Yes, we offer 24/7 towing. If your vehicle is not safe to drive after an accident, call us at (239) 219-5064 and we will arrange recovery to the shop. [CONFIRM WITH JASON: towing coverage radius and whether it is charged separately]',
        ],
    ],

    /*
    | Blog. No posts written yet - one placeholder so the layout can be
    | reviewed. Replace 'posts' with a database-backed model when content
    | starts being published.
    */
    'blog' => [
        'posts' => [
            'what-to-do-after-a-car-accident-in-fort-myers' => [
                'title' => 'What to Do After a Car Accident in Fort Myers',
                'excerpt' => 'The steps that protect your safety, your claim and your vehicle\'s value in the first hour after a collision.',
                'date' => '2026-09-15',
                'author' => 'Ace Collision Experts',
                'read_time' => '4 min read',
                'placeholder' => true,
                'image' => 'images/collision-damage-repair-fort-myers.jpg',
                'image_alt' => 'Two vehicles after a collision in Fort Myers, FL',
                'body' => [
                    'This is a placeholder post so the blog layout can be reviewed. Replace this copy before launch. [PLACEHOLDER]',
                    'Check that everyone is safe and move vehicles out of traffic if they are drivable. Call the police and get a report number, because insurers will ask for it.',
                    'Photograph everything: all four corners of both vehicles, the wider scene, and the other driver\'s insurance and license details. Damage that looks minor at the roadside frequently is not, because bumpers are designed to hide impact absorption behind an intact-looking cover.',
                    'Remember that you choose your repair shop, not your insurer. Call Ace Collision Experts at (239) 219-5064 and we will handle the claim documentation and the diagnostic scans that prove what the impact actually did.',
                ],
            ],
        ],
    ],
];
