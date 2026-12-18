<?php

namespace App\Contracts;

interface WageLedgerInterface extends BaseInterface
{
    public function employees(int $ownerId): array;

    public function entries(int $ownerId): array;

    public function entriesForEmployee(int $employeeId): array;

    public function employeeEntry(int $entryId, int $employeeId): \App\Models\WageLedgerEntry;

    public function acceptForEmployee(int $entryId, int $employeeId): void;

}
