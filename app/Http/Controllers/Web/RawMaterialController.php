<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\RawMaterials;

class RawMaterialController extends Controller
{
    public function __construct(RawMaterials $materials)
    {
        parent::__construct($materials);
    }
}
