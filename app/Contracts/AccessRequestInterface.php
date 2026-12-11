<?php

namespace App\Contracts;

interface AccessRequestInterface extends BaseInterface
{
    public function accessRequestsData(int $ownerUserId): array;
}
