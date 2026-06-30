<?php

namespace App\Exports;

use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class BriefPriceExcel implements 
    FromArray,
    WithColumnWidths,
    WithDrawings,
    WithStyles,
    WithEvents,
    WithCustomStartCell
{

    private array $price = [];
    private const TOP_PADDING_ROWS = 11;
    private const KNOWN_HEADINGS = ['Код', 'Наименование товара', 'Цена BYN', 'Бренд'];

    /**
     * @param array $price
     */
    public function __construct(array $price)
    {
        $this->price = $price;
    }

    public function startCell(): string
    {
        // Надежно фиксируем точку старта записи данных в Excel.
        // Это предотвращает "схлопывание" пустых строк на больших объёмах.
        return 'A' . (self::TOP_PADDING_ROWS + 1);
    }

    public function array(): array
    {
        if (empty($this->price)) {
            $headings = self::KNOWN_HEADINGS;

            $noDataRow = [
                'Код' => '',
                'Наименование товара' => 'по выбранным группам товара нет в наличии',
                'Цена BYN' => '',
                'Бренд' => '',
            ];

            // Пустые строки сверху оставляем пустыми на листе за счет startCell().
            return [$headings, $noDataRow];
        }

        $firstRow = reset($this->price) ?: [];

        // Стабильный порядок колонок: берём порядок из первой строки, но только для известных заголовков.
        $headings = [];
        $seen = [];
        foreach (array_keys($firstRow) as $key) {
            if (in_array($key, self::KNOWN_HEADINGS, true) && !isset($seen[$key])) {
                $seen[$key] = true;
                $headings[] = $key;
            }
        }
        foreach (self::KNOWN_HEADINGS as $key) {
            if (!isset($seen[$key])) {
                $headings[] = $key;
            }
        }

        // Нормализуем строки под единый набор заголовков.
        $normalizedRows = array_map(function (array $row) use ($headings): array {
            $out = [];
            foreach ($headings as $heading) {
                $out[$heading] = $row[$heading] ?? '';
            }
            return $out;
        }, $this->price);

        return array_merge([$headings], $normalizedRows);
    }

    public function columnWidths(): array
    {
        return [
            'A' => 10,
            'B' => 15,
            'C' => 15,
            'D' => 15,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $headerRow = self::TOP_PADDING_ROWS + 1;
        $sheet->getStyle('A' . $headerRow . ':D' . $headerRow)->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 18,
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
            ],
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '8B0000']
            ]
        ]);

        /**
         * Apply styles to category header rows
         */
        $this->applyCategoryStyles($sheet);
    }

    /**
     * Apply styles to category header rows
     */
    private function applyCategoryStyles(Worksheet $sheet): void
    {
        $highestRow = $sheet->getHighestRow();

        for ($row = self::TOP_PADDING_ROWS + 2; $row <= $highestRow; $row++) {
            $cellValue = $sheet->getCell('A' . $row)->getValue();

            if ($cellValue === 'CATEGORY_HEADER') {
                /**
                 * Category name styles
                 */
                $sheet->getStyle('A' . $row . ':D' . $row)->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 16,
                        'color' => ['rgb' => 'FFFFFF'],
                    ],
                    'alignment' => [
                        // 'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical'   => Alignment::VERTICAL_CENTER,
                    ],
                    'fill' => [
                        'fillType'   => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '696969']
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => '000000'],
                        ],
                    ],
                ]);

                /**
                 * Unite cells for category name (from B to AB)
                 */
                $sheet->mergeCells('B' . $row . ':D' . $row);

                /**
                 * clear cell
                 */
                $sheet->setCellValue('A' . $row, '');
            }
        }
    }

    public function registerEvents(): array
    {
        $headerRow = self::TOP_PADDING_ROWS + 1;

        return [
            AfterSheet::class => function (AfterSheet $event) use ($headerRow) {
                $sheet = $event->sheet;
                $event->sheet->getRowDimension($headerRow)->setRowHeight(-1);
                $event->sheet->getStyle('C:D')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $event->sheet->getStyle('C:D')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
                $event->sheet->getStyle('A')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $event->sheet->getStyle('A')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
                
                $sheet->getRowDimension($headerRow)->setRowHeight(40);
                $sheet->getColumnDimension('B')->setAutoSize(true);
            }
        ];
    }

    public function name(?string $prepend = null): string
    {
        $prepend = $prepend ? sprintf('%s_', $prepend) : '';
        return sprintf('%sprice_from_%s.xlsx', $prepend, Carbon::now()->format('d.m.Y'));
    }

    public function drawings()
    {
        $drawing = new Drawing();
        $drawing->setName('Logo');
        $drawing->setDescription('Company logo');
        $drawing->setPath(public_path('assets/img/price_logo.png'));
        $drawing->setResizeProportional(false);
        $drawing->setHeight(200);
        $drawing->setWidth(650);
        $drawing->setCoordinates('B2');

        return [$drawing];
    }
}
