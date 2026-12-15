<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\FinishedGoods;

class FinishedGoodsController extends Controller
{
    public function __construct(FinishedGoods $goods)
    {
        parent::__construct($goods);
    }
}
