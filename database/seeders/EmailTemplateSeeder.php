<?php

namespace Database\Seeders;

use App\Models\EmailCategory;
use App\Models\EmailTemplate;
use App\Models\MembershipPlan;
use Illuminate\Database\Seeder;

class EmailTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $studentPlanId = MembershipPlan::where('slug', 'student-membership')->value('id');

        $defaultCats = [
            ['slug' => 'certificate', 'name' => 'Membership Certificates', 'description' => 'Official printable Certificate of Membership templates', 'badge_color' => '#0c4c81', 'sort_order' => 1],
            ['slug' => 'membership',  'name' => 'Membership & Welcome',    'description' => 'Welcome emails and official membership confirmation letters', 'badge_color' => '#0284c7', 'sort_order' => 2],
            ['slug' => 'renewal',     'name' => 'Renewals & Reminders',    'description' => 'Renewal confirmations and automated 30-day / 15-day reminders', 'badge_color' => '#16a34a', 'sort_order' => 3],
            ['slug' => 'payment',     'name' => 'Payments & Invoices',     'description' => 'Bank/wire transfer instructions and payment receipt notifications', 'badge_color' => '#d97706', 'sort_order' => 4],
            ['slug' => 'general',     'name' => 'General Announcements',   'description' => 'Association-wide announcements and secretariat communications', 'badge_color' => '#6366f1', 'sort_order' => 5],
            ['slug' => 'custom',      'name' => 'Custom Mailers',          'description' => 'Custom ad-hoc email templates created by administrators', 'badge_color' => '#64748b', 'sort_order' => 6],
        ];
        $catIds = [];
        foreach ($defaultCats as $c) {
            $model = EmailCategory::firstOrCreate(
                ['slug' => $c['slug']],
                array_merge($c, ['is_active' => true])
            );
            $catIds[$c['slug']] = $model->id;
        }

        $standardLetterBody = <<<'HTML'
<p>{{payment_date}}</p>

<p><strong>Membership No: {{membership_number}}</strong></p>

<p>To,<br>{{member_name}}</p>

<p>Dear {{member_name}},</p>

<p>Welcome. Thank you for your membership in the International Association of Schools of Social Work. We sincerely hope you will enjoy your association with IASSW.</p>

<p>Our aim is to develop and promote excellence in social work education, research and scholarship globally in order to advance social justice, human rights and human well-being. We work for a dynamic community of social work educators and programmes and support and facilitate participation in mutual exchanges of information and expertise. We also represent social work education at the international level in the United Nations.</p>

<p><strong>This letter is a confirmation that you paid {{amount_paid}} {{currency}} for {{duration_label}} {{plan_name}} (year {{membership_year}}).</strong></p>

<p>Your membership is valid for the period <strong>{{validity_period}}</strong> and entitles you to the following benefits:</p>

<ul>
  <li>Reduced registration fees at our world conferences.</li>
  <li>Free subscription to the <em>International Social Work</em> Journal.</li>
  <li>Free access to the <em>Social Dialogue</em> online magazine and GlobalEd listserv.</li>
  <li>Access to a worldwide network of social work educators through conferences, seminars, exchanges and listservs.</li>
  <li>Right to participate in governance of the association through elections and the General Assembly.</li>
  <li>Eligibility to participate in the proceedings of the UN.</li>
  <li>Participation in nominations for honouring social work educators, for example, the Katherine Kendall Award.</li>
</ul>

<p>The Joint World Conference on Social Work, Education and Social Development will be held on <strong>4–8 July 2028 | Paris, France</strong>. Join the global social work community in Paris, France, to celebrate the Centenary of the Global Social Work Movement.</p>

<p>The year 2028 marks 100 years since the three global social work organisations were established following the landmark international conference held in Paris in 1928. Returning to Paris a century later, we will celebrate a century of advancing social justice, human rights, and global collaboration, while looking ahead to the future of social work, social development, and social work education. Save the date and be part of this once-in-a-century celebration! Further information on the conference, registration, and programme will be shared as it becomes available.</p>

<p>Please visit our website <a href="https://www.iassw-aiets.org">www.iassw-aiets.org</a> and find more information about this event and other news, reports and deadlines regarding international projects and other resources available to international social work educators.</p>

<p>You are also welcome to follow us on Facebook (<a href="https://www.facebook.com/IASSW.AIETS">https://www.facebook.com/IASSW.AIETS</a>), X/Twitter (<a href="https://twitter.com/IASSW_AIETS">https://twitter.com/IASSW_AIETS</a>), Instagram (IASSW1928), and LinkedIn (<a href="https://www.linkedin.com/company/iassw/">https://www.linkedin.com/company/iassw/</a>).</p>

<p>You can log in to your Member Dashboard anytime to download your official Membership Certificate and Confirmation Letter: <a href="{{portal_url}}">{{portal_url}}</a></p>

<p style="margin-top:22px;margin-bottom:6px;">Yours sincerely,</p>
<p style="margin:6px 0 8px;"><img src="/images/signatures/sig-secretary-twikirize.png" alt="Prof Janestic Twikirize Signature" style="height:44px;width:auto;display:block;"></p>
<p style="margin-top:0;">Prof Janestic Twikirize<br>
Secretary &amp; Membership Chair: International Association of Schools of Social Work (IASSW)</p>
HTML;

        $certificateBody = <<<'HTML'
<h1 style="font-size:28px;font-weight:700;letter-spacing:0.4px;color:#000000;margin:12px 0 42px;text-align:center;">CERTIFICATE OF MEMBERSHIP</h1>

<p style="font-size:15.5px;color:#111827;margin:0 0 24px;text-align:center;">This certificate attests that</p>

<p style="font-size:21px;font-weight:700;color:#000000;margin:0 0 12px;text-align:center;">{{member_name}}</p>

<p style="font-size:15.5px;color:#111827;margin:0 0 16px;text-align:center;">{{category_article}}</p>

<p style="font-size:22px;font-weight:700;letter-spacing:0.3px;color:#000000;margin:0 0 20px;text-align:center;text-transform:uppercase;">{{category_heading}}</p>

<p style="font-size:16.5px;line-height:1.85;color:#111827;margin:0 auto 38px;max-width:620px;text-align:center;">
  of the IASSW for the period<br>
  {{validity_period}}<br>
  and is entitled to all rights and benefits of the Association for that period.
</p>
HTML;

        $templates = [
            [
                'slug'               => 'membership_certificate',
                'name'               => 'Official Certificate of Membership (Default)',
                'category'           => 'certificate',
                'membership_plan_id' => null,
                'subject'            => 'IASSW Certificate of Membership — {{member_name}} ({{membership_number}})',
                'description'        => 'Official printable Certificate of Membership matching Rashmi\'s sample (with dual President & Secretary handwritten signatures and automated membership number).',
                'body_html'          => $certificateBody,
                'is_active'          => true,
                'is_system'          => true,
            ],
            [
                'slug'               => 'membership_certificate_student',
                'name'               => 'Student Membership Certificate',
                'category'           => 'certificate',
                'membership_plan_id' => $studentPlanId,
                'subject'            => 'IASSW Student Certificate of Membership — {{member_name}} ({{membership_number}})',
                'description'        => 'Student-specific Certificate of Membership matching Rashmi\'s attached sample (INDIVIDUAL STUDENT MEMBER, dual signatures, automated ID).',
                'body_html'          => $certificateBody,
                'is_active'          => true,
                'is_system'          => true,
            ],
            [
                'slug'               => 'membership_welcome',
                'name'               => 'Membership Welcome & Confirmation Letter (Default)',
                'category'           => 'membership',
                'membership_plan_id' => null,
                'subject'            => 'Welcome to IASSW — {{plan_name}} Confirmation (Membership No: {{membership_number}})',
                'description'        => 'Sent automatically when any new membership is paid/activated. Also powers the printable Welcome Confirmation Letter.',
                'body_html'          => $standardLetterBody,
                'is_active'          => true,
                'is_system'          => true,
            ],
            [
                'slug'               => 'membership_welcome_student',
                'name'               => 'Student Membership Welcome & Confirmation Letter',
                'category'           => 'membership',
                'membership_plan_id' => $studentPlanId,
                'subject'            => 'Welcome to IASSW — Student Membership Confirmation (Membership No: {{membership_number}})',
                'description'        => 'Student-specific welcome & confirmation letter matching Rashmi\'s official Student Membership template.',
                'body_html'          => $standardLetterBody,
                'is_active'          => true,
                'is_system'          => true,
            ],
            [
                'slug'               => 'membership_renewal_confirmation',
                'name'               => 'Membership Renewal Confirmation',
                'category'           => 'renewal',
                'membership_plan_id' => null,
                'subject'            => 'IASSW Membership Renewed — Valid Until {{valid_until}} ({{membership_number}})',
                'description'        => 'Sent when an existing member completes annual or multi-year renewal.',
                'body_html'          => <<<'HTML'
<p>{{payment_date}}</p>
<p><strong>Membership No: {{membership_number}}</strong></p>
<p>Dear {{member_name}},</p>
<p>Thank you for renewing your <strong>{{plan_name}}</strong> with the International Association of Schools of Social Work (IASSW).</p>
<p><strong>This confirms receipt of your renewal payment of {{amount_paid}} {{currency}} covering the period {{validity_period}} (year {{membership_year}}).</strong></p>
<p>Your updated Membership Certificate and Confirmation Letter are immediately available in your Member Dashboard: <a href="{{portal_url}}">{{portal_url}}</a></p>
<p>Yours sincerely,<br><br><strong>Prof Janestic Twikirize</strong><br>Secretary &amp; Membership Chair: International Association of Schools of Social Work (IASSW)</p>
HTML,
                'is_active'          => true,
                'is_system'          => true,
            ],
            [
                'slug'               => 'membership_renewal_reminder',
                'name'               => 'Membership Renewal Reminder (30-Day / 15-Day)',
                'category'           => 'renewal',
                'membership_plan_id' => null,
                'subject'            => 'IASSW Membership Renewal Reminder — {{days_remaining}} Days Remaining ({{membership_number}})',
                'description'        => 'Automated reminder email dispatched 30 days and 15 days before membership expiry.',
                'body_html'          => <<<'HTML'
<p>Dear <strong>{{member_name}}</strong>,</p>
<p>This is a friendly reminder that your IASSW <strong>{{plan_name}}</strong> (Membership No: <strong>{{membership_number}}</strong>) is due to expire on <strong>{{valid_until}}</strong> ({{days_remaining}} days remaining).</p>
<p>Renewing on time ensures uninterrupted access to the <em>International Social Work</em> Journal, member resources, Special Interest Groups (SIGs), and reduced World Conference registration fees. Please note that payments made on or after 1 October are valid through 31 December of the following calendar year.</p>
<p style="margin:20px 0;"><a href="{{renew_url}}" style="display:inline-block;background:#0c4c81;color:#ffffff;padding:12px 24px;border-radius:6px;text-decoration:none;font-weight:bold;">Renew Membership Now</a></p>
<p>Yours sincerely,<br><strong>IASSW Secretariat</strong><br>International Association of Schools of Social Work</p>
HTML,
                'is_active'          => true,
                'is_system'          => true,
            ],
            [
                'slug'               => 'membership_wire_pending',
                'name'               => 'Bank / Wire Transfer Confirmation & Instructions',
                'category'           => 'payment',
                'membership_plan_id' => null,
                'subject'            => 'IASSW Membership Application Received — Bank Transfer Instructions',
                'description'        => 'Sent when a member chooses bank / wire transfer payment.',
                'body_html'          => <<<'HTML'
<p>Dear <strong>{{member_name}}</strong>,</p>
<p>Thank you for submitting your application for <strong>{{plan_name}}</strong> ({{amount_paid}} {{currency}}).</p>
<p>Once your bank / wire transfer has been completed, please upload your transfer proof in your Member Portal (<a href="{{portal_url}}">{{portal_url}}</a>) or forward it to <a href="mailto:communication@iassw-aiets.org">communication@iassw-aiets.org</a>. As soon as our Secretariat verifies receipt, your unique IASSW membership number and official Certificate of Membership will be issued automatically.</p>
<p>Yours sincerely,<br><strong>IASSW Secretariat</strong><br>International Association of Schools of Social Work</p>
HTML,
                'is_active'          => true,
                'is_system'          => true,
            ],
            [
                'slug'               => 'membership_invoice',
                'name'               => 'Official Membership Invoice Email',
                'category'           => 'payment',
                'membership_plan_id' => null,
                'subject'            => 'Invoice from International Association of Schools of Social Work (IASSW)',
                'description'        => 'Official IASSW annual membership invoice email with sky-blue Invoice banner, benefits list, bordered invoice summary box, Step 1–6 login & payment guide, credentials box, and View Invoice button.',
                'body_html'          => <<<'HTML'
<p>Dear <strong>{{member_name}},</strong></p>

<p>Warm greetings from the International Association of Schools of Social Work (IASSW)!</p>

<p>As we look ahead to {{membership_year}}, IASSW proudly continues its mission to promote excellence in social work education worldwide. Now approaching its centenary in 2028, IASSW has a rich history of advancing quality social work education and promoting social justice and human rights through our collective global voice.</p>

<p>In July 2028, the global social work community will gather in Paris, France, for the Joint World Conference on Social Work, Education and Social Development (SWSD 2028). Hosted by UNAFORIS (the National Union of Actors in Training and Research in Social Intervention), this landmark event will provide an important opportunity to celebrate IASSW&rsquo;s centenary, reflect on our shared achievements, and envision the future of social work education and social development.</p>

<p>As a membership-based global organisation, IASSW continues to evolve with changing global needs, creating opportunities for collaboration, learning, and innovation. Whether you are a social work educator, an academic institution, a practitioner, or a student, <strong>your IASSW membership connects you to a global community and offers a range of valuable benefits, including:</strong></p>

<ul>
  <li><strong>Global networking:</strong> Opportunities to engage with social work educators worldwide through conferences, seminars, exchanges, and thematic collaborations.</li>
  <li><strong>Project grants:</strong> Eligibility to apply for IASSW Grants for Projects in Social Work Education, with funding of up to USD 3,500 for initiatives that advance social work education globally.</li>
  <li><strong>Special Interest Groups (SIGs):</strong> Opportunities to connect and collaborate with colleagues who share your professional and academic interests.</li>
  <li><strong>Participation in governance:</strong> Opportunities to participate in elections and the General Assembly, in accordance with IASSW membership rights.</li>
  <li><strong>Discounted conference registration fees</strong> for staff members of registered institutional members attending the Joint World Conferences on Social Work, Education and Social Development, including SWSD 2028 in Paris.</li>
  <li><strong>Social Dialogue magazine:</strong> Free access to our open-access online magazine, Social Dialogue (<a href="https://socialdialogue.online/">https://socialdialogue.online/</a>), where faculty and students can publish their work and access resources for teaching, research, and advocacy.</li>
  <li><strong>Regional Resource Centres:</strong> Opportunities to host Regional Resource Centres and contribute to international knowledge-sharing initiatives.</li>
  <li><strong>United Nations engagement:</strong> Opportunities to participate in relevant UN proceedings and contribute to IASSW international advocacy initiatives, subject to applicable arrangements and eligibility requirements.</li>
  <li><strong>Recognition of excellence:</strong> Opportunities to participate in nominations for awards recognising outstanding contributions to social work education, including the Katherine Kendall Award.</li>
  <li><strong>Journal access:</strong> Free subscription to the <em>International Social Work</em> journal for individual members, along with access to partner journals collaborating with IASSW, where applicable.</li>
  <li><strong>Weekly News Updates:</strong> Regular updates on important announcements, events, opportunities, and developments in social work education.</li>
  <li><strong>Cross-sectoral collaboration:</strong> Opportunities to learn and collaborate through IASSW partnerships with other professional and academic associations.</li>
</ul>

<p>Further information about IASSW&rsquo;s work, membership categories, and benefits is available on our website: <a href="https://www.iassw-aiets.org/">https://www.iassw-aiets.org/</a></p>

<p>We warmly invite all schools of social work, educators, practitioners, and students worldwide to renew or begin their IASSW membership for {{membership_year}}. By remaining part of our global community, you help strengthen social work education, foster international collaboration, and advance social justice and human rights.<br>
Together, let us build on IASSW&rsquo;s rich legacy as we approach our centenary in 2028 and continue shaping the future of social work education.</p>

<p>An invoice has been generated for you for the IASSW Membership for {{membership_year}}. Your invoice can be viewed, printed, and downloaded as a PDF from the attachment or link below. You can pay it online or choose to pay directly to the bank account mentioned on the invoice PDF. A summary of the invoice and the steps to log in and complete payment are given below:</p>

<div style="border:3px solid #000000;padding:18px 20px;background:#ffffff;margin:18px 0 22px 0;">
  <h4 style="text-align:center;margin:0 0 6px 0;font-size:15px;letter-spacing:0.4px;color:#000000;">INVOICE AMOUNT</h4>
  <h2 style="text-align:center;margin:0 0 16px 0;font-family:Arial,Helvetica,sans-serif;font-size:22px;color:#000000;">${{invoice_amount}}</h2>

  <p style="text-align:left;margin:0 0 6px 0;">Invoice No : <strong>{{invoice_number}}</strong></p>
  <p style="text-align:left;margin:0 0 6px 0;">Membership Type : <strong>{{plan_name}}</strong></p>
  <p style="text-align:left;margin:0 0 6px 0;">Invoice Date : <strong>{{invoice_date}}</strong></p>
  <p style="text-align:left;margin:0 0 14px 0;">Due Date : <strong>{{due_date}}</strong></p>

  <hr style="border:none;border-top:1px solid #cbd5e1;margin:14px 0;">

  <h4 style="text-align:center;margin:0 0 14px 0;font-size:15px;color:#000000;">Steps to Log In and Complete Payment</h4>

  <p><strong>Step 1:</strong> Click on the link <a href="{{login_url}}">{{login_url}}</a> to access the login page on the IASSW website.</p>

  <p><strong>Step 2:</strong> Enter your Login ID and Password by copying them from below.</p>

  <div style="background:#eaeeff;padding:10px 16px;border:1px solid #000000;max-width:420px;margin:12px auto;">
    <p style="text-align:left;margin:0 0 6px 0;"><strong>Username :</strong> <a href="mailto:{{login_email}}">{{login_email}}</a></p>
    <p style="text-align:left;margin:0;"><strong>Password :</strong> {{temp_password}}</p>
  </div>

  <p><strong>Step 3:</strong> Upon successful login, you will be redirected to your Member Portal. From the top menu, select the <strong>Members</strong> section and choose your membership type. (Your membership type is: <strong>{{plan_name}}</strong>)</p>

  <p><strong>Step 4:</strong> This action will lead you to the specific membership page. Scroll down to review the pricing details, select your country of residence from the dropdown menu, and click <strong>&ldquo;Continue&rdquo;</strong>.</p>

  <p><strong>Step 5:</strong> A Payment page will appear, offering online payment (Credit / Debit Card) and Bank / Wire Transfer options. If you have made a manual payment via Cheque or Wire Transfer, select the Bank Transfer option and submit the required transfer details (Bank Name, Transaction Reference, Account Holder Name). Alternatively, if you are paying by card, select the online option and complete payment.</p>

  <p><strong>Step 6:</strong> Congratulations! You have now successfully completed the process.</p>

  <div style="background:#eaeeff;padding:10px 14px;border:1px solid #000000;text-align:center;margin:16px 0;">
    <p style="margin:0 0 6px 0;"><strong>Note:</strong> You can refer to our help link for a detailed step-by-step guide to logging in and completing payment.</p>
    <p style="margin:0;"><strong>Click here:</strong> <a href="{{help_url}}">{{help_url}}</a></p>
  </div>

  <div style="text-align:center;margin:18px 0 4px 0;">
    <a href="{{invoice_url}}" style="display:inline-block;background:#5375d5;border:1px solid #4465c4;padding:12px 26px;color:#ffffff;text-decoration:none;font-weight:700;border-radius:4px;font-size:14px;">View Invoice</a>
  </div>
</div>

<p style="margin-top:18px;margin-bottom:4px;"><strong>In Solidarity,</strong></p>
<p style="margin:0;"><strong>Janestic M. Twikirize, PhD</strong><br>
IASSW Secretary and Membership Chair<br>
International Association of Schools of Social Work (IASSW)<br>
Assoc. Professor of Social Work<br>
Department of Social Work,<br>
Makerere University<br>
Email: <a href="mailto:janestic@iassw-aiets.org">janestic@iassw-aiets.org</a></p>
HTML,
                'is_active'          => true,
                'is_system'          => true,
            ],
        ];

        foreach ($templates as $tpl) {
            $catSlug = $tpl['category'] ?? 'custom';
            $tpl['email_category_id'] = $catIds[$catSlug] ?? ($catIds['custom'] ?? null);
            EmailTemplate::updateOrCreate(
                ['slug' => $tpl['slug']],
                array_merge($tpl, [
                    'available_variables' => array_keys(EmailTemplate::STANDARD_VARIABLES),
                ])
            );
        }
    }
}
