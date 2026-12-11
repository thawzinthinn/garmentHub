<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Builder;

interface RfqInterface extends BaseInterface
{
    public function forCurrentOwner(): Builder;
}
