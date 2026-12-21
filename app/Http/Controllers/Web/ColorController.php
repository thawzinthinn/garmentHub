<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Color;
use App\Services\Colors;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ColorController extends Controller
{
    public function __construct(Colors $colors)
    {
        parent::__construct($colors);
    }

    public function index()
    {
        $colors = $this->service->getModelInstance()
            ->newQuery()
            ->orderBy('color_name')
            ->get();

        return view('supplier.colors', compact('colors'));
    }

    public function store(Request $request)
    {
        $data = app(\App\Http\Requests\ColorsRequest::class)->validated();
        $normalizedName = Str::lower(trim($data['color_name']));

        $color = Color::query()
            ->whereRaw('LOWER(color_name) = ?', [$normalizedName])
            ->first();

        if (! $color) {
            $color = Color::query()->create([
                'color_name' => trim($data['color_name']),
                'color_code' => $data['color_code'],
            ]);
        }

        return $this->isApiRequest()
            ? $this->apiResponse($color, 200, 'Color is ready to use.')
            : redirect()->back()->with('success', 'Color is ready to use.');
    }

    protected function isApiRequest()
    {
        return request()->expectsJson() || request()->is('api/*');
    }
}
