<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Builder;

interface RfqInterface extends BaseInterface
{
    public function businessOwnerRfqData(int $ownerUserId): array;

    public function forCurrentOwner(): Builder;
}
