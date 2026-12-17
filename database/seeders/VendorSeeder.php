<?php

namespace Database\Seeders;

use App\Models\PrintMethod;
use App\Models\Vendor;
use App\Services\PriceCalculator;
use Illuminate\Database\Seeder;

class VendorSeeder extends Seeder
{
    public function run(): void
    {
        $methods = [
            ['code' => 'DTG', 'name' => 'Direct-to-Garment (DTG)', 'adder' => 96000, 'note' => 'Direct-to-garment • full color'],
            ['code' => 'Screen', 'name' => 'Screen Print', 'adder' => 80800, 'note' => 'Screen print • 2 spot colors'],
            ['code' => 'DTF', 'name' => 'Direct-to-Film (DTF)', 'adder' => 89600, 'note' => 'Direct-to-film • full color'],
        ];

        foreach ($methods as $method) {
            PrintMethod::updateOrCreate(
                ['code' => $method['code']],
                $method
            );
        }

        $vendors = [
            [
                'slug' => 'midwest-screen-labs',
                'name' => 'Midwest Screen Labs',
                'badge' => '98% Match',
                'city' => 'Chicago, IL',
                'rating' => 4.9,
                'reviews_count' => 142,
                'core_tech' => 'Auto Silk Screen • DTF',
                'stocks' => 'Combed Heavyweight • Terry',
                'min_order' => '20 pcs (Batch qualified)',
                'min_order_qty' => 20,
                'turnaround' => '5-7 business days',
                'turnaround_days' => 5,
                'reason' => 'Lowest setup fee for 2-spot color vector prints in small batches.',
                'unit_price' => 150400,
                'setup' => 'Included',
                'shipping' => 'Taxes & prep incl.',
                'tagline' => 'Austin & Chicago hubs | Premier Commercial Apparel Decorator | Established 2017',
                'on_time' => '99.4% On-time Fulfillment',
                'description' => 'Specializing in industrial-precision textile printing, Midwest Screen Labs operates automated 12-head M&R screen printing carousels paired with calibrated Pantone PMS formula matching. From retail-grade water-based and discharge inks to ultra-crisp direct-to-film transfers, our ISO-compliant Chicago and Austin micro-factories combine high throughput with zero plastic waste packaging initiatives.',
                'methods' => [
                    'Automated Silk Screen (Up to 8 spot colors)',
                    'Direct-to-Garment (Kornit Avalanche HD6)',
                    'High-Definition DTF Heat Transfers',
                    'Custom Woven Tags & Hem Loop Stitching',
                    'Individual Polybagging & UPC Labeling',
                ],
                'fabrics' => [
                    'Heavyweight Ring-spun Cotton (6.5 oz+)',
                    '50/25/25 Tri-Blends',
                    'Carded Fleece & French Terry',
                    'Organic Duck Canvas Totes',
                    'Poly-Spandex Athletic Mesh',
                ],
                'fabric_note' => 'Pre-shrunk treated fabrics guaranteed for washfastness under 50+ commercial laundry cycles',
                'throughput' => '5,000 Garments / Day',
                'lead_time' => '5 - 7 Business Days',
                'rush_note' => 'Rush 48h dispatch available',
                'email' => 'info@midwestscreenlabs.example.com',
                'phone' => '(312) 555-0198',
                'address' => 'Chicago Facility: 1420 W Carroll Ave, Chicago, IL 60607',
                'website' => 'https://midwestscreenlabs.example.com',
                'reviews' => [
                    ['stars' => 5, 'quote' => 'Color fidelity on our run of 150 tees was exact to Pantone PMS 289C. Zero ink cracking after multiple washes.', 'author_name' => 'Marcus L., North Coast Athletics'],
                    ['stars' => 5, 'quote' => 'Turnaround was faster than scheduled. Their individual polybagging made our launch fulfillment completely seamless.', 'author_name' => 'Sophia T., Studio Meridian'],
                    ['stars' => 5, 'quote' => 'Extremely knowledgeable team. Checked in regarding ink opacity before pressing our whole run.', 'author_name' => 'David K., Roam Coffee Collective'],
                ],
            ],
            [
                'slug' => 'pacific-coast-stitches',
                'name' => 'Pacific Coast Stitches',
                'badge' => 'Fastest Turnaround',
                'city' => 'Portland, OR',
                'rating' => 4.8,
                'reviews_count' => 89,
                'core_tech' => 'HD Direct-to-Garment • Plastisol',
                'stocks' => 'Organic Ringspun • Blends',
                'min_order' => '12 pcs',
                'min_order_qty' => 12,
                'turnaround' => '3-4 business days',
                'turnaround_days' => 3,
                'reason' => 'Express localized queue with seamless zero-rejection vector auto-separation. 48-hour rush capability',
                'unit_price' => 179200,
                'setup' => 'Included',
                'shipping' => 'Courier packaging incl.',
                'tagline' => 'Portland, OR (Pacific Northwest Hub) | Est. 2015 | MOQ: 12 pcs',
                'on_time' => '99.8% On-time Fulfillment',
                'description' => "Portland's leading on-demand apparel and embroidery lab. Pacific Coast Stitches pairs high-throughput Kornit Storm HD systems with automated vector auto-separation to provide rapid 3-4 day turnaround with no minimum penalties. Equipped with in-house Tajima computerized embroidery rails and proprietary low-cure plastisol tunnels designed specifically for modern technical streetwear.",
                'methods' => [
                    'High-Definition DTG (Kornit Storm HD6)',
                    'Plastisol & Low-Cure Screen Printing',
                    'Precision Embroidery (Tajima 15-Needle)',
                    'Relabeling & Retail Finish Prep',
                ],
                'fabrics' => [
                    'Organic Ringspun Combed Cotton (Grade A+)',
                    '50/25/25 Poly-Cotton-Rayon Tri-Blends',
                    'Heavyweight 400+ GSM French Terry & Fleece',
                    'Performance Bamboo & Recycled Blends',
                ],
                'fabric_note' => 'Gentle cure temperature controls for delicate sustainable textiles and anti-migration blockers for tri-blends',
                'throughput' => '3,200 pcs / day',
                'lead_time' => '3 - 4 Business Days',
                'rush_note' => '48-Hour Dispatch available (subject to blank stock)',
                'email' => 'hello@pacificcoaststitches.example.com',
                'phone' => '(503) 555-0142',
                'address' => 'Manufacturing Lab: 820 SE Water Ave, Portland, OR 97214',
                'website' => 'https://pacificcoaststitches.example.com',
                'reviews' => [
                    ['stars' => 5, 'quote' => 'Turnaround was unreal — delivered in 3 business days for our pop-up tour. Crisp edges and rich color fidelity.', 'author_name' => 'Alex K., Sunset Athletic'],
                    ['stars' => 5, 'quote' => "Tightest stitch density we've seen on 400gsm fleece. No backing distortion even after a heavy enzyme wash.", 'author_name' => 'Marcus D., Cascadia Co.'],
                    ['stars' => 5, 'quote' => 'Vibrant colors with zero hand feel on tri-blend shirts. The navy and orange registration came out laser accurate.', 'author_name' => 'Elena R., Drift Run Club'],
                ],
            ],
            [
                'slug' => 'apex-apparel-works',
                'name' => 'Apex Apparel Works',
                'badge' => 'Eco-Friendly',
                'city' => 'Austin, TX',
                'rating' => 5.0,
                'reviews_count' => 64,
                'core_tech' => 'Water-Based Inks • DTG Pro',
                'stocks' => 'Combed Heavyweight • Terry',
                'min_order' => '20 pcs',
                'min_order_qty' => 20,
                'turnaround' => '7-9 business days',
                'turnaround_days' => 7,
                'reason' => 'OEKO-TEX certified non-toxic inks with vibrant wash durability on optic white tees. Zero PVC plastisols.',
                'unit_price' => 204800,
                'setup' => 'Included',
                'shipping' => 'Climate neutral',
                'tagline' => 'Austin, TX | Est. 2018 | 100% Solar-Powered Facility',
                'on_time' => '99.7% On-time Fulfillment',
                'description' => "Austin's premier eco-conscious textile atelier. Apex Apparel Works runs entirely on solar power, utilizing certified OEKO-TEX non-toxic water-based and Japanese discharge inks for breathable, ultra-soft hand feel prints that never crack or peel. Zero PVC plastisol, closed-loop water filtration, and compostable packaging standard on all runs.",
                'methods' => [
                    'Water-Based Screen Inks (Permaprint Premium zero-VOC)',
                    'Japanese Matsui Discharge (Dyed-out pigment replacement)',
                    'Kornit DTG Pro Eco-Series (High-definition short runs)',
                    'Sustainable Finishing (100% recycled polybagging & wild seed-paper hangtags)',
                ],
                'fabrics' => [
                    '100% GOTS Organic Cotton (Ring-spun combed, heavyweight)',
                    'Bamboo & Lyocell Blends (Ultra-soft drape)',
                    'Recycled Cotton & Poly (Upcycled pre-consumer textiles)',
                    'Heavy Hemp Canvas (Tote bags, structural utility aprons)',
                ],
                'fabric_note' => 'Low-impact reactive dyes and certified zero-shrinkage pre-wash chemistry',
                'throughput' => '2,500 Garments / Day',
                'lead_time' => '7 - 9 Business Days',
                'rush_note' => 'Climate-Neutral Ground shipping standard',
                'email' => 'orders@apexapparelworks.example.com',
                'phone' => '(512) 555-0819',
                'address' => 'Austin Production Facility: 2100 E 7th St, Austin, TX 78702',
                'website' => 'https://apexapparelworks.example.com',
                'reviews' => [
                    ['stars' => 5, 'quote' => 'Zero stiff ink layer! It feels directly integrated into the organic cotton fabric fibers.', 'author_name' => 'Maya S., Greenleaf Collective'],
                    ['stars' => 5, 'quote' => 'Our community loved the compostable packaging and impossibly soft vintage hand feel.', 'author_name' => 'Liam V., Austin Trail Society'],
                    ['stars' => 5, 'quote' => 'Clean crisp lines on dark garments with zero toxic chemical smell or residue.', 'author_name' => 'Tara N., Horizon Roasters'],
                ],
            ],
            [
                'slug' => 'heritage-press-co',
                'name' => 'Heritage Press Co.',
                'badge' => 'Artistic Quality',
                'city' => 'Brooklyn, NY',
                'rating' => 4.7,
                'reviews_count' => 110,
                'core_tech' => 'Auto Silk Screen • DTF',
                'stocks' => 'Combed Heavyweight • Terry',
                'min_order' => '20 pcs (Batch qualified)',
                'min_order_qty' => 20,
                'turnaround' => '6-8 business days',
                'turnaround_days' => 6,
                'reason' => 'Hand-mixed custom PMS color matching tailored for lifestyle & boutique run club wear. Soft breathable hand-feel.',
                'unit_price' => 216000,
                'setup' => 'Included',
                'shipping' => 'Boutique finishing',
                'tagline' => 'Brooklyn, NY | Established 2011 | Hand-Mixed Inks & Boutique Batching',
                'on_time' => '98.9% On-time Fulfillment',
                'description' => "Brooklyn's heritage apparel studio dedicated to vintage-grade garment aesthetics. Heritage Press Co. hand-mixes inks to exact Pantone PMS formulas, offering curated finishing options like woven loop tags and custom distressing for lifestyle and boutique brands.",
                'methods' => [
                    'High-Mesh Silk Screen (Up to 6 Colors with 230–305 mesh count)',
                    'Plasticharge & Water-Based Discharge (Breathable ultra-soft retro handle)',
                    'Custom Woven Hem & Neck Loop Tags (In-house de-stitching & damask relabeling)',
                    'Garment Pigment Dyeing & Vintage Wash (Enzyme & stone distressing)',
                ],
                'fabrics' => [
                    'Heavyweight Vintage 240+ GSM Cotton',
                    '100% French Terry Fleece',
                    'Ring-Spun Combed Cotton',
                    'Raw Duck & Natural Canvas',
                ],
                'fabric_note' => 'Curated boutique batches hand-inspected for retail specialty and heritage lifestyle drops',
                'throughput' => '1,800 pcs / day',
                'lead_time' => '6 - 8 Business Days',
                'rush_note' => 'Physical Press Proofs and strike-offs available',
                'email' => 'studio@heritagepressbk.example.com',
                'phone' => '(718) 555-0391',
                'address' => 'Brooklyn Studio: 68 34th St, Bldg 6, Brooklyn, NY 11232',
                'website' => 'https://heritagepressbk.example.com',
                'reviews' => [
                    ['stars' => 5, 'quote' => 'The hand-mixed ink matched our vintage 1970s archive sample perfectly. Flawless gradient execution.', 'author_name' => 'Julian B., Greenwich Heritage Club'],
                    ['stars' => 5, 'quote' => 'Boutique retail quality right out of the box. Customers raved about the feel and the loop hem tags.', 'author_name' => 'Chloe M., Atelier Nueve'],
                    ['stars' => 5, 'quote' => 'Discharge print is completely unfeelable after one wash. True Brooklyn craftsman quality.', 'author_name' => 'Soren K., Red Hook Cycling'],
                ],
            ],
        ];

        $bulkThreshold = PriceCalculator::BULK_THRESHOLD;
        $bulkDiscount = PriceCalculator::BULK_DISCOUNT;

        foreach ($vendors as $data) {
            $reviews = $data['reviews'];
            unset($data['reviews']);

            $vendor = Vendor::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );

            // Tier reguler (1 - 29 pcs) dan tier grosir (30+ pcs, diskon 14%) sesuai PriceCalculator
            $vendor->pricingTiers()->updateOrCreate(
                ['print_method_id' => null, 'min_qty' => 1],
                [
                    'max_qty' => $bulkThreshold - 1,
                    'unit_price' => $vendor->unit_price,
                    'setup_fee' => 0,
                    'note' => 'Standard batch price',
                ]
            );

            $vendor->pricingTiers()->updateOrCreate(
                ['print_method_id' => null, 'min_qty' => $bulkThreshold],
                [
                    'max_qty' => null,
                    'unit_price' => (int) round($vendor->unit_price * (1 - $bulkDiscount)),
                    'setup_fee' => 0,
                    'note' => 'Bulk discount (' . (int) round($bulkDiscount * 100) . '% off)',
                ]
            );

            foreach ($reviews as $review) {
                $vendor->reviews()->updateOrCreate(
                    ['author_name' => $review['author_name']],
                    [
                        'stars' => $review['stars'],
                        'quote' => $review['quote'],
                        'is_featured' => true,
                    ]
                );
            }
        }
    }
}