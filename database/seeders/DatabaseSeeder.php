<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        $seller = User::create([
            'name' => 'OldStuff Seller',
            'email' => 'seller@example.com',
            'password' => Hash::make('password'),
            'role' => 'seller',
        ]);

        $buyer = User::create([
            'name' => 'Buyer One',
            'email' => 'buyer@example.com',
            'password' => Hash::make('password'),
            'role' => 'buyer',
        ]);

        // Categories
        $electronics = Category::create(['name' => 'Electronics']);
        $furniture = Category::create(['name' => 'Furniture']);

        // Products
        Product::create([
            'user_id' => $seller->id,
            'category_id' => $electronics->id,
            'title' => 'Used Laptop HP ProBook',
            'description' => 'Good condition, 8GB RAM, 256GB SSD.',
            'price' => 35000,
            'condition' => 'used',
            'image' => 'laptop.jpg'
        ]);

        Product::create([
            'user_id' => $seller->id,
            'category_id' => $furniture->id,
            'title' => 'Wooden Table',
            'description' => 'Strong and polished wooden dining table.',
            'price' => 7000,
            'condition' => 'used',
            'image' => 'table.jpg'
        ]);
    }
}
