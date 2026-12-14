<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CollectionBand;
use App\Models\HeroSlide;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class SiteContentSeeder extends Seeder
{
    public function run(): void
    {
        /* ---------------- Hero slides (home page) ---------------- */
        HeroSlide::truncate();
        $slides = [
            ['image' => 'https://images.pexels.com/photos/34060812/pexels-photo-34060812.jpeg?auto=compress&cs=tinysrgb&w=1600', 'label' => "Pure Silk\nKanjivaram", 'sort_order' => 1],
            ['image' => 'https://images.pexels.com/photos/27575174/pexels-photo-27575174.jpeg?auto=compress&cs=tinysrgb&w=1600', 'label' => "Sunset Weave\nHeritage", 'sort_order' => 2],
            ['image' => 'https://images.pexels.com/photos/35680023/pexels-photo-35680023.jpeg?auto=compress&cs=tinysrgb&w=1600', 'label' => "Festive Zari\nBanarasi", 'sort_order' => 3],
        ];
        foreach ($slides as $s) { HeroSlide::create($s); }

        /* ---------------- Categories ---------------- */
        Category::query()->delete(); // DELETE (not TRUNCATE) so the products FK cascade works
        $cats = [
            ['name' => 'Kanjivaram', 'slug' => 'kanjivaram', 'image' => 'https://images.pexels.com/photos/31540068/pexels-photo-31540068.jpeg?auto=compress&cs=tinysrgb&w=320', 'item_no' => 1],
            ['name' => 'Banarasi',   'slug' => 'banarasi',   'image' => 'https://images.pexels.com/photos/32161001/pexels-photo-32161001.jpeg?auto=compress&cs=tinysrgb&w=320', 'item_no' => 2],
            ['name' => 'Chiffon',    'slug' => 'chiffon',    'image' => 'https://images.pexels.com/photos/35463259/pexels-photo-35463259.jpeg?auto=compress&cs=tinysrgb&w=320', 'item_no' => 3],
            ['name' => 'Georgette',  'slug' => 'georgette',  'image' => 'https://images.pexels.com/photos/31302931/pexels-photo-31302931.jpeg?auto=compress&cs=tinysrgb&w=320', 'item_no' => 4],
            ['name' => 'Silk',       'slug' => 'silk',       'image' => 'https://images.pexels.com/photos/32806336/pexels-photo-32806336.jpeg?auto=compress&cs=tinysrgb&w=320', 'item_no' => 5],
            ['name' => 'Party Wear', 'slug' => 'party',      'image' => 'https://images.pexels.com/photos/30238565/pexels-photo-30238565.jpeg?auto=compress&cs=tinysrgb&w=320', 'item_no' => 6],
        ];
        foreach ($cats as $c) { Category::create($c); }

        /* ---------------- Collections page bands ---------------- */
        CollectionBand::truncate();
        $bands = [
            [
                'eyebrow' => 'FESTIVE 2026', 'title' => 'Festive of Lights',
                'description' => 'Rich silks, temple borders and festival-ready zari — drapes made for evenings that glow.',
                'image' => 'https://images.pexels.com/photos/34060812/pexels-photo-34060812.jpeg?auto=compress&cs=tinysrgb&w=1200',
                'link_url' => '/sarees', 'link_text' => 'SHOP THE EDIT', 'flip' => false, 'sort_order' => 1,
            ],
            [
                'eyebrow' => 'BRIDAL COUTURE', 'title' => 'The Bridal Vault',
                'description' => 'Heirloom Kanjivarams and Banarasis, woven over months on the loom — for the day everything changes.',
                'image' => 'https://images.pexels.com/photos/7232399/pexels-photo-7232399.jpeg?auto=compress&cs=tinysrgb&w=1200',
                'link_url' => '/sarees', 'link_text' => 'SHOP THE EDIT', 'flip' => true, 'sort_order' => 2,
            ],
            [
                'eyebrow' => 'EVERYDAY ELEGANCE', 'title' => 'The Everyday Line',
                'description' => 'Featherlight chiffons and georgettes that move with you — office to evening, without a wrinkle.',
                'image' => 'https://images.pexels.com/photos/30238565/pexels-photo-30238565.jpeg?auto=compress&cs=tinysrgb&w=1200',
                'link_url' => '/sarees', 'link_text' => 'SHOP THE EDIT', 'flip' => false, 'sort_order' => 3,
            ],
        ];
        foreach ($bands as $b) { CollectionBand::create($b); }

        /* ---------------- Site settings (key/value) ---------------- */
        $settings = [
            // Announcement bar (visible on all pages except home)
            'announce_text'       => "Free shipping across India · Easy 7-day returns · COD available",

            // Contact page details
            'contact_address'     => '12, Loom House Lane, Varanasi, Uttar Pradesh 221001',
            'contact_phone'       => '+91 98765 43210',
            'contact_email'       => 'hello@sringaar.in',
            'contact_hours'       => 'Mon–Sat, 10:00 AM – 7:00 PM IST',

            // WhatsApp float (used on every page)
            'whatsapp_number'     => '919999999999',
            'whatsapp_message'    => 'Hi Sringaar! I have a question about a saree.',

            // Footer
            'footer_about'        => 'Handcrafted sarees from the looms of Banaras, Kanchipuram and beyond — delivered across India.',
            'copyright_line'      => 'Sringaar. All rights reserved.',
        ];
        foreach ($settings as $k => $v) { Setting::set($k, $v); }
    }
}
