<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Client;
use App\Models\Product;
use App\Models\Provider;
use App\Models\Storage;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $ahmad = Provider::create(['name' => 'Ahmad Tea']);
        $greenfield = Provider::create(['name' => 'Greenfield']);

        // 2. Склады
        Storage::create(['name' => 'Основной склад']);
        Storage::create(['name' => 'Холодный склад']);

        // 3. Категории
        $ahmadRoot = Category::create(['name' => 'Ahmad Tea Products', 'provider_id' => $ahmad->id]);
        $blackTea = Category::create(['name' => 'Black Tea', 'parent_id' => $ahmadRoot->id]);
        $greenTea = Category::create(['name' => 'Green Tea', 'parent_id' => $ahmadRoot->id]);

        // 4. Продукты
        Product::create(['name' => 'Ahmad Tea Earl Grey, 500g', 'category_id' => $blackTea->id]);
        Product::create(['name' => 'Ahmad Tea Jasmine, 250g', 'category_id' => $greenTea->id]);

        // 5. Клиенты
        Client::create(['name' => 'Магазин "Вектор"']);
        Client::create(['name' => 'Сеть "Магнит"']);
    }
}
