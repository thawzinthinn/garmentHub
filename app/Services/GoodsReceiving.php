<?php

namespace App\Services;

use App\Contracts\GoodsReceivingInterface;
use App\Models\Quotation;

class GoodsReceiving extends Common
{
    private readonly GoodsReceivingInterface $receiving;
    public function __construct(GoodsReceivingInterface $receiving)
    {
        parent::__construct($receiving);
        $this->receiving = $receiving;
    }

    public function getModelInstance(): Quotation
    {
        return $this->receiving->getModelInstance();
    }

    public function getIndexData(): array
    {
        return [
            'transferredRequests' => $this->receiving->transferredRequestsForEmployee((int) auth()->id()),
            'roleSlug' => (string) request()->route('roleSlug'),
        ];
    }

    public function canReceive(int $quotationId, int $employeeId): bool
    {
        return $this->receiving->canReceive($quotationId, $employeeId);
    }

    public function recordReceipt(int $quotationId, int $employeeId, array $received, array $rejected, array $reasons, ?string $note): void
    {
        $this->receiving->recordReceipt($quotationId, $employeeId, $received, $rejected, $reasons, $note);
    }

    public function reviewDamageReport(int $receiptId, int $ownerUserId, ?string $note): void
    {
        $this->receiving->reviewDamageReport($receiptId, $ownerUserId, $note);
    }

    public function historyForBusinessOwner(int $ownerUserId): array
    {
        return $this->receiving->historyForBusinessOwner($ownerUserId);
    }
}
