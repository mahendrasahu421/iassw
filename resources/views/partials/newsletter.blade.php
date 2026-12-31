@php
    $newsletterEnabled = (bool) \App\Models\Setting::get('newsletter_enabled', false);
    $ytUrl = \App\Models\Setting::get('social_youtube') ?: \App\Models\Setting::get('youtube_channel_url', 'https://www.youtube.com/@iassw');
    $ytId = \App\Models\Setting::get('youtube_channel_id', '');
    if (!empty($ytId) && (empty($ytUrl) || $ytUrl === 'https://www.youtube.com/@iassw')) {
        $ytUrl = 'https://www.youtube.com/channel/' . $ytId;
    }
    $fbUrl = \App\Models\Setting::get('social_facebook', '#');
    $liUrl = \App\Models\Setting::get('social_linkedin', '#');
    $xUrl = \App\Models\Setting::get('social_x') ?: \App\Models\Setting::get('social_twitter', '#');
@endphp
<section class="subscribe">
    <div class="wrap">
        @if($newsletterEnabled)
            <!-- Newsletter Active Mode (can be re-enabled anytime from Admin -> Setting Master) -->
            <div class="sub-text">
                <span class="sub-eyebrow">OFFICIAL COMMUNICATIONS</span>
                <h3 class="sub-title">IASSW Newsletter &amp; President's Updates</h3>
                <p class="sub-desc">Receive official President's Updates, newsletter editions, SWESD conference notices, and scholarly highlights directly from IASSW.</p>
            </div>
            <form class="sub-form" onsubmit="event.preventDefault(); this.querySelector('button').textContent='Subscribed ✓';">
                <input type="email" placeholder="Enter your email address" required>
                <button type="submit">Subscribe</button>
            </form>
        @else
            <!-- Newsletter On Hold Mode (Admin toggle: newsletter_enabled = 0) -->
            <div class="sub-text">
                <span class="sub-eyebrow">OFFICIAL COMMUNICATIONS</span>
                <h3 class="sub-title">President's Updates &amp; Announcements</h3>
                <p class="sub-desc" style="margin-bottom:6px;">
                    <strong>Newsletter Notice:</strong> At the moment Newsletter is on hold, in future IASSW will start sending again.
                </p>
                <p class="sub-desc" style="opacity:0.9;">
                    Meanwhile, stay informed with official President's Updates, global announcements, and SWESD conference notices.
                </p>
            </div>

            <div class="sub-actions">
                <a href="{{ url('/news-events/presidents-update') }}" class="sub-btn sub-btn-primary">
                    Read President's Updates &rarr;
                </a>
                <a href="{{ url('/gallery') }}" class="sub-btn sub-btn-outline">
                    Photo &amp; Video Gallery
                </a>
            </div>
        @endif

        <!-- Right: Follow Us & Social Icons (Includes YouTube Channel) -->
        <div class="sub-follow">
            <span class="sub-follow-title">Follow IASSW</span>
            <div class="sub-soc">
                <a href="{{ $fbUrl ?: '#' }}" target="_blank" rel="noopener" aria-label="Facebook">
                    <svg viewBox="0 0 24 24"><path d="M14 8h3V4h-3a4 4 0 0 0-4 4v2H7v4h3v8h4v-8h3l1-4h-4V8z"/></svg>
                </a>
                <a href="{{ $liUrl ?: '#' }}" target="_blank" rel="noopener" aria-label="LinkedIn">
                    <svg viewBox="0 0 24 24"><path d="M5 9h3v10H5zM6.5 4a1.8 1.8 0 1 1 0 3.6 1.8 1.8 0 0 1 0-3.6zM10 9h3v1.4c.5-.9 1.6-1.6 3.1-1.6 3 0 3.9 1.9 3.9 4.6V19h-3v-5c0-1.3-.3-2.3-1.7-2.3-1.5 0-2.3 1-2.3 2.4V19h-3z"/></svg>
                </a>
                <a href="{{ $ytUrl ?: '#' }}" target="_blank" rel="noopener" aria-label="YouTube" title="IASSW YouTube Channel">
                    <svg viewBox="0 0 24 24"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2 31.4 31.4 0 0 0 0 12a31.4 31.4 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 0 0 2.1-2.1A31.4 31.4 0 0 0 24 12a31.4 31.4 0 0 0-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/></svg>
                </a>
                <a href="{{ $xUrl ?: '#' }}" target="_blank" rel="noopener" aria-label="X">
                    <svg viewBox="0 0 24 24"><path d="M17.5 4h3l-6.6 7.5L21.700 20h-6l-4.700-6-5.300 6H2.700l7-8L2.300 4h6.200l4.200 5.500zM16.400 18.300h1.700L7.700 5.600H5.900z"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>
