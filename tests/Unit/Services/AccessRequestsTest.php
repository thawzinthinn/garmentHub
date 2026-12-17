<?php

namespace Tests\Unit\Services;

use App\Contracts\AccessRequestInterface;
use App\Mail\EmployeeJoinRequestDecisionMail;
use App\Services\AccessRequests;
use Illuminate\Support\Facades\Mail;
use Mockery;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AccessRequestsTest extends TestCase
{
    #[DataProvider('decisionCases')]
    public function test_it_emails_the_employee_after_the_owner_decides(
        string $decision,
        string $subjectFragment,
    ): void {
        Mail::fake();

        $details = [
            'employee_email' => 'employee@example.com',
            'employee_name' => 'Employee One',
            'business_owner_name' => 'Owner One',
            'business_name' => 'Example Business',
            'decision' => $decision,
        ];

        $repository = Mockery::mock(AccessRequestInterface::class);
        $repository->shouldReceive('reviewRequest')
            ->once()
            ->with(15, 8, $decision)
            ->andReturn($details);

        (new AccessRequests($repository))->reviewRequest(15, 8, $decision);

        Mail::assertSent(EmployeeJoinRequestDecisionMail::class, function ($mail) use ($details, $subjectFragment): bool {
            return $mail->hasTo($details['employee_email'])
                && $mail->employeeName === $details['employee_name']
                && $mail->businessOwnerName === $details['business_owner_name']
                && $mail->businessName === $details['business_name']
                && str_contains($mail->build()->subject, $subjectFragment);
        });
    }

    public static function decisionCases(): array
    {
        return [
            'approved' => ['approved', 'approved'],
            'rejected' => ['rejected', 'Update'],
        ];
    }
}
