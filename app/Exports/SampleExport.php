<?php 
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Support\Collection;

class SampleExport implements FromCollection
{
    public function collection()
    {
        return new Collection([
            ['Name', 'Email'],
            ['Taris', 'taris@example.com'],
        ]);
    }
}
