<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Events\AfterSheet;

class WargaExportWithoutChart implements
    FromCollection,
    WithHeadings,
    WithStyles,
    ShouldAutoSize,
    WithEvents,
    WithCustomStartCell,
    WithColumnFormatting
{
    protected $data;
    protected $totals;
    protected $rw;
    protected $rt;
    protected $namaKetuaRT;

    public function __construct($data, $jumlahLaki, $jumlahPerempuan, $jumlahKK, $rw, $rt, $namaKetuaRT)
    {
        $this->data = $data;
        $this->totals = [
            'laki'      => $jumlahLaki,
            'perempuan' => $jumlahPerempuan,
            'kk'        => $jumlahKK,
        ];
        $this->rw = $rw;
        $this->rt = $rt;
        $this->namaKetuaRT = $namaKetuaRT;
    }

    // Data utama yang akan ditampilkan
    public function collection()
    {
        return collect($this->data);
    }

    // Header tabel utama (akan tampil di baris 2)
    public function headings(): array {
        return [
            'NO',
            'DUSUN ID',
            'IDENTITAS RW ID',
            'IDENTITAS RT ID',
            'NAMA',
            'NIK',
            'STATUS KTP ELEKTRONIK',
            'STATUS REKAM',
            'NOMOR KK',
            'HUBUNGAN KELUARGA',
            'JENIS KELAMIN',
            'AGAMA',
            'KEPENDUDUKAN',
            'STATUS DASAR',
            'NO AKTA',
            'TEMPAT LAHIR',
            'TANGGAL LAHIR',
            'WAKTU LAHIR',
            'TEMPAT DILAHIRKAN',
            'JENIS KELAHIRAN',
            'ANAK KE',
            'PENOLONG KELAHIRAN',
            'BERAT LAHIR',
            'PANJANG LAHIR',
            'PENDIDIKAN',
            'PENDIDIKAN DITEMPUH',
            'PEKERJAAN',
            'KEWARGANEGARAAN',
            'NO PASPOR',
            'TANGGAL PASPOR',
            'NO KITAP KITAS',
            'NIK AYAH',
            'NAMA AYAH KANDUNG',
            'NIK IBU',
            'NAMA IBU KANDUNG',
            'NO TELEPON',
            'ALAMAT SEBELUMNYA',
            'ALAMAT SEKARANG',
            'STATUS',
            'NO AKTA PERKAWINAN',
            'TANGGAL PERKAWINAN',
            'AKTA PERCERAIAN',
            'TANGGAL PERCERAIAN',
            'GOL DARAH',
            'RIWAYAT CACAT',
            'RIWAYAT PENYAKIT',
            'AKSEPTOR KB',
            'JENIS BANSOS',
        ];
    }

    // Mulai data dari sel A2 karena baris 1 digunakan untuk header kustom
    public function startCell(): string
    {
        return 'A2';
    }

    public function styles(Worksheet $sheet)
    {
        // Header kustom (Baris 1) hanya untuk data utama (A1:AV1)
        $sheet->mergeCells('A1:AV1');

        // Jika data yang diexport merupakan semua data, tampilkan header "SEMUA DATA WARGA DESA CIKEDOKAN"
        // Jika tidak, tampilkan info RW, RT, dan NAMA KETUA RT
        $headerText = ($this->rw == 'SEMUA_RW' && $this->rt == 'SEMUA_RT')
            ? "SEMUA DATA WARGA DESA CIKEDOKAN"
            : "RW: {$this->rw} | RT: {$this->rt} | NAMA KETUA RT: " . strtoupper($this->namaKetuaRT);

        $sheet->setCellValue('A1', $headerText);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        // Header tabel utama (Baris 2) - sesuaikan range ke A2:AV2
        $headerRange = 'A2:AV2';
        $sheet->getStyle($headerRange)->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle($headerRange)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle($headerRange)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFDCE6F1');

        // Border untuk tabel utama (dari A2 sampai AV{lastRow})
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle("A2:AV{$lastRow}")
            ->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        'color' => ['argb' => 'FF000000'],
                    ],
                ],
            ]);

        // Set tinggi baris header utama agar lebih rapi (Baris 2)
        $sheet->getRowDimension(2)->setRowHeight(25);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                // Freeze pane agar data utama tetap terlihat (data utama mulai dari A3)
                $sheet->freezePane('A3');

                /*
                 * Tabel Total ditempatkan di sebelah data utama.
                 * Data utama berakhir di kolom AV, beri jarak kolom AW,
                 * lalu tabel total ditempatkan di kolom AX dan AY.
                 *
                 * Tabel total diletakkan di baris 1 s/d 5.
                 */
                $startRow = 1;
                // Header Tabel Total
                $sheet->setCellValue("AX{$startRow}", 'KETERANGAN');
                $sheet->setCellValue("AY{$startRow}", 'TOTAL');

                // Data Tabel Total
                $sheet->setCellValue("AX" . ($startRow + 1), 'TOTAL LAKI-LAKI');
                $sheet->setCellValue("AY" . ($startRow + 1), $this->totals['laki']);

                $sheet->setCellValue("AX" . ($startRow + 2), 'TOTAL PEREMPUAN');
                $sheet->setCellValue("AY" . ($startRow + 2), $this->totals['perempuan']);

                $sheet->setCellValue("AX" . ($startRow + 3), 'TOTAL KK');
                $sheet->setCellValue("AY" . ($startRow + 3), $this->totals['kk']);

                // Baris baru untuk TOTAL WARGA (laki + perempuan)
                $sheet->setCellValue("AX" . ($startRow + 4), 'TOTAL WARGA');
                $totalWarga = $this->totals['laki'] + $this->totals['perempuan'];
                $sheet->setCellValue("AY" . ($startRow + 4), $totalWarga);

                // Styling Header Tabel Total (baris 1)
                $sheet->getStyle("AX{$startRow}:AY{$startRow}")
                    ->getFont()->setBold(true)->setSize(12);
                $sheet->getStyle("AX{$startRow}:AY{$startRow}")
                    ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("AX{$startRow}:AY{$startRow}")
                    ->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setARGB('FFBDD7EE');

                // Border untuk Tabel Total (dari baris 1 sampai baris 5, kolom AX dan AY)
                $sheet->getStyle("AX{$startRow}:AY" . ($startRow + 4))
                    ->applyFromArray([
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                                'color' => ['argb' => 'FF000000'],
                            ],
                        ],
                    ]);

                // Center alignment untuk kolom AY (nilai tabel total)
                $sheet->getStyle("AY{$startRow}:AY" . ($startRow + 4))
                    ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

                // Atur alignment data utama agar rata kiri (baris 3 hingga baris terakhir)
                $lastDataRow = $sheet->getHighestRow();
                $sheet->getStyle("A3:AV{$lastDataRow}")
                    ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
            },
        ];
    }

    // Tambahkan method columnFormats() di sini untuk mengatur format kolom
    public function columnFormats(): array
    {
        return [
            // Sesuaikan huruf kolom dengan urutan field di export kamu
            'F' => NumberFormat::FORMAT_TEXT,  // Misalnya kolom NIK berada di kolom F
            'I' => NumberFormat::FORMAT_TEXT,  // Misalnya kolom NOMOR KK berada di kolom I
            'AD' => NumberFormat::FORMAT_TEXT, // Misalnya kolom NIK AYAH berada di kolom AD
            'AF' => NumberFormat::FORMAT_TEXT, // Misalnya kolom NIK IBU berada di kolom AF
        ];
    }
}