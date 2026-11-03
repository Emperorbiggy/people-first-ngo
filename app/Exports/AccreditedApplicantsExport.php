<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * The accredited list, as shown on /admin/accredited. Chunked off the query —
 * the page paginates, so the export must not pull every row in one go.
 */
class AccreditedApplicantsExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithChunkReading
{
    public function __construct(private $query) {}

    public function query()
    {
        return $this->query;
    }

    public function chunkSize(): int
    {
        return 500;
    }

    public function map($app): array
    {
        return [
            $app->full_name,
            $app->calling_phone_number,
            $app->lga->name ?? '—',
            $app->ward->name ?? '—',
            $app->databoy->full_name ?? '—',
            $app->accreditedBy->name ?? $app->accreditedByDataboy->full_name ?? '—',
            $app->accredited_by ? 'Admin' : ($app->accredited_by_databoy_id ? 'Databoy' : ''),
            optional($app->accredited_at)->format('Y-m-d H:i') ?? '',
        ];
    }

    public function headings(): array
    {
        return [
            'Name', 'Phone', 'LGA', 'Ward', 'Registered By',
            'Accredited By', 'Accreditor Type', 'Accredited On',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
