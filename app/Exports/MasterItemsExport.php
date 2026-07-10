<?php

namespace App\Exports;

use App\Models\MasterItem;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class MasterItemsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    /**
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query()
    {
        return MasterItem::query()
            ->with('categories')
            ->orderBy('id', 'desc');
    }

    /**
     * Define the headings for the Excel file
     */
    public function headings(): array
    {
        return [
            'No',
            'Kategori',
            'Nama Item',
            'Supplier',
            'Harga Beli',
            'Laba (%)',
            'Harga Jual',
        ];
    }

    /**
     * Map the data for each row
     */
    public function map($masterItem): array
    {
        static $no = 0;
        $no++;

        // Get categories and format them (comma-separated)
        $kategoris = $masterItem->categories
            ->pluck('nama')
            ->implode(', ');

        // Calculate selling price
        $harga_jual = $masterItem->harga_beli + ($masterItem->harga_beli * $masterItem->laba / 100);
        $harga_jual = round($harga_jual);

        return [
            $no,
            $kategoris ?: '-',
            $masterItem->nama,
            $masterItem->supplier,
            $masterItem->harga_beli,
            $masterItem->laba,
            $harga_jual,
        ];
    }
}
