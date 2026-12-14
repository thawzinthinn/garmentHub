<?php

namespace App\Contracts;

interface AccessRequestInterface extends BaseInterface
{
    public function accessRequestsData(int $ownerUserId): array;

    public function businessesForEmployeeRegistration(): array;

    public function createEmployeeRegistrationRequest(int $userId, int $businessOwnerId): void;

    public function reviewRequest(int $requestId, int $ownerUserId, string $decision): void;
}
