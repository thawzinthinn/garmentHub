<?php

namespace App\Services;

use App\Contracts\WageLedgerInterface;
use App\Models\WageLedgerEntry;

class WageLedger extends Common
{
    protected WageLedgerInterface $ledger;

    public function __construct(WageLedgerInterface $ledger)
    {
        parent::__construct($ledger);
        $this->ledger = $ledger;
    }

    public function getIndexData(): array
    {
        $ownerId = (int) auth()->id();

        return [
            'employees' => $this->employees($ownerId),
            'wages' => $this->entries($ownerId),
        ];
    }

    public function employees(int $ownerId): array
    {
        return $this->ledger->employees($ownerId);
    }

    public function entries(int $ownerId): array
    {
        return $this->ledger->entries($ownerId);
    }

    public function getModelInstance(): WageLedgerEntry
    {
        return $this->ledger->getModelInstance();
    }
}
