# Sales Performance Report - Laravel Application

A mini Laravel application that generates and exports sales performance reports from a simulated database.

## Features

- 📊 Summary cards showing:
  - Total number of orders
  - Total revenue
  - Top 3 best-selling products
  - Average order value
- 📋 Detailed order table with filtering by date range
- 📥 Excel export with styled headers and merged cells
- 🚀 Optimized queries to prevent N+1 problems

## Requirements

- PHP 8.2 or higher
- Composer
- MySQL/MariaDB
- PHPMyAdmin (optional, for database management)

## Installation Steps

### 1. Clone or Extract the Project
```bash
# If using Git
git clone <repository-url>
cd sales-report-app

# Or extract the zip file and navigate to the folder
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Configure Environment
```bash
# Copy the environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Configure Database

Edit the `.env` file and update database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sales_report_db
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 5. Create Database

Open PHPMyAdmin (http://localhost/phpmyadmin) and create a new database named `sales_report_db`

Or use command line:
```bash
mysql -u root -p
CREATE DATABASE sales_report_db;
EXIT;
```

### 6. Run Migrations
```bash
php artisan migrate
```

### 7. Seed the Database
```bash
php artisan db:seed
```

This will populate the database with sample data:
- 5 Customers
- 4 Product Categories
- 8 Products
- 6 Orders with multiple items

### 8. Start the Development Server
```bash
php artisan serve
```

The application will be available at: `http://localhost:8000`

## Usage

### Viewing Reports

1. Navigate to `http://localhost:8000/report`
2. Use the date range filters to select a specific period
3. Click "Apply Filter" to update the report

### Exporting to Excel

1. On the report page, click the "📥 Download Excel" button
2. The Excel file will be downloaded with:
   - Summary section at the top with merged cells
   - Detailed order table below
   - Styled headers and borders

## Database Schema

### Tables

- **customers**: id, name, email, state
- **categories**: id, name
- **products**: id, name, category_id, price
- **orders**: id, customer_id, order_date, total_amount
- **order_items**: id, order_id, product_id, quantity, unit_price

### Relationships

- Customer `hasMany` Orders
- Order `belongsTo` Customer
- Order `hasMany` OrderItems
- OrderItem `belongsTo` Product
- Product `belongsTo` Category

## Performance Optimizations

- **Eager Loading**: Used `with()` to load relationships and prevent N+1 queries
- **Separate Queries**: Summary statistics use separate optimized queries
- **Indexed Columns**: Foreign keys are automatically indexed
- **Query Optimization**: Aggregations use database-level functions

## Assumptions & Notes

1. **Date Range**: Default date range is last 30 days
2. **Currency**: All prices are in USD ($)
3. **Order Items**: Each order can have multiple products
4. **Excel Format**: Uses XLSX format for better compatibility
5. **Styling**: Modern, responsive design with gradient backgrounds
6. **Sample Data**: Seeder creates realistic sample data for testing

## Technologies Used

- Laravel 12
- PHP 8.2+
- MySQL
- Maatwebsite/Laravel-Excel for Excel exports
- PhpSpreadsheet for Excel styling

## File Structure
```
sales-report-app/
├── app/
│   ├── Http/Controllers/
│   │   └── ReportController.php
│   ├── Models/
│   │   ├── Customer.php
│   │   ├── Category.php
│   │   ├── Product.php
│   │   ├── Order.php
│   │   └── OrderItem.php
│   └── Exports/
│       └── SalesReportExport.php
├── database/
│   ├── migrations/
│   └── seeders/
│       └── DatabaseSeeder.php
├── resources/
│   └── views/
│       └── report.blade.php
├── routes/
│   └── web.php
└── README.md
```

## Troubleshooting

### Database Connection Issues
- Verify MySQL is running
- Check database credentials in `.env`
- Ensure database exists in PHPMyAdmin

### Excel Export Not Working
- Run: `composer require maatwebsite/excel`
- Clear cache: `php artisan config:clear`

### Migration Errors
- Drop all tables and re-run: `php artisan migrate:fresh --seed`

## Testing the Application

1. **View Report**: Navigate to `/report` to see the default report
2. **Filter Data**: Select different date ranges and apply filters
3. **Export Excel**: Download and verify the Excel file has proper formatting
4. **Check Queries**: Use Laravel Debugbar to verify no N+1 queries

## Contact

For questions or issues, please refer to Laravel documentation at https://laravel.com/docs