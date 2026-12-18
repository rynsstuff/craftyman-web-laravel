<?php

namespace Database\Seeders;

use App\Models\ApparelColor;
use App\Models\ApparelStyle;
use App\Models\Design;
use App\Models\DesignFill;
use App\Models\DesignFont;
use App\Models\PrintMethod;
use Illuminate\Database\Seeder;

class DesignCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $styles = [
            ['code' => 'classic',  'name' => 'Classic Heavyweight', 'price' => 102400, 'model' => 'Heavyweight Crew'],
            ['code' => 'vintage',  'name' => 'Vintage Washed',      'price' => 129600, 'model' => 'Vintage Crew'],
            ['code' => 'triblend', 'name' => 'Tri-Blend Athletic',  'price' => 116000, 'model' => 'Athletic Crew'],
            ['code' => 'organic',  'name' => 'Organic Cotton Raw',  'price' => 152000, 'model' => 'Organic Crew'],
        ];

        foreach ($styles as $style) {
            ApparelStyle::updateOrCreate(['code' => $style['code']], $style + ['is_active' => true]);
        }

        $colors = [
            ['name' => 'Optic White',   'hex' => '#ffffff'],
            ['name' => 'Midnight Navy', 'hex' => '#1e2a47'],
            ['name' => 'Heather Gray',  'hex' => '#c3ccd6'],
            ['name' => 'Forest',        'hex' => '#3f4a3c'],
            ['name' => 'Teal',          'hex' => '#5aab96'],
            ['name' => 'Amber',         'hex' => '#e0a458'],
        ];

        foreach ($colors as $color) {
            ApparelColor::updateOrCreate(['name' => $color['name']], ['hex' => $color['hex'], 'is_active' => true]);
        }

        $methods = [
            ['code' => 'DTG',    'name' => 'Direct-to-Garment (DTG)', 'adder' => 96000, 'note' => "Direct-to-garment \u{2022} full color"],
            ['code' => 'Screen', 'name' => 'Screen Print',            'adder' => 80800, 'note' => "Screen print \u{2022} 2 spot colors"],
            ['code' => 'DTF',    'name' => 'Direct-to-Film (DTF)',    'adder' => 89600, 'note' => "Direct-to-film \u{2022} full color"],
        ];

        foreach ($methods as $method) {
            PrintMethod::updateOrCreate(['code' => $method['code']], $method + ['is_active' => true]);
        }

        foreach (['Syne', 'Inter', 'Playfair Display', 'Space Grotesk'] as $font) {
            DesignFont::updateOrCreate(['name' => $font], ['is_active' => true]);
        }

        foreach (['#0F1B33', '#5aab96', '#ffffff', '#c0453a'] as $hex) {
            DesignFill::updateOrCreate(['hex' => $hex], ['is_active' => true]);
        }

        $classicStyle = ApparelStyle::where('code', 'classic')->first();
        $opticWhite = ApparelColor::where('name', 'Optic White')->first();
        $screenMethod = PrintMethod::where('code', 'Screen')->first();

        Design::updateOrCreate(
            ['code' => 'ART-09412'],
            [
                'name' => 'Coastal Run Club 1994',
                'apparel_style_id' => $classicStyle?->id,
                'apparel_color_id' => $opticWhite?->id,
                'print_method_id' => $screenMethod?->id,
                'quantity' => 25,
                'fabric' => 'Heavyweight 215 GSM (Combed Cotton)',
                'text' => 'COASTAL RUN CLUB',
                'font' => 'Syne',
                'fill' => '#0F1B33',
                'size' => 42,
                'arch' => 14,
                'art_x' => 0,
                'art_y' => 0,
                'art_scale' => 100,
            ]
        );
    }
}
