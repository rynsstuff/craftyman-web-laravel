<?php

namespace App\Services;

use App\Support\DummyData;

class DesignDraft{
    public function current(): array{
        $builder = DummyData::builder();
        $draft = session('design_draft', []);

        $style = collect($builder['styles'])->firstWhere('id', $draft['style'] ?? null)
            ?? $builder['styles'][0];
        $color = collect($builder['colors'])->firstWhere('name', $draft['color'] ?? null)
            ?? $builder['colors'][0];

        return [
            'style'  => $style,
            'color'  => $color,
            'method' => $draft['method'] ?? 'Screen',
            'text'   => $draft ? ($draft['text'] ?? '') : 'COASTAL RUN CLUB',
            'font' => in_array($draft['font'] ?? null, $builder['fonts'], true) ? $draft['font'] : 'Syne',
            'fill' => preg_match('/^#[0-9a-fA-F]{6}$/', $draft['fill'] ?? '') ? strtoupper($draft['fill']) : '#0F1B33',
            'size'   => (int) ($draft['size'] ?? 42),
            'arch'   => (int) ($draft['arch'] ?? 14),
        ];
    }

    public function spec(): array{
        $design = $this->current();

        return array_merge(DummyData::spec(), [
            'color' => $design['color']['name'],
            'print' => $design['method'],
        ]);
    }
}