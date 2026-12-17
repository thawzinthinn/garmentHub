<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EmployeeJoinRequestDecisionMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly string $employeeName,
        public readonly string $businessOwnerName,
        public readonly ?string $businessName,
        public readonly string $decision,
    ) {
    }

    public function build(): self
    {
        $subject = $this->decision === 'approved'
            ? 'Your employee join request was approved'
            : 'Update on your employee join request';

        return $this->subject($subject)
            ->view('emails.employee-access-request-decision');
    }
}
