<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ForecastExport implements FromCollection, WithHeadings
{
    public function __construct(
        private array $forecast
    ) {}

    public function collection(): Collection
    {
        $rows = [];

        foreach ($this->forecast as $date => $item) {
            $rows[] = [
                $date,
                round($item['main']['temp'], 1),
                $item['weather'][0]['description'],
                $item['main']['humidity'],
            ];
        }

        return collect($rows);
    }

    public function headings(): array
    {
        return [
            'Date',
            'Temperature (C)',
            'Weather',
            'Humidity (%)',
        ];
    }
}