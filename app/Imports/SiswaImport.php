<?php

namespace App\Imports;

use App\Models\Siswa;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class SiswaImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows
{
    public function model(array $row)
    {
        return new Siswa([
            'nis' => $row['nis'],
            'nisn' => $row['nisn'] ?? null,
            'nama' => $row['nama'],
            'jenis_kelamin' => strtoupper($row['jenis_kelamin'] ?? 'L'),
            'kelas' => $row['kelas'],
            'tempat_lahir' => $row['tempat_lahir'] ?? null,
            'tanggal_lahir' => isset($row['tanggal_lahir']) ? $this->parseDate($row['tanggal_lahir']) : null,
            'alamat' => $row['alamat'] ?? null,
            'tahun_ajaran' => $row['tahun_ajaran'] ?? '2025/2026',
        ]);
    }

    public function rules(): array
    {
        return [
            'nis' => 'required|unique:siswas,nis',
            'nama' => 'required',
            'jenis_kelamin' => 'required|in:L,P,l,p',
            'kelas' => 'required',
        ];
    }

    private function parseDate($value): ?string
    {
        if (empty($value)) return null;

        // Handle Excel numeric date
        if (is_numeric($value)) {
            return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject((int) $value)->format('Y-m-d');
        }

        // Try common formats
        foreach (['Y-m-d', 'd/m/Y', 'd-m-Y', 'm/d/Y'] as $format) {
            $date = \DateTime::createFromFormat($format, $value);
            if ($date !== false) {
                return $date->format('Y-m-d');
            }
        }

        return null;
    }
}
