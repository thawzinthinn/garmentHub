<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Color;
use Illuminate\Http\Request;

class ColorController extends Controller
{
    public function index()
    {
        $colors = Color::orderBy('color_name')->get();

        return view('supplier.colors', compact('colors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'color_name' => 'required|string|max:100|unique:colors,color_name',
            'color_code' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
        ]);

        // Colors added from the material form must be available in the
        // supplier's color picker immediately and after the page is reloaded.
        $color = Color::create([
            ...$validated,
            'is_active' => true,
        ]);

        return response()->json([
            'message' => 'Color added successfully.',
            'color' => $color,
        ], 201);
    }
}
