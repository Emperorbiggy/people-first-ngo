<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * The databoy register, streamed in chunks off the query so the full list
 * downloads cleanly without holding every row in memory.
 */
class DataboysExport implements FromQuery, WithHeadings, WithMapping, WithColumnFormatting, WithStyles, ShouldAutoSize, WithChunkReading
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

    public function map($databoy): array
    {
        $role = match ($databoy->role) {
            'accreditation_boy'         => 'Accreditation Boy',
            'apo_accreditation_officer' => 'APO Accreditation Officer',
            'po_checkin_officer'        => 'PO Check-In Officer',
            'databoy', null, ''         => 'Databoy',
            default                     => $databoy->role,
        };

        return [
            $databoy->id,
            $databoy->full_name,
            $databoy->login_email,
            $databoy->getRawOriginal('login_password_plain') ?? $databoy->login_password_plain ?? '',
            $role,
            $databoy->is_active ? 'Active' : 'Inactive',
            $databoy->gender ?? '',
            $databoy->age ?? '',
            $databoy->working_email ?? '',
            (string) ($databoy->calling_phone_number ?? ''),
            (string) ($databoy->whatsapp_number ?? ''),
            $databoy->browsing_network ?? '',
            (string) ($databoy->browsing_number ?? ''),
            $databoy->state?->name ?? $databoy->state_of_residence ?? '',
            $databoy->lga?->name ?? '',
            $databoy->ward?->name ?? '',
            $databoy->house_address ?? '',
            $databoy->bank_name ?? '',
            (string) ($databoy->account_number ?? ''),
            $databoy->bank_account_name ?? '',
            $databoy->employment_status ?? '',
            $databoy->availability ?? '',
            optional($databoy->created_at)->format('Y-m-d H:i') ?? '',
        ];
    }

    public function headings(): array
    {
        return [
            'ID',
            'Full Name',
            'Login Email',
            'Login Password',
            'Role',
            'Status',
            'Gender',
            'Age',
            'Working Email',
            'Calling Phone Number',
            'WhatsApp Number',
            'Browsing Network',
            'Browsing Number',
            'State',
            'LGA',
            'Ward',
            'House Address',
            'Bank Name',
            'Account Number',
            'Account Name',
            'Employment Status',
            'Availability',
            'Registered At',
        ];
    }

    public function columnFormats(): array
    {
        // Preserve leading zeros on phone and bank account columns.
        return [
            'J' => NumberFormat::FORMAT_TEXT,
            'K' => NumberFormat::FORMAT_TEXT,
            'M' => NumberFormat::FORMAT_TEXT,
            'S' => NumberFormat::FORMAT_TEXT,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
