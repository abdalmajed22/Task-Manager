<?php

namespace Database\Seeders;

use App\Models\Category;
#use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriesSedder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $Categories=[
            'word',
            'helth',
            'aicpa',
            'SADF'
        ];
        foreach ($Categories as $category)
        Category::create(['name'=>$category]);
        
    }
}
