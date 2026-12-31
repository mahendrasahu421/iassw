<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\DynamicTemplateMail;
use App\Models\EmailCategory;
use App\Models\EmailTemplate;
use App\Models\MembershipPlan;
use App\Services\InvoicePdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class EmailTemplateController extends Controller
{
    public function index(Request $request)
    {
        $query = EmailTemplate::with(['membershipPlan', 'emailCategory'])
            ->orderByDesc('is_system')
            ->orderBy('email_category_id')
            ->orderBy('name');

        if ($request->filled('email_category_id') && $request->input('email_category_id') !== 'all') {
            $query->where('email_category_id', (int) $request->input('email_category_id'));
        }
        if ($request->filled('q')) {
            $q = trim((string) $request->input('q'));
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('slug', 'like', "%{$q}%")
                    ->orWhere('subject', 'like', "%{$q}%");
            });
        }

        $templates = $query->get();
        $plans = MembershipPlan::orderBy('sort_order')->get();
        $categories = EmailCategory::withCount('emailTemplates')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('backend.email_templates.index', compact('templates', 'plans', 'categories'));
    }

    public function create()
    {
        $categories = EmailCategory::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
        $defaultCat = $categories->first();

        $template = new EmailTemplate([
            'email_category_id' => $defaultCat?->id,
            'is_active' => true,
        ]);
        $plans = MembershipPlan::orderBy('sort_order')->get();
        $variables = EmailTemplate::STANDARD_VARIABLES;

        return view('backend.email_templates.form', compact('template', 'plans', 'variables', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:190',
            'slug' => 'nullable|string|max:140|unique:email_templates,slug',
            'email_category_id' => 'required|exists:email_categories,id',
            'membership_plan_id' => 'nullable|exists:membership_plans,id',
            'subject' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'body_html' => 'required|string',
            'is_active' => 'nullable|boolean',
        ]);

        $category = EmailCategory::findOrFail((int) $data['email_category_id']);

        $slug = trim((string) ($data['slug'] ?? ''));
        if ($slug === '') {
            $baseSlug = Str::slug($data['name'], '_');
            $slug = $baseSlug;
            $i = 1;
            while (EmailTemplate::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '_' . (++$i);
            }
        } else {
            $slug = Str::slug($slug, '_');
        }

        $template = EmailTemplate::create([
            'name' => $data['name'],
            'slug' => $slug,
            'email_category_id' => $category->id,
            'category' => $category->slug,
            'membership_plan_id' => $data['membership_plan_id'] ?: null,
            'subject' => $data['subject'],
            'description' => $data['description'] ?? null,
            'body_html' => $data['body_html'],
            'available_variables' => array_keys(EmailTemplate::STANDARD_VARIABLES),
            'is_active' => $request->boolean('is_active', true),
            'is_system' => false,
            'created_by' => auth()->id(),
            'updated_by' => auth()->id(),
        ]);

        return redirect()->route('admin.email-templates.edit', $template->id)
            ->with('ok', "Email template \"{$template->name}\" created successfully! You can preview or send a test email below.");
    }

    public function edit(EmailTemplate $emailTemplate)
    {
        $emailTemplate->load(['emailCategory', 'membershipPlan']);
        $template = $emailTemplate;
        $plans = MembershipPlan::orderBy('sort_order')->get();
        $variables = EmailTemplate::STANDARD_VARIABLES;
        $categories = EmailCategory::orderBy('sort_order')->orderBy('name')->get();

        return view('backend.email_templates.form', compact('template', 'plans', 'variables', 'categories'));
    }

    public function update(Request $request, EmailTemplate $emailTemplate)
    {
        $data = $request->validate([
            'name' => 'required|string|max:190',
            'slug' => 'required|string|max:140|unique:email_templates,slug,' . $emailTemplate->id,
            'email_category_id' => 'required|exists:email_categories,id',
            'membership_plan_id' => 'nullable|exists:membership_plans,id',
            'subject' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'body_html' => 'required|string',
            'is_active' => 'nullable|boolean',
        ]);

        $category = EmailCategory::findOrFail((int) $data['email_category_id']);

        $emailTemplate->update([
            'name' => $data['name'],
            'slug' => $emailTemplate->is_system ? $emailTemplate->slug : Str::slug($data['slug'], '_'),
            'email_category_id' => $category->id,
            'category' => $category->slug,
            'membership_plan_id' => $data['membership_plan_id'] ?: null,
            'subject' => $data['subject'],
            'description' => $data['description'] ?? null,
            'body_html' => $data['body_html'],
            'is_active' => $request->boolean('is_active', false),
            'updated_by' => auth()->id(),
        ]);

        return back()->with('ok', "Email template \"{$emailTemplate->name}\" updated and active immediately.");
    }

    public function toggle(EmailTemplate $emailTemplate)
    {
        $emailTemplate->update([
            'is_active' => !$emailTemplate->is_active,
            'updated_by' => auth()->id(),
        ]);

        return back()->with('ok', "Template \"{$emailTemplate->name}\" is now " . ($emailTemplate->is_active ? 'Active' : 'Inactive') . '.');
    }

    public function duplicate(EmailTemplate $emailTemplate)
    {
        $baseSlug = $emailTemplate->slug . '_copy';
        $slug = $baseSlug;
        $i = 1;
        while (EmailTemplate::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '_' . (++$i);
        }

        $copy = EmailTemplate::create([
            'name' => $emailTemplate->name . ' (Copy)',
            'slug' => $slug,
            'email_category_id' => $emailTemplate->email_category_id,
            'category' => $emailTemplate->emailCategory?->slug ?? $emailTemplate->category,
            'membership_plan_id' => $emailTemplate->membership_plan_id,
            'subject' => $emailTemplate->subject,
            'description' => $emailTemplate->description,
            'body_html' => $emailTemplate->body_html,
            'available_variables' => $emailTemplate->available_variables ?: array_keys(EmailTemplate::STANDARD_VARIABLES),
            'is_active' => false,
            'is_system' => false,
            'created_by' => auth()->id(),
            'updated_by' => auth()->id(),
        ]);

        return redirect()->route('admin.email-templates.edit', $copy->id)
            ->with('ok', "Template duplicated as \"{$copy->name}\". Edit and activate when ready.");
    }

    public function preview(Request $request, EmailTemplate $emailTemplate)
    {
        $emailTemplate->load(['emailCategory', 'membershipPlan']);
        $sample = EmailTemplate::sampleVariables();
        if ($emailTemplate->membershipPlan) {
            $sample['plan_name'] = $emailTemplate->membershipPlan->name;
            $sample['category_heading'] = \App\Services\MembershipNumberService::certificateCategoryHeading($sample['plan_name']);
            $sample['category_article'] = preg_match('/^[AEIOU]/i', $sample['category_heading']) ? 'is an' : 'is a';
        }
        $rendered = $emailTemplate->render($sample);

        $catSlug = $emailTemplate->emailCategory?->slug ?? $emailTemplate->category;
        if ($catSlug === 'certificate' || str_starts_with($emailTemplate->slug, 'membership_certificate')) {
            $certData = [
                'member_name' => $sample['member_name'],
                'institution_name' => null,
                'membership_number' => $sample['membership_number'],
                'plan_name' => $sample['plan_name'],
                'category_heading' => $sample['category_heading'],
                'country_name' => $sample['country_name'],
                'starts_at' => $sample['valid_from'],
                'expires_at' => $sample['valid_until'],
                'period_label' => $sample['validity_period'],
                'membership_year' => $sample['membership_year'],
                'amount_paid' => $sample['amount_paid'],
                'currency' => $sample['currency'],
                'issued_on' => $sample['payment_date'],
                'is_lifetime' => false,
                'cert_body_html' => $rendered['body'],
                'letter_html' => null,
                'default_mode' => 'cert',
            ];
            return view('frontend.member_certificate', compact('certData'));
        }

        return view('emails.dynamic-template', [
            'subjectLine' => $rendered['subject'],
            'bodyHtml' => $rendered['body'],
        ]);
    }

    public function previewInvoicePdf(EmailTemplate $emailTemplate)
    {
        abort_unless($emailTemplate->isInvoiceLayout(), 404);

        $sample = EmailTemplate::sampleVariables();
        if ($emailTemplate->membershipPlan) {
            $sample['plan_name'] = $emailTemplate->membershipPlan->name;
        }

        return response(InvoicePdfService::generate($sample), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . InvoicePdfService::filename($sample) . '"',
        ]);
    }

    public function previewCertificate(Request $request)
    {
        $sample = EmailTemplate::sampleVariables();
        $studentPlanId = MembershipPlan::where('slug', 'student-membership')->value('id');
        $certTpl = EmailTemplate::resolveFor('membership_certificate', $studentPlanId);
        $letterTpl = EmailTemplate::resolveFor('membership_welcome', $studentPlanId);

        $certData = [
            'member_name' => $sample['member_name'],
            'institution_name' => null,
            'membership_number' => $sample['membership_number'],
            'plan_name' => $sample['plan_name'],
            'category_heading' => \App\Services\MembershipNumberService::certificateCategoryHeading($sample['plan_name']),
            'country_name' => $sample['country_name'],
            'starts_at' => $sample['valid_from'],
            'expires_at' => $sample['valid_until'],
            'period_label' => $sample['validity_period'],
            'membership_year' => $sample['membership_year'],
            'amount_paid' => $sample['amount_paid'],
            'currency' => $sample['currency'],
            'issued_on' => $sample['payment_date'],
            'is_lifetime' => false,
            'cert_body_html' => $certTpl ? $certTpl->render($sample)['body'] : null,
            'letter_html' => $letterTpl ? $letterTpl->render($sample)['body'] : null,
        ];

        return view('frontend.member_certificate', compact('certData'));
    }

    public function sendTest(Request $request, EmailTemplate $emailTemplate)
    {
        $request->validate([
            'test_email' => 'required|email|max:190',
        ]);

        $sample = EmailTemplate::sampleVariables();
        if ($emailTemplate->membershipPlan) {
            $sample['plan_name'] = $emailTemplate->membershipPlan->name;
        }

        try {
            Mail::to($request->input('test_email'))->send(new DynamicTemplateMail($emailTemplate, $sample, '[TEST]'));
            return back()->with('ok', "Test email dispatched successfully to {$request->input('test_email')}!");
        } catch (\Throwable $e) {
            return back()->with('error', 'Failed to send test email: ' . $e->getMessage());
        }
    }

    public function destroy(EmailTemplate $emailTemplate)
    {
        if ($emailTemplate->is_system) {
            return back()->with('error', 'Core system email templates cannot be deleted — you can edit or deactivate them instead.');
        }

        $name = $emailTemplate->name;
        $emailTemplate->delete();

        return redirect()->route('admin.email-templates.index')
            ->with('ok', "Email template \"{$name}\" deleted.");
    }

    /* =========================================================================
     * DYNAMIC EMAIL CATEGORIES MASTER (ID-BASED RELATIONSHIP CRUD)
     * ========================================================================= */

    public function categoriesIndex()
    {
        $categories = EmailCategory::withCount('emailTemplates')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('backend.email_templates.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'slug' => 'nullable|string|max:120|unique:email_categories,slug',
            'description' => 'nullable|string|max:500',
            'badge_color' => 'nullable|string|max:30',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $slug = trim((string) ($data['slug'] ?? ''));
        if ($slug === '') {
            $base = Str::slug($data['name'], '_');
            $slug = $base;
            $n = 1;
            while (EmailCategory::where('slug', $slug)->exists()) {
                $slug = $base . '_' . (++$n);
            }
        } else {
            $slug = Str::slug($slug, '_');
        }

        $category = EmailCategory::create([
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'badge_color' => $data['badge_color'] ?: '#0c4c81',
            'sort_order' => (int) ($data['sort_order'] ?? ((int) EmailCategory::max('sort_order') + 1)),
            'is_active' => $request->boolean('is_active', true),
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'category' => $category,
                'message' => "Category \"{$category->name}\" created.",
            ]);
        }

        return back()->with('ok', "Email category \"{$category->name}\" created successfully.");
    }

    public function updateCategory(Request $request, EmailCategory $emailCategory)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'slug' => 'required|string|max:120|unique:email_categories,slug,' . $emailCategory->id,
            'description' => 'nullable|string|max:500',
            'badge_color' => 'nullable|string|max:30',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $newSlug = Str::slug($data['slug'], '_');
        $emailCategory->update([
            'name' => $data['name'],
            'slug' => $newSlug,
            'description' => $data['description'] ?? null,
            'badge_color' => $data['badge_color'] ?: '#0c4c81',
            'sort_order' => (int) ($data['sort_order'] ?? $emailCategory->sort_order),
            'is_active' => $request->boolean('is_active', false),
        ]);

        // Keep legacy `category` slug column synced on related templates
        EmailTemplate::where('email_category_id', $emailCategory->id)->update(['category' => $newSlug]);

        return back()->with('ok', "Email category \"{$emailCategory->name}\" updated.");
    }

    public function toggleCategory(EmailCategory $emailCategory)
    {
        $emailCategory->update(['is_active' => !$emailCategory->is_active]);
        return back()->with('ok', "Category \"{$emailCategory->name}\" is now " . ($emailCategory->is_active ? 'Active' : 'Inactive') . '.');
    }

    public function destroyCategory(EmailCategory $emailCategory)
    {
        $linkedCount = $emailCategory->emailTemplates()->count();
        if ($linkedCount > 0) {
            return back()->with('error', "Cannot delete \"{$emailCategory->name}\" because {$linkedCount} email template(s) are linked to it. Reassign those templates first.");
        }

        $name = $emailCategory->name;
        $emailCategory->delete();

        return back()->with('ok', "Email category \"{$name}\" deleted.");
    }
}
