<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\MembershipFieldOption;
use App\Models\MembershipForm;
use App\Models\MembershipFormField;
use App\Models\MembershipFormVersion;
use App\Models\MembershipPlan;
use App\Models\MembershipPlanForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FormBuilderController extends Controller
{
    /**
     * All 27 supported field types with labels and grouping.
     */
    public const FIELD_TYPES = [
        'inputs' => [
            'label' => 'Standard Inputs',
            'types' => [
                'text' => ['name' => 'Text Input', 'icon' => 'fas fa-font'],
                'textarea' => ['name' => 'Textarea', 'icon' => 'fas fa-paragraph'],
                'email' => ['name' => 'Email Address', 'icon' => 'fas fa-envelope'],
                'number' => ['name' => 'Number', 'icon' => 'fas fa-hashtag'],
                'phone' => ['name' => 'Phone Number', 'icon' => 'fas fa-phone'],
                'password' => ['name' => 'Password', 'icon' => 'fas fa-lock'],
                'url' => ['name' => 'Website URL', 'icon' => 'fas fa-link'],
            ]
        ],
        'choices' => [
            'label' => 'Choices & Options',
            'types' => [
                'select' => ['name' => 'Select Dropdown', 'icon' => 'fas fa-chevron-circle-down'],
                'multi_select' => ['name' => 'Multi-Select Dropdown', 'icon' => 'fas fa-list-ul'],
                'radio' => ['name' => 'Radio Buttons', 'icon' => 'fas fa-dot-circle'],
                'checkboxes' => ['name' => 'Checkboxes', 'icon' => 'fas fa-check-square'],
                'yes_no' => ['name' => 'Yes / No Toggle', 'icon' => 'fas fa-toggle-on'],
            ]
        ],
        'dates' => [
            'label' => 'Dates & Times',
            'types' => [
                'date' => ['name' => 'Date Picker', 'icon' => 'fas fa-calendar-alt'],
                'time' => ['name' => 'Time Picker', 'icon' => 'fas fa-clock'],
                'datetime' => ['name' => 'Date & Time', 'icon' => 'fas fa-calendar-plus'],
            ]
        ],
        'files' => [
            'label' => 'Uploads & Documents',
            'types' => [
                'file_upload' => ['name' => 'File Upload (PDF/Doc)', 'icon' => 'fas fa-file-upload'],
                'multi_file' => ['name' => 'Multiple Files Upload', 'icon' => 'fas fa-copy'],
                'image_upload' => ['name' => 'Image Upload (JPG/PNG)', 'icon' => 'fas fa-image'],
            ]
        ],
        'geo' => [
            'label' => 'Geographic Selectors',
            'types' => [
                'country' => ['name' => 'Country Selector', 'icon' => 'fas fa-globe-americas'],
                'state' => ['name' => 'State / Province', 'icon' => 'fas fa-map-marker-alt'],
                'city' => ['name' => 'City Selector', 'icon' => 'fas fa-city'],
            ]
        ],
        'advanced' => [
            'label' => 'Advanced & Interactive',
            'types' => [
                'range' => ['name' => 'Range Slider', 'icon' => 'fas fa-sliders-h'],
                'signature' => ['name' => 'Digital Signature', 'icon' => 'fas fa-signature'],
                'hidden' => ['name' => 'Hidden Field', 'icon' => 'fas fa-eye-slash'],
            ]
        ],
        'layout' => [
            'label' => 'Headings & Layout',
            'types' => [
                'section_divider' => ['name' => 'Section Divider', 'icon' => 'fas fa-heading'],
                'heading' => ['name' => 'Heading Banner', 'icon' => 'fas fa-heading'],
                'paragraph' => ['name' => 'Paragraph / Notice', 'icon' => 'fas fa-align-left'],
            ]
        ],
    ];

    /**
     * List all membership application forms with their linked Membership Plan (ID relationship).
     */
    public function index()
    {
        $plans = MembershipPlan::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $planOrderMap = $plans->pluck('sort_order', 'id')->toArray();

        $forms = MembershipForm::with(['activeVersion', 'versions', 'plans'])
            ->withCount('submissions')
            ->orderBy('id', 'asc')
            ->get()
            ->sortBy(function ($f) use ($planOrderMap) {
                $firstPlan = $f->plans->first();
                return $firstPlan ? ($planOrderMap[$firstPlan->id] ?? 999) : 9999;
            })
            ->values();

        return view('backend.forms.index', compact('forms', 'plans'));
    }

    /**
     * Store a new form linked directly to a Membership Plan by membership_plan_id.
     */
    public function store(Request $request)
    {
        $request->validate([
            'membership_plan_id' => 'required|exists:membership_plans,id',
            'name' => 'required|string|max:150',
            'code' => 'nullable|string|max:100|unique:membership_forms,code',
            'description' => 'nullable|string|max:500',
        ]);

        $plan = MembershipPlan::findOrFail((int) $request->membership_plan_id);
        $code = $request->code ? Str::slug($request->code) : Str::slug($request->name);
        $count = 1;
        while (MembershipForm::where('code', $code)->exists()) {
            $code = Str::slug($request->name) . '-' . $count++;
        }

        DB::beginTransaction();
        try {
            $form = MembershipForm::create([
                'name' => trim($request->name),
                'code' => $code,
                'description' => $request->description,
                'is_active' => true,
                'created_by' => auth()->id(),
            ]);

            // Create version 1 (draft)
            $version = MembershipFormVersion::create([
                'membership_form_id' => $form->id,
                'version_number' => 1,
                'status' => 'draft',
                'created_by' => auth()->id(),
            ]);

            // Link this form directly to the selected Membership Plan by ID (1-to-1)
            MembershipPlanForm::where('membership_plan_id', $plan->id)
                ->whereNull('country_id')
                ->delete();

            MembershipPlanForm::create([
                'membership_plan_id' => $plan->id,
                'membership_form_id' => $form->id,
                'country_id' => null,
                'is_mandatory' => true,
                'sort_order' => 1,
            ]);

            DB::commit();

            return redirect()->route('admin.forms.builder', ['form' => $form->id, 'version' => $version->id])
                ->with('success', "Form '{$form->name}' created for {$plan->name}. Design your form fields below.");
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Failed to create form: ' . $e->getMessage());
        }
    }

    /**
     * Interactive Drag-and-Drop Visual Form Builder Canvas.
     */
    public function builder($formId, $versionId = null)
    {
        $form = MembershipForm::with('plans')->findOrFail($formId);

        if ($versionId) {
            $version = MembershipFormVersion::where('membership_form_id', $form->id)
                ->where('id', $versionId)
                ->firstOrFail();
        } else {
            // Pick latest non-empty draft if exists, otherwise active published version, otherwise latest version
            $nonEmptyDraft = MembershipFormVersion::where('membership_form_id', $form->id)
                ->where('status', 'draft')
                ->has('fields')
                ->orderByDesc('version_number')
                ->first();

            $version = $nonEmptyDraft
                ?: $form->publishedVersion()->first()
                ?: $form->latestDraftVersion()->first()
                ?: $form->versions()->first();

            if (!$version) {
                $maxVer = $form->versions()->max('version_number') ?? 0;
                $version = MembershipFormVersion::create([
                    'membership_form_id' => $form->id,
                    'version_number' => $maxVer + 1,
                    'status' => 'draft',
                    'created_by' => auth()->id(),
                ]);
            }
        }

        $fields = $version->fields()->with('options')->orderBy('sort_order', 'asc')->get();
        $fieldTypes = self::FIELD_TYPES;
        $allPlans = MembershipPlan::where('is_active', true)->get();
        $countries = Country::orderBy('name', 'asc')->get();

        return view('backend.forms.builder', compact(
            'form',
            'version',
            'fields',
            'fieldTypes',
            'allPlans',
            'countries'
        ));
    }

    /**
     * Save Form Layout (Draft or Update).
     */
    public function saveLayout(Request $request, $formId, $versionId)
    {
        $version = MembershipFormVersion::where('membership_form_id', $formId)->findOrFail($versionId);

        // If published, create a new draft version instead of mutating published version
        if ($version->status === 'published') {
            $maxVer = MembershipFormVersion::where('membership_form_id', $formId)->max('version_number') ?? 1;
            $newVersion = MembershipFormVersion::create([
                'membership_form_id' => $formId,
                'version_number' => $maxVer + 1,
                'status' => 'draft',
                'created_by' => auth()->id(),
            ]);
            $version = $newVersion;
        }

        $fieldsData = $request->input('fields', []);

        DB::beginTransaction();
        try {
            // Delete old fields of this draft version
            $version->fields()->delete();

            $sort = 1;
            foreach ($fieldsData as $f) {
                $fieldKey = !empty($f['field_key']) ? Str::slug($f['field_key'], '_') : ('field_' . Str::random(6));

                $field = MembershipFormField::create([
                    'form_version_id' => $version->id,
                    'field_key' => $fieldKey,
                    'label' => $f['label'] ?? 'Untitled Field',
                    'field_type' => $f['field_type'] ?? 'text',
                    'placeholder' => $f['placeholder'] ?? null,
                    'help_text' => $f['help_text'] ?? null,
                    'default_value' => $f['default_value'] ?? null,
                    'is_required' => !empty($f['is_required']),
                    'min_length' => !empty($f['min_length']) ? (int) $f['min_length'] : null,
                    'max_length' => !empty($f['max_length']) ? (int) $f['max_length'] : null,
                    'min_value' => !empty($f['min_value']) ? (float) $f['min_value'] : null,
                    'max_value' => !empty($f['max_value']) ? (float) $f['max_value'] : null,
                    'validation_rules' => $f['validation_rules'] ?? null,
                    'field_width' => in_array($f['field_width'] ?? '100%', ['25%', '50%', '75%', '100%']) ? $f['field_width'] : '100%',
                    'sort_order' => $sort++,
                    'css_class' => $f['css_class'] ?? null,
                    'custom_error_message' => $f['custom_error_message'] ?? null,
                    'conditional_rules' => !empty($f['conditional_rules']) ? (is_array($f['conditional_rules']) ? $f['conditional_rules'] : json_decode($f['conditional_rules'], true)) : null,
                ]);

                // Options for select, multi_select, radio, checkboxes
                if (!empty($f['options']) && is_array($f['options'])) {
                    $optSort = 1;
                    foreach ($f['options'] as $opt) {
                        $optLabel = is_array($opt) ? ($opt['label'] ?? $opt['value']) : $opt;
                        $optVal = is_array($opt) ? ($opt['value'] ?? $optLabel) : $opt;
                        if (trim($optLabel) !== '') {
                            MembershipFieldOption::create([
                                'form_field_id' => $field->id,
                                'option_label' => trim($optLabel),
                                'option_value' => trim($optVal),
                                'sort_order' => $optSort++,
                                'is_default' => !empty($opt['is_default']),
                            ]);
                        }
                    }
                }
            }

            // Recompile schema JSON
            $version->compileSchema();
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Form draft saved successfully.',
                'version_id' => $version->id,
                'version_number' => $version->version_number,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Publish Form Version (Creates immutable production snapshot).
     */
    public function publish(Request $request, $formId, $versionId)
    {
        $version = MembershipFormVersion::where('membership_form_id', $formId)->findOrFail($versionId);

        // Archive previous published versions
        MembershipFormVersion::where('membership_form_id', $formId)
            ->where('status', 'published')
            ->update(['status' => 'archived']);

        $version->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        $version->compileSchema();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Version v{$version->version_number} published successfully.",
            ]);
        }

        return redirect()->back()->with('success', "Form Version v{$version->version_number} is now Live & Published.");
    }

    /**
     * Duplicate a form.
     */
    public function duplicate($id)
    {
        $source = MembershipForm::with(['activeVersion.fields.options'])->findOrFail($id);

        $copyName = $source->name . ' (Copy)';
        $copyCode = $source->code . '-copy';
        $count = 1;
        while (MembershipForm::where('code', $copyCode)->exists()) {
            $copyCode = $source->code . '-copy-' . $count++;
        }

        $copy = MembershipForm::create([
            'name' => $copyName,
            'code' => $copyCode,
            'description' => $source->description,
            'is_active' => true,
            'created_by' => auth()->id(),
        ]);

        $newVer = MembershipFormVersion::create([
            'membership_form_id' => $copy->id,
            'version_number' => 1,
            'status' => 'draft',
            'created_by' => auth()->id(),
        ]);

        if ($source->activeVersion) {
            foreach ($source->activeVersion->fields as $f) {
                $newField = $f->replicate(['form_version_id']);
                $newField->form_version_id = $newVer->id;
                $newField->save();

                foreach ($f->options as $opt) {
                    $newOpt = $opt->replicate(['form_field_id']);
                    $newOpt->form_field_id = $newField->id;
                    $newOpt->save();
                }
            }
        }

        $newVer->compileSchema();

        return redirect()->route('admin.forms.builder', ['form' => $copy->id, 'version' => $newVer->id])
            ->with('success', "Form duplicated successfully into '{$copy->name}'.");
    }

    /**
     * Assign Form to Membership Plans.
     */
    public function assignPlans(Request $request, $id)
    {
        $form = MembershipForm::findOrFail($id);
        $assignments = $request->input('assignments', []);

        DB::beginTransaction();
        try {
            MembershipPlanForm::where('membership_form_id', $form->id)->delete();

            foreach ($assignments as $a) {
                if (!empty($a['plan_id'])) {
                    $countryId = !empty($a['country_id']) ? $a['country_id'] : null;

                    // Prevent duplicate conflicting form assignments for the same plan (+ country scope)
                    $conflictQuery = MembershipPlanForm::where('membership_plan_id', $a['plan_id'])
                        ->where('membership_form_id', '!=', $form->id);
                    if ($countryId === null) {
                        $conflictQuery->whereNull('country_id');
                    } else {
                        $conflictQuery->where('country_id', $countryId);
                    }
                    $conflictQuery->delete();

                    MembershipPlanForm::create([
                        'membership_plan_id' => $a['plan_id'],
                        'membership_form_id' => $form->id,
                        'country_id' => $countryId,
                        'is_mandatory' => !empty($a['is_mandatory']),
                        'sort_order' => $a['sort_order'] ?? 1,
                    ]);
                }
            }

            DB::commit();
            return redirect()->back()->with('success', 'Form plan assignments updated.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Update form name, description, and linked Membership Plan (by membership_plan_id).
     */
    public function update(Request $request, $id)
    {
        $form = MembershipForm::findOrFail($id);
        $request->validate([
            'membership_plan_id' => 'required|exists:membership_plans,id',
            'name' => 'required|string|max:150',
            'description' => 'nullable|string|max:500',
        ]);

        $planId = (int) $request->membership_plan_id;

        DB::beginTransaction();
        try {
            $form->update([
                'name' => trim($request->name),
                'description' => $request->description,
            ]);

            MembershipPlanForm::where('membership_form_id', $form->id)->delete();
            MembershipPlanForm::where('membership_plan_id', $planId)->whereNull('country_id')->delete();
            MembershipPlanForm::create([
                'membership_plan_id' => $planId,
                'membership_form_id' => $form->id,
                'country_id' => null,
                'is_mandatory' => true,
                'sort_order' => 1,
            ]);

            DB::commit();
            return redirect()->route('admin.forms.index')->with('success', "Form '{$form->name}' updated.");
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to update form: ' . $e->getMessage());
        }
    }

    /**
     * Delete form.
     */
    public function destroy($id)
    {
        $form = MembershipForm::findOrFail($id);
        $form->delete();
        return redirect()->route('admin.forms.index')->with('success', "Form '{$form->name}' deleted.");
    }
}
