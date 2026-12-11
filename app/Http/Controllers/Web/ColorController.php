<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\Colors;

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

    protected function isApiRequest()
    {
        return request()->expectsJson() || request()->is('api/*');
    }
}
