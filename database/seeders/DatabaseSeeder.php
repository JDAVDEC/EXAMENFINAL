<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use App\Models\Service;
use App\Models\Cart;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory(10)->create();
        Product::factory(10)->create();
        Service::factory(10)->create();
        Cart::factory(10)->create();
    }
}
