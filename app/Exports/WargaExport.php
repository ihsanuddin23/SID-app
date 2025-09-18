<?php

namespace App\Exports;

use App\Models\Warga;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithCharts;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Chart\Chart;
use PhpOffice\PhpSpreadsheet\Chart\DataSeries;
use PhpOffice\PhpSpreadsheet\Chart\DataSeriesValues;
use PhpOffice\PhpSpreadsheet\Chart\PlotArea;
use PhpOffice\PhpSpreadsheet\Chart\Legend;
use PhpOffice\PhpSpreadsheet\Chart\Title as ChartTitle;

class WargaExport implements FromCollection, WithHeadings, WithStyles, WithMapping, WithCharts, WithEvents, WithTitle
{

    public function collection()
    {
        return Warga::with(['dusun', 'identitasRt', 'identitasRw'])->get();
    }

    public function title(): string
    {
        return 'Sheet1';
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama',
            'NIK',
            'Nomor KK',
            'Jenis Kelamin',
            'Status Perkawinan',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Pekerjaan',
            'Status Dalam Keluarga',
            'No Telepon',
            'Nama Ibu Kandung',
            'Nama Ayah Kandung',
            'Agama',
            'Pendidikan',
            'Gol Darah',
            'Alamat',
            'Dusun',
            'RT',
            'RW',
            'Kelurahan',
            'Kecamatan',
            'Kewarganegaraan',
            'Kependudukan',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $lastRow = $sheet->getHighestRow();
        $lastColumn = 'X'; // Kolom A sampai X

        // Header: background biru, teks putih, bold, center
        $sheet->getStyle("A1:{$lastColumn}1")->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => [
                'fillType'   => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '0000FF'],
            ],
            'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
        ]);

        // Border untuk seluruh data utama
        $sheet->getStyle("A1:{$lastColumn}{$lastRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color'       => ['rgb' => '000000'],
                ],
            ],
        ]);

        return [];
    }

    public function map($warga): array
    {
        return [
            strtoupper($warga->id),
            strtoupper($warga->nama),
            "'" . strtoupper($warga->nik),           // NIK sebagai teks
            "'" . strtoupper($warga->nomor_kk),        // Nomor KK sebagai teks
            strtoupper($warga->jenis_kelamin),
            strtoupper($warga->status),
            strtoupper($warga->tempat_lahir),
            strtoupper($warga->tanggal_lahir),
            strtoupper($warga->pekerjaan),
            strtoupper($warga->status_dalam_keluarga),
            strtoupper($warga->no_telepon),
            strtoupper($warga->nama_ibu_kandung),
            strtoupper($warga->nama_ayah_kandung),
            strtoupper($warga->agama),
            strtoupper($warga->pendidikan),
            strtoupper($warga->gol_darah),
            strtoupper($warga->alamat),
            strtoupper(optional($warga->dusun)->no_dusun),
            strtoupper(optional($warga->identitasRt)->nomor_rt),
            strtoupper(optional($warga->identitasRw)->nomor_rw),
            strtoupper($warga->kelurahan),
            strtoupper($warga->kecamatan),
            strtoupper($warga->kewarganegaraan),
            strtoupper($warga->kependudukan),
        ];
    }


    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Auto-size kolom A sampai Z
                foreach (range('A', 'Z') as $col) {
                    $sheet->getColumnDimension($col)->setAutoSize(true);
                }

                // Pastikan kolom C (NIK) dan D (Nomor KK) diformat sebagai teks
                $sheet->getStyle('C:C')->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
                $sheet->getStyle('D:D')->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);

                // --- Summary untuk Gender ---
                $maleCount = Warga::where('jenis_kelamin', 'Laki-laki')->count();
                $femaleCount = Warga::where('jenis_kelamin', 'Perempuan')->count();
                $totalGender = $maleCount + $femaleCount;
                $malePercentage = $totalGender > 0 ? round(($maleCount / $totalGender) * 100, 2) : 0;
                $femalePercentage = $totalGender > 0 ? round(($femaleCount / $totalGender) * 100, 2) : 0;

                $sheet->setCellValue('Y1', 'Gender');
                $sheet->setCellValue('Z1', 'Count');
                $sheet->setCellValue('Y2', "Laki-laki ({$malePercentage}%)");
                $sheet->setCellValue('Z2', $maleCount);
                $sheet->setCellValue('Y3', "Perempuan ({$femalePercentage}%)");
                $sheet->setCellValue('Z3', $femaleCount);

                $sheet->getStyle('Y1:Z1')->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => [
                        'fillType'   => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '0000FF'],
                    ],
                    'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
                    'borders'   => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color'       => ['rgb' => '000000'],
                        ],
                    ],
                ]);
                $sheet->getStyle('Y2:Z3')->applyFromArray([
                    'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
                    'borders'   => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color'       => ['rgb' => '000000'],
                        ],
                    ],
                ]);

                // --- Summary Total Warga & KK ---
                $totalWarga = Warga::count();
                $totalKK = Warga::whereNotNull('nomor_kk')->get()->pluck('nomor_kk')->unique()->count();

                $sheet->setCellValue('Y5', 'Jumlah Warga');
                $sheet->setCellValue('Z5', $totalWarga);
                $sheet->setCellValue('Y6', 'Jumlah KK');
                $sheet->setCellValue('Z6', $totalKK);

                $sheet->getStyle('Y5:Z6')->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => '000000']],
                    'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
                    'borders'   => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color'       => ['rgb' => '000000'],
                        ],
                    ],
                ]);
            },
        ];
    }

    public function charts(): array
    {
        $dataSeriesLabels = [
            new DataSeriesValues('String', "'Sheet1'!\$Z\$1", null, 1),
        ];
        $dataSeriesCategories = [
            new DataSeriesValues('String', "'Sheet1'!\$Y\$2:\$Y\$3", null, 2),
        ];
        $dataSeriesValues = [
            new DataSeriesValues('Number', "'Sheet1'!\$Z\$2:\$Z\$3", null, 2),
        ];

        $series = new DataSeries(
            DataSeries::TYPE_PIECHART,
            null,
            range(0, count($dataSeriesValues) - 1),
            $dataSeriesLabels,
            $dataSeriesCategories,
            $dataSeriesValues
        );

        $plotArea = new PlotArea(null, [$series]);
        $legend = new Legend(Legend::POSITION_RIGHT, null, false);
        $chartTitle = new ChartTitle('Presentase Laki-laki dan Perempuan');

        $chart = new Chart(
            'gender_chart',
            $chartTitle,
            $legend,
            $plotArea,
            true,
            0,
            null,
            null
        );

        $chart->setTopLeftPosition('AA1');
        $chart->setBottomRightPosition('AE15');

        return [$chart];
    }
}
