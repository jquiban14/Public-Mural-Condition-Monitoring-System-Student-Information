<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MuralInspectionExport implements FromCollection, WithHeadings, WithMapping
{
    protected Collection $inspections;

    public function __construct(Collection $inspections)
    {
        $this->inspections = $inspections;
    }

    // Return the filtered inspection records.
    // Enumerable is required by Laravel Excel's FromCollection interface.
    public function collection(): Enumerable
    {
        return $this->inspections;
    }

    // Excel column headings.
    public function headings(): array
    {
        return [
            'Mural Code',
            'Mural Name',
            'Site Type',
            'Inspection Date',
            'Condition',
            'Affected Area (%)',
            'Follow-up Priority',
        ];
    }

    // Map each inspection to its Excel row.
    public function map($inspection): array
    {
        return [
            $inspection->mural_code,
            $inspection->mural_name,
            $inspection->site_type,
            $inspection->inspection_date->format('M d, Y'),
            $inspection->condition,
            $inspection->affected_area_percent,
            $inspection->follow_up_priority,
        ];
    }
}
