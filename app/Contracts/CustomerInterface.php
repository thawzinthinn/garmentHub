<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

interface CustomerInterface extends BaseInterface
{
    public function forCurrentOwner(): Builder;

    public function businessesForCurrentOwner(): Collection;
}
