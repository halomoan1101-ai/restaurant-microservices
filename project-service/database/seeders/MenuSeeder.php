<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        Menu::create([
            'nama_menu' => 'Sushi',
            'deskripsi' => 'Sushi segar',
            'harga' => 30000,
            'kategori' => 'makanan',
            'foto' => 'images/sushi.jpg'
        ]);

        Menu::create([
            'nama_menu' => 'Matcha Latte',
            'deskripsi' => 'Minuman matcha',
            'harga' => 25000,
            'kategori' => 'minuman',
            'foto' => 'menus/default.jpg'
        ]);

        Menu::create([
            'nama_menu' => 'Cheesecake',
            'deskripsi' => 'Dessert lembut',
            'harga' => 35000,
            'kategori' => 'dessert',
            'foto' => 'menus/default.jpg'
        ]);
    }
}