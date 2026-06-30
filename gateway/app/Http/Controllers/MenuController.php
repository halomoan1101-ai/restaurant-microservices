<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class MenuController extends Controller
{
public function index(Request $request)
{
    $response = Http::get(
        'http://127.0.0.1:8002/api/menus'
    );

    $menus = collect($response->json());

    // SEARCH
    if ($request->search) {
        $menus = $menus->filter(function ($menu) use ($request) {
            return str_contains(
                strtolower($menu['nama_menu']),
                strtolower($request->search)
            );
        });
    }

    // FILTER KATEGORI
    if ($request->kategori && $request->kategori != "Semua") {
        $menus = $menus->where(
            'kategori',
            $request->kategori
        );
    }

    $categories = collect($response->json())
        ->pluck('kategori')
        ->unique()
        ->values();

    return view(
        'menu',
        [
            'menus' => $menus->values()->all(),
            'categories' => $categories
        ]
    );
}
    public function create()
    {
        return view('create-menu');
    }

    public function store(Request $request)
{
    $response = Http::attach(
        'foto',
        file_get_contents($request->file('foto')),
        $request->file('foto')->getClientOriginalName()
    )->post(
        'http://127.0.0.1:8002/api/menus',
        [
            'nama_menu' => $request->nama_menu,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'kategori' => $request->kategori
        ]
    );

   return redirect('/menu');
}

    public function edit($id)
{
    $response = Http::get(
        "http://127.0.0.1:8002/api/menus/$id"
    );

    $menu = $response->json();

    return view('edit-menu', compact('menu'));
}

public function update(Request $request, $id)
{
    Http::put(
        "http://127.0.0.1:8002/api/menus/$id",
        [
            'nama_menu' => $request->nama_menu,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'kategori' => $request->kategori
        ]
    );

    return redirect('/menu');
}

public function destroy($id)
{
    Http::delete(
        "http://127.0.0.1:8002/api/menus/$id"
    );

    return redirect('/menu');
}

public function recipe($id)
{
    $response = Http::get(
        "http://127.0.0.1:8002/api/recipe-by-menu/$id"
    );

    $recipe = $response->json();

    return view(
        'recipe',
        compact('recipe')
    );
}
public function createRecipe($menuId)
{
    return view(
        'create-recipe',
        compact('menuId')
    );
}

   public function storeRecipe(Request $request)
{
    $response = Http::post(
        'http://127.0.0.1:8002/api/recipes',
        [
            'menu_id' => $request->menu_id,
            'bahan' => $request->bahan,
            'takaran' => $request->takaran,
            'cara_masak' => $request->cara_masak
        ]
    );

    dd(
        $response->status(),
        $response->body()
    );
}
}