<?php

namespace Database\Seeders;

use App\Models\Size;
use Illuminate\Database\Seeder;

class SizeSeeder extends Seeder
{
    public function run(): void
    {
        $sizes = ['S', 'M', 'L', 'XL', 'XXL', '28', '30', '32', '34', '36', '38'];

        foreach ($sizes as $name) {
            Size::firstOrCreate(['name' => $name]);
        }
    }
}