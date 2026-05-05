<?php

namespace App\Imports;

use App\Models\Asset;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Carbon\Carbon;

class AssetsImport implements ToModel, WithHeadingRow
{   
    public function model(array $row)
    {
        // Skip jika 'no_asset' kosong atau sudah ada di database
        if (empty($row['no_asset'])) {
            return null;
        }

        $existingAsset = Asset::where('no_asset', $row['no_asset'])->exists();
        if ($existingAsset) {
            return null; // Skip jika sudah ada
        }

        // Set default tanggal menjadi tanggal saat ini jika tidak ada tanggal di Excel
        $tanggal = isset($row['tanggal']) ? \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['tanggal'])->format('Y-m-d') : Carbon::now()->toDateString();

        return new Asset([
            'no_asset' => $row['no_asset'],
            'kode_sn' => $row['kode_sn'],
            'nama_barang' => $row['nama_barang'],
            'jenis' => $row['jenis'],
            'status' => $row['status'],
            'user' => $row['user'],
            'opu' => $row['opu'],
            'lokasi' => $row['lokasi'],
            'departemen' => $row['departemen'],
            'keterangan' => $row['keterangan'],
            'tanggal' => $tanggal,
            'created_by_user_id' => Auth::id(),
        ]);
    }

    public function batchSize(): int
    {
        return 1000;
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}
