<?php

declare(strict_types=1);

namespace App\Services;

use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExportService
{
    public static function toPdf(string $html, string $filename, bool $download = true): void
    {
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml(self::wrapHtml($html));
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        if ($download) {
            $dompdf->stream($filename, ['Attachment' => true]);
        } else {
            file_put_contents(
                dirname(__DIR__, 2) . '/public/uploads/reports/' . $filename,
                $dompdf->output()
            );
        }
        exit;
    }

    public static function toExcel(array $headers, array $rows, string $filename): void
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '1', $header);
            $sheet->getStyle($col . '1')->getFont()->setBold(true);
            $col++;
        }

        $rowNum = 2;
        foreach ($rows as $row) {
            $col = 'A';
            foreach ($row as $cell) {
                $sheet->setCellValue($col . $rowNum, $cell);
                $col++;
            }
            $rowNum++;
        }

        foreach (range('A', $sheet->getHighestColumn()) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public static function renderTable(array $headers, array $rows, string $title): string
    {
        $html = "<h2>{$title}</h2><p>Generated: " . date('Y-m-d H:i:s') . "</p>";
        $html .= '<table border="1" cellpadding="8" cellspacing="0" width="100%">';
        $html .= '<thead><tr>';
        foreach ($headers as $h) {
            $html .= '<th style="background:#1a5276;color:#fff;">' . htmlspecialchars($h) . '</th>';
        }
        $html .= '</tr></thead><tbody>';
        foreach ($rows as $row) {
            $html .= '<tr>';
            foreach ($row as $cell) {
                $html .= '<td>' . htmlspecialchars((string) $cell) . '</td>';
            }
            $html .= '</tr>';
        }
        $html .= '</tbody></table>';
        return $html;
    }

    private static function wrapHtml(string $content): string
    {
        return '<!DOCTYPE html><html><head><meta charset="UTF-8">
            <style>
                body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #333; }
                h1, h2 { color: #1a5276; }
                table { border-collapse: collapse; width: 100%; margin-top: 15px; }
                th { background: #1a5276; color: #fff; padding: 8px; text-align: left; }
                td { padding: 6px 8px; border: 1px solid #ddd; }
                tr:nth-child(even) { background: #f9f9f9; }
            </style></head><body>' . $content . '</body></html>';
    }
}
