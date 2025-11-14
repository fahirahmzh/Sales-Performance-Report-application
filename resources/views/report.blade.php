<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Performance Report</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .header {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        h1 {
            color: #333;
            font-size: 32px;
            margin-bottom: 20px;
        }
        
        .filter-section {
            display: flex;
            gap: 15px;
            align-items: flex-end;
            flex-wrap: wrap;
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        
        .form-group label {
            font-weight: 600;
            color: #555;
            font-size: 14px;
        }
        
        .form-group input, .form-group select {
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s;
        }
        
        .form-group input:focus, .form-group select:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .search-group {
            flex: 1;
            min-width: 250px;
        }
        
        .search-input {
            position: relative;
        }
        
        .search-input input {
            width: 100%;
            padding-left: 40px;
        }
        
        .search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            font-size: 18px;
        }
        
        .clear-search {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: #e0e0e0;
            border: none;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            cursor: pointer;
            display: none;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            color: #666;
        }
        
        .clear-search:hover {
            background: #ccc;
        }
        
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 14px;
        }
        
        .btn-primary {
            background: #667eea;
            color: white;
        }
        
        .btn-primary:hover {
            background: #5568d3;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }
        
        .btn-success {
            background: #48bb78;
            color: white;
        }
        
        .btn-success:hover {
            background: #38a169;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(72, 187, 120, 0.3);
        }
        
        .btn-secondary {
            background: #718096;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #4a5568;
        }
        
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 50px rgba(0,0,0,0.15);
        }
        
        .card-title {
            font-size: 14px;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 15px;
            font-weight: 600;
        }
        
        .card-value {
            font-size: 36px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }
        
        .card-subtitle {
            font-size: 13px;
            color: #999;
        }
        
        .card.total-orders .card-value { color: #667eea; }
        .card.total-revenue .card-value { color: #48bb78; }
        .card.avg-order .card-value { color: #ed8936; }
        .card.top-products .card-value { color: #e53e3e; }
        
        .top-products-list {
            list-style: none;
        }
        
        .top-products-list li {
            padding: 12px;
            background: #f7fafc;
            margin-bottom: 10px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .product-name {
            font-weight: 600;
            color: #333;
        }
        
        .product-quantity {
            background: #667eea;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .table-container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            overflow-x: auto;
        }
        
        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .table-header h2 {
            color: #333;
            font-size: 24px;
        }
        
        .table-actions {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .per-page-selector {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .per-page-selector label {
            font-size: 14px;
            color: #666;
            font-weight: 500;
        }
        
        .per-page-selector select {
            padding: 8px 12px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        thead th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        tbody tr {
            border-bottom: 1px solid #e0e0e0;
            transition: all 0.3s;
        }
        
        tbody tr:hover {
            background: #f7fafc;
        }
        
        tbody td {
            padding: 15px;
            color: #555;
            font-size: 14px;
        }
        
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-category {
            background: #e6f7ff;
            color: #0066cc;
        }
        
        .pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 30px;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .pagination-info {
            color: #666;
            font-size: 14px;
        }
        
        .pagination-links {
            display: flex;
            gap: 8px;
            list-style: none;
        }
        
        .pagination-links li {
            display: inline-block;
        }
        
        .pagination-links a,
        .pagination-links span {
            display: inline-block;
            padding: 8px 12px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            color: #667eea;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .pagination-links a:hover {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }
        
        .pagination-links .active span {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }
        
        .pagination-links .disabled span {
            color: #ccc;
            cursor: not-allowed;
        }
        
        .no-data {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }
        
        .no-data-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }
        
        .search-highlight {
            background: #fef3c7;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            color: #92400e;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .search-highlight strong {
            color: #78350f;
        }
        
        @media (max-width: 768px) {
            .summary-cards {
                grid-template-columns: 1fr;
            }
            
            .filter-section {
                flex-direction: column;
                align-items: stretch;
            }
            
            .table-container {
                padding: 15px;
            }
            
            .table-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .pagination {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📊 Sales Performance Report</h1>
            
            <form action="{{ route('report') }}" method="GET" class="filter-section" id="filterForm">
                <div class="form-group">
                    <label for="start_date">Start Date</label>
                    <input type="date" id="start_date" name="start_date" value="{{ $startDate }}" required>
                </div>
                
                <div class="form-group">
                    <label for="end_date">End Date</label>
                    <input type="date" id="end_date" name="end_date" value="{{ $endDate }}" required>
                </div>
                
                <div class="form-group search-group">
                    <label for="search">Search</label>
                    <div class="search-input">
                        <span class="search-icon">🔍</span>
                        <input 
                            type="text" 
                            id="search" 
                            name="search" 
                            value="{{ $search }}" 
                            placeholder="Search by customer, product, category..."
                        >
                        <button type="button" class="clear-search" id="clearSearch" style="display: {{ $search ? 'flex' : 'none' }};">✕</button>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="per_page">Per Page</label>
                    <select id="per_page" name="per_page">
                        <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary">Apply Filter</button>
                
                @if($search)
                <a href="{{ route('report', ['start_date' => $startDate, 'end_date' => $endDate, 'per_page' => $perPage]) }}" class="btn btn-secondary">Clear Search</a>
                @endif
            </form>
        </div>
        
        @if($search)
        <div class="search-highlight">
            <span>🔍 Search results for: <strong>"{{ $search }}"</strong></span>
        </div>
        @endif
        
        <div class="summary-cards">
            <div class="card total-orders">
                <div class="card-title">Total Orders</div>
                <div class="card-value">{{ number_format($totalOrders) }}</div>
                <div class="card-subtitle">{{ $search ? 'Matching orders' : 'Orders in selected period' }}</div>
            </div>
            
            <div class="card total-revenue">
                <div class="card-title">Total Revenue</div>
                <div class="card-value">${{ number_format($totalRevenue, 2) }}</div>
                <div class="card-subtitle">Gross sales revenue</div>
            </div>
            
            <div class="card avg-order">
                <div class="card-title">Average Order Value</div>
                <div class="card-value">${{ number_format($averageOrderValue, 2) }}</div>
                <div class="card-subtitle">Per order average</div>
            </div>
            
            <div class="card top-products">
                <div class="card-title">Top 3 Best-Selling Products</div>
                @if($topProducts->count() > 0)
                <ul class="top-products-list">
                    @foreach($topProducts as $index => $item)
                    <li>
                        <span class="product-name">{{ $index + 1 }}. {{ $item->product->name }}</span>
                        <span class="product-quantity">{{ $item->total_quantity }} sold</span>
                    </li>
                    @endforeach
                </ul>
                @else
                <div class="card-subtitle" style="padding: 20px 0; text-align: center;">No products found</div>
                @endif
            </div>
        </div>
        
        <div class="table-container">
            <div class="table-header">
                <h2>Detailed Order Report</h2>
                <div class="table-actions">
                    <form action="{{ route('report.export') }}" method="GET" style="display: inline;">
                        <input type="hidden" name="start_date" value="{{ $startDate }}">
                        <input type="hidden" name="end_date" value="{{ $endDate }}">
                        <input type="hidden" name="search" value="{{ $search }}">
                        <button type="submit" class="btn btn-success">📥 Download Excel</button>
                    </form>
                </div>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Order Date</th>
                        <th>Customer</th>
                        <th>State</th>
                        <th>Category</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Unit Price</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        @foreach($order->orderItems as $item)
                        <tr>
                            <td>{{ $order->order_date->format('M d, Y') }}</td>
                            <td>{{ $order->customer->name }}</td>
                            <td>{{ $order->customer->state }}</td>
                            <td><span class="badge badge-category">{{ $item->product->category->name }}</span></td>
                            <td>{{ $item->product->name }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>${{ number_format($item->unit_price, 2) }}</td>
                            <td>${{ number_format($item->quantity * $item->unit_price, 2) }}</td>
                        </tr>
                        @endforeach
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="no-data">
                                    <div class="no-data-icon">📭</div>
                                    <p><strong>No orders found</strong></p>
                                    <p>{{ $search ? 'Try adjusting your search criteria' : 'No orders found for the selected date range' }}</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            
            @if($orders->hasPages())
            <div class="pagination">
                <div class="pagination-info">
                    Showing {{ $orders->firstItem() ?? 0 }} to {{ $orders->lastItem() ?? 0 }} of {{ $orders->total() }} results
                </div>
                
                <ul class="pagination-links">
                    {{-- Previous Page Link --}}
                    @if ($orders->onFirstPage())
                        <li class="disabled"><span>‹ Previous</span></li>
                    @else
                        <li><a href="{{ $orders->previousPageUrl() }}">‹ Previous</a></li>
                    @endif
                    
                    {{-- Pagination Elements --}}
                    @foreach ($orders->getUrlRange(1, $orders->lastPage()) as $page => $url)
                        @if ($page == $orders->currentPage())
                            <li class="active"><span>{{ $page }}</span></li>
                        @else
                            <li><a href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                    
                    {{-- Next Page Link --}}
                    @if ($orders->hasMorePages())
                        <li><a href="{{ $orders->nextPageUrl() }}">Next ›</a></li>
                    @else
                        <li class="disabled"><span>Next ›</span></li>
                    @endif
                </ul>
            </div>
            @endif
        </div>
    </div>
    
    <script>
        // Show/hide clear search button
        const searchInput = document.getElementById('search');
        const clearSearchBtn = document.getElementById('clearSearch');
        
        searchInput.addEventListener('input', function() {
            clearSearchBtn.style.display = this.value ? 'flex' : 'none';
        });
        
        clearSearchBtn.addEventListener('click', function() {
            searchInput.value = '';
            clearSearchBtn.style.display = 'none';
            document.getElementById('filterForm').submit();
        });
        
        // Auto-submit on per_page change
        document.getElementById('per_page').addEventListener('change', function() {
            document.getElementById('filterForm').submit();
        });
    </script>
</body>
</html>