<?php

namespace App\Services;

use App\Repositories\BusinessStatusRepository;

class BusinessStatusService
{
    public function __construct(private readonly BusinessStatusRepository $businesses)
    {
    }

    public function update(int $businessId, string $status): void
    {
        $statusId = $this->businesses->statusId($status);
        abort_unless($statusId, 409, 'The requested business status is not configured.');
        abort_unless($this->businesses->update($businessId, $statusId), 404);
    }
}
