<?php

namespace Tests\Feature;

use App\Models\User;
use App\Repositories\AccessRequestRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class EmployeeJoinRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_join_request_is_visible_to_owner_and_creates_notification(): void
    {
        $owner = User::factory()->create(['account_type' => 'business_owner']);
        $employee = User::factory()->create([
            'account_type' => 'employee',
            'first_name' => 'May',
            'last_name' => 'Aung',
        ]);

        $roleId = DB::table('roles')->insertGetId([
            'name' => 'employer',
            'guard_name' => 'web',
            'role_scope' => 'business',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $pendingStatusId = $this->createMasterDataItem('status', 'pending');
        $requestTypeId = $this->createMasterDataItem('business-access-request-type', 'join-business');

        $repository = app(AccessRequestRepository::class);
        $repository->createEmployeeRegistrationRequest(
            (int) $employee->getKey(),
            (int) $owner->getKey()
        );

        $request = DB::table('business_access_requests')
            ->where('user_id', $employee->getKey())
            ->first();

        $this->assertNotNull($request);
        $this->assertNull($request->business_id);
        $this->assertSame((int) $owner->getKey(), (int) $request->business_owner_id);
        $this->assertSame($roleId, (int) $request->requested_business_role_id);
        $this->assertSame($requestTypeId, (int) $request->request_type_id);
        $this->assertSame(
            'pending',
            $repository->accessRequestsData((int) $owner->getKey())[0]['status']
        );

        $this->assertDatabaseHas('notifications', [
            'user_id' => $owner->getKey(),
            'notification_type_id' => $pendingStatusId,
            'title' => 'Employee join request',
            'related_type' => 'business_employee_join_request',
            'related_id' => $request->id,
        ]);
    }

    private function createMasterDataItem(string $categoryKey, string $itemKey): int
    {
        $categoryId = DB::table('master_data_categories')->insertGetId([
            'key' => $categoryKey,
            'name' => $categoryKey,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return DB::table('master_data_items')->insertGetId([
            'master_data_category_id' => $categoryId,
            'key' => $itemKey,
            'value' => ucfirst($itemKey),
            'label' => ucfirst($itemKey),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
