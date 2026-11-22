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
            'name' => 'Coaster Run Club 1994',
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
}