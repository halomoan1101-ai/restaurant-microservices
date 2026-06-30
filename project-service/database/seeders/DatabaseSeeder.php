<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Menu::create([
            'nama_menu' => 'Sushi',
            'deskripsi' => 'Sushi Salmon',
            'harga' => 30000,
            'kategori' => 'makanan',
            'foto' => 'images/sushi.jpg'
        ]);

        Menu::create([
            'nama_menu' => 'Matcha Latte',
            'deskripsi' => 'Minuman Matcha',
            'harga' => 25000,
            'kategori' => 'minuman',
            'foto' => ''
        ]);

        Menu::create([
            'nama_menu' => 'Mochi',
            'deskripsi' => 'Dessert Jepang',
            'harga' => 18000,
            'kategori' => 'dessert',
            'foto' => ''
        ]);
    }
}