<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Item;
use App\Models\Transaction;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => Hash::make('password')]
        );

        $categories = [
            ['name' => 'Electronics',  'description' => 'Electronic devices and accessories', 'color' => '#3B82F6'],
            ['name' => 'Furniture',    'description' => 'Office and home furniture',           'color' => '#10B981'],
            ['name' => 'Stationery',   'description' => 'Office supplies and stationery',      'color' => '#F59E0B'],
            ['name' => 'Clothing',     'description' => 'Apparel and accessories',             'color' => '#EF4444'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['name' => $cat['name']], $cat);
        }

        $electronics = Category::where('name', 'Electronics')->first();
        $furniture   = Category::where('name', 'Furniture')->first();
        $stationery  = Category::where('name', 'Stationery')->first();

        $items = [
            ['name' => 'Laptop',        'description' => 'Dell XPS 15',          'status' => 'active',   'value' => 1200.00, 'quantity' => 5,  'category_id' => $electronics->id, 'user_id' => $user->id],
            ['name' => 'Monitor',       'description' => '27" 4K Display',        'status' => 'active',   'value' => 450.00,  'quantity' => 8,  'category_id' => $electronics->id, 'user_id' => $user->id],
            ['name' => 'Keyboard',      'description' => 'Mechanical keyboard',   'status' => 'active',   'value' => 89.99,   'quantity' => 15, 'category_id' => $electronics->id, 'user_id' => $user->id],
            ['name' => 'Office Chair',  'description' => 'Ergonomic chair',       'status' => 'active',   'value' => 320.00,  'quantity' => 10, 'category_id' => $furniture->id,   'user_id' => $user->id],
            ['name' => 'Standing Desk', 'description' => 'Height adjustable desk','status' => 'inactive', 'value' => 550.00,  'quantity' => 3,  'category_id' => $furniture->id,   'user_id' => $user->id],
            ['name' => 'Notebook',      'description' => 'A4 lined notebook',     'status' => 'active',   'value' => 4.99,    'quantity' => 100,'category_id' => $stationery->id,  'user_id' => $user->id],
        ];

        foreach ($items as $itemData) {
            Item::firstOrCreate(['name' => $itemData['name']], $itemData);
        }

        $laptop  = Item::where('name', 'Laptop')->first();
        $monitor = Item::where('name', 'Monitor')->first();
        $chair   = Item::where('name', 'Office Chair')->first();

        $transactions = [
            ['item_id' => $laptop->id,  'user_id' => $user->id, 'type' => 'purchase', 'amount' => 1200.00, 'quantity' => 2, 'status' => 'completed', 'notes' => 'Initial stock purchase',  'completed_at' => now()->subDays(10)],
            ['item_id' => $monitor->id, 'user_id' => $user->id, 'type' => 'purchase', 'amount' => 450.00,  'quantity' => 4, 'status' => 'completed', 'notes' => 'Bulk order',               'completed_at' => now()->subDays(7)],
            ['item_id' => $laptop->id,  'user_id' => $user->id, 'type' => 'sale',     'amount' => 1350.00, 'quantity' => 1, 'status' => 'completed', 'notes' => 'Sold to marketing dept',   'completed_at' => now()->subDays(3)],
            ['item_id' => $chair->id,   'user_id' => $user->id, 'type' => 'purchase', 'amount' => 320.00,  'quantity' => 5, 'status' => 'pending',   'notes' => 'Awaiting delivery',        'completed_at' => null],
            ['item_id' => $monitor->id, 'user_id' => $user->id, 'type' => 'sale',     'amount' => 500.00,  'quantity' => 2, 'status' => 'completed', 'notes' => 'Sold to dev team',         'completed_at' => now()->subDays(1)],
        ];

        foreach ($transactions as $tx) {
            Transaction::create($tx);
        }
    }
}
