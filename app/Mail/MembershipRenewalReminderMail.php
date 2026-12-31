<?php

namespace App\Mail;

use App\Models\EmailTemplate;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MembershipRenewalReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    protected ?array $renderedDynamic = null;

    public function __construct(
        public string $memberName,
        public string $planName,
        public string $expiryDate,
        public int $daysRemaining,
        public string $renewUrl,
        public ?string $membershipNumber = null,
    ) {
        $tpl = EmailTemplate::resolveFor('membership_renewal_reminder');
        if ($tpl) {
            $this->renderedDynamic = $tpl->render([
                'member_name'       => $this->memberName,
                'plan_name'         => $this->planName,
                'membership_number' => $this->membershipNumber ?: 'N/A',
                'valid_until'       => $this->expiryDate,
                'days_remaining'    => (string) $this->daysRemaining,
                'renew_url'         => $this->renewUrl,
                'portal_url'        => url('/members/portal'),
            ]);
        }
    }

    public function envelope(): Envelope
    {
        $tag = $this->daysRemaining <= 15 ? '15-Day' : '30-Day';
        return new Envelope(
            subject: $this->renderedDynamic['subject'] ?? "IASSW Membership Renewal Reminder ({$tag} Notice)",
        );
    }

    public function content(): Content
    {
        if ($this->renderedDynamic) {
            return new Content(
                view: 'emails.dynamic-template',
                with: [
                    'subjectLine' => $this->renderedDynamic['subject'],
                    'bodyHtml'    => $this->renderedDynamic['body'],
                ],
            );
        }

        return new Content(
            view: 'emails.renewal-reminder',
        );
    }
}
