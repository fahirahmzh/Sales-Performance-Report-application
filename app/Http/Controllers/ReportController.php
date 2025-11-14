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
        // Get filter parameters from request
        $startDate = $request->input('start_date', Carbon::now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));
        $search = $request->input('search', '');
        $perPage = $request->input('per_page', 10);

        // ========================================
        // SUMMARY QUERIES (Separate as per requirement)
        // ========================================
        
        // 1. Total number of orders
        $totalOrders = Order::whereBetween('order_date', [$startDate, $endDate])
            ->when($search, function($query) use ($search) {
                $query->where(function($q) use ($search) {
                    $q->whereHas('customer', function($customerQuery) use ($search) {
                        $customerQuery->where('name', 'like', "%{$search}%")
                                    ->orWhere('email', 'like', "%{$search}%")
                                    ->orWhere('state', 'like', "%{$search}%");
                    })
                    ->orWhereHas('orderItems.product', function($productQuery) use ($search) {
                        $productQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('orderItems.product.category', function($categoryQuery) use ($search) {
                        $categoryQuery->where('name', 'like', "%{$search}%");
                    });
                });
            })
            ->count();

        // 2. Total revenue
        $totalRevenue = Order::whereBetween('order_date', [$startDate, $endDate])
            ->when($search, function($query) use ($search) {
                $query->where(function($q) use ($search) {
                    $q->whereHas('customer', function($customerQuery) use ($search) {
                        $customerQuery->where('name', 'like', "%{$search}%")
                                    ->orWhere('email', 'like', "%{$search}%")
                                    ->orWhere('state', 'like', "%{$search}%");
                    })
                    ->orWhereHas('orderItems.product', function($productQuery) use ($search) {
                        $productQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('orderItems.product.category', function($categoryQuery) use ($search) {
                        $categoryQuery->where('name', 'like', "%{$search}%");
                    });
                });
            })
            ->sum('total_amount');

        // 3. Top 3 best-selling products
        $topProducts = OrderItem::select('product_id', \DB::raw('SUM(quantity) as total_quantity'))
            ->whereHas('order', function($query) use ($startDate, $endDate, $search) {
                $query->whereBetween('order_date', [$startDate, $endDate]);
                
                if ($search) {
                    $query->where(function($q) use ($search) {
                        $q->whereHas('customer', function($customerQuery) use ($search) {
                            $customerQuery->where('name', 'like', "%{$search}%")
                                        ->orWhere('email', 'like', "%{$search}%")
                                        ->orWhere('state', 'like', "%{$search}%");
                        })
                        ->orWhereHas('orderItems.product', function($productQuery) use ($search) {
                            $productQuery->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('orderItems.product.category', function($categoryQuery) use ($search) {
                            $categoryQuery->where('name', 'like', "%{$search}%");
                        });
                    });
                }
            })
            ->when($search, function($query) use ($search) {
                $query->whereHas('product', function($productQuery) use ($search) {
                    $productQuery->where('name', 'like', "%{$search}%")
                                ->orWhereHas('category', function($categoryQuery) use ($search) {
                                    $categoryQuery->where('name', 'like', "%{$search}%");
                                });
                });
            })
            ->groupBy('product_id')
            ->orderBy('total_quantity', 'desc')
            ->limit(3)
            ->with('product')
            ->get();

        // 4. Average order value
        $averageOrderValue = Order::whereBetween('order_date', [$startDate, $endDate])
            ->when($search, function($query) use ($search) {
                $query->where(function($q) use ($search) {
                    $q->whereHas('customer', function($customerQuery) use ($search) {
                        $customerQuery->where('name', 'like', "%{$search}%")
                                    ->orWhere('email', 'like', "%{$search}%")
                                    ->orWhere('state', 'like', "%{$search}%");
                    })
                    ->orWhereHas('orderItems.product', function($productQuery) use ($search) {
                        $productQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('orderItems.product.category', function($categoryQuery) use ($search) {
                        $categoryQuery->where('name', 'like', "%{$search}%");
                    });
                });
            })
            ->avg('total_amount') ?? 0;

        // ========================================
        // DETAILED TABLE WITH PAGINATION & SEARCH
        // ========================================
        
        $orders = Order::with(['customer', 'orderItems.product.category'])
            ->whereBetween('order_date', [$startDate, $endDate])
            ->when($search, function($query) use ($search) {
                $query->where(function($q) use ($search) {
                    // Search in customer name, email, or state
                    $q->whereHas('customer', function($customerQuery) use ($search) {
                        $customerQuery->where('name', 'like', "%{$search}%")
                                    ->orWhere('email', 'like', "%{$search}%")
                                    ->orWhere('state', 'like', "%{$search}%");
                    })
                    // Search in product name
                    ->orWhereHas('orderItems.product', function($productQuery) use ($search) {
                        $productQuery->where('name', 'like', "%{$search}%");
                    })
                    // Search in category name
                    ->orWhereHas('orderItems.product.category', function($categoryQuery) use ($search) {
                        $categoryQuery->where('name', 'like', "%{$search}%");
                    })
                    // Search in order date
                    ->orWhere('order_date', 'like', "%{$search}%");
                });
            })
            ->orderBy('order_date', 'desc')
            ->paginate($perPage)
            ->appends([
                'start_date' => $startDate,
                'end_date' => $endDate,
                'search' => $search,
                'per_page' => $perPage
            ]);

        // Return view with all data
        return view('report', compact(
            'totalOrders',
            'totalRevenue',
            'topProducts',
            'averageOrderValue',
            'orders',
            'startDate',
            'endDate',
            'search',
            'perPage'
        ));
    }

    public function export(Request $request)
    {
        // Get filter parameters
        $startDate = $request->input('start_date', Carbon::now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));
        $search = $request->input('search', '');

        // Generate and download Excel file
        return Excel::download(
            new SalesReportExport($startDate, $endDate, $search),
            'sales_report_' . date('Y-m-d_His') . '.xlsx'
        );
    }
}