<?php

namespace App\Exports;

use App\Models\Order;
use App\Models\OrderItem;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class SalesReportExport implements FromCollection, WithHeadings, WithStyles, WithTitle, ShouldAutoSize
{
    protected $startDate;
    protected $endDate;
    protected $summary;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->calculateSummary();
    }

    protected function calculateSummary()
    {
        $totalOrders = Order::whereBetween('order_date', [$this->startDate, $this->endDate])->count();
        $totalRevenue = Order::whereBetween('order_date', [$this->startDate, $this->endDate])->sum('total_amount');
        
        $topProducts = OrderItem::select('product_id', \DB::raw('SUM(quantity) as total_quantity'))
            ->whereHas('order', function($query) {
                $query->whereBetween('order_date', [$this->startDate, $this->endDate]);
            })
            ->groupBy('product_id')
            ->orderBy('total_quantity', 'desc')
            ->limit(3)
            ->with('product')
            ->get();

        $averageOrderValue = Order::whereBetween('order_date', [$this->startDate, $this->endDate])
            ->avg('total_amount') ?? 0;

        $this->summary = [
            'totalOrders' => $totalOrders,
            'totalRevenue' => $totalRevenue,
            'topProducts' => $topProducts,
            'averageOrderValue' => $averageOrderValue
        ];
    }

    public function collection()
    {
        $data = collect([]);

        // Add summary section
        $data->push(['SALES PERFORMANCE REPORT']);
        $data->push(['Period: ' . $this->startDate . ' to ' . $this->endDate]);
        $data->push(['']);
        $data->push(['SUMMARY']);
        $data->push(['Total Orders', $this->summary['totalOrders']]);
        $data->push(['Total Revenue', '$' . number_format($this->summary['totalRevenue'], 2)]);
        $data->push(['Average Order Value', '$' . number_format($this->summary['averageOrderValue'], 2)]);
        $data->push(['']);
        $data->push(['TOP 3 BEST-SELLING PRODUCTS']);
        
        foreach ($this->summary['topProducts'] as $index => $item) {
            $data->push([
                ($index + 1) . '. ' . $item->product->name,
                'Quantity: ' . $item->total_quantity
            ]);
        }
        
        $data->push(['']);
        $data->push(['']);

        // Add detailed table
        $orders = Order::with(['customer', 'orderItems.product.category'])
            ->whereBetween('order_date', [$this->startDate, $this->endDate])
            ->orderBy('order_date', 'desc')
            ->get();

        foreach ($orders as $order) {
            foreach ($order->orderItems as $item) {
                $subtotal = $item->quantity * $item->unit_price;
                $data->push([
                    $order->order_date->format('Y-m-d'),
                    $order->customer->name,
                    $order->customer->state,
                    $item->product->category->name,
                    $item->product->name,
                    $item->quantity,
                    '$' . number_format($item->unit_price, 2),
                    '$' . number_format($subtotal, 2)
                ]);
            }
        }

        return $data;
    }

    public function headings(): array
    {
        // Calculate the row where detailed table starts
        $summaryRows = 11 + count($this->summary['topProducts']);
        
        // Return headings for detailed table only
        return [];
    }

    public function styles(Worksheet $sheet)
    {
        $summaryRows = 11 + count($this->summary['topProducts']);
        
        // Style title
        $sheet->mergeCells('A1:H1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');
        
        // Style period
        $sheet->mergeCells('A2:H2');
        $sheet->getStyle('A2')->getAlignment()->setHorizontal('center');
        
        // Style summary section
        $sheet->getStyle('A4')->getFont()->setBold(true);
        $sheet->getStyle('A5:B7')->getFont()->setBold(false);
        $sheet->getStyle('A5:A7')->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('E7E6E6');
        
        // Style top products section
        $sheet->getStyle('A9')->getFont()->setBold(true);
        
        // Add detailed table header
        $headerRow = $summaryRows + 1;
        $sheet->insertNewRowBefore($headerRow, 1);
        $sheet->setCellValue('A' . $headerRow, 'Order Date');
        $sheet->setCellValue('B' . $headerRow, 'Customer');
        $sheet->setCellValue('C' . $headerRow, 'State');
        $sheet->setCellValue('D' . $headerRow, 'Category');
        $sheet->setCellValue('E' . $headerRow, 'Product');
        $sheet->setCellValue('F' . $headerRow, 'Quantity');
        $sheet->setCellValue('G' . $headerRow, 'Unit Price');
        $sheet->setCellValue('H' . $headerRow, 'Subtotal');
        
        // Style header row
        $sheet->getStyle('A' . $headerRow . ':H' . $headerRow)
            ->getFont()->setBold(true);
        $sheet->getStyle('A' . $headerRow . ':H' . $headerRow)
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('4472C4');
        $sheet->getStyle('A' . $headerRow . ':H' . $headerRow)
            ->getFont()->getColor()->setRGB('FFFFFF');
        
        // Add borders to data
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle('A' . $headerRow . ':H' . $lastRow)
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);

        return [];
    }

    public function title(): string
    {
        return 'Sales Report';
    }
}