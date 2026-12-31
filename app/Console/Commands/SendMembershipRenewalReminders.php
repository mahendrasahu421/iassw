<?php

namespace App\Console\Commands;

use App\Mail\MembershipRenewalReminderMail;
use App\Models\ArmMember;
use App\Models\ArmSubscriptionPlan;
use App\Models\MembershipReminderLog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendMembershipRenewalReminders extends Command
{
    protected $signature = 'membership:send-renewal-reminders {--dry-run : Preview eligible members without sending emails}';

    protected $description = 'Send automated membership renewal reminders 1 month (30 days) and 15 days before expiry. Automatically stops once renewed.';

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $plans = ArmSubscriptionPlan::pluck('arm_subscription_plan_name', 'arm_subscription_plan_id')->toArray();

        $windows = [
            '30_days' => ['min' => 29, 'max' => 31, 'label' => 30],
            '15_days' => ['min' => 14, 'max' => 16, 'label' => 15],
        ];

        $totalSent = 0;
        $totalSkipped = 0;

        foreach ($windows as $type => $cfg) {
            $from = now()->addDays($cfg['min'])->startOfDay();
            $to = now()->addDays($cfg['max'])->endOfDay();

            $members = ArmMember::query()
                ->where('is_paid', true)
                ->where('is_lifetime', false)
                ->where('arm_primary_status', 1)
                ->whereNotNull('membership_expires_at')
                ->whereBetween('membership_expires_at', [$from, $to])
                ->get();

            foreach ($members as $m) {
                $email = trim((string) $m->arm_user_email);
                if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $totalSkipped++;
                    continue;
                }

                $expiryDate = $m->membership_expires_at->toDateString();

                // Skip if reminder already sent for this exact expiry cycle (automatically resets if renewed to a new expiry date!)
                $alreadySent = MembershipReminderLog::where('arm_member_id', $m->arm_member_id)
                    ->where('reminder_type', $type)
                    ->whereDate('expiry_date_snapshot', $expiryDate)
                    ->exists();

                if ($alreadySent) {
                    $totalSkipped++;
                    continue;
                }

                $planName = ($m->latest_plan_id && isset($plans[$m->latest_plan_id]))
                    ? $plans[$m->latest_plan_id]
                    : 'IASSW Annual Membership';

                $daysLeft = max(1, (int) now()->startOfDay()->diffInDays($m->membership_expires_at->copy()->startOfDay(), false));

                if ($dryRun) {
                    $this->line("[DRY-RUN] {$type} -> {$email} ({$m->arm_display_name}), expires {$expiryDate}");
                    $totalSent++;
                    continue;
                }

                try {
                    Mail::to($email)->send(new MembershipRenewalReminderMail(
                        memberName: $m->arm_display_name ?: $m->arm_user_login,
                        planName: $planName,
                        expiryDate: $m->membership_expires_at->format('d/m/y'),
                        daysRemaining: $daysLeft,
                        renewUrl: url('/members/portal'),
                        membershipNumber: $m->membership_number ?: ('IASSW-' . $m->arm_member_id),
                    ));

                    MembershipReminderLog::create([
                        'arm_member_id'        => $m->arm_member_id,
                        'user_id'              => null,
                        'email'                => $email,
                        'reminder_type'        => $type,
                        'expiry_date_snapshot' => $expiryDate,
                        'sent_at'              => now(),
                    ]);

                    $totalSent++;
                } catch (\Throwable $e) {
                    Log::error("Renewal reminder failed for {$email}: " . $e->getMessage());
                    $this->error("Failed for {$email}: " . $e->getMessage());
                }
            }
        }

        $this->info("Renewal reminders complete: sent={$totalSent}, skipped={$totalSkipped}" . ($dryRun ? ' (DRY RUN)' : ''));
        return self::SUCCESS;
    }
}
