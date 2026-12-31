@php
  $variant = $variant ?? 'topbar'; // 'topbar' | 'admin'
@endphp

<div class="iassw-lang-switcher iassw-lang-switcher--{{ $variant }} notranslate" translate="no" data-iassw-lang-widget>
  <button type="button"
          class="iassw-lang-btn"
          aria-haspopup="listbox"
          aria-expanded="false"
          title="Change Website Language (130+ Country Languages)"
          data-lang-toggle>
    <img class="iassw-lang-flag"
         data-lang-flag
         src="https://flagcdn.com/20x15/gb.png"
         srcset="https://flagcdn.com/40x30/gb.png 2x"
         width="18"
         height="13"
         alt=""
         loading="eager"
         onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='inline-block';">
    <svg class="iassw-lang-globe" data-lang-globe viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display:none;">
      <circle cx="12" cy="12" r="10"></circle>
      <line x1="2" y1="12" x2="22" y2="12"></line>
      <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
    </svg>
    <span class="iassw-lang-current" data-lang-label>English</span>
    <svg class="iassw-lang-caret" viewBox="0 0 10 6" width="9" height="6" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
      <path d="M1 1l4 4 4-4"></path>
    </svg>
  </button>

  <div class="iassw-lang-panel" role="dialog" aria-label="Select Language" data-lang-panel hidden>
    <div class="iassw-lang-panel-head">
      <div class="iassw-lang-search-wrap">
        <svg class="iassw-lang-search-ico" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="11" cy="11" r="8"></circle>
          <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
        <input type="text"
               class="iassw-lang-search"
               placeholder="Search language or country..."
               autocomplete="off"
               spellcheck="false"
               data-lang-search>
      </div>
      <div class="iassw-lang-meta">
        <span data-lang-count>130+ languages</span>
        <button type="button" class="iassw-lang-reset" data-lang-reset title="Reset to original English">Reset (EN)</button>
      </div>
    </div>
    <div class="iassw-lang-list" role="listbox" data-lang-list></div>
  </div>
</div>
