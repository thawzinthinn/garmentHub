<?php

namespace App\Contracts;

interface AccessRequestInterface extends BaseInterface
{
    public function accessRequestsData(int $ownerUserId): array;

    public function businessesForEmployeeRegistration(): array;

    public function availableBusinessOwnersForEmployee(int $employeeId): array;

    public function createEmployeeRegistrationRequest(int $userId, int $businessOwnerId): void;

    /**
     * @return array{
     *     employee_email: string,
     *     employee_name: string,
     *     business_owner_name: string,
     *     business_name: ?string,
     *     decision: string
     * }
     */
    public function reviewRequest(int $requestId, int $ownerUserId, string $decision): array;

    public function removeEmployee(int $employeeId, int $ownerUserId): void;
}
