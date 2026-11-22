<?php

namespace App\Support;

class DummyData{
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
                'unit_price' => 149000,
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
                'unit_price' => 204000,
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
                'unit_price' => 234000,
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
                'unit_price' => 247000,
                'setup' => 'Included',
                'shipping' => 'Boutique finishing',
                'turnaround_days' => 6,
            ],
        ];
    }
}