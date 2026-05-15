<?php

namespace App\Exports;

use App\Models\Order;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportExport
{
    protected $date;

    public function __construct($date)
    {
        $this->date = $date;
    }

    public function download()
    {
        $orders = Order::with(['customer', 'service'])
            ->whereDate('created_at', $this->date)
            ->latest()
            ->get();

        $totalPendapatan = $orders->sum('total_price');

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Title
        $sheet->setCellValue('A1', 'Laporan Harian - ' . \Carbon\Carbon::parse($this->date)->format('d/m/Y'));
        $sheet->mergeCells('A1:G1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14)->getColor()->setARGB('FF1F2937');
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getRowDimension('1')->setRowHeight(30);

        // Summary
        $sheet->setCellValue('A2', 'Total Pendapatan: Rp ' . number_format($totalPendapatan, 0, ',', '.'));
        $sheet->mergeCells('A2:G2');
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(11)->getColor()->setARGB('FF059669');
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Header row
        $headers = ['No. Antrian', 'Pelanggan', 'Kendaraan', 'Layanan', 'Status', 'Harga', 'Waktu'];
        $col = 'A';
        foreach ($headers as $i => $header) {
            $cell = $col . '4';
            $sheet->setCellValue($cell, $header);
            $sheet->getStyle($cell)->getFont()->setBold(true)->setSize(10)->getColor()->setARGB('FFFFFFFF');
            $sheet->getStyle($cell)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FF2563EB');
            $sheet->getStyle($cell)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($cell)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
            $col++;
        }
        $sheet->getRowDimension('4')->setRowHeight(25);

        // Data rows
        $rowNum = 5;
        foreach ($orders as $order) {
            $sheet->setCellValue('A' . $rowNum, $order->queue_number);
            $sheet->setCellValue('B' . $rowNum, $order->customer->name);
            $sheet->setCellValue('C' . $rowNum, $order->customer->vehicle_number . ' (' . ucfirst($order->customer->vehicle_type) . ')');
            $sheet->setCellValue('D' . $rowNum, $order->service->name);
            $sheet->setCellValue('E' . $rowNum, ucfirst($order->status));
            $sheet->setCellValue('F' . $rowNum, $order->total_price);
            $sheet->setCellValue('G' . $rowNum, $order->created_at->format('H:i'));

            // Style
            $sheet->getStyle('A' . $rowNum . ':G' . $rowNum)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

            // Alternating row colors
            if (($rowNum - 5) % 2 === 0) {
                $sheet->getStyle('A' . $rowNum . ':G' . $rowNum)->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setARGB('FFF0F4FF');
            }

            // Price format
            $sheet->getStyle('F' . $rowNum)->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle('F' . $rowNum)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

            $rowNum++;
        }

        // Total row
        $sheet->setCellValue('A' . $rowNum, 'TOTAL');
        $sheet->mergeCells('A' . $rowNum . ':E' . $rowNum);
        $sheet->setCellValue('F' . $rowNum, $totalPendapatan);
        $sheet->getStyle('A' . $rowNum . ':G' . $rowNum)->getFont()->setBold(true);
        $sheet->getStyle('A' . $rowNum . ':G' . $rowNum)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getStyle('F' . $rowNum)->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle('A' . $rowNum)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

        // Column widths
        $sheet->getColumnDimension('A')->setWidth(12);
        $sheet->getColumnDimension('B')->setWidth(25);
        $sheet->getColumnDimension('C')->setWidth(25);
        $sheet->getColumnDimension('D')->setWidth(25);
        $sheet->getColumnDimension('E')->setWidth(15);
        $sheet->getColumnDimension('F')->setWidth(15);
        $sheet->getColumnDimension('G')->setWidth(10);

        // Response
        $writer = new Xlsx($spreadsheet);
        $filename = 'laporan-harian-' . $this->date . '.xlsx';

        return new StreamedResponse(function () use ($writer) {
            $writer->save('php://output');
        }, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}
