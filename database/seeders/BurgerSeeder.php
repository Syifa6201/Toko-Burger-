<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Burger;

class BurgerSeeder extends Seeder
{
    public function run(): void
    {
        Burger::create([
            'name' => 'Steak Burger',
            'description' => 'Burger dengan daging steak, keju, selada, dan saus spesial.',
            'price' => 25000,
            'stock' => 15,
            'image' => 'burger1.jpg',
        ]);

        Burger::create([
            'name' => 'Cheese Burger',
            'description' => 'Burger lezat dengan keju premium dan daging sapi.',
            'price' => 22000,
            'stock' => 20,
            'image' => 'burger2.jpg',
        ]);

        Burger::create([
            'name' => 'Chicken Burger',
            'description' => 'Burger ayam crispy dengan sayuran segar.',
            'price' => 20000,
            'stock' => 18,
            'image' => 'burger3.jpg',
        ]);
    }
}