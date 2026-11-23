<?php

namespace App\Support;

class DummyData{
    public static function builder(): array
    {
        return [
            'project' => ['name' => 'Coastal Run Club 1994', 'version' => 'v1.4'],
            'quantity' => self::spec()['quantity'],
            'styles' => [
                ['id' => 'classic',  'name' => 'Classic Heavyweight', 'price' => 102400, 'model' => 'Heavyweight Crew'],
                ['id' => 'vintage',  'name' => 'Vintage Washed',      'price' => 129600, 'model' => 'Vintage Crew'],
                ['id' => 'triblend', 'name' => 'Tri-Blend Athletic',  'price' => 116000, 'model' => 'Athletic Crew'],
                ['id' => 'organic',  'name' => 'Organic Cotton Raw',  'price' => 152000, 'model' => 'Organic Crew'],
            ],
            'colors' => [
                ['hex' => '#ffffff', 'name' => 'Optic White'],
                ['hex' => '#1e2a47', 'name' => 'Midnight Navy'],
                ['hex' => '#c3ccd6', 'name' => 'Heather Gray'],
                ['hex' => '#3f4a3c', 'name' => 'Forest'],
                ['hex' => '#5aab96', 'name' => 'Teal'],
                ['hex' => '#e0a458', 'name' => 'Amber'],
            ],
            'methods' => [
                ['id' => 'DTG',    'adder' => 96000, 'note' => 'Direct-to-garment • full color'],
                ['id' => 'Screen', 'adder' => 80800, 'note' => 'Screen print • 2 spot colors'],
                ['id' => 'DTF',    'adder' => 89600, 'note' => 'Direct-to-film • full color'],
            ],
            'fonts' => ['Syne', 'Inter', 'Playfair Display', 'Space Grotesk'],
            'fills' => ['#0F1B33', '#5aab96', '#ffffff', '#c0453a'],
        ];
    }

    public static function spec(): array{
        return [
            'name' => 'Coastal Run Club 1994',
            'code' => 'ART-09412',
            'color' => 'Optic White',
            'quantity' => 25,
            'fabric' => 'Heavyweight 215 GSM (Combed Cotton)',
            'print' => '2 Spot Pantone Colors (Front Chest & Back)',
        ];
    }

    public static function vendors(): array{
        return [
            [
                'id' => 1,
                'name' => 'Midwest Screen Labs',
                'badge' => '98% Match',
                'city' => 'Chicago, IL',
                'rating' => 4.9,
                'reviews' => 142,
                'core_tech' => 'Auto Silk Screen • DTF',
                'stocks' => 'Combed Heavyweight • Terry',
                'min_order' => '20 pcs (Batch qualified)',
                'turnaround' => '5-7 business days',
                'reason' => 'Lowest setup fee for 2-spot color vector prints in small batches.',
                'unit_price' => 150400,
                'setup' => 'Included',
                'shipping' => 'Taxes & prep incl.',
                'turnaround_days' => 5,
            ],
            [
                'id' => 2,
                'name' => 'Pacific Coast Stitches',
                'badge' => 'Fastest Turnaround',
                'city' => 'Portland, OR',
                'rating' => 4.8,
                'reviews' => 89,
                'core_tech' => 'HD Direct-to-Garment • Plastisol',
                'stocks' => 'Organic Ringspun • Blends',
                'min_order' => '12 pcs',
                'turnaround' => '3-4 business days',
                'reason' => 'Express localized queue with seamless zero-rejection vector auto-separation. 48-hour rush capability',
                'unit_price' => 179200,
                'setup' => 'Included',
                'shipping' => 'Courier packaging incl.',
                'turnaround_days' => 3,
            ],
            [
                'id' => 3,
                'name' => 'Apex Apparel Works',
                'badge' => 'Eco-Friendly',
                'city' => 'Austin, TX',
                'rating' => 5.0,
                'reviews' => 64,
                'core_tech' => 'Water-Based Inks • DTG Pro',
                'stocks' => 'Combed Heavyweight • Terry',
                'min_order' => '20 pcs',
                'turnaround' => '7-9 business days',
                'reason' => 'OEKO-TEX certified non-toxic inks with vibrant wash durability on optic white tees. Zero PVC plastisols.',
                'unit_price' => 204800,
                'setup' => 'Included',
                'shipping' => 'Climate neutral',
                'turnaround_days' => 7,
            ],
            [
                'id' => 4,
                'name' => 'Heritage Press Co.',
                'badge' => 'Artistic Quality',
                'city' => 'Brooklyn, NY',
                'rating' => 4.7,
                'reviews' => 110,
                'core_tech' => 'Auto Silk Screen • DTF',
                'stocks' => 'Combed Heavyweight • Terry',
                'min_order' => '20 pcs (Batch qualified)',
                'turnaround' => '6-8 business days',
                'reason' => 'Hand-mixed custom PMS color matching tailored for lifestyle & boutique run club wear. Soft breathable hand-feel.',
                'unit_price' => 216000,
                'setup' => 'Included',
                'shipping' => 'Boutique finishing',
                'turnaround_days' => 6,
            ],
        ];
    }

    public static function vendorProfile(int $id): array{
        $profiles = [
            1 => [
                'tagline'      => 'Austin & Chicago hubs | Premier Commercial Apparel Decorator | Established 2017',
                'on_time'      => '99.4% On-time Fulfillment',
                'description'  => 'Specializing in industrial-precision textile printing, Midwest Screen Labs operates automated 12-head M&R screen printing carousels paired with calibrated Pantone PMS formula matching. From retail-grade water-based and discharge inks to ultra-crisp direct-to-film transfers, our ISO-compliant Chicago and Austin micro-factories combine high throughput with zero plastic waste packaging initiatives.',
                'methods'      => [
                    'Automated Silk Screen (Up to 8 spot colors)',
                    'Direct-to-Garment (Kornit Avalanche HD6)',
                    'High-Definition DTF Heat Transfers',
                    'Custom Woven Tags & Hem Loop Stitching',
                    'Individual Polybagging & UPC Labeling',
                ],
                'fabrics'      => [
                    'Heavyweight Ring-spun Cotton (6.5 oz+)',
                    '50/25/25 Tri-Blends',
                    'Carded Fleece & French Terry',
                    'Organic Duck Canvas Totes',
                    'Poly-Spandex Athletic Mesh',
                ],
                'fabric_note'  => 'Pre-shrunk treated fabrics guaranteed for washfastness under 50+ commercial laundry cycles',
                'throughput'   => '5,000 Garments / Day',
                'lead_time'    => '5 - 7 Business Days',
                'rush_note'    => 'Rush 48h dispatch available',
                'gallery_count' => 142,
                'gallery'      => [
                    ['stars' => 5, 'quote' => 'Color fidelity on our run of 150 tees was exact to Pantone PMS 289C. Zero ink cracking after multiple washes.', 'author' => 'Marcus L., North Coast Athletics'],
                    ['stars' => 5, 'quote' => 'Turnaround was faster than scheduled. Their individual polybagging made our launch fulfillment completely seamless.', 'author' => 'Sophia T., Studio Meridian'],
                    ['stars' => 5, 'quote' => 'Extremely knowledgeable team. Checked in regarding ink opacity before pressing our whole run.', 'author' => 'David K., Roam Coffee Collective'],
                ],
                'email'   => 'info@midwestscreenlabs.example.com',
                'phone'   => '(312) 555-0198',
                'address' => 'Chicago Facility: 1420 W Carroll Ave, Chicago, IL 60607',
                'website' => 'https://midwestscreenlabs.example.com',
            ],

            2 => [
                'tagline'      => 'Portland, OR (Pacific Northwest Hub) | Est. 2015 | MOQ: 12 pcs',
                'on_time'      => '99.8% On-time Fulfillment',
                'description'  => "Portland's leading on-demand apparel and embroidery lab. Pacific Coast Stitches pairs high-throughput Kornit Storm HD systems with automated vector auto-separation to provide rapid 3-4 day turnaround with no minimum penalties. Equipped with in-house Tajima computerized embroidery rails and proprietary low-cure plastisol tunnels designed specifically for modern technical streetwear.",
                'methods'      => [
                    'High-Definition DTG (Kornit Storm HD6)',
                    'Plastisol & Low-Cure Screen Printing',
                    'Precision Embroidery (Tajima 15-Needle)',
                    'Relabeling & Retail Finish Prep',
                ],
                'fabrics'      => [
                    'Organic Ringspun Combed Cotton (Grade A+)',
                    '50/25/25 Poly-Cotton-Rayon Tri-Blends',
                    'Heavyweight 400+ GSM French Terry & Fleece',
                    'Performance Bamboo & Recycled Blends',
                ],
                'fabric_note'  => 'Gentle cure temperature controls for delicate sustainable textiles and anti-migration blockers for tri-blends',
                'throughput'   => '3,200 pcs / day',
                'lead_time'    => '3 - 4 Business Days',
                'rush_note'    => '48-Hour Dispatch available (subject to blank stock)',
                'gallery_count' => 89,
                'gallery'      => [
                    ['stars' => 5, 'quote' => 'Turnaround was unreal — delivered in 3 business days for our pop-up tour. Crisp edges and rich color fidelity.', 'author' => 'Alex K., Sunset Athletic'],
                    ['stars' => 5, 'quote' => "Tightest stitch density we've seen on 400gsm fleece. No backing distortion even after a heavy enzyme wash.", 'author' => 'Marcus D., Cascadia Co.'],
                    ['stars' => 5, 'quote' => 'Vibrant colors with zero hand feel on tri-blend shirts. The navy and orange registration came out laser accurate.', 'author' => 'Elena R., Drift Run Club'],
                ],
                'email'   => 'hello@pacificcoaststitches.example.com',
                'phone'   => '(503) 555-0142',
                'address' => 'Manufacturing Lab: 820 SE Water Ave, Portland, OR 97214',
                'website' => 'https://pacificcoaststitches.example.com',
            ],

            3 => [
                'tagline'      => 'Austin, TX | Est. 2018 | 100% Solar-Powered Facility',
                'on_time'      => '99.7% On-time Fulfillment',
                'description'  => "Austin's premier eco-conscious textile atelier. Apex Apparel Works runs entirely on solar power, utilizing certified OEKO-TEX non-toxic water-based and Japanese discharge inks for breathable, ultra-soft hand feel prints that never crack or peel. Zero PVC plastisol, closed-loop water filtration, and compostable packaging standard on all runs.",
                'methods'      => [
                    'Water-Based Screen Inks (Permaprint Premium zero-VOC)',
                    'Japanese Matsui Discharge (Dyed-out pigment replacement)',
                    'Kornit DTG Pro Eco-Series (High-definition short runs)',
                    'Sustainable Finishing (100% recycled polybagging & wild seed-paper hangtags)',
                ],
                'fabrics'      => [
                    '100% GOTS Organic Cotton (Ring-spun combed, heavyweight)',
                    'Bamboo & Lyocell Blends (Ultra-soft drape)',
                    'Recycled Cotton & Poly (Upcycled pre-consumer textiles)',
                    'Heavy Hemp Canvas (Tote bags, structural utility aprons)',
                ],
                'fabric_note'  => 'Low-impact reactive dyes and certified zero-shrinkage pre-wash chemistry',
                'throughput'   => '2,500 Garments / Day',
                'lead_time'    => '7 - 9 Business Days',
                'rush_note'    => 'Climate-Neutral Ground shipping standard',
                'gallery_count' => 64,
                'gallery'      => [
                    ['stars' => 5, 'quote' => 'Zero stiff ink layer! It feels directly integrated into the organic cotton fabric fibers.', 'author' => 'Maya S., Greenleaf Collective'],
                    ['stars' => 5, 'quote' => 'Our community loved the compostable packaging and impossibly soft vintage hand feel.', 'author' => 'Liam V., Austin Trail Society'],
                    ['stars' => 5, 'quote' => 'Clean crisp lines on dark garments with zero toxic chemical smell or residue.', 'author' => 'Tara N., Horizon Roasters'],
                ],
                'email'   => 'orders@apexapparelworks.example.com',
                'phone'   => '(512) 555-0819',
                'address' => 'Austin Production Facility: 2100 E 7th St, Austin, TX 78702',
                'website' => 'https://apexapparelworks.example.com',
            ],

            4 => [
                'tagline'      => 'Brooklyn, NY | Established 2011 | Hand-Mixed Inks & Boutique Batching',
                'on_time'      => '98.9% On-time Fulfillment',
                'description'  => "Brooklyn's heritage apparel studio dedicated to vintage-grade garment aesthetics. Heritage Press Co. hand-mixes inks to exact Pantone PMS formulas, offering curated finishing options like woven loop tags and custom distressing for lifestyle and boutique brands.",
                'methods'      => [
                    'High-Mesh Silk Screen (Up to 6 Colors with 230–305 mesh count)',
                    'Plasticharge & Water-Based Discharge (Breathable ultra-soft retro handle)',
                    'Custom Woven Hem & Neck Loop Tags (In-house de-stitching & damask relabeling)',
                    'Garment Pigment Dyeing & Vintage Wash (Enzyme & stone distressing)',
                ],
                'fabrics'      => [
                    'Heavyweight Vintage 240+ GSM Cotton',
                    '100% French Terry Fleece',
                    'Ring-Spun Combed Cotton',
                    'Raw Duck & Natural Canvas',
                ],
                'fabric_note'  => 'Curated boutique batches hand-inspected for retail specialty and heritage lifestyle drops',
                'throughput'   => '1,800 pcs / day',
                'lead_time'    => '6 - 8 Business Days',
                'rush_note'    => 'Physical Press Proofs and strike-offs available',
                'gallery_count' => 110,
                'gallery'      => [
                    ['stars' => 5, 'quote' => 'The hand-mixed ink matched our vintage 1970s archive sample perfectly. Flawless gradient execution.', 'author' => 'Julian B., Greenwich Heritage Club'],
                    ['stars' => 5, 'quote' => 'Boutique retail quality right out of the box. Customers raved about the feel and the loop hem tags.', 'author' => 'Chloe M., Atelier Nueve'],
                    ['stars' => 5, 'quote' => 'Discharge print is completely unfeelable after one wash. True Brooklyn craftsman quality.', 'author' => 'Soren K., Red Hook Cycling'],
                ],
                'email'   => 'studio@heritagepressbk.example.com',
                'phone'   => '(718) 555-0391',
                'address' => 'Brooklyn Studio: 68 34th St, Bldg 6, Brooklyn, NY 11232',
                'website' => 'https://heritagepressbk.example.com',
            ],
        ];

        return $profiles[$id] ?? [];
    }
}