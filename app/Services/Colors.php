<?php

namespace App\Services;

use App\Contracts\ColorInterface;

class Colors extends Common
{
    public function __construct(ColorInterface $colors)
    {
        parent::__construct($colors);
    }
}
