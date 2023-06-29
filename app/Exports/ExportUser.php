<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ExportUser implements FromCollection, WithHeadings ,WithStyles,WithMapping, WithTitle, ShouldAutoSize
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function  __construct($query)
    {
        $this->query = $query;
    }

    public function collection()
    {
        return $this->query;
    }

    public function map($row): array {
        $fields = [
            $row->full_name,
            $row->email_id,
            $row->mobile_number,
            date('d-m-Y', strtotime($row->date_of_birth)),
            $row->address,
            $row->bio,
            $row->achievements,
            $row->company_name,
            $row->gender,
            $row->short_description,
            $row->facebook,
            $row->whatsapp,
            $row->twitter,
            $row->linkedin,
            $row->instagram
        ];
        return $fields;
    }
    public function styles(Worksheet $sheet)
    {
        return [
        // Style the first row as bold text.
        1    => ['font' => ['bold' => true]],
        ];
    }

    public function headings(): array
    {
        return [
          'FullName',
          'Email',
          'Mobile Number',
          'Date of Birth',
          'Address',
          'Bio',
          'Achievements',
          'Company Name',
          'Gender',
          'Short Description',
          'facebook',
          'Whatsapp',
          'Twitter',
          'Linkedin',
          'Instagram'
        ];
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return 'User';
    }
}
