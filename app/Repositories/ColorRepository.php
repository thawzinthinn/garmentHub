<?php

namespace App\Repositories;

use App\Contracts\ColorInterface;

class ColorRepository extends BaseRepository implements ColorInterface
{
    public function __construct()
    {
        parent::__construct('Color');
    }
}
