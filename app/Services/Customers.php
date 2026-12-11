<?php

namespace App\Services;

use App\Contracts\CustomerInterface;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Facades\DB;

class Customers extends Common
{
    protected CustomerInterface $customers;

    public function __construct(CustomerInterface $customers)
    {
        parent::__construct($customers);

        $this->customers = $customers;
    }

    public function forCurrentOwner(): EloquentCollection
    {
        return $this->customers->forCurrentOwner()
            ->with(['business:id,business_name', 'status:id,key,value'])
            ->orderByDesc('customers.created_at')
            ->get();
    }

    public function businessesForCurrentOwner()
    {
        return $this->customers->businessesForCurrentOwner();
    }

    public function create(array $data): Customer
    {
        return $this->customers->create($this->withStatusId($data));
    }

    public function update(int $id, array $data): Customer
    {
        return $this->customers->update($id, $this->withStatusId($data));
    }

    private function withStatusId(array $data): array
    {
        if (array_key_exists('status', $data)) {
            $statusId = DB::table('master_data_items as items')
                ->join('master_data_categories as categories', 'categories.id', '=', 'items.master_data_category_id')
                ->where('categories.key', 'status')
                ->where('items.key', $data['status'])
                ->where('items.is_active', true)
                ->value('items.id');

            abort_unless($statusId, 422, 'The selected customer status is not configured.');

            $data['customer_status_id'] = (int) $statusId;
            unset($data['status']);
        }

        return $data;
    }
}
