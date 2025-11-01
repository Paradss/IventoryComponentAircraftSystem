<?php

namespace App\Exports;

use App\Models\ComponentOut;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection; // Import FromCollection
use Maatwebsite\Excel\Concerns\WithHeadings; // Import WithHeadings
use Maatwebsite\Excel\Concerns\WithMapping; // Import WithMapping
use Maatwebsite\Excel\Concerns\ShouldAutoSize; // Import ShouldAutoSize

class MonthlyComponentExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $date;

    public function __construct(Carbon $date)
    {
        $this->date = $date;
    }

    public function collection()
    {
        return ComponentOut::whereMonth('created_at', $this->date->month)
            ->whereYear('created_at', $this->date->year)
            ->get();
    }

    public function map($row): array
    {
        static $i = 0;
        return [
            ++$i,
            $row->component,
            $row->part_number,
            $row->serial_number,
            $row->category,
            $row->status,
            $row->updated_at->format('d-m-Y'),
        ];
    }

    public function headings(): array
    {
        return [
            'No',
            'Component',
            'Part Number',
            'Serial Number',
            'Kategori',
            'Status',
            'Update Terakhir',
        ];
    }
}
