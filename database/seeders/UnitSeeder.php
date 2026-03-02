<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $units = [
            ['name' => 'Kilogramme', 'abbreviation' => 'kg'],
            ['name' => 'Gramme', 'abbreviation' => 'g'],
            ['name' => 'Litre', 'abbreviation' => 'L'],
            ['name' => 'Millilitre', 'abbreviation' => 'mL'],
            ['name' => 'Pièce', 'abbreviation' => 'pcs'],
            ['name' => 'Boîte', 'abbreviation' => 'bx'],
            ['name' => 'Sachet', 'abbreviation' => 'sach'],
            ['name' => 'Paquet', 'abbreviation' => 'pqt'],
            ['name' => 'Tasse', 'abbreviation' => 'tasse'],
            ['name' => 'Cuillère à soupe', 'abbreviation' => 'c.s'],
            ['name' => 'Cuillère à café', 'abbreviation' => 'c.c'],
            ['name' => 'Once', 'abbreviation' => 'oz'],
            ['name' => 'Livre', 'abbreviation' => 'lb'],
        ];

        foreach ($units as $unit) {
            Unit::create($unit);
        }
    }
}
