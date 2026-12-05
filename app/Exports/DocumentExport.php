<?php

namespace App\Exports;

use App\Models\Document;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DocumentExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithCustomStartCell,
    WithTitle,
    WithColumnWidths,
    WithStyles,
    WithEvents
{
    protected ?string $year;
    protected ?string $categoryId;
    protected ?string $categoryName;
    protected int $rowNumber = 0;

    public function __construct($year = null, $categoryId = null, ?string $categoryName = null)
    {
        $this->year = $year !== null && $year !== '' ? (string) $year : null;
        $this->categoryId = $categoryId !== null && $categoryId !== '' ? (string) $categoryId : null;
        $this->categoryName = $categoryName;
    }

    public function collection(): Collection
    {
        $query = Document::with('category')->latest();

        if ($this->year !== null) {
            $query->where('year', $this->year);
        }

        if ($this->categoryId !== null) {
            $query->where('category_id', $this->categoryId);
        }

        return $query->get();
    }

    public function startCell(): string
    {
        return 'A5';
    }

    public function title(): string
    {
        return 'Laporan Dokumen';
    }

    public function headings(): array
    {
        return [
            'No.',
            'Nomor Dokumen',
            'Judul Dokumen',
            'Kategori',
            'Tanggal Dokumen',
            'Tahun',
            'Deskripsi',
        ];
    }

    /**
     * @param  Document  $document
     */
    public function map($document): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $document->document_number ?? '-',
            $document->title,
            $document->category->name ?? '-',
            $document->document_date
                ? Carbon::parse($document->document_date)->format('d-m-Y')
                : '-',
            $document->year ?? '-',
            $document->description ?? '-',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 7,
            'B' => 24,
            'C' => 38,
            'D' => 24,
            'E' => 18,
            'F' => 10,
            'G' => 40,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            5 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                    'size' => 10,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '0F2942'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event): void {
                $sheet = $event->sheet->getDelegate();

                $yearText = $this->year ?? 'Semua Tahun';
                $categoryText = $this->categoryName ?? 'Semua Kategori';
                $exportedAt = now()->timezone('Asia/Jakarta')->format('d-m-Y H:i') . ' WIB';

                // Judul & keterangan laporan (baris 1-3)
                $sheet->mergeCells('A1:G1');
                $sheet->setCellValue('A1', 'LAPORAN ARSIP DOKUMEN PERENCANAAN SIPADU');
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 13, 'color' => ['rgb' => '0F2942']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getRowDimension(1)->setRowHeight(24);

                $sheet->mergeCells('A2:G2');
                $sheet->setCellValue('A2', 'Dinas Kependudukan dan Pencatatan Sipil Kabupaten Subang - Bagian Perencanaan');
                $sheet->getStyle('A2')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => '334155']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getRowDimension(2)->setRowHeight(18);

                $sheet->mergeCells('A3:G3');
                $sheet->setCellValue('A3', "Filter: Tahun {$yearText} | Kategori: {$categoryText} | Dicetak: {$exportedAt}");
                $sheet->getStyle('A3')->applyFromArray([
                    'font' => ['size' => 9.5, 'color' => ['rgb' => '64748B']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getRowDimension(3)->setRowHeight(18);
                $sheet->getRowDimension(4)->setRowHeight(8);
                $sheet->getRowDimension(5)->setRowHeight(24);

                $lastRow = 5 + $this->rowNumber;

                if ($this->rowNumber === 0) {
                    $sheet->mergeCells('A6:G6');
                    $sheet->setCellValue('A6', 'Tidak ada dokumen yang sesuai dengan filter laporan.');
                    $sheet->getStyle('A6:G6')->applyFromArray([
                        'font' => ['italic' => true, 'color' => ['rgb' => '64748B']],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                    ]);
                    $sheet->getRowDimension(6)->setRowHeight(24);
                    $lastRow = 6;
                } else {
                    // Zebra striping untuk baris genap data
                    for ($row = 6; $row <= $lastRow; $row++) {
                        if ($row % 2 === 0) {
                            $sheet->getStyle("A{$row}:G{$row}")->getFill()
                                ->setFillType(Fill::FILL_SOLID)
                                ->getStartColor()->setRGB('F8FAFC');
                        }
                    }

                    // Alignment per kolom
                    $sheet->getStyle("A6:A{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("E6:F{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("B6:D{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                    $sheet->getStyle("G6:G{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                }

                // Border & wrap text seluruh area tabel (baris 5..lastRow)
                $sheet->getStyle("A5:G{$lastRow}")->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'CBD5E1'],
                        ],
                    ],
                    'alignment' => [
                        'vertical' => Alignment::VERTICAL_CENTER,
                        'wrapText' => true,
                    ],
                ]);

                $sheet->freezePane('A6');
            },
        ];
    }
}
