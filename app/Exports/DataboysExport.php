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
            $databoy->gender ?? '',
            $databoy->age ?? '',
            $databoy->working_email ?? '',
            (string) ($databoy->calling_phone_number ?? ''),
            (string) ($databoy->whatsapp_number ?? ''),
            $databoy->state_of_residence ?? '',
            $databoy->state?->name ?? '',
            $databoy->lga?->name ?? '',
            $databoy->ward?->name ?? '',
            $databoy->house_address ?? '',
            $databoy->browsing_network ?? '',
            (string) ($databoy->browsing_number ?? ''),
            $databoy->bank_name ?? '',
            (string) ($databoy->bank_code ?? ''),
            (string) ($databoy->account_number ?? ''),
            $databoy->bank_account_name ?? '',
            $databoy->employment_status ?? '',
            $databoy->availability ?? '',
            $databoy->passport_photograph_path ? url('storage/' . $databoy->passport_photograph_path) : '',
            $databoy->valid_id_card_path ? url('storage/' . $databoy->valid_id_card_path) : '',
            $databoy->highest_qualification_certificate_path ? url('storage/' . $databoy->highest_qualification_certificate_path) : '',
            $databoy->is_active ? 'Yes' : 'No',
            $role,
            optional($databoy->created_at)->format('Y-m-d H:i') ?? '',
        ];
    }

    public function headings(): array
    {
        return [
            'ID',
            'Full Name',
            'Gender',
            'Age',
            'Working Email',
            'Calling Phone Number',
            'WhatsApp Number',
            'State of Residence',
            'State',
            'LGA',
            'Ward',
            'House Address',
            'Browsing Network',
            'Browsing Number',
            'Bank Name',
            'Bank Code',
            'Account Number',
            'Bank Account Name',
            'Employment Status',
            'Availability',
            'Passport Photograph',
            'Valid ID Card',
            'Highest Qualification Certificate',
            'Active',
            'Role',
            'Registered At',
        ];
    }

    public function columnFormats(): array
    {
        // Preserve leading zeros on phone numbers, bank code, and account number.
        return [
            'F' => NumberFormat::FORMAT_TEXT,
            'G' => NumberFormat::FORMAT_TEXT,
            'N' => NumberFormat::FORMAT_TEXT,
            'P' => NumberFormat::FORMAT_TEXT,
            'Q' => NumberFormat::FORMAT_TEXT,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
