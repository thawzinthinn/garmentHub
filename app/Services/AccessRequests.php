<?php

namespace App\Services;

use App\Contracts\AccessRequestInterface;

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

    public function reviewRequest(int $requestId, int $ownerUserId, string $decision): void
    {
        $this->requests->reviewRequest($requestId, $ownerUserId, $decision);
    }
}
