<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Carbon\Carbon;
use App\Exports\SalesReportExport;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));

        // Summary Queries (separate queries as per requirement)
        
        // 1. Total number of orders
        $totalOrders = Order::whereBetween('order_date', [$startDate, $endDate])->count();

        // 2. Total revenue
        $totalRevenue = Order::whereBetween('order_date', [$startDate, $endDate])->sum('total_amount');

        // 3. Top 3 best-selling products
        $topProducts = OrderItem::select('product_id', \DB::raw('SUM(quantity) as total_quantity'))
            ->whereHas('order', function($query) use ($startDate, $endDate) {
                $query->whereBetween('order_date', [$startDate, $endDate]);
            })
            ->groupBy('product_id')
            ->orderBy('total_quantity', 'desc')
            ->limit(3)
            ->with('product')
            ->get();

        // 4. Average order value
        $averageOrderValue = Order::whereBetween('order_date', [$startDate, $endDate])
            ->avg('total_amount');

        // Detailed table with optimized query (no N+1)
        $orders = Order::with(['customer', 'orderItems.product.category'])
            ->whereBetween('order_date', [$startDate, $endDate])
            ->orderBy('order_date', 'desc')
            ->get();

        return view('report', compact(
            'totalOrders',
            'totalRevenue',
            'topProducts',
            'averageOrderValue',
            'orders',
            'startDate',
            'endDate'
        ));
    }

    public function export(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));

        return Excel::download(
            new SalesReportExport($startDate, $endDate),
            'sales_report_' . date('Y-m-d') . '.xlsx'
        );
    }
}