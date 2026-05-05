<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Facades\DB;

class ExcelImport implements ToCollection
{
    /**
     * Import data into the asset table.
     *
     * @param Collection $collection
     * @return void
     */
    public function collection(Collection $collection)
    {
        foreach ($collection as $row) {
            if (is_array($row) && !empty($row)) {
                // Assuming the first row contains headers
                DB::table('asset')->insert([
                    'no_asset' => $row[0],
                    'kode_sn' => $row[1],
                    'nama_barang' => $row[2],
                    'jenis' => $row[3],
                    'status' => $row[4],
                    'user' => $row[5],
                    'opu' => $row[6],
                    'lokasi' => $row[7],
                    'departemen' => $row[8],
                    'tanggal' => $row[9],
                ]);
            }
        }
    }
}
