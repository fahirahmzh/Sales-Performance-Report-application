<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create Customers
        $customers = [
            ['name' => 'Hanis Fahira', 'email' => 'hanis@example.com', 'state' => 'California'],
            ['name' => 'Aina Nadiah', 'email' => 'aina@example.com', 'state' => 'Texas'],
            ['name' => 'Nurul Sabrina', 'email' => 'sabrina@example.com', 'state' => 'Florida'],
            ['name' => 'Nur Insyirah', 'email' => 'insyirah@example.com', 'state' => 'New York'],
            ['name' => 'Nurul Afiqah', 'email' => 'afiqah@example.com', 'state' => 'California'],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }

        // Create Categories
        $categories = [
            ['name' => 'Electronics'],
            ['name' => 'Clothing'],
            ['name' => 'Home & Garden'],
            ['name' => 'Books'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create Products
        $products = [
            ['name' => 'Laptop', 'category_id' => 1, 'price' => 999.99],
            ['name' => 'Smartphone', 'category_id' => 1, 'price' => 699.99],
            ['name' => 'Headphones', 'category_id' => 1, 'price' => 149.99],
            ['name' => 'T-Shirt', 'category_id' => 2, 'price' => 29.99],
            ['name' => 'Jeans', 'category_id' => 2, 'price' => 59.99],
            ['name' => 'Garden Tools', 'category_id' => 3, 'price' => 89.99],
            ['name' => 'Lamp', 'category_id' => 3, 'price' => 45.99],
            ['name' => 'Novel', 'category_id' => 4, 'price' => 19.99],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        // Create Orders with OrderItems
        $orderData = [
            ['customer_id' => 1, 'order_date' => Carbon::now()->subDays(10), 'items' => [
                ['product_id' => 1, 'quantity' => 1],
                ['product_id' => 3, 'quantity' => 2],
            ]],
            ['customer_id' => 2, 'order_date' => Carbon::now()->subDays(8), 'items' => [
                ['product_id' => 2, 'quantity' => 1],
                ['product_id' => 4, 'quantity' => 3],
            ]],
            ['customer_id' => 3, 'order_date' => Carbon::now()->subDays(5), 'items' => [
                ['product_id' => 5, 'quantity' => 2],
                ['product_id' => 8, 'quantity' => 1],
            ]],
            ['customer_id' => 4, 'order_date' => Carbon::now()->subDays(3), 'items' => [
                ['product_id' => 1, 'quantity' => 1],
                ['product_id' => 6, 'quantity' => 1],
            ]],
            ['customer_id' => 5, 'order_date' => Carbon::now()->subDays(2), 'items' => [
                ['product_id' => 2, 'quantity' => 2],
                ['product_id' => 3, 'quantity' => 1],
            ]],
            ['customer_id' => 1, 'order_date' => Carbon::now()->subDays(1), 'items' => [
                ['product_id' => 7, 'quantity' => 3],
                ['product_id' => 4, 'quantity' => 2],
            ]],
        ];

        foreach ($orderData as $data) {
            $totalAmount = 0;
            $items = $data['items'];

            // Calculate total amount
            foreach ($items as $item) {
                $product = Product::find($item['product_id']);
                $totalAmount += $product->price * $item['quantity'];
            }

            // Create order
            $order = Order::create([
                'customer_id' => $data['customer_id'],
                'order_date' => $data['order_date'],
                'total_amount' => $totalAmount,
            ]);

            // Create order items
            foreach ($items as $item) {
                $product = Product::find($item['product_id']);
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                ]);
            }
        }
    }
}