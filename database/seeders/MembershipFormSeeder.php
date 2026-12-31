<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MembershipForm;
use App\Models\MembershipFormVersion;
use App\Models\MembershipFormField;
use App\Models\MembershipFieldOption;
use App\Models\MembershipPlan;
use App\Models\MembershipPlanForm;

class MembershipFormSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedInstitutionalForm();
        $this->seedIndividualForm();
        $this->seedStudentForm();
    }

    protected function seedInstitutionalForm(): void
    {
        $form = MembershipForm::firstOrCreate(
            ['code' => 'institutional-application'],
            [
                'name' => 'Institutional & School Membership Application',
                'description' => 'Comprehensive application form for universities, faculties, and autonomous schools of social work.',
                'is_active' => true,
            ]
        );

        $version = MembershipFormVersion::firstOrCreate(
            ['membership_form_id' => $form->id, 'version_number' => 1],
            ['status' => 'published', 'published_at' => now()]
        );

        $fields = [
            [
                'field_key' => 'sec_org_info',
                'label' => 'Institutional & Organization Details',
                'field_type' => 'section_divider',
                'field_width' => '100%',
                'sort_order' => 1,
            ],
            [
                'field_key' => 'org_name',
                'label' => 'Institution / University Name',
                'field_type' => 'text',
                'placeholder' => 'e.g., University of Oxford - Department of Social Policy',
                'is_required' => true,
                'field_width' => '50%',
                'sort_order' => 2,
            ],
            [
                'field_key' => 'org_type',
                'label' => 'Organization Type',
                'field_type' => 'select',
                'is_required' => true,
                'field_width' => '50%',
                'sort_order' => 3,
                'options' => [
                    'University Department / School',
                    'Autonomous College / Institute of Social Work',
                    'Faculty of Social Sciences',
                    'National Social Work Association',
                    'Research Center / NGO',
                    'Other'
                ],
            ],
            [
                'field_key' => 'org_website',
                'label' => 'Official Website URL',
                'field_type' => 'url',
                'placeholder' => 'https://www.institution.edu',
                'is_required' => false,
                'field_width' => '50%',
                'sort_order' => 4,
            ],
            [
                'field_key' => 'org_phone',
                'label' => 'Department Phone Number',
                'field_type' => 'phone',
                'placeholder' => '+1 (555) 000-0000',
                'is_required' => false,
                'field_width' => '50%',
                'sort_order' => 5,
            ],
            [
                'field_key' => 'org_country',
                'label' => 'Country / Region',
                'field_type' => 'country',
                'is_required' => true,
                'field_width' => '50%',
                'sort_order' => 6,
            ],
            [
                'field_key' => 'org_city',
                'label' => 'City / State',
                'field_type' => 'text',
                'placeholder' => 'City, State or Province',
                'is_required' => true,
                'field_width' => '50%',
                'sort_order' => 7,
            ],
            [
                'field_key' => 'org_address',
                'label' => 'Full Campus Postal Address',
                'field_type' => 'textarea',
                'placeholder' => 'Full postal address for physical journal mailings and certificates',
                'is_required' => true,
                'field_width' => '100%',
                'sort_order' => 8,
            ],
            [
                'field_key' => 'sec_rep_info',
                'label' => 'Institutional Representative Contact Person',
                'field_type' => 'section_divider',
                'field_width' => '100%',
                'sort_order' => 9,
            ],
            [
                'field_key' => 'rep_title',
                'label' => 'Honorific / Title',
                'field_type' => 'select',
                'is_required' => true,
                'field_width' => '25%',
                'sort_order' => 10,
                'options' => ['Prof.', 'Dr.', 'Dean', 'Director', 'Assoc. Prof.', 'Mr.', 'Ms.'],
            ],
            [
                'field_key' => 'rep_name',
                'label' => 'Representative Full Name',
                'field_type' => 'text',
                'placeholder' => 'Dean / Head of Social Work Department',
                'is_required' => true,
                'field_width' => '50%',
                'sort_order' => 11,
            ],
            [
                'field_key' => 'rep_designation',
                'label' => 'Official Designation / Role',
                'field_type' => 'text',
                'placeholder' => 'e.g. Dean of Social Work',
                'is_required' => true,
                'field_width' => '25%',
                'sort_order' => 12,
            ],
            [
                'field_key' => 'rep_email',
                'label' => 'Representative Official Email',
                'field_type' => 'email',
                'placeholder' => 'dean.socialwork@university.edu',
                'is_required' => true,
                'field_width' => '50%',
                'sort_order' => 13,
            ],
            [
                'field_key' => 'rep_phone',
                'label' => 'Representative Direct Phone / Mobile',
                'field_type' => 'phone',
                'placeholder' => '+1 (555) 123-4567',
                'is_required' => false,
                'field_width' => '50%',
                'sort_order' => 14,
            ],
            [
                'field_key' => 'sec_academic_info',
                'label' => 'Academic Programs & Accreditation',
                'field_type' => 'section_divider',
                'field_width' => '100%',
                'sort_order' => 15,
            ],
            [
                'field_key' => 'is_accredited',
                'label' => 'Is the Social Work program formally accredited by national or state body?',
                'field_type' => 'yes_no',
                'default_value' => 'yes',
                'is_required' => true,
                'field_width' => '50%',
                'sort_order' => 16,
            ],
            [
                'field_key' => 'accreditation_body',
                'label' => 'Accrediting Authority / Recognition Board',
                'field_type' => 'text',
                'placeholder' => 'e.g. CSWE, UGC, National Accreditation Board',
                'is_required' => false,
                'field_width' => '50%',
                'sort_order' => 17,
                'conditional_rules' => [
                    'action' => 'show',
                    'operator' => 'AND',
                    'conditions' => [
                        ['field' => 'is_accredited', 'operator' => '==', 'value' => 'yes']
                    ]
                ],
            ],
            [
                'field_key' => 'degrees_offered',
                'label' => 'Social Work Degrees Offered (Select all that apply)',
                'field_type' => 'checkboxes',
                'is_required' => true,
                'field_width' => '100%',
                'sort_order' => 18,
                'options' => [
                    'Bachelor of Social Work (BSW)',
                    'Master of Social Work (MSW)',
                    'Doctor of Philosophy (PhD) in Social Work',
                    'Diploma / Certificate in Social Work'
                ],
            ],
            [
                'field_key' => 'faculty_count',
                'label' => 'Total Faculty Members',
                'field_type' => 'number',
                'placeholder' => 'e.g., 25',
                'is_required' => false,
                'field_width' => '50%',
                'sort_order' => 19,
            ],
            [
                'field_key' => 'student_count',
                'label' => 'Total Enrolled Social Work Students',
                'field_type' => 'number',
                'placeholder' => 'e.g., 350',
                'is_required' => false,
                'field_width' => '50%',
                'sort_order' => 20,
            ],
            [
                'field_key' => 'sec_docs',
                'label' => 'Verification Document & Declarations',
                'field_type' => 'section_divider',
                'field_width' => '100%',
                'sort_order' => 21,
            ],
            [
                'field_key' => 'accreditation_proof',
                'label' => 'Institutional Charter or Accreditation Letter (PDF/DOC)',
                'field_type' => 'file_upload',
                'help_text' => 'Official letterhead or government accreditation document confirming academic status.',
                'is_required' => false,
                'field_width' => '100%',
                'sort_order' => 22,
            ],
            [
                'field_key' => 'terms_agreement',
                'label' => 'Institutional Undertaking',
                'field_type' => 'checkboxes',
                'is_required' => true,
                'field_width' => '100%',
                'sort_order' => 23,
                'options' => [
                    'We commit to upholding IASSW Global Standards for Social Work Education and Ethics.'
                ],
            ]
        ];

        $this->createFields($version, $fields);
        $version->compileSchema();

        // Assign to Plans
        $planSchool = MembershipPlan::where('slug', 'school-membership')->first();
        if ($planSchool) {
            MembershipPlanForm::firstOrCreate([
                'membership_plan_id' => $planSchool->id,
                'membership_form_id' => $form->id,
            ], [
                'is_mandatory' => true,
                'sort_order' => 1,
            ]);
        }

        $planAffiliate = MembershipPlan::where('slug', 'affiliate-membership')->first();
        if ($planAffiliate) {
            MembershipPlanForm::firstOrCreate([
                'membership_plan_id' => $planAffiliate->id,
                'membership_form_id' => $form->id,
            ], [
                'is_mandatory' => true,
                'sort_order' => 1,
            ]);
        }
    }

    protected function seedIndividualForm(): void
    {
        $form = MembershipForm::firstOrCreate(
            ['code' => 'individual-application'],
            [
                'name' => 'Individual Educator & Practitioner Application',
                'description' => 'Application form for individual social work educators, researchers, and life members.',
                'is_active' => true,
            ]
        );

        $version = MembershipFormVersion::firstOrCreate(
            ['membership_form_id' => $form->id, 'version_number' => 1],
            ['status' => 'published', 'published_at' => now()]
        );

        $fields = [
            [
                'field_key' => 'sec_personal',
                'label' => 'Personal & Contact Information',
                'field_type' => 'section_divider',
                'field_width' => '100%',
                'sort_order' => 1,
            ],
            [
                'field_key' => 'title',
                'label' => 'Title / Salutation',
                'field_type' => 'select',
                'is_required' => true,
                'field_width' => '25%',
                'sort_order' => 2,
                'options' => ['Prof.', 'Dr.', 'Assoc. Prof.', 'Asst. Prof.', 'Mr.', 'Ms.', 'Mx.'],
            ],
            [
                'field_key' => 'full_name',
                'label' => 'Full Name (First and Last Name)',
                'field_type' => 'text',
                'placeholder' => 'Dr. Jane Smith',
                'is_required' => true,
                'field_width' => '75%',
                'sort_order' => 3,
            ],
            [
                'field_key' => 'email',
                'label' => 'Primary Email Address',
                'field_type' => 'email',
                'placeholder' => 'jane.smith@institution.edu',
                'is_required' => true,
                'field_width' => '50%',
                'sort_order' => 4,
            ],
            [
                'field_key' => 'phone',
                'label' => 'Mobile / WhatsApp Number',
                'field_type' => 'phone',
                'placeholder' => '+1 (555) 234-5678',
                'is_required' => false,
                'field_width' => '50%',
                'sort_order' => 5,
            ],
            [
                'field_key' => 'country',
                'label' => 'Country of Residence',
                'field_type' => 'country',
                'is_required' => true,
                'field_width' => '50%',
                'sort_order' => 6,
            ],
            [
                'field_key' => 'city',
                'label' => 'City',
                'field_type' => 'text',
                'placeholder' => 'City name',
                'is_required' => true,
                'field_width' => '50%',
                'sort_order' => 7,
            ],
            [
                'field_key' => 'sec_prof',
                'label' => 'Academic Affiliation & Background',
                'field_type' => 'section_divider',
                'field_width' => '100%',
                'sort_order' => 8,
            ],
            [
                'field_key' => 'current_employer',
                'label' => 'Current University / Institution',
                'field_type' => 'text',
                'placeholder' => 'e.g. University of Nairobi',
                'is_required' => true,
                'field_width' => '50%',
                'sort_order' => 9,
            ],
            [
                'field_key' => 'position',
                'label' => 'Academic Title / Position',
                'field_type' => 'text',
                'placeholder' => 'Associate Professor of Social Work',
                'is_required' => true,
                'field_width' => '50%',
                'sort_order' => 10,
            ],
            [
                'field_key' => 'primary_specialization',
                'label' => 'Primary Area of Expertise',
                'field_type' => 'select',
                'is_required' => true,
                'field_width' => '50%',
                'sort_order' => 11,
                'options' => [
                    'Social Work Education & Pedagogy',
                    'Clinical & Mental Health Social Work',
                    'Child Welfare & Family Protection',
                    'Community Development & Grassroots Organizing',
                    'Social Policy, Human Rights & Law',
                    'Gerontology & Elderly Care',
                    'Disaster Intervention & Environmental Justice',
                    'International & Cross-Border Social Work',
                    'Other'
                ],
            ],
            [
                'field_key' => 'highest_qualification',
                'label' => 'Highest Earned Degree',
                'field_type' => 'select',
                'is_required' => true,
                'field_width' => '50%',
                'sort_order' => 12,
                'options' => ['PhD / Doctorate', 'MSW / Master of Social Work', 'Other Masters', 'BSW / Bachelor of Social Work', 'Other'],
            ],
            [
                'field_key' => 'cv_resume',
                'label' => 'Curriculum Vitae / Resume (PDF)',
                'field_type' => 'file_upload',
                'help_text' => 'Upload CV showing social work education or practice experience (PDF format).',
                'is_required' => false,
                'field_width' => '100%',
                'sort_order' => 13,
            ],
            [
                'field_key' => 'sec_engagement',
                'label' => 'IASSW Special Interest Committees',
                'field_type' => 'section_divider',
                'field_width' => '100%',
                'sort_order' => 14,
            ],
            [
                'field_key' => 'committees',
                'label' => 'Which IASSW Committees are you interested in joining?',
                'field_type' => 'checkboxes',
                'is_required' => false,
                'field_width' => '100%',
                'sort_order' => 15,
                'options' => [
                    'Human Rights Committee',
                    'Women\'s Interest Committee',
                    'Disaster Intervention, Climate Change and Sustainability',
                    'Indigenous Voices and Decolonization',
                    'Research Committee',
                    'International Social Work Journal Editorial Review Board'
                ],
            ],
            [
                'field_key' => 'terms_agreement',
                'label' => 'Declaration & Agreement',
                'field_type' => 'checkboxes',
                'is_required' => true,
                'field_width' => '100%',
                'sort_order' => 16,
                'options' => [
                    'I confirm that all provided details are true and I agree to support the aims of IASSW.'
                ],
            ]
        ];

        $this->createFields($version, $fields);
        $version->compileSchema();

        $planIndiv = MembershipPlan::where('slug', 'individual-membership')->first();
        if ($planIndiv) {
            MembershipPlanForm::firstOrCreate([
                'membership_plan_id' => $planIndiv->id,
                'membership_form_id' => $form->id,
            ], [
                'is_mandatory' => true,
                'sort_order' => 1,
            ]);
        }

        $planLife = MembershipPlan::where('slug', 'life-membership')->first();
        if ($planLife) {
            MembershipPlanForm::firstOrCreate([
                'membership_plan_id' => $planLife->id,
                'membership_form_id' => $form->id,
            ], [
                'is_mandatory' => true,
                'sort_order' => 1,
            ]);
        }
    }

    protected function seedStudentForm(): void
    {
        $form = MembershipForm::firstOrCreate(
            ['code' => 'student-application'],
            [
                'name' => 'Student Membership Application',
                'description' => 'Discounted student membership application requiring proof of enrolled academic status.',
                'is_active' => true,
            ]
        );

        $version = MembershipFormVersion::firstOrCreate(
            ['membership_form_id' => $form->id, 'version_number' => 1],
            ['status' => 'published', 'published_at' => now()]
        );

        $fields = [
            [
                'field_key' => 'sec_student_personal',
                'label' => 'Student Information',
                'field_type' => 'section_divider',
                'field_width' => '100%',
                'sort_order' => 1,
            ],
            [
                'field_key' => 'full_name',
                'label' => 'Full Name',
                'field_type' => 'text',
                'placeholder' => 'Full legal name as on student ID',
                'is_required' => true,
                'field_width' => '50%',
                'sort_order' => 2,
            ],
            [
                'field_key' => 'email',
                'label' => 'University / Student Email Address',
                'field_type' => 'email',
                'placeholder' => 'student@university.edu',
                'is_required' => true,
                'field_width' => '50%',
                'sort_order' => 3,
            ],
            [
                'field_key' => 'phone',
                'label' => 'Contact Number',
                'field_type' => 'phone',
                'placeholder' => '+1 (555) 000-0000',
                'is_required' => false,
                'field_width' => '50%',
                'sort_order' => 4,
            ],
            [
                'field_key' => 'country',
                'label' => 'Country of Study',
                'field_type' => 'country',
                'is_required' => true,
                'field_width' => '50%',
                'sort_order' => 5,
            ],
            [
                'field_key' => 'sec_enrollment',
                'label' => 'Enrolled Academic Program',
                'field_type' => 'section_divider',
                'field_width' => '100%',
                'sort_order' => 6,
            ],
            [
                'field_key' => 'institution_name',
                'label' => 'Enrolled University / College Name',
                'field_type' => 'text',
                'placeholder' => 'e.g. Tata Institute of Social Sciences',
                'is_required' => true,
                'field_width' => '50%',
                'sort_order' => 7,
            ],
            [
                'field_key' => 'program_degree',
                'label' => 'Current Program / Degree Level',
                'field_type' => 'select',
                'is_required' => true,
                'field_width' => '50%',
                'sort_order' => 8,
                'options' => [
                    'Bachelor of Social Work (BSW)',
                    'Master of Social Work (MSW)',
                    'Doctoral / PhD Candidate',
                    'Undergraduate Diploma in Social Welfare',
                ],
            ],
            [
                'field_key' => 'student_id_no',
                'label' => 'Student ID / Matriculation Number',
                'field_type' => 'text',
                'placeholder' => 'e.g. STU-2026-9812',
                'is_required' => true,
                'field_width' => '50%',
                'sort_order' => 9,
            ],
            [
                'field_key' => 'expected_graduation',
                'label' => 'Expected Graduation Date',
                'field_type' => 'date',
                'is_required' => true,
                'field_width' => '50%',
                'sort_order' => 10,
            ],
            [
                'field_key' => 'student_proof_file',
                'label' => 'Proof of Enrollment (Valid Student ID / Official Letter)',
                'field_type' => 'file_upload',
                'help_text' => 'Upload scan or photo of your student ID card or letter of bonafide enrollment (PDF, JPG, PNG).',
                'is_required' => true,
                'field_width' => '100%',
                'sort_order' => 11,
            ],
            [
                'field_key' => 'terms_agreement',
                'label' => 'Declaration',
                'field_type' => 'checkboxes',
                'is_required' => true,
                'field_width' => '100%',
                'sort_order' => 12,
                'options' => [
                    'I confirm I am actively enrolled as a student in a recognized social work program.'
                ],
            ]
        ];

        $this->createFields($version, $fields);
        $version->compileSchema();

        $planStudent = MembershipPlan::where('slug', 'student-membership')->first();
        if ($planStudent) {
            MembershipPlanForm::firstOrCreate([
                'membership_plan_id' => $planStudent->id,
                'membership_form_id' => $form->id,
            ], [
                'is_mandatory' => true,
                'sort_order' => 1,
            ]);
        }
    }

    protected function createFields(MembershipFormVersion $version, array $fields): void
    {
        foreach ($fields as $fieldData) {
            $options = $fieldData['options'] ?? null;
            unset($fieldData['options']);

            $field = MembershipFormField::updateOrCreate(
                [
                    'form_version_id' => $version->id,
                    'field_key' => $fieldData['field_key'],
                ],
                $fieldData
            );

            if (!empty($options)) {
                $sort = 1;
                foreach ($options as $opt) {
                    $val = is_array($opt) ? ($opt['value'] ?? $opt['label']) : $opt;
                    $lbl = is_array($opt) ? ($opt['label'] ?? $val) : $opt;

                    MembershipFieldOption::updateOrCreate(
                        [
                            'form_field_id' => $field->id,
                            'option_value' => $val,
                        ],
                        [
                            'option_label' => $lbl,
                            'sort_order' => $sort++,
                            'is_default' => false,
                        ]
                    );
                }
            }
        }
    }
}
