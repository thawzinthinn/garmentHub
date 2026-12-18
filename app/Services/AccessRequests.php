<?php

namespace App\Services;

use App\Contracts\AccessRequestInterface;
use App\Mail\EmployeeJoinRequestDecisionMail;
use Illuminate\Support\Facades\Mail;

class AccessRequests extends Common
{
    private readonly AccessRequestInterface $requests;

    public function __construct(AccessRequestInterface $requests)
    {
        parent::__construct($requests);
        $this->requests = $requests;
    }

    public function getIndexData(): array
    {
        return [
            'accessRequests' => $this->requests->accessRequestsData((int) request()->user()->getKey()),
            'roleSlug' => (string) request()->route('roleSlug'),
        ];
    }

    public function availableBusinessOwnersForEmployee(int $employeeId): array
    {
        return $this->requests->availableBusinessOwnersForEmployee($employeeId);
    }

    public function requestToJoin(int $userId, int $businessOwnerId): void
    {
        $this->requests->createEmployeeRegistrationRequest($userId, $businessOwnerId);
    }

    public function reviewRequest(int $requestId, int $ownerUserId, string $decision): void
    {
        $details = $this->requests->reviewRequest($requestId, $ownerUserId, $decision);

        Mail::to($details['employee_email'])->send(new EmployeeJoinRequestDecisionMail(
            employeeName: $details['employee_name'],
            businessOwnerName: $details['business_owner_name'],
            businessName: $details['business_name'],
            decision: $details['decision'],
        ));
    }

    public function removeEmployee(int $employeeId, int $ownerUserId): void
    {
        $this->requests->removeEmployee($employeeId, $ownerUserId);
    }
}
