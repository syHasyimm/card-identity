<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

class SiswaTemplateExport implements WithHeadings, WithStyles, WithColumnWidths, WithEvents
{
    public function headings(): array
    {
        return [
            'nis',
            'nisn',
            'nama',
            'jenis_kelamin',
            'kelas',
            'tempat_lahir',
            'tanggal_lahir',
            'alamat',
            'tahun_ajaran',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 18,  // nis
            'B' => 18,  // nisn
            'C' => 30,  // nama
            'D' => 18,  // jenis_kelamin
            'E' => 15,  // kelas
            'F' => 20,  // tempat_lahir
            'G' => 18,  // tanggal_lahir
            'H' => 35,  // alamat
            'I' => 15,  // tahun_ajaran
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                    'size' => 11,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4F46E5'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '3730A3'],
                    ],
                ],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Set row height for header
                $sheet->getRowDimension(1)->setRowHeight(25);

                // Add example data row
                $exampleData = [
                    '1234567890',
                    '9876543210',
                    'Ahmad Rizki',
                    'L',
                    'X-IPA-1',
                    'Jakarta',
                    '2008-05-15',
                    'Jl. Merdeka No. 10, Jakarta',
                    '2025/2026',
                ];

                foreach ($exampleData as $colIndex => $value) {
                    $col = chr(65 + $colIndex); // A, B, C, ...
                    $sheet->setCellValue("{$col}2", $value);
                }

                // Style the example row
                $sheet->getStyle('A2:I2')->applyFromArray([
                    'font' => [
                        'italic' => true,
                        'color' => ['rgb' => '9CA3AF'],
                        'size' => 10,
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'F9FAFB'],
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'E5E7EB'],
                        ],
                    ],
                ]);

                // Add data validation for jenis_kelamin (D3:D1000)
                $validation = $sheet->getCell('D3')->getDataValidation();
                $validation->setType(DataValidation::TYPE_LIST);
                $validation->setErrorStyle(DataValidation::STYLE_STOP);
                $validation->setAllowBlank(false);
                $validation->setShowDropDown(true);
                $validation->setFormula1('"L,P"');
                $validation->setErrorTitle('Input Error');
                $validation->setError('Jenis kelamin harus L (Laki-laki) atau P (Perempuan)');
                $validation->setPromptTitle('Jenis Kelamin');
                $validation->setPrompt('Pilih L untuk Laki-laki atau P untuk Perempuan');
                $validation->setShowInputMessage(true);
                $validation->setShowErrorMessage(true);

                // Clone the validation to rows 3-1000
                for ($row = 4; $row <= 100; $row++) {
                    $sheet->getCell("D{$row}")->setDataValidation(clone $validation);
                }

                // Add instructions sheet comment via row 3
                $sheet->getComment('A2')->getText()->createTextRun('Contoh data — hapus baris ini sebelum import');

                // Freeze the header row
                $sheet->freezePane('A2');
            },
        ];
    }
}
