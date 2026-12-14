<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Clear dependents first (product_images → products)
        DB::table('product_images')->delete();
        DB::table('products')->delete();

        $categoryIds = DB::table('categories')->pluck('id', 'slug');
        $now = now();

        // [sku, name, category slug, price, rating, reviews, badge,
        //  image, img2, large, description, blurb, fabric, length, weave, care]
        $rows = [
            ['p1', 'Royal Purple Kanjivaram Silk Saree', 'kanjivaram', 5999, 5, 24, 'Bestseller',
                'https://images.pexels.com/photos/14449919/pexels-photo-14449919.jpeg?auto=compress&cs=tinysrgb&w=600',
                'https://images.pexels.com/photos/27575174/pexels-photo-27575174.jpeg?auto=compress&cs=tinysrgb&w=600',
                'https://images.pexels.com/photos/14449919/pexels-photo-14449919.jpeg?auto=compress&cs=tinysrgb&w=1200',
                'A regal Kanjivaram in deep royal purple, woven with pure zari checks and a contrast korvai border. Handwoven over three weeks by master weavers of Kanchipuram.',
                'Deep royal purple with pure zari checks and a korvai border.',
                'Pure mulberry silk with zari', '6.3 m (with blouse piece)', 'Kanjivaram handloom', 'Dry clean only'],

            ['p2', 'Red Banarasi Silk Saree', 'banarasi', 4499, 4, 18, 'Bridal Pick',
                'https://images.pexels.com/photos/9418934/pexels-photo-9418934.jpeg?auto=compress&cs=tinysrgb&w=600',
                'https://images.pexels.com/photos/35680023/pexels-photo-35680023.jpeg?auto=compress&cs=tinysrgb&w=600',
                'https://images.pexels.com/photos/9418934/pexels-photo-9418934.jpeg?auto=compress&cs=tinysrgb&w=1200',
                'Classic Banarasi bridal red with dense gold zari brocade and a traditional jangla pattern across the body. Woven on a handloom in Varanasi.',
                'Bridal red with dense gold zari brocade, woven in Varanasi.',
                'Katan silk with zari', '6.3 m (with blouse piece)', 'Banarasi handloom', 'Dry clean only'],

            ['p3', 'Elegant Green Chiffon Saree', 'chiffon', 2999, 4, 32, '',
                'https://images.pexels.com/photos/36114638/pexels-photo-36114638.jpeg?auto=compress&cs=tinysrgb&w=600',
                'https://images.pexels.com/photos/35463259/pexels-photo-35463259.jpeg?auto=compress&cs=tinysrgb&w=600',
                'https://images.pexels.com/photos/36114638/pexels-photo-36114638.jpeg?auto=compress&cs=tinysrgb&w=1200',
                'Featherlight chiffon in a deep elegant green with a delicate sequin-scattered pallu. Drapes beautifully and packs without a wrinkle — perfect for travel and evening events.',
                'Featherlight green chiffon with a sequin-scattered pallu.',
                'Pure chiffon with sequin work', '5.5 m (with blouse piece)', 'Mill woven, hand finished', 'Gentle hand wash'],

            ['p4', 'Black Georgette Saree', 'georgette', 3499, 4, 21, 'New',
                'https://images.pexels.com/photos/39204039/pexels-photo-39204039.jpeg?auto=compress&cs=tinysrgb&w=600',
                'https://images.pexels.com/photos/31302931/pexels-photo-31302931.jpeg?auto=compress&cs=tinysrgb&w=600',
                'https://images.pexels.com/photos/39204039/pexels-photo-39204039.jpeg?auto=compress&cs=tinysrgb&w=1200',
                'Sleek black georgette with a subtle sheen and a mirror-work border. A cocktail-evening favourite that pairs with statement jewellery.',
                'Sleek black georgette with a mirror-work border for evenings.',
                'Viscose georgette with mirror work', '5.5 m (with blouse piece)', 'Mill woven, hand finished', 'Dry clean recommended'],

            ['p5', 'Ivory Gold Kanjivaram Saree', 'kanjivaram', 7299, 5, 41, 'Heirloom',
                'https://images.pexels.com/photos/31540068/pexels-photo-31540068.jpeg?auto=compress&cs=tinysrgb&w=600',
                'https://images.pexels.com/photos/14449919/pexels-photo-14449919.jpeg?auto=compress&cs=tinysrgb&w=600',
                'https://images.pexels.com/photos/31540068/pexels-photo-31540068.jpeg?auto=compress&cs=tinysrgb&w=1200',
                'An heirloom Kanjivaram in warm ivory with heavy gold zari temple borders. Woven over six weeks — the kind of saree that becomes a family piece.',
                'Warm ivory with heavy gold zari temple borders — an heirloom.',
                'Pure mulberry silk with zari', '6.3 m (with blouse piece)', 'Kanjivaram handloom', 'Dry clean only'],

            ['p6', 'Midnight Blue Banarasi Saree', 'banarasi', 5199, 5, 29, '',
                'https://images.pexels.com/photos/32161001/pexels-photo-32161001.jpeg?auto=compress&cs=tinysrgb&w=600',
                'https://images.pexels.com/photos/9418934/pexels-photo-9418934.jpeg?auto=compress&cs=tinysrgb&w=600',
                'https://images.pexels.com/photos/32161001/pexels-photo-32161001.jpeg?auto=compress&cs=tinysrgb&w=1200',
                'Deep midnight-blue Katan silk with silver-gold zari butis scattered across the body and a rich brocade pallu. Understated, regal, unforgettable.',
                'Midnight-blue Katan silk with silver-gold zari butis.',
                'Katan silk with zari', '6.3 m (with blouse piece)', 'Banarasi handloom', 'Dry clean only'],

            ['p7', 'Blush Pink Chiffon Saree', 'chiffon', 2499, 4, 17, '',
                'https://images.pexels.com/photos/35463259/pexels-photo-35463259.jpeg?auto=compress&cs=tinysrgb&w=600',
                'https://images.pexels.com/photos/36114638/pexels-photo-36114638.jpeg?auto=compress&cs=tinysrgb&w=600',
                'https://images.pexels.com/photos/35463259/pexels-photo-35463259.jpeg?auto=compress&cs=tinysrgb&w=1200',
                'Soft blush-pink chiffon with a pearl-tipped scallop border. Daylight-friendly and effortlessly graceful for haldi ceremonies and garden parties.',
                'Blush-pink chiffon with a pearl-tipped scallop border.',
                'Pure chiffon with pearl work', '5.5 m (with blouse piece)', 'Mill woven, hand finished', 'Gentle hand wash'],

            ['p8', 'Wine Georgette Party Saree', 'georgette', 3899, 4, 26, 'Trending',
                'https://images.pexels.com/photos/31302931/pexels-photo-31302931.jpeg?auto=compress&cs=tinysrgb&w=600',
                'https://images.pexels.com/photos/39204039/pexels-photo-39204039.jpeg?auto=compress&cs=tinysrgb&w=600',
                'https://images.pexels.com/photos/31302931/pexels-photo-31302931.jpeg?auto=compress&cs=tinysrgb&w=1200',
                'Rich wine georgette with a crystal-studded border and a flowing, fluid drape. Made for sangeet nights and receptions.',
                'Wine georgette with a crystal-studded border for sangeets.',
                'Viscose georgette with crystal work', '5.5 m (with blouse piece)', 'Mill woven, hand finished', 'Dry clean recommended'],

            ['p9', 'Classic Tussar Silk Saree', 'silk', 4999, 5, 33, '',
                'https://images.pexels.com/photos/32806336/pexels-photo-32806336.jpeg?auto=compress&cs=tinysrgb&w=600',
                'https://images.pexels.com/photos/31540068/pexels-photo-31540068.jpeg?auto=compress&cs=tinysrgb&w=600',
                'https://images.pexels.com/photos/32806336/pexels-photo-32806336.jpeg?auto=compress&cs=tinysrgb&w=1200',
                'Honey-gold tussar silk with hand-painted madhubani motifs along the pallu. Raw, textured and deeply rooted in Indian craft tradition.',
                'Honey-gold tussar with hand-painted madhubani pallu.',
                'Tussar (kosa) silk, hand painted', '6.0 m (with blouse piece)', 'Bhagalpur handloom', 'Dry clean only'],

            ['p10', 'Sequin Cocktail Party Saree', 'party', 4299, 4, 22, 'New',
                'https://images.pexels.com/photos/30238565/pexels-photo-30238565.jpeg?auto=compress&cs=tinysrgb&w=600',
                'https://images.pexels.com/photos/39204039/pexels-photo-39204039.jpeg?auto=compress&cs=tinysrgb&w=600',
                'https://images.pexels.com/photos/30238565/pexels-photo-30238565.jpeg?auto=compress&cs=tinysrgb&w=1200',
                'A statement party drape in gunmetal grey with all-over sequin embroidery that catches every light in the room. Comes with a stitched-ready blouse piece.',
                'Gunmetal party drape with all-over sequin embroidery.',
                'Georgette base with sequin embroidery', '5.5 m (with blouse piece)', 'Mill woven, hand embellished', 'Dry clean only'],

            ['p11', 'Heritage Kanjivaram — Sunset Weave', 'kanjivaram', 8999, 5, 52, 'Signature',
                'https://images.pexels.com/photos/27575174/pexels-photo-27575174.jpeg?auto=compress&cs=tinysrgb&w=600',
                'https://images.pexels.com/photos/14449919/pexels-photo-14449919.jpeg?auto=compress&cs=tinysrgb&w=600',
                'https://images.pexels.com/photos/27575174/pexels-photo-27575174.jpeg?auto=compress&cs=tinysrgb&w=1200',
                'Our flagship weave: a sunset-graded Kanjivaram that shifts from marigold to deep orange across the body, finished with a broad gold zari pallu. Woven over eight weeks.',
                'Sunset-graded flagship weave with a broad gold zari pallu.',
                'Pure mulberry silk with zari', '6.3 m (with blouse piece)', 'Kanjivaram handloom', 'Dry clean only'],

            ['p12', 'Emerald Banarasi Festive Saree', 'banarasi', 6499, 5, 37, '',
                'https://images.pexels.com/photos/35680023/pexels-photo-35680023.jpeg?auto=compress&cs=tinysrgb&w=600',
                'https://images.pexels.com/photos/9418934/pexels-photo-9418934.jpeg?auto=compress&cs=tinysrgb&w=600',
                'https://images.pexels.com/photos/35680023/pexels-photo-35680023.jpeg?auto=compress&cs=tinysrgb&w=1200',
                'Jewel-toned emerald Katan silk with a dense kadhwa-woven border in antique gold zari. A festive classic that photographs beautifully.',
                'Jewel-toned emerald Katan silk with antique gold border.',
                'Katan silk with zari', '6.3 m (with blouse piece)', 'Banarasi handloom', 'Dry clean only'],
        ];

        foreach ($rows as $i => $row) {
            $sku        = $row[0];
            $name       = $row[1];
            $cat        = $row[2];
            $categoryId = $categoryIds[$cat] ?? null;

            DB::table('products')->insert([
                'sku'         => $sku,
                'name'        => $name,
                'page_title'  => $name,
                'slug'        => $sku,
                'price'       => (int) $row[3],
                'rating'      => (int) $row[4],
                'reviews'     => (int) $row[5],
                'badge'       => $row[6],
                'image'       => $row[7],
                'img2'        => $row[8],
                'large'       => $row[9],
                'description' => $row[10],
                'blurb'       => $row[11],
                'fabric'      => $row[12],
                'length'      => $row[13],
                'weave'       => $row[14],
                'care'        => $row[15],
                'image_title' => $name,
                'cat'         => $cat,
                'img'         => $row[7],
                'desc'        => $row[10],
                'category_id' => $categoryId,
                'quantity'    => 12,
                'status'      => 1,
                'item_no'     => $i + 1,
                'is_featured' => in_array($sku, ['p1', 'p2', 'p3', 'p4'], true),
                'is_new'      => in_array($sku, ['p5', 'p6', 'p7', 'p9'], true),
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
        }

        // Gallery rows: primary + hover photo for each product
        $ids = DB::table('products')->pluck('id', 'sku');
        foreach ($rows as $row) {
            $sku   = $row[0];
            $name  = $row[1];
            $image = $row[7];
            $img2  = $row[8];

            if ($image) {
                DB::table('product_images')->insert([
                    'product_id'  => $ids[$sku],
                    'image'       => $image,
                    'image_title' => $name,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ]);
            }
            if ($img2 && $img2 !== $image) {
                DB::table('product_images')->insert([
                    'product_id'  => $ids[$sku],
                    'image'       => $img2,
                    'image_title' => $name . ' (hover)',
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ]);
            }
        }
    }
}
