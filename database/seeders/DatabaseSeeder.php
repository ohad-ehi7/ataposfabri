<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Department;
use App\Models\Notifications;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Notifications\Notification;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Notifications::factory(20)->create();
        Department::factory(3)->create();
        Category::factory(3)->create();
        Product::factory(5)->create();
        
        // Seed les unités de mesure
        $this->call([
            UnitSeeder::class,
        ]);
    }
}
