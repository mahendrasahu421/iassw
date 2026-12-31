@extends('layouts.master')
@section('title', 'Contact Us – IASSW AIETS')

@section('content')
    @include('partials.hero', [
        'img' => 'about-hero.svg',
        'h1' => 'Get in Touch with',
        'h1b' => 'IASSW Secretariat',
        'p' => 'We are here to support our global community of social work educators, researchers, and institutions. Reach out to our international secretariat.',
        'btns' => [['Contact Details', '#details'], ['Send a Message', '#form']],
    ])

    @include('partials.breadcrumb', [
        'items' => [
            ['label' => 'Contact Us'],
        ],
        'badge' => 'IASSW Secretariat',
        'badgeIcon' => '✉️',
    ])

    <!-- Contact Info Cards -->
    <section class="sec" id="details">
        <div class="wrap">
            <div class="g g3">
                <article class="card">
                    <div class="cb">
                        <div class="num" style="background: rgba(5,140,217,.1); color: var(--blue);">📍</div>
                        <h3>Headquarters &amp; Secretariat</h3>
                        <p>International Association of Schools of Social Work<br>
                        Global Administrative Office<br>
                        Contact Secretariat: <strong>secretariat@iassw-aiets.org</strong></p>
                    </div>
                </article>

                <article class="card">
                    <div class="cb">
                        <div class="num" style="background: rgba(244,167,36,.15); color: #d97706;">🌐</div>
                        <h3>Membership Services</h3>
                        <p>Enquiries regarding institutional accreditation, membership renewals, dues invoices, and member certificates.<br>
                        Email: <strong>membership@iassw-aiets.org</strong></p>
                    </div>
                </article>

                <article class="card">
                    <div class="cb">
                        <div class="num" style="background: rgba(16,185,129,.15); color: #059669;">📚</div>
                        <h3>Research &amp; Publications</h3>
                        <p>Questions regarding conference papers, journals, project grants, and Special Interest Groups (SIGs).<br>
                        Email: <strong>research@iassw-aiets.org</strong></p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- Contact Form -->
    <section class="sec sec--tint" id="form">
        <div class="wrap">
            <div class="split" style="align-items: start;">
                <div>
                    <span class="pill">Send Us a Message</span>
                    <h2>We Want to Hear From You</h2>
                    <p>Whether you represent a university looking to join IASSW, a researcher proposing an international collaborative project, or an educator seeking curriculum guidance, please drop us a message below.</p>
                    <div style="margin-top: 24px; padding: 20px; background: #fff; border-radius: 12px; border: 1px solid var(--line);">
                        <h4 style="color: var(--navy); margin-bottom: 8px;">Response Time</h4>
                        <p style="font-size: 14px; margin: 0; color: var(--soft);">Our secretariat team usually responds to academic enquiries within 2-3 business days.</p>
                    </div>
                </div>

                <div class="card" style="padding: 32px;">
                    @if(session('contact_ok'))
                        <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 12px 14px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; font-weight: 600;">
                            {{ session('contact_ok') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 12px 14px; border-radius: 8px; margin-bottom: 16px; font-size: 13.5px;">
                            @foreach($errors->all() as $err)
                                <div>{{ $err }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ route('contact.submit') }}" method="POST">
                        @csrf
                        {{-- Honeypot spam protection --}}
                        <input type="text" name="website" value="" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;width:1px;height:1px;opacity:0;" aria-hidden="true">

                        <div style="margin-bottom: 16px;">
                            <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: var(--navy);">Your Full Name *</label>
                            <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Prof. Jane Doe" style="width: 100%; height: 46px; border: 1px solid var(--line); border-radius: 8px; padding: 0 14px; font-size: 14px;">
                        </div>

                        <div style="margin-bottom: 16px;">
                            <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: var(--navy);">Email Address *</label>
                            <input type="email" name="email" value="{{ old('email') }}" required placeholder="you@university.edu" style="width: 100%; height: 46px; border: 1px solid var(--line); border-radius: 8px; padding: 0 14px; font-size: 14px;">
                        </div>

                        <div style="margin-bottom: 16px;">
                            <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: var(--navy);">Institution / Organisation</label>
                            <input type="text" name="institution" value="{{ old('institution') }}" placeholder="e.g. University of Social Sciences" style="width: 100%; height: 46px; border: 1px solid var(--line); border-radius: 8px; padding: 0 14px; font-size: 14px;">
                        </div>

                        <div style="margin-bottom: 16px;">
                            <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: var(--navy);">Country</label>
                            <select name="country_id" style="width: 100%; height: 46px; border: 1px solid var(--line); border-radius: 8px; padding: 0 14px; font-size: 14px; background: #fff;">
                                <option value="">-- Select Your Country --</option>
                                @foreach(\App\Models\Country::where('is_active', true)->orderBy('name', 'asc')->get(['id', 'name', 'iso2']) as $countryItem)
                                    <option value="{{ $countryItem->id }}" @selected((string) old('country_id') === (string) $countryItem->id)>{{ $countryItem->name }} ({{ $countryItem->iso2 }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div style="margin-bottom: 16px;">
                            <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: var(--navy);">Message / Enquiry *</label>
                            <textarea name="message" required rows="4" placeholder="How can the IASSW team assist you?" style="width: 100%; border: 1px solid var(--line); border-radius: 8px; padding: 12px 14px; font-size: 14px; font-family: inherit;">{{ old('message') }}</textarea>
                        </div>

                        @include('partials.recaptcha', ['action' => 'contact'])

                        <button type="submit" class="cta cta-o" style="width: 100%; border: 0; cursor: pointer;">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
