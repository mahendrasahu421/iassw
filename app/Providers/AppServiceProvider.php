<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Event::listen(MessageSending::class, function (MessageSending $event): void {
            $rawBcc = null;
            try {
                $rawBcc = Setting::get('mail_bcc_emails', null);
            } catch (\Throwable $e) {
                $rawBcc = null;
            }

            if ($rawBcc !== null) {
                $candidates = preg_split('/[\r\n,;]+/', (string) $rawBcc) ?: [];
            } else {
                $candidates = (array) config('mail.bcc', []);
            }

            $existing = [];
            foreach (['getTo', 'getCc', 'getBcc'] as $getter) {
                if (method_exists($event->message, $getter)) {
                    foreach ((array) $event->message->{$getter}() as $addrObj) {
                        if (is_object($addrObj) && method_exists($addrObj, 'getAddress')) {
                            $existing[strtolower($addrObj->getAddress())] = true;
                        }
                    }
                }
            }

            foreach ($candidates as $candidate) {
                $email = trim((string) $candidate);
                if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    continue;
                }
                $key = strtolower($email);
                if (isset($existing[$key])) {
                    continue;
                }
                $event->message->addBcc($email);
                $existing[$key] = true;
            }
        });
    }
}
