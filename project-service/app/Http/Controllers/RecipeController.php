<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    public function index()
    {
        return response()->json(
            Recipe::all()
        );
    }

    public function store(Request $request)
    {
        $recipe = Recipe::create([

            'menu_id' => $request->menu_id,

            'bahan' => $request->bahan,

            'takaran' => $request->takaran,

            'cara_masak' => $request->cara_masak

        ]);

        return response()->json([
            'message' => 'Recipe berhasil ditambahkan',
            'data' => $recipe
        ]);
    }

    public function show($id)
    {
        return response()->json(
            Recipe::findOrFail($id)
        );
    }

    public function update(Request $request, $id)
    {
        $recipe = Recipe::findOrFail($id);

        $recipe->update([

            'menu_id' => $request->menu_id,

            'bahan' => $request->bahan,

            'takaran' => $request->takaran,

            'cara_masak' => $request->cara_masak

        ]);

        return response()->json([
            'message' => 'Recipe berhasil diupdate',
            'data' => $recipe
        ]);
    }

    public function destroy($id)
    {
        Recipe::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Recipe berhasil dihapus'
        ]);
    }
    public function recipeByMenu($menuId)
{
    $recipe = Recipe::where(
        'menu_id',
        $menuId
    )->first();

    return response()->json(
        $recipe
    );
}

}