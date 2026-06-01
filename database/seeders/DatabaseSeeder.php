<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Food;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Create admin user
        User::factory()->admin()->create([
            'name' => 'Admin User',
            'email' => 'admin@cafeteria.test',
            'password' => bcrypt('password'),
        ]);

        // Create cashier user
        User::factory()->cashier()->create([
            'name' => 'Cashier User',
            'email' => 'cashier@cafeteria.test',
            'password' => bcrypt('password'),
        ]);

        // Create customer users
        User::factory(10)->customer()->create();

        // Create categories
        $categories = Category::factory(5)->create();

        // Create foods with real names
        Food::factory(20)->recycle($categories)->create();

        // Create orders and order items
        User::where('role', 'customer')->each(function ($user) {
            Order::factory(3)->for($user)->create()->each(function ($order) {
                // Create 2-4 items per order
                for ($i = 0; $i < rand(2, 4); $i++) {
                    OrderItem::factory()->for($order)->create();
                }
                
                // Create payment for completed or preparing orders
                if (in_array($order->status, ['completed', 'preparing'])) {
                    Payment::factory()->for($order)->create();
                }
            });
        });
    }
}
