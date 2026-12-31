<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SecretariatEnquiry;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SecretariatPageController extends Controller
{
    public static function defaultSettings(): array
    {
        return [
            'meta_title'            => 'IASSW Secretariat & Operations – IASSW AIETS',
            'meta_description'      => 'Contact the IASSW Secretariat hosted at the University of Pretoria, South Africa. Meet the operational team managing global memberships, conferences, and communications.',
            'hero_image'            => 'images/headquater.svg',
            'hero_title'            => 'IASSW Secretariat',
            'hero_subtitle'         => 'The central operational nexus coordinating global university memberships, General Assemblies, and international academic communications.',
            'breadcrumb_badge'      => 'Administrative Headquarters',
            'btn1_text'             => 'Contact Secretariat',
            'btn1_url'              => '#inquiry-form',
            'btn2_text'             => 'Operational Team',
            'btn2_url'              => '#staff',
            'btn3_text'             => 'Headquarters Office',
            'btn3_url'              => '#headquarters',

            // Section 2: Headquarters & Host
            'hq_pill'               => 'Administrative Headquarters',
            'hq_heading'            => 'Hosting and Institutional Home',
            'hq_para1'              => 'The office of the International Association of Schools of Social Work (IASSW) is currently hosted through the institution of the President — <strong class="secretariat-hq-link">Prof. Antoinette Lombard</strong>, at the Department of Social Work, <strong class="secretariat-hq-link">University of Pretoria, South Africa.</strong>',
            'hq_para2'              => 'The Secretariat serves as the central administrative nexus for the association, facilitating coordination between regional associations (ASSWA, APASWE, EASSW, ALAEITS, NACASSW), managing membership databases, processing applications, and supporting the General Assembly and Board of Directors.',
            'hq_image'              => 'images/secretariat.svg',
            'hq_caption_title'      => 'Host Institution Contact',
            'hq_caption_sub'        => 'Hatfield Campus, Pretoria, 0002',

            // Section 3: Core Responsibilities
            'resp_heading'          => 'Secretariat Core Responsibilities',
            'resp_subtitle'         => 'Managing the foundational pillars that keep IASSW connected, compliant, and active globally.',

            // Section 4: Staff
            'staff_heading'         => 'Verified Secretariat Leadership & Staff',
            'staff_subtitle'        => 'Official office holders managing day-to-day operations and executive coordination.',

            // Section 5: Contact Banner & Form
            'contact_pill'          => 'Official Contact Details',
            'contact_heading'       => 'Get in Touch with the Secretariat',
            'contact_desc'          => 'Whether you need assistance with school or individual membership, invoices, general enquiries, or partnership opportunities, the Secretariat team is ready to assist you.',
            'form_title'            => 'Secretariat Contact CTA',
            'form_desc'             => 'Need immediate assistance with membership registration, payment issues, or submitting a resource to the Knowledge Hub? Send us a direct message.',
            'form_btn_text'         => 'Send Message to Secretariat',
            'form_success_msg'      => 'Thank you for contacting the IASSW Secretariat. Your enquiry has been received and our team will respond shortly.',
            'notification_email'    => 'communication@iassw-aiets.org',
        ];
    }

    public static function defaultResponsibilities(): array
    {
        return [
            [
                'id'          => 'resp_1',
                'title'       => 'Membership & Accounts',
                'description' => 'Processing school, individual, affiliate, and student membership applications, renewals, multi-year payments, and membership directories.',
                'icon_style'  => 'blue',
                'icon_type'   => 'members',
                'sort_order'  => 1,
                'is_active'   => true,
            ],
            [
                'id'          => 'resp_2',
                'title'       => 'Governance & Board Support',
                'description' => 'Coordinating Executive Board meetings, General Assembly documentation, constitutional reviews, and maintaining official archives and annual reports.',
                'icon_style'  => 'mint',
                'icon_type'   => 'governance',
                'sort_order'  => 2,
                'is_active'   => true,
            ],
            [
                'id'          => 'resp_3',
                'title'       => 'Communications & Enquiries',
                'description' => 'Distributing newsletters, managing general announcements, handling support queries from global educators, and coordinating UN NGO engagement.',
                'icon_style'  => 'blue',
                'icon_type'   => 'comms',
                'sort_order'  => 3,
                'is_active'   => true,
            ],
        ];
    }

    public static function defaultStaff(): array
    {
        return [
            [
                'id'          => 'stf_1',
                'name'        => 'Prof. Antoinette Lombard',
                'role'        => 'IASSW President (2024–2028)',
                'description' => 'Host Institution Head — University of Pretoria, South Africa',
                'footer_role' => 'Overall Association Leadership & Secretariat Oversight',
                'image'       => 'images/president-1.svg',
                'sort_order'  => 1,
                'is_active'   => true,
            ],
            [
                'id'          => 'stf_2',
                'name'        => 'Prof Janestic Twikirize',
                'role'        => 'Secretary and Membership Chair — Makerere University, Uganda',
                'description' => 'In these roles, she supports the effective governance of the Association, including its official records, Board processes and organisational continuity, while advancing membership growth, engagement and participation across IASSW’s global network.',
                'footer_role' => 'IASSW Secretary & Membership Chair',
                'image'       => 'images/president-1.svg',
                'sort_order'  => 2,
                'is_active'   => true,
            ],
            [
                'id'          => 'stf_3',
                'name'        => 'Rashmi Pandey',
                'role'        => 'Executive Officer',
                'description' => 'Day-to-Day Operations & Liaison',
                'footer_role' => 'Operational Management & Secretariat Communications',
                'image'       => 'images/president-1.svg',
                'sort_order'  => 3,
                'is_active'   => true,
            ],
        ];
    }

    public static function defaultContacts(): array
    {
        return [
            [
                'id'         => 'cnt_1',
                'label'      => 'General Enquiries',
                'value'      => 'communication@iassw-aiets.org',
                'url'        => 'mailto:communication@iassw-aiets.org',
                'icon_type'  => 'mail',
                'sort_order' => 1,
                'is_active'  => true,
            ],
            [
                'id'         => 'cnt_2',
                'label'      => 'Membership & Support',
                'value'      => 'support@iassw-aiets.org',
                'url'        => 'mailto:support@iassw-aiets.org',
                'icon_type'  => 'headset',
                'sort_order' => 2,
                'is_active'  => true,
            ],
        ];
    }

    public static function resolveAssetUrl(?string $path, string $fallback = 'images/headquater.svg'): string
    {
        $p = trim((string) ($path ?? ''));
        if ($p === '') {
            return asset($fallback);
        }
        if (Str::startsWith($p, ['http://', 'https://'])) {
            return $p;
        }
        return asset(ltrim($p, '/'));
    }

    public static function resolveContactHref(?string $url, ?string $value): string
    {
        $u = trim((string) ($url ?? ''));
        if ($u !== '') {
            if (Str::startsWith($u, ['mailto:', 'tel:', 'http://', 'https://', '#'])) {
                return $u;
            }
            return url($u);
        }
        $v = trim((string) ($value ?? ''));
        if ($v !== '' && filter_var($v, FILTER_VALIDATE_EMAIL)) {
            return 'mailto:' . $v;
        }
        return '#';
    }

    private static function loadCollection(string $settingKey, array $defaults): array
    {
        $raw = Setting::get($settingKey);
        if (is_string($raw) && $raw !== '') {
            $decoded = json_decode($raw, true);
            $items = is_array($decoded) ? $decoded : $defaults;
        } elseif (is_array($raw)) {
            $items = $raw;
        } else {
            $items = $defaults;
        }

        usort($items, fn ($a, $b) => ((int) ($a['sort_order'] ?? 0)) <=> ((int) ($b['sort_order'] ?? 0)));
        return array_values($items);
    }

    public static function getPageData(): array
    {
        $defaults = self::defaultSettings();
        $saved = Setting::where('group', 'secretariat')->pluck('value', 'key')->toArray();

        $settings = [];
        foreach ($defaults as $k => $v) {
            $dbKey = 'sec_' . $k;
            $settings[$k] = array_key_exists($dbKey, $saved) && $saved[$dbKey] !== null && $saved[$dbKey] !== ''
                ? (string) $saved[$dbKey]
                : $v;
        }

        return [
            'settings'         => $settings,
            'responsibilities' => self::loadCollection('sec_responsibilities', self::defaultResponsibilities()),
            'staff'            => self::loadCollection('sec_staff', self::defaultStaff()),
            'contacts'         => self::loadCollection('sec_contacts', self::defaultContacts()),
        ];
    }

    public function index()
    {
        $data = self::getPageData();
        $enquiries = Schema::hasTable('secretariat_enquiries')
            ? SecretariatEnquiry::with('country')->orderByDesc('id')->paginate(25)
            : collect();
        $newEnquiriesCount = Schema::hasTable('secretariat_enquiries')
            ? SecretariatEnquiry::where('status', 'new')->count()
            : 0;

        return view('backend.secretariat_page.index', array_merge($data, [
            'enquiries'         => $enquiries,
            'newEnquiriesCount' => $newEnquiriesCount,
        ]));
    }

    /**
     * Public frontend form submission handler for /about/secretariat.
     */
    public function submitEnquiry(Request $request)
    {
        // Basic honeypot spam guard
        if ($request->filled('website')) {
            return back()->with('secretariat_ok', self::getPageData()['settings']['form_success_msg']);
        }

        $validated = $request->validate([
            'name'    => 'required|string|max:160',
            'email'   => 'required|email|max:190',
            'message' => 'required|string|max:4000',
        ]);

        $captchaCheck = \App\Services\RecaptchaService::verify($request->input('g-recaptcha-response'), 'secretariat', $request->ip());
        if (!$captchaCheck['ok']) {
            return redirect(url('/about/secretariat') . '#inquiry-form')
                ->withInput()
                ->withErrors(['g-recaptcha-response' => $captchaCheck['error']]);
        }

        if (Schema::hasTable('secretariat_enquiries')) {
            SecretariatEnquiry::create([
                'source'     => 'secretariat',
                'name'       => trim($validated['name']),
                'email'      => trim($validated['email']),
                'message'    => trim($validated['message']),
                'status'     => 'new',
                'ip_address' => $request->ip(),
            ]);
        }

        $pageSettings = self::getPageData()['settings'];
        $recipient = trim((string) ($pageSettings['notification_email'] ?? Setting::get('contact_notification_email', '')));
        $this->sendEnquiryEmail($recipient, 'Secretariat Enquiry', $validated['name'], $validated['email'], null, null, $validated['message']);

        $successMsg = $pageSettings['form_success_msg']
            ?: 'Thank you for contacting the IASSW Secretariat. Your enquiry has been received and our team will respond shortly.';

        return redirect(url('/about/secretariat') . '#inquiry-form')->with('secretariat_ok', $successMsg);
    }

    /**
     * Public frontend form submission handler for /contact.
     */
    public function submitContactEnquiry(Request $request)
    {
        if ($request->filled('website')) {
            return redirect(url('/contact') . '#form')
                ->with('contact_ok', 'Thank you for contacting IASSW. Our team will get back to you shortly.');
        }

        $validated = $request->validate([
            'name'        => 'required|string|max:160',
            'email'       => 'required|email|max:190',
            'institution' => 'nullable|string|max:200',
            'country_id'  => 'nullable|exists:countries,id',
            'message'     => 'required|string|max:4000',
        ]);

        $captchaCheck = \App\Services\RecaptchaService::verify($request->input('g-recaptcha-response'), 'contact', $request->ip());
        if (!$captchaCheck['ok']) {
            return redirect(url('/contact') . '#form')
                ->withInput()
                ->withErrors(['g-recaptcha-response' => $captchaCheck['error']]);
        }

        $countryName = null;
        if (!empty($validated['country_id'])) {
            $countryName = \App\Models\Country::where('id', $validated['country_id'])->value('name');
        }

        if (Schema::hasTable('secretariat_enquiries')) {
            SecretariatEnquiry::create([
                'source'      => 'contact',
                'name'        => trim($validated['name']),
                'email'       => trim($validated['email']),
                'institution' => trim((string) ($validated['institution'] ?? '')) ?: null,
                'country_id'  => !empty($validated['country_id']) ? (int) $validated['country_id'] : null,
                'message'     => trim($validated['message']),
                'status'      => 'new',
                'ip_address'  => $request->ip(),
            ]);
        }

        $pageSettings = self::getPageData()['settings'];
        $recipient = trim((string) Setting::get('contact_notification_email', ''));
        if ($recipient === '') {
            $recipient = trim((string) ($pageSettings['notification_email'] ?? Setting::get('contact_email', 'communication@iassw-aiets.org')));
        }
        $this->sendEnquiryEmail(
            $recipient,
            'Contact Us Enquiry',
            $validated['name'],
            $validated['email'],
            $validated['institution'] ?? null,
            $countryName,
            $validated['message']
        );

        return redirect(url('/contact') . '#form')
            ->with('contact_ok', 'Thank you for contacting IASSW. Your enquiry has been received and our team will respond within 2–3 business days.');
    }

    private function sendEnquiryEmail(
        string $recipient,
        string $label,
        string $name,
        string $email,
        ?string $institution,
        ?string $country,
        string $message
    ): void {
        if ($recipient === '' || !filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            return;
        }
        try {
            $lines = [
                "New {$label}",
                '',
                "Name: {$name}",
                "Email: {$email}",
            ];
            if ($institution) {
                $lines[] = "Institution / Organisation: {$institution}";
            }
            if ($country) {
                $lines[] = "Country: {$country}";
            }
            $lines[] = '';
            $lines[] = "Message:";
            $lines[] = $message;

            $body = implode("\n", $lines);
            Mail::raw($body, function ($msg) use ($recipient, $label, $email, $name) {
                $msg->to($recipient)
                    ->replyTo($email, $name)
                    ->subject("New {$label} from {$name}");
            });
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning("Enquiry email failed ({$label}): " . $e->getMessage());
        }
    }

    private function imageValidatorRule(): \Closure
    {
        return function (string $attribute, $value, \Closure $fail) {
            if (!$value instanceof \Illuminate\Http\UploadedFile) {
                return;
            }
            $ext = strtolower($value->getClientOriginalExtension());
            $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];
            if (!in_array($ext, $allowed, true)) {
                $fail('Unsupported image format. Allowed: JPG, JPEG, PNG, WEBP, GIF, SVG.');
                return;
            }
            $mime = strtolower((string) $value->getMimeType());
            if ($ext === 'svg') {
                $svgMimes = ['image/svg+xml', 'image/svg', 'text/xml', 'application/xml', 'text/plain', 'text/html'];
                $content = @file_get_contents($value->getRealPath());
                if (!in_array($mime, $svgMimes, true) || $content === false || stripos($content, '<svg') === false) {
                    $fail('Invalid SVG image file.');
                    return;
                }
                if (preg_match('/<\s*script\b/i', $content)) {
                    $fail('SVG files containing scripts are not allowed.');
                    return;
                }
            } else {
                $rasterMimes = ['image/jpeg', 'image/pjpeg', 'image/png', 'image/webp', 'image/gif'];
                if (!in_array($mime, $rasterMimes, true)) {
                    $fail('Invalid image file.');
                    return;
                }
            }
        };
    }

    private function storeUploadedImage(\Illuminate\Http\UploadedFile $file, string $subDir): string
    {
        $dir = 'secretariat/' . trim($subDir, '/');
        $ext = strtolower($file->getClientOriginalExtension());
        if ($ext === 'svg') {
            $path = $file->storeAs($dir, Str::random(32) . '.svg', 'public');
        } else {
            $path = $file->store($dir, 'public');
        }
        return 'storage/' . $path;
    }

    public function updateSettings(Request $request)
    {
        if (!auth()->user()->canEdit('cms')) {
            abort(403, 'Permission Denied.');
        }

        $validated = $request->validate([
            'meta_title'         => 'nullable|string|max:200',
            'meta_description'   => 'nullable|string|max:500',
            'hero_title'         => 'required|string|max:200',
            'hero_subtitle'      => 'required|string|max:1000',
            'breadcrumb_badge'   => 'nullable|string|max:120',
            'btn1_text'          => 'nullable|string|max:80',
            'btn1_url'           => 'nullable|string|max:200',
            'btn2_text'          => 'nullable|string|max:80',
            'btn2_url'           => 'nullable|string|max:200',
            'btn3_text'          => 'nullable|string|max:80',
            'btn3_url'           => 'nullable|string|max:200',
            'hq_pill'            => 'nullable|string|max:120',
            'hq_heading'         => 'nullable|string|max:200',
            'hq_para1'           => 'nullable|string|max:2500',
            'hq_para2'           => 'nullable|string|max:2500',
            'hq_caption_title'   => 'nullable|string|max:160',
            'hq_caption_sub'     => 'nullable|string|max:220',
            'resp_heading'       => 'nullable|string|max:200',
            'resp_subtitle'      => 'nullable|string|max:500',
            'staff_heading'      => 'nullable|string|max:200',
            'staff_subtitle'     => 'nullable|string|max:500',
            'contact_pill'       => 'nullable|string|max:120',
            'contact_heading'    => 'nullable|string|max:200',
            'contact_desc'       => 'nullable|string|max:1000',
            'form_title'         => 'nullable|string|max:160',
            'form_desc'          => 'nullable|string|max:800',
            'form_btn_text'      => 'nullable|string|max:120',
            'form_success_msg'   => 'nullable|string|max:500',
            'notification_email' => 'nullable|email|max:190',
            'hero_image_file'    => ['nullable', 'file', 'max:6144', $this->imageValidatorRule()],
            'hq_image_file'      => ['nullable', 'file', 'max:6144', $this->imageValidatorRule()],
        ]);

        foreach (['hero_image' => 'hero_image_file', 'hq_image' => 'hq_image_file'] as $settingSuffix => $fileField) {
            if ($request->hasFile($fileField)) {
                $dbKey = 'sec_' . $settingSuffix;
                $old = Setting::get($dbKey, '');
                if (is_string($old) && str_starts_with($old, 'storage/')) {
                    Storage::disk('public')->delete(substr($old, 8));
                }
                $newPath = $this->storeUploadedImage($request->file($fileField), $settingSuffix === 'hero_image' ? 'hero' : 'hq');
                Setting::updateOrCreate(
                    ['key' => $dbKey],
                    [
                        'group' => 'secretariat',
                        'type'  => 'text',
                        'label' => 'Secretariat ' . ucwords(str_replace('_', ' ', $settingSuffix)),
                        'value' => $newPath,
                    ]
                );
            }
            unset($validated[$fileField]);
        }

        // Preserve safe inline formatting only for HQ paragraphs
        foreach (['hq_para1', 'hq_para2'] as $richKey) {
            if (array_key_exists($richKey, $validated) && $validated[$richKey] !== null) {
                $validated[$richKey] = strip_tags($validated[$richKey], '<strong><b><em><i><a><br>');
            }
        }

        foreach ($validated as $k => $val) {
            Setting::updateOrCreate(
                ['key' => 'sec_' . $k],
                [
                    'group' => 'secretariat',
                    'type'  => 'text',
                    'label' => 'Secretariat ' . ucwords(str_replace('_', ' ', $k)),
                    'value' => trim((string) ($val ?? '')),
                ]
            );
        }

        Setting::clearCache();

        return redirect()->route('admin.secretariat-page.index', ['tab' => 'tab-settings'])
            ->with('ok', 'Secretariat page settings saved successfully.');
    }

    private function sectionConfig(string $section): array
    {
        return match ($section) {
            'responsibilities' => ['key' => 'sec_responsibilities', 'defaults' => self::defaultResponsibilities(), 'tab' => 'tab-responsibilities', 'prefix' => 'resp_'],
            'staff'            => ['key' => 'sec_staff',            'defaults' => self::defaultStaff(),            'tab' => 'tab-staff',            'prefix' => 'stf_'],
            'contacts'         => ['key' => 'sec_contacts',         'defaults' => self::defaultContacts(),         'tab' => 'tab-contacts',         'prefix' => 'cnt_'],
            default            => abort(404),
        };
    }

    private function persistCollection(string $key, array $items): void
    {
        usort($items, fn ($a, $b) => ((int) ($a['sort_order'] ?? 0)) <=> ((int) ($b['sort_order'] ?? 0)));
        Setting::updateOrCreate(
            ['key' => $key],
            [
                'group' => 'secretariat',
                'type'  => 'textarea',
                'label' => ucwords(str_replace('_', ' ', $key)),
                'value' => json_encode(array_values($items), JSON_UNESCAPED_UNICODE),
            ]
        );
        Setting::clearCache();
    }

    public function saveItem(Request $request, string $section)
    {
        $cfg = $this->sectionConfig($section);
        $itemId = trim((string) $request->input('item_id', ''));
        $isEdit = $itemId !== '';

        if ($isEdit && !auth()->user()->canEdit('cms')) {
            abort(403, 'Permission Denied.');
        }
        if (!$isEdit && !auth()->user()->canCreate('cms')) {
            abort(403, 'Permission Denied.');
        }

        $items = self::loadCollection($cfg['key'], $cfg['defaults']);
        $existingIdx = null;
        $existingItem = null;
        if ($isEdit) {
            foreach ($items as $idx => $it) {
                if (($it['id'] ?? '') === $itemId) {
                    $existingIdx = $idx;
                    $existingItem = $it;
                    break;
                }
            }
            if ($existingIdx === null) {
                return redirect()->route('admin.secretariat-page.index', ['tab' => $cfg['tab']])
                    ->withErrors(['item' => 'Record not found.']);
            }
        }

        $nextOrder = count($items) + 1;

        if ($section === 'responsibilities') {
            $d = $request->validate([
                'title'       => 'required|string|max:160',
                'description' => 'required|string|max:1200',
                'icon_style'  => 'required|in:blue,mint',
                'icon_type'   => 'required|in:members,governance,comms',
                'sort_order'  => 'nullable|integer|min:0',
            ]);
            $record = [
                'id'          => $isEdit ? $itemId : $cfg['prefix'] . Str::random(8),
                'title'       => trim($d['title']),
                'description' => trim($d['description']),
                'icon_style'  => $d['icon_style'],
                'icon_type'   => $d['icon_type'],
                'sort_order'  => (int) ($d['sort_order'] ?? ($existingItem['sort_order'] ?? $nextOrder)),
                'is_active'   => $request->boolean('is_active', true),
            ];
        } elseif ($section === 'staff') {
            $d = $request->validate([
                'name'        => 'required|string|max:160',
                'role'        => 'required|string|max:220',
                'description' => 'nullable|string|max:1500',
                'footer_role' => 'nullable|string|max:220',
                'sort_order'  => 'nullable|integer|min:0',
                'photo_file'  => ['nullable', 'file', 'max:6144', $this->imageValidatorRule()],
            ]);
            $imagePath = $existingItem['image'] ?? 'images/president-1.svg';
            if ($request->hasFile('photo_file')) {
                if (str_starts_with($imagePath, 'storage/')) {
                    Storage::disk('public')->delete(substr($imagePath, 8));
                }
                $imagePath = $this->storeUploadedImage($request->file('photo_file'), 'staff');
            }
            $record = [
                'id'          => $isEdit ? $itemId : $cfg['prefix'] . Str::random(8),
                'name'        => trim($d['name']),
                'role'        => trim($d['role']),
                'description' => trim((string) ($d['description'] ?? '')),
                'footer_role' => trim((string) ($d['footer_role'] ?? '')),
                'image'       => $imagePath,
                'sort_order'  => (int) ($d['sort_order'] ?? ($existingItem['sort_order'] ?? $nextOrder)),
                'is_active'   => $request->boolean('is_active', true),
            ];
        } else {
            // contacts
            $d = $request->validate([
                'label'      => 'required|string|max:120',
                'value'      => 'required|string|max:200',
                'url'        => 'nullable|string|max:255',
                'icon_type'  => 'required|in:mail,headset',
                'sort_order' => 'nullable|integer|min:0',
            ]);
            $val = trim($d['value']);
            $url = trim((string) ($d['url'] ?? ''));
            if ($url === '' && filter_var($val, FILTER_VALIDATE_EMAIL)) {
                $url = 'mailto:' . $val;
            }
            $record = [
                'id'         => $isEdit ? $itemId : $cfg['prefix'] . Str::random(8),
                'label'      => trim($d['label']),
                'value'      => $val,
                'url'        => $url,
                'icon_type'  => $d['icon_type'],
                'sort_order' => (int) ($d['sort_order'] ?? ($existingItem['sort_order'] ?? $nextOrder)),
                'is_active'  => $request->boolean('is_active', true),
            ];
        }

        if ($isEdit) {
            $items[$existingIdx] = $record;
        } else {
            $items[] = $record;
        }

        $this->persistCollection($cfg['key'], $items);

        return redirect()->route('admin.secretariat-page.index', ['tab' => $cfg['tab']])
            ->with('ok', $isEdit ? 'Secretariat record updated successfully.' : 'Secretariat record added successfully.');
    }

    public function toggleItem(string $section, string $id)
    {
        if (!auth()->user()->canEdit('cms')) {
            abort(403, 'Permission Denied.');
        }
        $cfg = $this->sectionConfig($section);
        $items = self::loadCollection($cfg['key'], $cfg['defaults']);
        foreach ($items as &$it) {
            if (($it['id'] ?? '') === $id) {
                $it['is_active'] = !((bool) ($it['is_active'] ?? true));
                break;
            }
        }
        unset($it);
        $this->persistCollection($cfg['key'], $items);

        return redirect()->route('admin.secretariat-page.index', ['tab' => $cfg['tab']])
            ->with('ok', 'Visibility status updated.');
    }

    public function deleteItem(string $section, string $id)
    {
        if (!auth()->user()->canDelete('cms')) {
            abort(403, 'Permission Denied.');
        }
        $cfg = $this->sectionConfig($section);
        $items = self::loadCollection($cfg['key'], $cfg['defaults']);
        $remaining = [];
        foreach ($items as $it) {
            if (($it['id'] ?? '') === $id) {
                $fp = (string) ($it['image'] ?? '');
                if (str_starts_with($fp, 'storage/')) {
                    Storage::disk('public')->delete(substr($fp, 8));
                }
                continue;
            }
            $remaining[] = $it;
        }
        $this->persistCollection($cfg['key'], $remaining);

        return redirect()->route('admin.secretariat-page.index', ['tab' => $cfg['tab']])
            ->with('ok', 'Record deleted successfully.');
    }

    public function updateEnquiryStatus(Request $request, int $id)
    {
        if (!auth()->user()->canEdit('cms')) {
            abort(403, 'Permission Denied.');
        }
        $request->validate(['status' => 'required|in:new,read,replied']);
        $enquiry = SecretariatEnquiry::findOrFail($id);
        $enquiry->update(['status' => $request->input('status')]);

        return redirect()->route('admin.secretariat-page.index', ['tab' => 'tab-enquiries'])
            ->with('ok', 'Enquiry status updated.');
    }

    public function deleteEnquiry(int $id)
    {
        if (!auth()->user()->canDelete('cms')) {
            abort(403, 'Permission Denied.');
        }
        SecretariatEnquiry::findOrFail($id)->delete();

        return redirect()->route('admin.secretariat-page.index', ['tab' => 'tab-enquiries'])
            ->with('ok', 'Enquiry deleted.');
    }
}
