<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\CustomersRequest;
use App\Models\Customer;
use App\Services\Customers;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function __construct(Customers $customers)
    {
        parent::__construct($customers);
    }

    public function index(): JsonResponse
    {
        $this->authorize('viewAny', Customer::class);

        return response()->json([
            'data' => $this->service->forCurrentOwner()
                ->map(fn (Customer $customer): array => $this->customerData($customer))
                ->values(),
            'businesses' => $this->service->businessesForCurrentOwner(),
        ]);
    }

    public function createCustomer(CustomersRequest $request): JsonResponse
    {
        $this->authorize('create', Customer::class);

        $customer = $this->service->create($request->validated())
            ->load(['business:id,business_name', 'status:id,key,value']);

        return response()->json([
            'message' => __('Customer added successfully.'),
            'data' => $this->customerData($customer),
        ], 201);
    }

    public function updateCustomer(CustomersRequest $request, int $id): JsonResponse
    {
        $customer = $this->service->findById($id);
        $this->authorize('update', $customer);

        $customer = $this->service->update($id, $request->validated())
            ->load(['business:id,business_name', 'status:id,key,value']);

        return response()->json([
            'message' => __('Customer updated successfully.'),
            'data' => $this->customerData($customer),
        ]);
    }

    public function deleteCustomer(Request $request, int $id): JsonResponse
    {
        $customer = $this->service->findById($id);
        $this->authorize('delete', $customer);
        $this->service->delete($id);

        return response()->json([
            'message' => __('Customer deleted successfully.'),
        ]);
    }

    private function customerData(Customer $customer): array
    {
        return [
            'id' => $customer->id,
            'name' => $customer->customer_name,
            'code' => $customer->customer_code,
            'phone' => $customer->phone,
            'business' => $customer->company_name,
            'business_id' => $customer->business_id,
            'business_name' => $customer->business?->business_name,
            'status' => $customer->status?->key ?? 'inactive',
            'joined' => $customer->created_at?->toDateString(),
        ];
    }
}
