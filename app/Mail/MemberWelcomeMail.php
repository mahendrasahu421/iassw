<?php

namespace App\Mail;

use App\Models\EmailTemplate;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MemberWelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    protected ?array $renderedDynamic = null;

    public function __construct(
        public string $memberName,
        public string $planName,
        public ?string $membershipNumber = null,
        public ?string $startsAt = null,
        public ?string $expiresAt = null,
        public bool $isLifetime = false,
        public ?string $loginEmail = null,
        public ?string $tempPassword = null,
        public ?int $membershipPlanId = null,
        public ?string $countryName = null,
        public ?string $institutionName = null,
        public ?string $amountPaid = null,
        public string $currency = 'USD',
        public ?string $validityPeriod = null,
        public ?string $membershipYear = null,
        public ?string $durationLabel = null,
        public bool $isRenewal = false,
    ) {
        $slug = $this->isRenewal ? 'membership_renewal_confirmation' : 'membership_welcome';
        $tpl  = EmailTemplate::resolveFor($slug, $this->membershipPlanId);
        if (!$tpl && $this->isRenewal) {
            $tpl = EmailTemplate::resolveFor('membership_welcome', $this->membershipPlanId);
        }

        if ($tpl) {
            $vars = [
                'member_name'       => $this->memberName,
                'membership_number' => $this->membershipNumber ?: 'Assigned Upon Activation',
                'plan_name'         => $this->planName,
                'institution_name'  => $this->institutionName ?: '',
                'country_name'      => $this->countryName ?: 'International',
                'amount_paid'       => $this->amountPaid !== null ? $this->amountPaid : '',
                'currency'          => $this->currency ?: 'USD',
                'duration_label'    => $this->durationLabel ?: ($this->isLifetime ? 'Lifetime' : 'one year'),
                'membership_year'   => $this->membershipYear ?: ($this->isLifetime ? 'Lifetime' : date('Y')),
                'valid_from'        => $this->startsAt ?: now()->format('d/m/y'),
                'valid_until'       => $this->isLifetime ? 'Lifetime (No Renewal Required)' : ($this->expiresAt ?: '31 December ' . date('Y')),
                'validity_period'   => $this->validityPeriod ?: ($this->isLifetime ? 'Lifetime (Permanent Standing)' : (($this->startsAt ?: '') . ' to ' . ($this->expiresAt ?: ''))),
                'payment_date'      => now()->format('d/m/y'),
                'login_email'       => $this->loginEmail ?: '',
                'temp_password'     => $this->tempPassword ?: '',
                'portal_url'        => url('/members/portal'),
                'certificate_url'   => url('/members/portal/certificate'),
                'renew_url'         => url('/members/join'),
                'site_url'          => 'www.iassw-aiets.org',
            ];

            $rendered = $tpl->render($vars);

            // Append portal credentials box automatically if new login credentials were generated
            if ($this->loginEmail && $this->tempPassword && !str_contains($rendered['body'], $this->tempPassword)) {
                $rendered['body'] .= '<div style="margin:20px 0;padding:16px 20px;background:#f8fafc;border:1px solid #cbd5e1;border-radius:8px;font-size:14px;">'
                    . '<strong style="color:#0c4c81;display:block;margin-bottom:6px;">Your Member Portal Login Credentials</strong>'
                    . '<div><strong>Login Email:</strong> ' . e($this->loginEmail) . '</div>'
                    . '<div><strong>Temporary Password:</strong> <code style="font-weight:bold;">' . e($this->tempPassword) . '</code></div>'
                    . '</div>';
            }

            $this->renderedDynamic = $rendered;
        }
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->renderedDynamic['subject'] ?? 'Welcome to IASSW — Your Membership Confirmation',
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
            view: 'emails.member-welcome',
        );
    }
}
