<?php

namespace App\Contracts;

interface WageLedgerInterface extends BaseInterface
{
    public function employees(int $ownerId): array;

    public function entries(int $ownerId): array;
}
