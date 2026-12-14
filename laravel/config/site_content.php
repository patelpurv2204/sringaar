<?php

/**
 * Declarative definition of every editable piece of storefront copy.
 * The admin "Site Content" screens are generated from this array, and the
 * blades read their defaults through App\Models\Setting::text($key).
 *
 * The 'js' list at the bottom names the keys the front-end bundle needs, and
 * layouts/app.blade.php exposes them to script.js as window.SR_CONTENT.
 */
$sections = [

    'global' => [
        'label'  => 'Global & Footer',
        'fields' => [
            ['key' => 'site_title', 'label' => 'Site title (<title> tag / OG)', 'type' => 'text', 'default' => 'Sringaar — Timeless Elegance in Every Drape'],
            ['key' => 'site_description', 'label' => 'Meta / OG description', 'type' => 'textarea', 'default' => 'Handcrafted sarees from the looms of Banaras, Kanchipuram and beyond — delivered across India.'],
            /*
             * The meta keywords tag was removed: Google has ignored it since 2009
             * and it only tells competitors which terms you are targeting. It is
             * deliberately absent from the admin fields.
             */
            ['key' => 'site_author', 'label' => 'Site author / brand name', 'type' => 'text', 'default' => 'Sringaar'],
            ['key' => 'meta_robots', 'label' => 'Robots directive (default: index, follow)', 'type' => 'text', 'default' => 'index, follow'],
            ['key' => 'brand_tagline', 'label' => 'Brand tagline (header & footer)', 'type' => 'text', 'default' => 'TRADITION MEETS TIMELESS BEAUTY'],
            ['key' => 'announce_text', 'label' => 'Announcement bar', 'type' => 'text', 'default' => 'Free shipping across India · Easy 7-day returns · COD available'],
            ['key' => 'footer_about', 'label' => 'Footer "About" paragraph', 'type' => 'textarea', 'default' => 'Handcrafted sarees from the looms of Banaras, Kanchipuram and beyond — delivered across India.'],
            ['key' => 'copyright_line', 'label' => 'Copyright line', 'type' => 'text', 'default' => 'Sringaar. All rights reserved.'],
            ['key' => 'whatsapp_number', 'label' => 'WhatsApp number (digits only, with country code)', 'type' => 'text', 'default' => '919999999999'],
            ['key' => 'whatsapp_message', 'label' => 'WhatsApp pre-filled message', 'type' => 'textarea', 'default' => 'Hi Sringaar! I have a question about a saree.'],

            /* Contact / SEO details reused by the structured-data block. */
            ['key' => 'seo_email', 'label' => 'Public contact email (structured data)', 'type' => 'text', 'default' => 'hello@sringaar.in'],
            ['key' => 'seo_locality', 'label' => 'City (structured data)', 'type' => 'text', 'default' => 'Varanasi'],
            ['key' => 'seo_region', 'label' => 'State / region (structured data)', 'type' => 'text', 'default' => 'Uttar Pradesh'],
            ['key' => 'seo_country', 'label' => 'Country code (structured data)', 'type' => 'text', 'default' => 'IN'],
            ['key' => 'seo_price_range', 'label' => 'Price range (structured data)', 'type' => 'text', 'default' => '₹500–₹10,000'],
            ['key' => 'seo_department', 'label' => 'Department name (structured data)', 'type' => 'text', 'default' => 'Sringaar Saree Atelier'],
            ['key' => 'social_instagram', 'label' => 'Instagram URL', 'type' => 'text', 'default' => 'https://www.instagram.com/sringaar'],
            ['key' => 'social_facebook', 'label' => 'Facebook URL', 'type' => 'text', 'default' => 'https://www.facebook.com/sringaar'],
        ],
    ],

    'seo' => [
        'label'  => 'SEO',
        'fields' => [
            ['key' => 'seo_title_home', 'label' => 'Home title (<title>)', 'type' => 'text', 'default' => 'Handwoven Sarees Online | Banarasi, Kanjivaram & Silk — Sringaar'],
            ['key' => 'seo_desc_home', 'label' => 'Home meta description', 'type' => 'textarea', 'default' => 'Shop handwoven Banarasi, Kanjivaram, chiffon and georgette sarees online. Free shipping across India, easy 7-day returns and cash on delivery.'],
            ['key' => 'seo_title_shop', 'label' => 'Shop page title', 'type' => 'text', 'default' => 'Buy Sarees Online | Handwoven Silk & Festive Sarees — Sringaar'],
            ['key' => 'seo_desc_shop', 'label' => 'Shop page meta description', 'type' => 'textarea', 'default' => 'Browse every saree in the Sringaar edit — handpicked Banarasi, Kanjivaram, chiffon and georgette drapes with COD and free shipping across India.'],
            ['key' => 'seo_title_collections', 'label' => 'Collections page title', 'type' => 'text', 'default' => 'Saree Collections | Festive, Bridal & Everyday — Sringaar'],
            ['key' => 'seo_desc_collections', 'label' => 'Collections meta description', 'type' => 'textarea', 'default' => 'Curated saree collections for every celebration: festive silks, bridal couture and featherlight everyday drapes, handwoven in India.'],
            ['key' => 'seo_title_about', 'label' => 'About page title', 'type' => 'text', 'default' => 'About Sringaar | Handloom Saree House in India'],
            ['key' => 'seo_desc_about', 'label' => 'About meta description', 'type' => 'textarea', 'default' => 'Sringaar works directly with weaver families in Banaras, Kanchipuram and Bhagalpur to bring handwoven silk sarees straight from the loom.'],
            ['key' => 'seo_title_contact', 'label' => 'Contact page title', 'type' => 'text', 'default' => 'Contact Sringaar | Saree Enquiries, Orders & Bridal Styling'],
            ['key' => 'seo_desc_contact', 'label' => 'Contact meta description', 'type' => 'textarea', 'default' => 'Questions about a saree, an order or a custom bridal piece? Call, WhatsApp or email the Sringaar studio — we reply within one working day.'],
            ['key' => 'seo_title_categories', 'label' => 'Category index page title', 'type' => 'text', 'default' => 'Saree Categories | Weave, Fabric & Occasion — Sringaar'],
            ['key' => 'seo_desc_categories', 'label' => 'Category index meta description', 'type' => 'textarea', 'default' => 'Shop sarees by weave and occasion — Kanjivaram, Banarasi, chiffon, georgette, tussar silk and party wear, all handwoven.'],
            ['key' => 'seo_title_suffix', 'label' => 'Title suffix for products & categories', 'type' => 'text', 'default' => ' — Sringaar'],
            ['key' => 'seo_og_image', 'label' => 'Default social share image (1200×630)', 'type' => 'image', 'default' => ''],
            ['key' => 'seo_twitter_handle', 'label' => 'Twitter/X handle (with @)', 'type' => 'text', 'default' => ''],
            ['key' => 'seo_brand', 'label' => 'Brand name used in product markup', 'type' => 'text', 'default' => 'Sringaar'],
            ['key' => 'seo_rating_schema', 'label' => 'Output star rating in product markup (only with genuine, visible customer reviews)', 'type' => 'text', 'default' => '1'],
            ['key' => 'seo_return_days', 'label' => 'Return window (days)', 'type' => 'text', 'default' => '7'],
            ['key' => 'seo_return_country', 'label' => 'Return policy country code', 'type' => 'text', 'default' => 'IN'],
            ['key' => 'seo_shipping_country', 'label' => 'Shipping destination country code', 'type' => 'text', 'default' => 'IN'],
            ['key' => 'seo_shipping_rate', 'label' => 'Standard shipping charge (₹, 0 = free)', 'type' => 'text', 'default' => '0'],
            ['key' => 'seo_shipping_handling_days', 'label' => 'Order handling time (days)', 'type' => 'text', 'default' => '1'],
            ['key' => 'seo_shipping_transit_min', 'label' => 'Delivery transit min (days)', 'type' => 'text', 'default' => '2'],
            ['key' => 'seo_shipping_transit_max', 'label' => 'Delivery transit max (days)', 'type' => 'text', 'default' => '5'],
        ],
    ],

    'header' => [
        'label'  => 'Header navigation',
        'fields' => [
            ['key' => 'header_collection_label', 'label' => 'Collection dropdown label', 'type' => 'text', 'default' => 'Collection'],
            ['key' => 'header_category_label', 'label' => 'Category dropdown label', 'type' => 'text', 'default' => 'Category'],
            ['key' => 'header_search_placeholder', 'label' => 'Search placeholder', 'type' => 'text', 'default' => 'Search for sarees...'],
        ],
    ],

    'footer' => [
        'label'  => 'Footer links',
        'fields' => [
            ['key' => 'footer_shop_heading', 'label' => 'Shop column heading', 'type' => 'text', 'default' => 'Shop'],
            ['key' => 'footer_help_heading', 'label' => 'Help column heading', 'type' => 'text', 'default' => 'Help'],
            ['key' => 'footer_news_heading', 'label' => 'Newsletter column heading', 'type' => 'text', 'default' => 'Stay in Touch'],
            ['key' => 'footer_news_text', 'label' => 'Newsletter column text', 'type' => 'textarea', 'default' => 'Join our list for new drops, festive offers and styling stories.'],
            ['key' => 'footer_news_button', 'label' => 'Newsletter button', 'type' => 'text', 'default' => 'JOIN'],
            ['key' => 'footer_help_links', 'label' => 'Help links (one per line: Label | /url)', 'type' => 'lines', 'default' => "Track Order | /account\nShipping & Returns | /contact\nSize & Fabric Guide | /contact\nFAQs | /contact"],
            ['key' => 'footer_shop_extra', 'label' => 'Extra shop links (one per line: Label | /url)', 'type' => 'lines', 'default' => 'New Arrivals | /collections'],
        ],
    ],

    'newsletter' => [
        'label'  => 'Newsletter band',
        'fields' => [
            ['key' => 'news_eyebrow', 'label' => 'Eyebrow', 'type' => 'text', 'default' => 'JOIN THE SRINGAAR CIRCLE'],
            ['key' => 'news_title', 'label' => 'Title', 'type' => 'text', 'default' => 'First access to new weaves'],
            ['key' => 'news_text', 'label' => 'Paragraph (HTML allowed)', 'type' => 'html', 'default' => 'Subscribe and get <b>10% off</b> your first order, plus early drops, festive offers and styling stories.'],
            ['key' => 'news_button', 'label' => 'Button label', 'type' => 'text', 'default' => 'GET 10% OFF'],
            ['key' => 'news_done', 'label' => 'Success message', 'type' => 'text', 'default' => 'Welcome to the Circle! Your 10% code is on its way ✨'],
        ],
    ],

    'home' => [
        'label'  => 'Home page',
        'fields' => [
            ['key' => 'home_eyebrow', 'label' => 'Hero eyebrow', 'type' => 'text', 'default' => 'EXQUISITE SAREES FOR EVERY MOMENT'],
            ['key' => 'home_hero_title', 'label' => 'Hero title (HTML allowed: <br>, <em>)', 'type' => 'html', 'default' => 'Timeless Elegance<br>in <em>Every</em> Drape'],
            ['key' => 'home_hero_text', 'label' => 'Hero paragraph', 'type' => 'textarea', 'default' => 'From traditional weaves to modern classics, discover sarees that celebrate your unique story.'],
            ['key' => 'home_hero_cta', 'label' => 'Hero button label', 'type' => 'text', 'default' => 'EXPLORE COLLECTION'],
            ['key' => 'home_benefits', 'label' => 'Benefits row (one per line: Title | Subtitle)', 'type' => 'lines', 'default' => "Premium Quality | 100% Authentic & Handpicked\nFree Shipping | Across India\nSecure Payments | 100% Safe & Encrypted\nEasy Returns | Within 7 Days"],
            ['key' => 'home_marquee', 'label' => 'Marquee strip (items separated by ✦)', 'type' => 'text', 'default' => 'Handwoven Silk ✦ Free Shipping Across India ✦ New Festive Collection ✦ Easy 7-Day Returns ✦ 100% Authentic Weaves ✦ Cash On Delivery ✦'],
            ['key' => 'home_cat_title', 'label' => 'Categories section title', 'type' => 'text', 'default' => 'Shop by Category'],
            ['key' => 'home_cat_sub', 'label' => 'Categories section subtitle', 'type' => 'text', 'default' => 'Find the perfect saree for every occasion'],
            ['key' => 'home_feat_eyebrow', 'label' => 'Featured section eyebrow', 'type' => 'text', 'default' => 'FEATURED COLLECTION'],
            ['key' => 'home_feat_title', 'label' => 'Featured section title', 'type' => 'text', 'default' => 'Royal Picks'],
            ['key' => 'home_feat_text', 'label' => 'Featured section paragraph', 'type' => 'textarea', 'default' => 'Handpicked sarees that blend heritage, craftsmanship and modern elegance.'],
            ['key' => 'home_feat_cta', 'label' => 'Featured button label', 'type' => 'text', 'default' => 'VIEW ALL COLLECTIONS'],
            ['key' => 'home_story_title', 'label' => 'Story banner title', 'type' => 'text', 'default' => 'More Than Just a Saree'],
            ['key' => 'home_story_text', 'label' => 'Story banner paragraph', 'type' => 'textarea', 'default' => "It's a piece of heritage, a symbol of grace, and a celebration of you."],
            ['key' => 'home_story_cta', 'label' => 'Story banner button', 'type' => 'text', 'default' => 'OUR STORY'],
            ['key' => 'home_story_image', 'label' => 'Story banner image', 'type' => 'image', 'default' => 'https://images.pexels.com/photos/7232399/pexels-photo-7232399.jpeg?auto=compress&cs=tinysrgb&w=1200'],
        ],
    ],

    'shop' => [
        'label'  => 'Shop page (Sarees)',
        'fields' => [
            ['key' => 'shop_title', 'label' => 'Page title', 'type' => 'text', 'default' => 'The Saree Edit'],
            ['key' => 'shop_subtitle', 'label' => 'Page subtitle', 'type' => 'textarea', 'default' => 'Every drape, handpicked from the looms of Banaras, Kanchipuram and beyond.'],
            ['key' => 'shop_all_label', 'label' => '"All" filter chip label', 'type' => 'text', 'default' => 'All'],
            ['key' => 'shop_no_results', 'label' => 'No-results message', 'type' => 'text', 'default' => 'No sarees found in this category yet — new weaves are on their way.'],
        ],
    ],

    'collections' => [
        'label'  => 'Collections page',
        'fields' => [
            ['key' => 'collections_title', 'label' => 'Page title', 'type' => 'text', 'default' => 'Our Collections'],
            ['key' => 'collections_subtitle', 'label' => 'Page subtitle', 'type' => 'textarea', 'default' => 'Curated edits for every celebration — festive, bridal and everyday.'],
            ['key' => 'collections_marquee', 'label' => 'Marquee strip (items separated by ✦)', 'type' => 'text', 'default' => 'New Festive Collection ✦ Handwoven Silk ✦ Bridal Couture ✦ Limited Editions ✦ Cash On Delivery ✦'],
            ['key' => 'collections_arrivals_eyebrow', 'label' => 'New arrivals eyebrow', 'type' => 'text', 'default' => 'NEW ARRIVALS'],
            ['key' => 'collections_arrivals_title', 'label' => 'New arrivals title', 'type' => 'text', 'default' => 'Fresh Off the Loom'],
            ['key' => 'collections_arrivals_text', 'label' => 'New arrivals paragraph', 'type' => 'textarea', 'default' => 'The latest pieces to arrive at the Sringaar atelier this season.'],
            ['key' => 'collections_view_all_cta', 'label' => 'New arrivals button label', 'type' => 'text', 'default' => 'VIEW ALL SAREES'],
        ],
    ],

    'about' => [
        'label'  => 'About page',
        'fields' => [
            ['key' => 'about_title', 'label' => 'Page title', 'type' => 'text', 'default' => 'The House of Sringaar'],
            ['key' => 'about_subtitle', 'label' => 'Page subtitle', 'type' => 'textarea', 'default' => 'A saree house built on looms, not factories — and on the hands that keep the craft alive.'],
            ['key' => 'about_story_image', 'label' => 'Story image (top)', 'type' => 'image', 'default' => 'https://images.pexels.com/photos/7232399/pexels-photo-7232399.jpeg?auto=compress&cs=tinysrgb&w=1000'],
            ['key' => 'about_story_image_alt', 'label' => 'Story image alt text', 'type' => 'text', 'default' => 'Silk threads on a handloom'],
            ['key' => 'about_story_eyebrow', 'label' => 'Story eyebrow', 'type' => 'text', 'default' => 'OUR STORY'],
            ['key' => 'about_story_title', 'label' => 'Story title', 'type' => 'text', 'default' => 'Woven, Not Manufactured'],
            ['key' => 'about_story_p1', 'label' => 'Story paragraph 1', 'type' => 'textarea', 'default' => 'Sringaar began at a single loom in Banaras with one belief: a saree should outlive trends. Every piece we offer is woven by hand — many take weeks, some take months — by weaver families whose craft goes back generations.'],
            ['key' => 'about_story_p2', 'label' => 'Story paragraph 2', 'type' => 'textarea', 'default' => 'We buy directly from the looms, pay fair prices, and ship across India with the same care the weavers put in. When you drape a Sringaar saree, you wear someone’s patience, skill and pride.'],
            ['key' => 'about_stats', 'label' => 'Stats (one per line: Number | Label)', 'type' => 'lines', 'default' => "40+ | Weaver families\n12k | Happy customers\n28 | Years of craft"],
            ['key' => 'about_values', 'label' => 'Value cards (one per line: Title | Text)', 'type' => 'lines', 'default' => "Authentic Weaves | Every saree is traced back to its loom and its weaver. No power-loom imitations, ever.\nFair by Design | We partner directly with artisan families, so the hands that weave earn what they deserve.\nMade to Last | Silk, zari and time. Our sarees are heirlooms — designed to be passed down, not discarded."],
            ['key' => 'about_band_image', 'label' => 'Bottom band image', 'type' => 'image', 'default' => 'https://images.pexels.com/photos/34060812/pexels-photo-34060812.jpeg?auto=compress&cs=tinysrgb&w=1200'],
            ['key' => 'about_band_image_alt', 'label' => 'Bottom band image alt text', 'type' => 'text', 'default' => 'Festive saree'],
            ['key' => 'about_band_title', 'label' => 'Bottom band title', 'type' => 'text', 'default' => 'Tradition Meets Timeless Beauty'],
            ['key' => 'about_band_text', 'label' => 'Bottom band paragraph', 'type' => 'textarea', 'default' => 'That is not just our tagline — it is the test every saree must pass before it reaches you.'],
            ['key' => 'about_band_cta', 'label' => 'Bottom band button label', 'type' => 'text', 'default' => 'EXPLORE COLLECTIONS'],
        ],
    ],

    'contact' => [
        'label'  => 'Contact page',
        'fields' => [
            ['key' => 'contact_page_title', 'label' => 'Page title', 'type' => 'text', 'default' => 'Contact Sringaar'],
            ['key' => 'contact_page_subtitle', 'label' => 'Page subtitle', 'type' => 'textarea', 'default' => 'Visit the studio, call, or write to us — we reply within one working day.'],
            ['key' => 'contact_eyebrow', 'label' => 'Eyebrow', 'type' => 'text', 'default' => 'GET IN TOUCH'],
            ['key' => 'contact_heading', 'label' => 'Contact section heading', 'type' => 'text', 'default' => 'We’d Love to Hear From You'],
            ['key' => 'contact_lead', 'label' => 'Contact intro paragraph', 'type' => 'textarea', 'default' => 'Questions about a drape, an order, or a custom bridal piece? Write to us — a real person replies within one working day.'],
            ['key' => 'contact_address', 'label' => 'Studio address', 'type' => 'textarea', 'default' => '12, Loom House Lane, Varanasi, Uttar Pradesh 221001'],
            ['key' => 'contact_phone', 'label' => 'Phone / WhatsApp', 'type' => 'text', 'default' => '+91 98765 43210'],
            ['key' => 'contact_email', 'label' => 'Email address', 'type' => 'text', 'default' => 'hello@sringaar.in'],
            ['key' => 'contact_hours', 'label' => 'Studio hours', 'type' => 'text', 'default' => 'Mon–Sat, 10:00 AM – 7:00 PM IST'],
            ['key' => 'contact_label_address', 'label' => 'Address row label', 'type' => 'text', 'default' => 'Visit the Studio'],
            ['key' => 'contact_label_phone', 'label' => 'Phone row label', 'type' => 'text', 'default' => 'Call / WhatsApp'],
            ['key' => 'contact_label_email', 'label' => 'Email row label', 'type' => 'text', 'default' => 'Email'],
            ['key' => 'contact_label_hours', 'label' => 'Hours row label', 'type' => 'text', 'default' => 'Studio Hours'],
            ['key' => 'contact_submit', 'label' => 'Submit button label', 'type' => 'text', 'default' => 'SEND MESSAGE'],
            ['key' => 'contact_done', 'label' => 'Success message', 'type' => 'text', 'default' => 'Message sent! We’ll reply within a day.'],
        ],
    ],

    'product_page' => [
        'label'  => 'Product page',
        'fields' => [
            ['key' => 'pdp_zoom_hint', 'label' => 'Gallery zoom hint', 'type' => 'text', 'default' => 'Hover to zoom · Click to expand'],
            ['key' => 'pdp_buy_now', 'label' => 'Buy now button', 'type' => 'text', 'default' => 'BUY NOW'],
            ['key' => 'pdp_add_to_cart', 'label' => 'Add to cart button', 'type' => 'text', 'default' => 'ADD TO CART'],
            ['key' => 'pdp_size_guide_link', 'label' => 'Size guide link label', 'type' => 'text', 'default' => 'Size & Blouse Guide'],
            ['key' => 'pdp_reviews_suffix', 'label' => 'Reviews suffix (e.g. "reviews")', 'type' => 'text', 'default' => 'reviews'],
            ['key' => 'pdp_trust', 'label' => 'Trust points (one per line)', 'type' => 'lines', 'default' => "Free shipping across India\n7-day easy returns\nCash on delivery"],
            ['key' => 'pdp_spec_fabric', 'label' => 'Spec label: fabric', 'type' => 'text', 'default' => 'Fabric'],
            ['key' => 'pdp_spec_weave', 'label' => 'Spec label: weave', 'type' => 'text', 'default' => 'Weave'],
            ['key' => 'pdp_spec_length', 'label' => 'Spec label: length', 'type' => 'text', 'default' => 'Length'],
            ['key' => 'pdp_spec_care', 'label' => 'Spec label: care', 'type' => 'text', 'default' => 'Care'],
            ['key' => 'pdp_related_title', 'label' => 'Related products heading', 'type' => 'text', 'default' => 'You May Also Love'],
            ['key' => 'pdp_recent_title', 'label' => 'Recently viewed heading', 'type' => 'text', 'default' => 'Recently Viewed'],
            ['key' => 'pdp_not_found', 'label' => 'Product-not-found message', 'type' => 'text', 'default' => "We couldn't find that saree."],
            ['key' => 'pdp_not_found_cta', 'label' => 'Product-not-found link label', 'type' => 'text', 'default' => 'Browse all sarees →'],
            ['key' => 'pdp_collection_suffix', 'label' => 'Collection suffix (e.g. "COLLECTION")', 'type' => 'text', 'default' => 'COLLECTION'],
        ],
    ],

    'quickview' => [
        'label'  => 'Quick view modal',
        'fields' => [
            ['key' => 'qv_buy', 'label' => 'Buy now button', 'type' => 'text', 'default' => 'BUY NOW'],
            ['key' => 'qv_add', 'label' => 'Add to cart button', 'type' => 'text', 'default' => 'ADD TO CART'],
            ['key' => 'qv_full', 'label' => 'Full details link label', 'type' => 'text', 'default' => 'View full details →'],
            ['key' => 'qv_variants', 'label' => 'Blouse options (one per line)', 'type' => 'lines', 'default' => "With blouse piece\nUnstitched blouse"],
        ],
    ],

    'card' => [
        'label'  => 'Product card',
        'fields' => [
            ['key' => 'card_add_to_cart', 'label' => 'Add to cart button', 'type' => 'text', 'default' => 'ADD TO CART'],
            ['key' => 'card_quick_view', 'label' => 'Quick view button', 'type' => 'text', 'default' => 'Quick View'],
            ['key' => 'card_wishlist_aria', 'label' => 'Wishlist button (screen-reader label)', 'type' => 'text', 'default' => 'Add to wishlist'],
        ],
    ],

    'cart' => [
        'label'  => 'Cart drawer',
        'fields' => [
            ['key' => 'cart_title', 'label' => 'Drawer title', 'type' => 'text', 'default' => 'Your Cart'],
            ['key' => 'cart_empty_title', 'label' => 'Empty title', 'type' => 'text', 'default' => 'Your cart is empty'],
            ['key' => 'cart_empty_text', 'label' => 'Empty description', 'type' => 'textarea', 'default' => 'Discover handwoven sarees from the looms of Banaras and Kanchipuram.'],
            ['key' => 'cart_empty_cta', 'label' => 'Empty state button', 'type' => 'text', 'default' => 'BROWSE SAREES'],
            ['key' => 'cart_empty_link', 'label' => 'Empty state button URL', 'type' => 'text', 'default' => '/sarees'],
            ['key' => 'cart_subtotal', 'label' => 'Subtotal label', 'type' => 'text', 'default' => 'Subtotal'],
            ['key' => 'cart_note', 'label' => 'Note under the total', 'type' => 'textarea', 'default' => 'Shipping & taxes calculated at checkout · COD available'],
            ['key' => 'cart_checkout', 'label' => 'Checkout button', 'type' => 'text', 'default' => 'CHECKOUT'],
            ['key' => 'cart_remove', 'label' => 'Remove link', 'type' => 'text', 'default' => 'Remove'],
            ['key' => 'cart_free_ship_threshold', 'label' => 'Free-shipping threshold (₹, numbers only)', 'type' => 'text', 'default' => '4999'],
            ['key' => 'cart_free_bar_add', 'label' => 'Free-shipping prompt ({amount} = remaining ₹)', 'type' => 'text', 'default' => 'Add <b>{amount}</b> more for free express shipping ✨'],
            ['key' => 'cart_free_bar_done', 'label' => 'Free-shipping unlocked message', 'type' => 'text', 'default' => '✓ You’ve unlocked free express shipping!'],
        ],
    ],

    'wishlist' => [
        'label'  => 'Wishlist drawer',
        'fields' => [
            ['key' => 'wish_title', 'label' => 'Drawer title', 'type' => 'text', 'default' => 'Wishlist'],
            ['key' => 'wish_empty_title', 'label' => 'Empty title', 'type' => 'text', 'default' => 'Your wishlist is empty'],
            ['key' => 'wish_empty_text', 'label' => 'Empty description', 'type' => 'textarea', 'default' => 'Tap the ♥ on any saree to save it here for later.'],
            ['key' => 'wish_add', 'label' => 'Add to cart button', 'type' => 'text', 'default' => 'ADD TO CART'],
        ],
    ],

    'toasts' => [
        'label'  => 'Notifications (toasts)',
        'fields' => [
            ['key' => 'toast_added_cart', 'label' => 'Added to cart (product name is prefixed)', 'type' => 'text', 'default' => 'added to cart'],
            ['key' => 'toast_removed_cart', 'label' => 'Removed from cart', 'type' => 'text', 'default' => 'Removed from cart'],
            ['key' => 'toast_added_wish', 'label' => 'Added to wishlist', 'type' => 'text', 'default' => 'Added to wishlist'],
            ['key' => 'toast_removed_wish', 'label' => 'Removed from wishlist', 'type' => 'text', 'default' => 'Removed from wishlist'],
            ['key' => 'toast_view_cart', 'label' => 'View cart action', 'type' => 'text', 'default' => 'View Cart'],
            ['key' => 'toast_going_checkout', 'label' => 'Redirecting to checkout', 'type' => 'text', 'default' => 'Taking you to checkout…'],
            ['key' => 'toast_order_done', 'label' => 'Order placed', 'type' => 'text', 'default' => 'Order placed successfully!'],
            ['key' => 'toast_cart_empty', 'label' => 'Cart empty warning', 'type' => 'text', 'default' => 'Your cart is empty — add a saree first.'],
            ['key' => 'toast_order_failed', 'label' => 'Order failure message', 'type' => 'text', 'default' => 'Could not place the order. Please try again.'],
        ],
    ],

    'size_guide' => [
        'label'  => 'Size & blouse guide',
        'fields' => [
            ['key' => 'size_guide_title', 'label' => 'Modal title', 'type' => 'text', 'default' => 'Size & Blouse Guide'],
            ['key' => 'size_guide_lead', 'label' => 'Modal intro', 'type' => 'textarea', 'default' => 'Saree lengths are standard — the blouse piece is what you get stitched. Here’s how to pick your blouse size.'],
            ['key' => 'size_guide_tips', 'label' => 'Tips (one per line)', 'type' => 'lines', 'default' => "All sarees include an unstitched blouse piece matching the fabric — the running length shown in specs includes it.\nBetween sizes? Always size up — tailors can take in, but letting out is limited by seam allowance.\nMeasure over the inner wear you’ll actually drape with, and keep the tape parallel to the floor."],
            ['key' => 'size_guide_table', 'label' => 'Size table rows (one per line: Size | Bust | Waist | Blouse piece)', 'type' => 'lines', 'default' => "XS | 30–32 | 24–26 | 0.7 m\nS | 32–34 | 26–28 | 0.8 m\nM | 34–36 | 28–30 | 0.8 m\nL | 36–38 | 30–32 | 0.9 m\nXL | 38–40 | 32–34 | 0.9 m\nXXL | 40–42 | 34–36 | 1.0 m"],
        ],
    ],

    'checkout' => [
        'label'  => 'Checkout page',
        'fields' => [
            ['key' => 'checkout_title', 'label' => 'Page title', 'type' => 'text', 'default' => 'Checkout'],
            ['key' => 'checkout_subtitle', 'label' => 'Page subtitle', 'type' => 'textarea', 'default' => 'Review your order and confirm — cash on delivery available across India.'],
            ['key' => 'checkout_shipping_eyebrow', 'label' => 'Shipping section eyebrow', 'type' => 'text', 'default' => 'SHIPPING DETAILS'],
            ['key' => 'checkout_order_eyebrow', 'label' => 'Order summary eyebrow', 'type' => 'text', 'default' => 'YOUR ORDER'],
            ['key' => 'checkout_label_name', 'label' => 'Field: full name', 'type' => 'text', 'default' => 'Full Name'],
            ['key' => 'checkout_label_phone', 'label' => 'Field: phone', 'type' => 'text', 'default' => 'Phone'],
            ['key' => 'checkout_label_email', 'label' => 'Field: email', 'type' => 'text', 'default' => 'Email'],
            ['key' => 'checkout_label_address', 'label' => 'Field: address', 'type' => 'text', 'default' => 'Address'],
            ['key' => 'checkout_label_payment', 'label' => 'Field: payment', 'type' => 'text', 'default' => 'Payment'],
            ['key' => 'checkout_place_order', 'label' => 'Place order button', 'type' => 'text', 'default' => 'PLACE ORDER'],
            ['key' => 'checkout_note', 'label' => 'Note under the total', 'type' => 'textarea', 'default' => 'Free shipping · Dispatch in 2–3 days · 7-day returns'],
            ['key' => 'checkout_done_title', 'label' => 'Order confirmation title', 'type' => 'text', 'default' => 'Order Placed!'],
            ['key' => 'checkout_done_text', 'label' => 'Order confirmation text', 'type' => 'textarea', 'default' => 'Thank you — your saree is being prepared with care. We’ll call you to confirm delivery.'],
            ['key' => 'checkout_bill_link', 'label' => 'Bill link label', 'type' => 'text', 'default' => 'VIEW / PRINT YOUR BILL →'],
            ['key' => 'checkout_continue', 'label' => 'Continue shopping button', 'type' => 'text', 'default' => 'CONTINUE SHOPPING'],
            ['key' => 'checkout_again', 'label' => 'Place another order button', 'type' => 'text', 'default' => 'PLACE ANOTHER ORDER'],
            ['key' => 'checkout_empty_cart', 'label' => 'Empty order message', 'type' => 'textarea', 'default' => 'Your order is empty.'],
        ],
    ],

    'bill' => [
        'label'  => 'Printable bill',
        'fields' => [
            ['key' => 'bill_doc_label', 'label' => 'Document label', 'type' => 'text', 'default' => 'Bill / Invoice'],
            ['key' => 'bill_doc_title', 'label' => 'Document title (no GSTIN)', 'type' => 'text', 'default' => 'BILL'],
            ['key' => 'bill_doc_title_tax', 'label' => 'Document title (with GSTIN)', 'type' => 'text', 'default' => 'TAX INVOICE'],
            ['key' => 'bill_billed_to', 'label' => '"Billed to" heading', 'type' => 'text', 'default' => 'Billed to'],
            ['key' => 'bill_items', 'label' => '"Items" heading', 'type' => 'text', 'default' => 'Items'],
            ['key' => 'bill_shipping_label', 'label' => 'Shipping row label', 'type' => 'text', 'default' => 'Shipping'],
            ['key' => 'bill_subtotal_label', 'label' => 'Subtotal row label', 'type' => 'text', 'default' => 'Subtotal'],
            ['key' => 'bill_currency_line', 'label' => 'Currency line', 'type' => 'text', 'default' => 'INR (₹) · India'],
        ],
    ],
];

return [
    'sections' => $sections,

    // Flat map of defaults, consumed by Setting::text().
    'defaults' => collect($sections)
        ->flatMap(fn ($section) => $section['fields'])
        ->mapWithKeys(fn ($field) => [$field['key'] => $field['default']])
        ->all(),

    /*
     * Keys the front-end bundle reads from window.SR_CONTENT.
     * layouts/app.blade.php resolves these through Setting::text(), so adding a
     * key here is all it takes to make it available to script.js.
     */
    'js' => [
        // Product page
        'pdp_zoom_hint', 'pdp_buy_now', 'pdp_add_to_cart', 'pdp_size_guide_link', 'pdp_reviews_suffix',
        'pdp_trust', 'pdp_spec_fabric', 'pdp_spec_weave', 'pdp_spec_length', 'pdp_spec_care',
        'pdp_related_title', 'pdp_recent_title', 'pdp_collection_suffix',
        // Quick view
        'qv_buy', 'qv_add', 'qv_full', 'qv_variants',
        // Cart
        'cart_title', 'cart_empty_title', 'cart_empty_text', 'cart_empty_cta', 'cart_empty_link',
        'cart_subtotal', 'cart_note', 'cart_checkout', 'cart_remove',
        'cart_free_ship_threshold', 'cart_free_bar_add', 'cart_free_bar_done',
        // Wishlist
        'wish_title', 'wish_empty_title', 'wish_empty_text', 'wish_add',
        // Toasts
        'toast_added_cart', 'toast_removed_cart', 'toast_added_wish', 'toast_removed_wish',
        'toast_view_cart', 'toast_going_checkout', 'toast_order_done', 'toast_cart_empty', 'toast_order_failed',
        // Size guide
        'size_guide_title', 'size_guide_lead', 'size_guide_tips', 'size_guide_table',
        // Newsletter + checkout + global bits used by JS
        'news_done', 'checkout_empty_cart', 'checkout_done_title', 'checkout_done_text',
        'checkout_bill_link', 'contact_done',
    ],
];
