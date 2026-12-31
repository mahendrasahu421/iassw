<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\BackupService;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public const SOCIAL_PLATFORMS = [
        'social_facebook' => [
            'label'   => 'Facebook Page URL',
            'base'    => 'https://www.facebook.com/',
            'pattern' => '#^https?://(?:www\.|m\.)?(?:facebook\.com|fb\.com)/?#i',
        ],
        'social_linkedin' => [
            'label'   => 'LinkedIn Profile URL',
            'base'    => 'https://www.linkedin.com/',
            'pattern' => '#^https?://(?:[a-z]{2,3}\.)?(?:www\.)?linkedin\.com/?#i',
        ],
        'social_x' => [
            'label'   => 'X (Twitter) Profile URL',
            'base'    => 'https://x.com/',
            'pattern' => '#^https?://(?:www\.)?(?:x\.com|twitter\.com)/?#i',
        ],
        'social_youtube' => [
            'label'   => 'YouTube Channel URL',
            'base'    => 'https://www.youtube.com/',
            'pattern' => '#^https?://(?:www\.|m\.)?(?:youtube\.com|youtu\.be)/?#i',
        ],
    ];

    /**
     * Extract clean username/path handle from a stored full social URL.
     */
    public static function extractSocialHandle(string $key, ?string $value): string
    {
        $raw = trim((string) ($value ?? ''));
        if ($raw === '' || $raw === '#') {
            return '';
        }

        if ($key === 'social_rss') {
            $raw = preg_replace('#^https?://[^/]+#i', '', $raw);
            return ltrim((string) $raw, '/');
        }

        if (isset(self::SOCIAL_PLATFORMS[$key])) {
            $stripped = preg_replace(self::SOCIAL_PLATFORMS[$key]['pattern'], '', $raw);
            return ltrim((string) $stripped, '/');
        }

        return $raw;
    }

    /**
     * Build a canonical full URL from a social handle/path.
     */
    public static function buildSocialUrl(string $key, ?string $input): string
    {
        $handle = self::extractSocialHandle($key, $input);
        // Strip whitespace and disallow unsafe schemes
        $handle = preg_replace('/[\r\n\t\s]+/', '', $handle);
        if ($handle === '' || preg_match('/^(?:javascript|data|vbscript):/i', $handle)) {
            return '';
        }

        if ($key === 'social_rss') {
            return '/' . ltrim($handle, '/');
        }

        if (isset(self::SOCIAL_PLATFORMS[$key])) {
            return self::SOCIAL_PLATFORMS[$key]['base'] . ltrim($handle, '/');
        }

        return $handle;
    }

    /**
     * Display the Setting Master panel with tabs for Company, Contact, Social, SEO, Backups, and System.
     */
    public function index(BackupService $backupService)
    {
        $settingsByGroup = Setting::all()->groupBy('group');
        $dbStats = $backupService->getDatabaseStats();
        $backups = $backupService->listBackups();

        return view('backend.settings.index', compact('settingsByGroup', 'dbStats', 'backups'));
    }

    /**
     * Save updated settings across all tabs.
     */
    public function update(Request $request)
    {
        $submitted = $request->except(['_token', 'active_tab']);
        $activeTab = $request->get('active_tab', 'company');

        // Handle boolean toggles that don't send values when unchecked
        $booleanKeys = ['maintenance_mode', 'registration_enabled', 'newsletter_enabled', 'recaptcha_enabled'];
        foreach ($booleanKeys as $bKey) {
            if ($request->has("settings_{$bKey}_present") || $request->has($bKey)) {
                $val = $request->has($bKey) ? '1' : '0';
                $setting = Setting::where('key', $bKey)->first();
                if ($setting) {
                    $setting->update(['value' => $val]);
                } else {
                    Setting::create([
                        'key'   => $bKey,
                        'group' => 'system',
                        'type'  => 'boolean',
                        'label' => ucwords(str_replace('_', ' ', $bKey)),
                        'value' => $val,
                    ]);
                }
            }
        }

        $socialHandleMap = [
            'social_facebook_handle' => 'social_facebook',
            'social_linkedin_handle' => 'social_linkedin',
            'social_x_handle'        => 'social_x',
            'social_youtube_handle'  => 'social_youtube',
            'social_rss_path'        => 'social_rss',
        ];

        $socialKeys = [
            'social_facebook' => 'Facebook Page URL',
            'social_linkedin' => 'LinkedIn Profile URL',
            'social_x'        => 'X (Twitter) Profile URL',
            'social_youtube'  => 'YouTube Channel URL',
            'social_rss'      => 'RSS Feed Route',
        ];

        $upsertSystemKeys = [
            'recaptcha_site_key'         => 'Google reCAPTCHA v3 Site Key',
            'recaptcha_secret_key'       => 'Google reCAPTCHA v3 Secret Key',
            'contact_notification_email' => 'Enquiry Notification Email',
            'mail_bcc_emails'            => 'Global Mail BCC Recipients',
        ];

        foreach ($submitted as $key => $value) {
            if (in_array($key, $booleanKeys)) {
                continue;
            }

            if ($key === 'mail_bcc_emails') {
                $rawList = preg_split('/[\r\n,;]+/', (string) ($value ?? '')) ?: [];
                $validEmails = [];
                $invalidEmails = [];
                foreach ($rawList as $item) {
                    $email = trim($item);
                    if ($email === '') {
                        continue;
                    }
                    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $validEmails[strtolower($email)] = $email;
                    } else {
                        $invalidEmails[] = $email;
                    }
                }
                if (!empty($invalidEmails)) {
                    return redirect()->route('admin.settings.index', ['tab' => $activeTab])
                        ->withInput()
                        ->with('error', 'Invalid BCC email address(es): ' . implode(', ', $invalidEmails));
                }
                Setting::updateOrCreate(
                    ['key' => $key],
                    [
                        'group' => 'system',
                        'type'  => 'text',
                        'label' => $upsertSystemKeys[$key],
                        'value' => implode(', ', array_values($validEmails)),
                    ]
                );
                continue;
            }

            if (array_key_exists($key, $upsertSystemKeys)) {
                Setting::updateOrCreate(
                    ['key' => $key],
                    [
                        'group' => 'system',
                        'type'  => 'text',
                        'label' => $upsertSystemKeys[$key],
                        'value' => trim((string) ($value ?? '')),
                    ]
                );
                continue;
            }

            if (array_key_exists($key, $socialHandleMap)) {
                $targetKey = $socialHandleMap[$key];
                $fullUrl = self::buildSocialUrl($targetKey, is_string($value) ? $value : '');
                Setting::updateOrCreate(
                    ['key' => $targetKey],
                    [
                        'group' => 'social',
                        'type'  => 'text',
                        'label' => $socialKeys[$targetKey],
                        'value' => $fullUrl,
                    ]
                );
                continue;
            }

            if (array_key_exists($key, $socialKeys)) {
                $fullUrl = self::buildSocialUrl($key, is_string($value) ? $value : '');
                Setting::updateOrCreate(
                    ['key' => $key],
                    [
                        'group' => 'social',
                        'type'  => 'text',
                        'label' => $socialKeys[$key],
                        'value' => $fullUrl,
                    ]
                );
                continue;
            }

            $setting = Setting::where('key', $key)->first();
            if ($setting) {
                $setting->update(['value' => $value]);
            }
        }

        Setting::clearCache();

        return redirect()->route('admin.settings.index', ['tab' => $activeTab])
            ->with('success', 'Settings updated successfully.');
    }

    /**
     * Generate a new database backup.
     */
    public function createBackup(BackupService $backupService)
    {
        try {
            $backup = $backupService->createBackup();
            return redirect()->route('admin.settings.index', ['tab' => 'backup'])
                ->with('success', "Database backup created successfully! File: {$backup['filename']} ({$backup['size_formatted']}, {$backup['tables_count']} tables).");
        } catch (\Throwable $e) {
            return redirect()->route('admin.settings.index', ['tab' => 'backup'])
                ->with('error', "Backup failed: " . $e->getMessage());
        }
    }

    /**
     * Download an existing backup archive.
     */
    public function downloadBackup(string $filename, BackupService $backupService)
    {
        return $backupService->downloadBackup($filename);
    }

    /**
     * Delete an existing backup file.
     */
    public function deleteBackup(string $filename, BackupService $backupService)
    {
        $deleted = $backupService->deleteBackup($filename);

        if ($deleted) {
            return redirect()->route('admin.settings.index', ['tab' => 'backup'])
                ->with('success', "Backup file '{$filename}' deleted successfully.");
        }

        return redirect()->route('admin.settings.index', ['tab' => 'backup'])
            ->with('error', "Could not delete backup file '{$filename}'.");
    }
}
