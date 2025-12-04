<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Brand::create(['brand_name' => 'AEO']);
        Brand::create(['brand_name' => 'H&M']);
        Brand::create(['brand_name' => 'C&A']);
    }
}
