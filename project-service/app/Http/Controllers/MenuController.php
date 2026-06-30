<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    public function index()
    {
        return response()->json(
            Menu::all()
        );
    }

public function store(Request $request)
{
    try {

        $path = $request->file('foto')->store(
            'menus',
            'public'
        );

        $menu = Menu::create([
            'nama_menu' => $request->nama_menu,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'kategori' => $request->kategori,
            'foto' => $path
        ]);

        return response()->json($menu);

    } catch (\Exception $e) {

        dd($e->getMessage());

    }
}

    public function show($id)
    {
        return response()->json(
            Menu::findOrFail($id)
        );
    }

    public function update(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);

        $menu->update([
            'nama_menu' => $request->nama_menu,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'kategori' => $request->kategori
        ]);

        return response()->json([
            'message' => 'Menu berhasil diupdate',
            'data' => $menu
        ]);
    }

    public function destroy($id)
    {
        Menu::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Menu berhasil dihapus'
        ]);
    }
}