  <!-- ============ FOOTER ============ -->
  <footer class="footer">
    <div class="container footer__grid">
      <div class="footer__brand">
        <img src="{{ asset('images/logo-footer.png') }}" alt="IASSW AIETS" onerror="this.style.display='none'">
        <p>Promoting social justice, human rights, education, ethical practice, and global collaboration in social work.
        </p>
      </div>
      <div>
        <h4>Quick Links</h4>
        <ul>
          <li><a href="{{ url('/members') }}">Members</a></li>
          <li><a href="{{ url('/resources') }}">Global S W Docs</a></li>
          <li><a href="{{ url('/news-events') }}">News</a></li>
          <li><a href="{{ url('/regions') }}">Regions</a></li>
          <li><a href="{{ url('/about') }}">About Us</a></li>
          <li><a href="{{ url('/about') }}#governance">Committees</a></li>
          <li><a href="{{ route('admin.login') }}">Admin Login</a></li>
        </ul>
      </div>
      <div>
        <h4>Membership</h4>
        <ul>
          <li><a href="{{ url('/members#join') }}">Become a Member</a></li>
          <li><a href="{{ url('/members#why') }}">Member Benefits</a></li>
          <li><a href="{{ url('/members#categories') }}">Categories</a></li>
          <li><a href="{{ url('/members#join') }}">Renew Membership</a></li>
        </ul>
      </div>
      <div>
        <h4>Resources</h4>
        <ul>
          <li><a href="{{ url('/resources') }}">Documents</a></li>
          <li><a href="{{ url('/resources') }}">Publications</a></li>
          <li><a href="{{ url('/news-events#events') }}">Events</a></li>
          <li><a href="{{ url('/resources') }}">Reports</a></li>
          <li><a href="#">Ethics in Social Work</a></li>
        </ul>
      </div>
      <div>
        <h4>Contact Us</h4>
        <ul>
          <li>Rue Belliard 40, Brussels</li>
          <li><a href="mailto:secretariat@iassw-aiets.org">secretariat@iassw-aiets.org</a></li>
          <li><a href="tel:+3222303400">+32 2 230 34 00</a></li>
        </ul>
      </div>
    </div>
    <div class="container footer__bottom">
      <span>© {{ date('Y') }} IASSW AIETS. All Rights Reserved.</span>
      <span style="display: inline-flex; align-items: center; gap: 10px; flex-wrap: wrap;">
        <a href="#">Privacy Policy</a>
        <a href="#">Terms of Use</a>
        <a href="{{ route('admin.login') }}" class="footer-admin-login-link" style="color: #ffffff; background: rgba(255,255,255,0.15); padding: 4px 10px; border-radius: 4px; text-decoration: none; font-size: 12px; font-weight: 500; display: inline-flex; align-items: center; gap: 6px; border: 1px solid rgba(255,255,255,0.25); transition: all 0.2s ease;">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
          </svg>
          Admin / Staff Login
        </a>
      </span>
    </div>
  </footer>

  <!-- ============ SIDE DRAWER (desktop hamburger) ============ -->
  <div class="drawer-overlay" id="drawerOverlay"></div>
  <aside class="drawer" id="drawer" aria-hidden="true" aria-label="Site menu">
    <div class="drawer__head"><strong>Menu</strong><button class="drawer__close" id="drawerClose"
        aria-label="Close menu">✕</button></div>
    <div class="drawer__body" id="drawerBody"></div>
    @auth
      @php
        $portalUrl = match(auth()->user()->role) {
          'superadmin', 'admin', 'editor' => url('/admin'),
          'member' => url('/members/portal'),
          default => url('/members'),
        };
      @endphp
      <div style="padding: 16px 24px; display: flex; flex-direction: column; gap: 10px;">
        <a href="{{ $portalUrl }}" class="nav__user-chip" style="width: 100%; justify-content: flex-start; padding: 8px 12px; height: auto;">
          <span class="nav__user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
          <span class="nav__user-name" style="flex: 1;">{{ auth()->user()->name }}</span>
          <span class="nav__user-badge nav__user-badge--{{ auth()->user()->role }}">{{ strtoupper(auth()->user()->role) }}</span>
        </a>
        <form method="POST" action="{{ auth()->user()->canAccessAdminPanel() ? route('admin.logout') : route('member.logout') }}" style="margin: 0;">
          @csrf
          <button type="submit" class="nav__logout-btn" style="width: 100%; justify-content: center; height: 38px;">
            LOGOUT
          </button>
        </form>
      </div>
    @else
      <a href="{{ route('member.login') }}" class="btn btn--login drawer__login">MEMBER LOGIN</a>
    @endauth
  </aside>
