{{-- Global All-Country Language Switcher Styles & Google Translate Bridge --}}
<style>
  /* Suppress default Google Translate top banner & hover tooltip */
  .goog-te-banner-frame,
  .goog-te-banner-frame.skiptranslate,
  iframe.goog-te-banner-frame,
  iframe.skiptranslate,
  .VIpgJd-ZVi9od-ORHb-OEVmcd,
  .VIpgJd-ZVi9od-aZ2wEe-wOHMyf,
  #goog-gt-tt,
  .goog-te-balloon-frame,
  .goog-tooltip,
  .goog-tooltip:hover {
    display: none !important;
    visibility: hidden !important;
    opacity: 0 !important;
  }
  html, body {
    top: 0 !important;
    position: static !important;
  }
  .goog-text-highlight {
    background-color: transparent !important;
    box-shadow: none !important;
  }
  #iassw_google_translate_element {
    position: fixed;
    left: -9999px;
    top: -9999px;
    width: 1px;
    height: 1px;
    overflow: hidden;
    opacity: 0;
    pointer-events: none;
  }

  /* Custom Switcher Base */
  .iassw-lang-switcher {
    position: relative;
    display: inline-flex;
    align-items: center;
    font-family: 'Inter', 'Source Sans Pro', -apple-system, BlinkMacSystemFont, sans-serif;
    z-index: 1080;
  }
  .iassw-lang-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    cursor: pointer;
    border-radius: 999px;
    font-weight: 600;
    line-height: 1;
    white-space: nowrap;
    transition: all 0.16s ease;
  }
  .iassw-lang-flag {
    width: 18px;
    height: 13px;
    border-radius: 2px;
    object-fit: cover;
    display: inline-block;
    flex-shrink: 0;
    box-shadow: 0 0 0 1px rgba(15, 23, 42, 0.14);
    vertical-align: middle;
  }
  .iassw-lang-item-flag-wrap {
    width: 20px;
    height: 14px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .iassw-lang-item-main {
    display: flex;
    align-items: center;
    gap: 9px;
    min-width: 0;
    flex: 1;
  }
  .iassw-lang-caret {
    transition: transform 0.16s ease;
    opacity: 0.85;
  }
  .iassw-lang-switcher.is-open .iassw-lang-caret {
    transform: rotate(180deg);
  }

  /* Frontend Topbar Variant */
  .iassw-lang-switcher--topbar .iassw-lang-btn {
    background: rgba(255, 255, 255, 0.16);
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.35);
    padding: 5px 11px;
    font-size: 12.5px;
  }
  .iassw-lang-switcher--topbar .iassw-lang-btn:hover,
  .iassw-lang-switcher--topbar.is-open .iassw-lang-btn {
    background: rgba(255, 255, 255, 0.28);
    border-color: rgba(255, 255, 255, 0.65);
  }

  /* Admin Header Variant */
  .iassw-lang-switcher--admin .iassw-lang-btn {
    background: #f8fafc;
    color: #0f172a;
    border: 1px solid #cbd5e1;
    padding: 6px 11px;
    font-size: 12.5px;
    border-radius: 6px;
  }
  .iassw-lang-switcher--admin .iassw-lang-btn:hover,
  .iassw-lang-switcher--admin.is-open .iassw-lang-btn {
    background: #eff6ff;
    border-color: #0284c7;
    color: #0c4c81;
  }

  /* Dropdown Panel */
  .iassw-lang-panel {
    position: absolute;
    top: calc(100% + 8px);
    right: 0;
    width: 310px;
    max-width: calc(100vw - 24px);
    background: #ffffff;
    color: #0f172a;
    border: 1px solid #cbd5e1;
    border-radius: 12px;
    box-shadow: 0 18px 42px rgba(15, 23, 42, 0.22);
    overflow: hidden;
    text-align: left;
  }
  .iassw-lang-panel[hidden] {
    display: none !important;
  }
  .iassw-lang-panel-head {
    padding: 10px 10px 8px;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
  }
  .iassw-lang-search-wrap {
    position: relative;
    display: flex;
    align-items: center;
  }
  .iassw-lang-search-ico {
    position: absolute;
    left: 10px;
    color: #64748b;
    pointer-events: none;
  }
  .iassw-lang-search {
    width: 100%;
    padding: 7px 10px 7px 31px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 13px;
    color: #0f172a;
    background: #ffffff;
    outline: none;
  }
  .iassw-lang-search:focus {
    border-color: #0284c7;
    box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
  }
  .iassw-lang-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: 6px;
    font-size: 11px;
    color: #64748b;
  }
  .iassw-lang-reset {
    background: transparent;
    border: none;
    color: #0284c7;
    font-weight: 700;
    font-size: 11px;
    cursor: pointer;
    padding: 2px 4px;
    border-radius: 4px;
  }
  .iassw-lang-reset:hover {
    background: #e0f2fe;
    color: #0c4c81;
  }
  .iassw-lang-list {
    max-height: 310px;
    overflow-y: auto;
    padding: 6px;
  }
  .iassw-lang-group-label {
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #64748b;
    padding: 6px 8px 4px;
  }
  .iassw-lang-item {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 7px 9px;
    border: none;
    border-radius: 7px;
    background: transparent;
    color: #1e293b;
    cursor: pointer;
    text-align: left;
    font-size: 13px;
    transition: background 0.12s ease;
  }
  .iassw-lang-item:hover {
    background: #f1f5f9;
  }
  .iassw-lang-item.is-active {
    background: #e0f2fe;
    color: #0c4c81;
    font-weight: 700;
  }
  .iassw-lang-item-left {
    display: flex;
    flex-direction: column;
    min-width: 0;
  }
  .iassw-lang-item-name {
    font-size: 13px;
    line-height: 1.25;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .iassw-lang-item-sub {
    font-size: 11px;
    color: #64748b;
    line-height: 1.2;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .iassw-lang-item-code {
    font-size: 10.5px;
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    color: #64748b;
    background: #f1f5f9;
    padding: 2px 6px;
    border-radius: 5px;
    flex-shrink: 0;
    text-transform: uppercase;
  }
  .iassw-lang-item.is-active .iassw-lang-item-code {
    background: #0c4c81;
    color: #ffffff;
  }
  .iassw-lang-empty {
    padding: 22px 12px;
    text-align: center;
    font-size: 12.5px;
    color: #64748b;
  }

  @media (max-width: 640px) {
    .iassw-lang-switcher--topbar .iassw-lang-btn {
      padding: 4px 8px;
      font-size: 11.5px;
    }
    .iassw-lang-panel {
      width: 280px;
    }
  }
</style>

<div id="iassw_google_translate_element" aria-hidden="true"></div>

<script>
(function () {
  if (window.__iasswLangInitialized) return;
  window.__iasswLangInitialized = true;

  // Complete list of 130+ World / Country Languages supported by Google Translate
  // Format: [code, English Name, Native Name, Country / Region Search Keywords, Popular Flag]
  const LANGUAGES = [
    ['en', 'English', 'English', 'United States UK Australia Canada India Global International', 1],
    ['fr', 'French', 'Français', 'France Canada Belgium Switzerland Senegal Ivory Coast Morocco', 1],
    ['es', 'Spanish', 'Español', 'Spain Mexico Colombia Argentina Peru Chile Latin America', 1],
    ['ar', 'Arabic', 'العربية', 'Saudi Arabia UAE Egypt Jordan Morocco Iraq Qatar Kuwait Lebanon', 1],
    ['zh-CN', 'Chinese (Simplified)', '简体中文', 'China Singapore Malaysia Mandarin', 1],
    ['zh-TW', 'Chinese (Traditional)', '繁體中文', 'Taiwan Hong Kong Macau', 1],
    ['hi', 'Hindi', 'हिन्दी', 'India Nepal Fiji', 1],
    ['pt', 'Portuguese', 'Português', 'Brazil Portugal Angola Mozambique', 1],
    ['ru', 'Russian', 'Русский', 'Russia Belarus Kazakhstan Kyrgyzstan', 1],
    ['de', 'German', 'Deutsch', 'Germany Austria Switzerland Liechtenstein', 1],
    ['ja', 'Japanese', '日本語', 'Japan', 1],
    ['ko', 'Korean', '한국어', 'South Korea North Korea', 1],
    ['sw', 'Swahili', 'Kiswahili', 'Kenya Tanzania Uganda Rwanda Congo Africa', 1],

    ['af', 'Afrikaans', 'Afrikaans', 'South Africa Namibia', 0],
    ['sq', 'Albanian', 'Shqip', 'Albania Kosovo North Macedonia', 0],
    ['am', 'Amharic', 'አማርኛ', 'Ethiopia', 0],
    ['hy', 'Armenian', 'Հայերեն', 'Armenia', 0],
    ['as', 'Assamese', 'অসমীয়া', 'India Assam', 0],
    ['ay', 'Aymara', 'Aymar aru', 'Bolivia Peru Chile', 0],
    ['az', 'Azerbaijani', 'Azərbaycan', 'Azerbaijan', 0],
    ['bm', 'Bambara', 'Bamanankan', 'Mali West Africa', 0],
    ['eu', 'Basque', 'Euskara', 'Spain France Basque', 0],
    ['be', 'Belarusian', 'Беларуская', 'Belarus', 0],
    ['bn', 'Bengali', 'বাংলা', 'Bangladesh India West Bengal', 0],
    ['bho', 'Bhojpuri', 'भोजपुरी', 'India Nepal Mauritius', 0],
    ['bs', 'Bosnian', 'Bosanski', 'Bosnia Herzegovina', 0],
    ['bg', 'Bulgarian', 'Български', 'Bulgaria', 0],
    ['ca', 'Catalan', 'Català', 'Spain Andorra Catalonia', 0],
    ['ceb', 'Cebuano', 'Cebuano', 'Philippines', 0],
    ['ny', 'Chichewa', 'Chichewa', 'Malawi Zambia Mozambique', 0],
    ['co', 'Corsican', 'Corsu', 'France Corsica', 0],
    ['hr', 'Croatian', 'Hrvatski', 'Croatia Bosnia', 0],
    ['cs', 'Czech', 'Čeština', 'Czech Republic Czechia', 0],
    ['da', 'Danish', 'Dansk', 'Denmark Greenland', 0],
    ['dv', 'Dhivehi', 'ދިވެހި', 'Maldives', 0],
    ['doi', 'Dogri', 'डोगरी', 'India Jammu', 0],
    ['nl', 'Dutch', 'Nederlands', 'Netherlands Belgium Suriname', 0],
    ['eo', 'Esperanto', 'Esperanto', 'International', 0],
    ['et', 'Estonian', 'Eesti', 'Estonia', 0],
    ['ee', 'Ewe', 'Eʋegbe', 'Ghana Togo Benin', 0],
    ['tl', 'Filipino (Tagalog)', 'Filipino', 'Philippines Tagalog', 0],
    ['fi', 'Finnish', 'Suomi', 'Finland', 0],
    ['fy', 'Frisian', 'Frysk', 'Netherlands', 0],
    ['gl', 'Galician', 'Galego', 'Spain Galicia', 0],
    ['ka', 'Georgian', 'ქართული', 'Georgia', 0],
    ['el', 'Greek', 'Ελληνικά', 'Greece Cyprus', 0],
    ['gn', 'Guarani', 'Avañe\'ẽ', 'Paraguay Bolivia Argentina', 0],
    ['gu', 'Gujarati', 'ગુજરાતી', 'India Gujarat', 0],
    ['ht', 'Haitian Creole', 'Kreyòl ayisyen', 'Haiti Caribbean', 0],
    ['ha', 'Hausa', 'Hausa', 'Nigeria Niger Ghana Cameroon', 0],
    ['haw', 'Hawaiian', 'ʻŌlelo Hawaiʻi', 'United States Hawaii', 0],
    ['iw', 'Hebrew', 'עברית', 'Israel', 0],
    ['hmn', 'Hmong', 'Hmoob', 'Laos Vietnam China Thailand', 0],
    ['hu', 'Hungarian', 'Magyar', 'Hungary', 0],
    ['is', 'Icelandic', 'Íslenska', 'Iceland', 0],
    ['ig', 'Igbo', 'Asụsụ Igbo', 'Nigeria', 0],
    ['ilo', 'Ilocano', 'Ilokano', 'Philippines', 0],
    ['id', 'Indonesian', 'Bahasa Indonesia', 'Indonesia', 0],
    ['ga', 'Irish', 'Gaeilge', 'Ireland', 0],
    ['it', 'Italian', 'Italiano', 'Italy Switzerland San Marino', 0],
    ['jw', 'Javanese', 'Basa Jawa', 'Indonesia Java', 0],
    ['kn', 'Kannada', 'ಕನ್ನಡ', 'India Karnataka', 0],
    ['kk', 'Kazakh', 'Қазақ тілі', 'Kazakhstan', 0],
    ['km', 'Khmer', 'ខ្មែរ', 'Cambodia', 0],
    ['rw', 'Kinyarwanda', 'Ikinyarwanda', 'Rwanda Uganda', 0],
    ['gom', 'Konkani', 'कोंकणी', 'India Goa', 0],
    ['kri', 'Krio', 'Krio', 'Sierra Leone', 0],
    ['ku', 'Kurdish (Kurmanji)', 'Kurdî', 'Iraq Turkey Syria Iran Kurdistan', 0],
    ['ckb', 'Kurdish (Sorani)', 'سۆرانی', 'Iraq Iran Kurdistan', 0],
    ['ky', 'Kyrgyz', 'Кыргызча', 'Kyrgyzstan', 0],
    ['lo', 'Lao', 'ລາວ', 'Laos', 0],
    ['la', 'Latin', 'Latina', 'Vatican Classical', 0],
    ['lv', 'Latvian', 'Latviešu', 'Latvia', 0],
    ['ln', 'Lingala', 'Lingála', 'Congo DRC Republic of Congo', 0],
    ['lt', 'Lithuanian', 'Lietuvių', 'Lithuania', 0],
    ['lg', 'Luganda', 'Luganda', 'Uganda', 0],
    ['lb', 'Luxembourgish', 'Lëtzebuergesch', 'Luxembourg', 0],
    ['mk', 'Macedonian', 'Македонски', 'North Macedonia', 0],
    ['mai', 'Maithili', 'मैथिली', 'India Nepal', 0],
    ['mg', 'Malagasy', 'Malagasy', 'Madagascar', 0],
    ['ms', 'Malay', 'Bahasa Melayu', 'Malaysia Brunei Singapore', 0],
    ['ml', 'Malayalam', 'മലയാളം', 'India Kerala', 0],
    ['mt', 'Maltese', 'Malti', 'Malta', 0],
    ['mi', 'Maori', 'Te Reo Māori', 'New Zealand', 0],
    ['mr', 'Marathi', 'मराठी', 'India Maharashtra', 0],
    ['mni-Mtei', 'Meiteilon (Manipuri)', 'মৈতৈলোন্', 'India Manipur', 0],
    ['lus', 'Mizo', 'Mizo ṭawng', 'India Mizoram', 0],
    ['mn', 'Mongolian', 'Монгол', 'Mongolia', 0],
    ['my', 'Myanmar (Burmese)', 'မြန်မာ', 'Myanmar Burma', 0],
    ['ne', 'Nepali', 'नेपाली', 'Nepal India Bhutan', 0],
    ['no', 'Norwegian', 'Norsk', 'Norway', 0],
    ['or', 'Odia (Oriya)', 'ଓଡ଼ିଆ', 'India Odisha', 0],
    ['om', 'Oromo', 'Afaan Oromoo', 'Ethiopia Kenya', 0],
    ['ps', 'Pashto', 'پښتو', 'Afghanistan Pakistan', 0],
    ['fa', 'Persian (Farsi)', 'فارسی', 'Iran Afghanistan Tajikistan', 0],
    ['pl', 'Polish', 'Polski', 'Poland', 0],
    ['pa', 'Punjabi', 'ਪੰਜਾਬੀ', 'India Pakistan Punjab', 0],
    ['qu', 'Quechua', 'Runa Simi', 'Peru Bolivia Ecuador', 0],
    ['ro', 'Romanian', 'Română', 'Romania Moldova', 0],
    ['sm', 'Samoan', 'Gagana Samoa', 'Samoa American Samoa', 0],
    ['sa', 'Sanskrit', 'संस्कृतम्', 'India Classical', 0],
    ['gd', 'Scots Gaelic', 'Gàidhlig', 'Scotland UK', 0],
    ['nso', 'Sepedi', 'Sepedi', 'South Africa', 0],
    ['sr', 'Serbian', 'Српски', 'Serbia Montenegro Bosnia', 0],
    ['st', 'Sesotho', 'Sesotho', 'Lesotho South Africa', 0],
    ['sn', 'Shona', 'ChiShona', 'Zimbabwe', 0],
    ['sd', 'Sindhi', 'سنڌي', 'Pakistan India', 0],
    ['si', 'Sinhala', 'සිංහල', 'Sri Lanka', 0],
    ['sk', 'Slovak', 'Slovenčina', 'Slovakia', 0],
    ['sl', 'Slovenian', 'Slovenščina', 'Slovenia', 0],
    ['so', 'Somali', 'Soomaali', 'Somalia Djibouti Ethiopia Kenya', 0],
    ['su', 'Sundanese', 'Basa Sunda', 'Indonesia', 0],
    ['sv', 'Swedish', 'Svenska', 'Sweden Finland', 0],
    ['tg', 'Tajik', 'Тоҷикӣ', 'Tajikistan', 0],
    ['ta', 'Tamil', 'தமிழ்', 'India Sri Lanka Singapore Malaysia', 0],
    ['tt', 'Tatar', 'Татарча', 'Russia Tatarstan', 0],
    ['te', 'Telugu', 'తెలుగు', 'India Andhra Pradesh Telangana', 0],
    ['th', 'Thai', 'ไทย', 'Thailand', 0],
    ['ti', 'Tigrinya', 'ትግርኛ', 'Eritrea Ethiopia', 0],
    ['ts', 'Tsonga', 'Xitsonga', 'South Africa Mozambique', 0],
    ['tr', 'Turkish', 'Türkçe', 'Turkey Cyprus', 0],
    ['tk', 'Turkmen', 'Türkmençe', 'Turkmenistan', 0],
    ['ak', 'Twi (Akan)', 'Twi', 'Ghana', 0],
    ['uk', 'Ukrainian', 'Українська', 'Ukraine', 0],
    ['ur', 'Urdu', 'اردو', 'Pakistan India', 0],
    ['ug', 'Uyghur', 'ئۇيغۇرچە', 'China Central Asia', 0],
    ['uz', 'Uzbek', 'Oʻzbekcha', 'Uzbekistan', 0],
    ['vi', 'Vietnamese', 'Tiếng Việt', 'Vietnam', 0],
    ['cy', 'Welsh', 'Cymraeg', 'Wales UK', 0],
    ['xh', 'Xhosa', 'isiXhosa', 'South Africa', 0],
    ['yi', 'Yiddish', 'ייִדיש', 'Israel Europe', 0],
    ['yo', 'Yoruba', 'Èdè Yorùbá', 'Nigeria Benin Togo', 0],
    ['zu', 'Zulu', 'isiZulu', 'South Africa', 0]
  ];

  const LANG_MAP = {};
  LANGUAGES.forEach(function (l) { LANG_MAP[l[0]] = l; });

  // ISO-3166-1 alpha-2 country code per Google Translate language code (renders crisp real flags on all OS/browsers)
  const FLAG_MAP = {
    en: 'gb', fr: 'fr', es: 'es', ar: 'sa', 'zh-CN': 'cn', 'zh-TW': 'tw', hi: 'in', pt: 'pt', ru: 'ru', de: 'de',
    ja: 'jp', ko: 'kr', sw: 'ke',
    af: 'za', sq: 'al', am: 'et', hy: 'am', as: 'in', ay: 'bo', az: 'az', bm: 'ml', eu: 'es', be: 'by', bn: 'bd',
    bho: 'in', bs: 'ba', bg: 'bg', ca: 'es', ceb: 'ph', ny: 'mw', co: 'fr', hr: 'hr', cs: 'cz', da: 'dk', dv: 'mv',
    doi: 'in', nl: 'nl', et: 'ee', ee: 'gh', tl: 'ph', fi: 'fi', fy: 'nl', gl: 'es', ka: 'ge', el: 'gr', gn: 'py',
    gu: 'in', ht: 'ht', ha: 'ng', haw: 'us', iw: 'il', hmn: 'la', hu: 'hu', is: 'is', ig: 'ng', ilo: 'ph', id: 'id',
    ga: 'ie', it: 'it', jw: 'id', kn: 'in', kk: 'kz', km: 'kh', rw: 'rw', gom: 'in', kri: 'sl', ku: 'iq', ckb: 'iq',
    ky: 'kg', lo: 'la', lv: 'lv', ln: 'cd', lt: 'lt', lg: 'ug', lb: 'lu', mk: 'mk', mai: 'in', mg: 'mg', ms: 'my',
    ml: 'in', mt: 'mt', mi: 'nz', mr: 'in', 'mni-Mtei': 'in', lus: 'in', mn: 'mn', my: 'mm', ne: 'np', no: 'no',
    or: 'in', om: 'et', ps: 'af', fa: 'ir', pl: 'pl', pa: 'in', qu: 'pe', ro: 'ro', sm: 'ws', sa: 'in', gd: 'gb-sct',
    nso: 'za', sr: 'rs', st: 'ls', sn: 'zw', sd: 'pk', si: 'lk', sk: 'sk', sl: 'si', so: 'so', su: 'id', sv: 'se',
    tg: 'tj', ta: 'in', tt: 'ru', te: 'in', th: 'th', ti: 'er', ts: 'za', tr: 'tr', tk: 'tm', ak: 'gh', uk: 'ua',
    ur: 'pk', ug: 'cn', uz: 'uz', vi: 'vn', cy: 'gb-wls', xh: 'za', yi: 'il', yo: 'ng', zu: 'za', la: 'va'
  };

  function getFlagUrl(langCode, retina) {
    const cc = FLAG_MAP[langCode];
    if (!cc) return '';
    return retina ? ('https://flagcdn.com/40x30/' + cc + '.png') : ('https://flagcdn.com/20x15/' + cc + '.png');
  }

  function getCookie(name) {
    const m = document.cookie.match(new RegExp('(?:^|; )' + name.replace(/[.$?*|{}()[\]\\/+^]/g, '\\$&') + '=([^;]*)'));
    return m ? decodeURIComponent(m[1]) : null;
  }

  function setGoogTransCookie(langCode) {
    const host = window.location.hostname;
    const parts = host.split('.');
    const rootDomain = (parts.length >= 2 && !/^\d+\.\d+\.\d+\.\d+$/.test(host) && host !== 'localhost')
      ? '.' + parts.slice(-2).join('.')
      : null;

    if (!langCode || langCode === 'en') {
      const expired = 'Thu, 01 Jan 1970 00:00:00 GMT';
      document.cookie = 'googtrans=; expires=' + expired + '; path=/';
      document.cookie = 'googtrans=; expires=' + expired + '; path=/; domain=' + host;
      if (rootDomain) {
        document.cookie = 'googtrans=; expires=' + expired + '; path=/; domain=' + rootDomain;
      }
      try { localStorage.removeItem('iassw_selected_lang'); } catch (e) {}
      return;
    }

    const val = '/en/' + langCode;
    document.cookie = 'googtrans=' + val + '; path=/; SameSite=Lax';
    if (rootDomain) {
      document.cookie = 'googtrans=' + val + '; path=/; domain=' + rootDomain + '; SameSite=Lax';
    }
    try { localStorage.setItem('iassw_selected_lang', langCode); } catch (e) {}
  }

  function getActiveLang() {
    const gt = getCookie('googtrans');
    if (gt && gt.indexOf('/en/') === 0) {
      const c = gt.split('/')[2];
      if (c && LANG_MAP[c]) return c;
    }
    try {
      const saved = localStorage.getItem('iassw_selected_lang');
      if (saved && LANG_MAP[saved]) return saved;
    } catch (e) {}
    return 'en';
  }

  function updateAllLabels(langCode) {
    const info = LANG_MAP[langCode] || LANG_MAP['en'];
    const flagUrl = getFlagUrl(info[0], false);
    const flagUrl2x = getFlagUrl(info[0], true);
    document.querySelectorAll('[data-lang-label]').forEach(function (el) {
      el.textContent = info[0] === 'en' ? 'English' : info[2];
    });
    document.querySelectorAll('[data-iassw-lang-widget]').forEach(function (w) {
      const flagImg = w.querySelector('[data-lang-flag]');
      const globeSvg = w.querySelector('[data-lang-globe]');
      if (flagUrl && flagImg) {
        flagImg.src = flagUrl;
        flagImg.srcset = flagUrl2x + ' 2x';
        flagImg.alt = info[1];
        flagImg.style.display = 'inline-block';
        if (globeSvg) globeSvg.style.display = 'none';
      } else {
        if (flagImg) flagImg.style.display = 'none';
        if (globeSvg) globeSvg.style.display = 'inline-block';
      }
    });
    document.querySelectorAll('[data-lang-list] .iassw-lang-item').forEach(function (btn) {
      btn.classList.toggle('is-active', btn.dataset.code === info[0]);
    });
  }

  function triggerGoogleTranslate(langCode) {
    const select = document.querySelector('#iassw_google_translate_element select.goog-te-combo');
    if (select) {
      select.value = langCode;
      select.dispatchEvent(new Event('change'));
      return true;
    }
    return false;
  }

  function applyLanguage(langCode) {
    if (!langCode || !LANG_MAP[langCode]) langCode = 'en';
    const current = getActiveLang();

    if (langCode === 'en') {
      setGoogTransCookie('en');
      updateAllLabels('en');
      if (current !== 'en' || document.documentElement.classList.contains('translated-ltr') || document.documentElement.classList.contains('translated-rtl')) {
        window.location.reload();
      }
      return;
    }

    setGoogTransCookie(langCode);
    updateAllLabels(langCode);

    if (!triggerGoogleTranslate(langCode)) {
      // Wait briefly if Google Translate script is still initializing, else reload with cookie
      let tries = 0;
      const timer = setInterval(function () {
        tries++;
        if (triggerGoogleTranslate(langCode)) {
          clearInterval(timer);
        } else if (tries >= 15) {
          clearInterval(timer);
          window.location.reload();
        }
      }, 200);
    }
  }

  function renderList(container, countEl, query, activeCode) {
    const q = (query || '').trim().toLowerCase();
    const filtered = q === ''
      ? LANGUAGES
      : LANGUAGES.filter(function (l) {
          return l[0].toLowerCase().includes(q)
            || l[1].toLowerCase().includes(q)
            || l[2].toLowerCase().includes(q)
            || l[3].toLowerCase().includes(q);
        });

    if (countEl) {
      countEl.textContent = filtered.length + ' ' + (filtered.length === 1 ? 'language' : 'languages');
    }

    if (filtered.length === 0) {
      container.innerHTML = '<div class="iassw-lang-empty">No matching language or country found.</div>';
      return;
    }

    let html = '';
    if (q === '') {
      const popular = filtered.filter(function (l) { return l[4] === 1; });
      const others = filtered.filter(function (l) { return l[4] !== 1; });
      html += '<div class="iassw-lang-group-label">Popular &amp; UN Languages</div>';
      popular.forEach(function (l) { html += buildItemHtml(l, activeCode); });
      html += '<div class="iassw-lang-group-label">All Country Languages (A–Z)</div>';
      others.forEach(function (l) { html += buildItemHtml(l, activeCode); });
    } else {
      filtered.forEach(function (l) { html += buildItemHtml(l, activeCode); });
    }
    container.innerHTML = html;
  }

  function esc(str) {
    return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  }

  function buildItemHtml(l, activeCode) {
    const isActive = l[0] === activeCode ? ' is-active' : '';
    const sub = l[2] !== l[1] ? l[2] : l[3].split(' ').slice(0, 3).join(', ');
    const f1 = getFlagUrl(l[0], false);
    const f2 = getFlagUrl(l[0], true);
    const flagHtml = f1
      ? '<img class="iassw-lang-flag" src="' + f1 + '" srcset="' + f2 + ' 2x" width="18" height="13" alt="" loading="lazy" onerror="this.style.display=\'none\';">'
      : '<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.8" opacity="0.65" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>';
    return '<button type="button" class="iassw-lang-item' + isActive + '" role="option" data-code="' + esc(l[0]) + '">'
      + '<span class="iassw-lang-item-main">'
      + '<span class="iassw-lang-item-flag-wrap">' + flagHtml + '</span>'
      + '<span class="iassw-lang-item-left">'
      + '<span class="iassw-lang-item-name">' + esc(l[1]) + '</span>'
      + '<span class="iassw-lang-item-sub">' + esc(sub) + '</span>'
      + '</span>'
      + '</span>'
      + '<span class="iassw-lang-item-code">' + esc(l[0]) + '</span>'
      + '</button>';
  }

  function initWidgets() {
    const activeCode = getActiveLang();

    // Ensure cookie matches localStorage if user navigated back with saved preference
    if (activeCode !== 'en' && !getCookie('googtrans')) {
      setGoogTransCookie(activeCode);
    }

    document.querySelectorAll('[data-iassw-lang-widget]').forEach(function (widget) {
      const toggleBtn = widget.querySelector('[data-lang-toggle]');
      const panel = widget.querySelector('[data-lang-panel]');
      const searchInput = widget.querySelector('[data-lang-search]');
      const listEl = widget.querySelector('[data-lang-list]');
      const countEl = widget.querySelector('[data-lang-count]');
      const resetBtn = widget.querySelector('[data-lang-reset]');

      renderList(listEl, countEl, '', activeCode);

      function openPanel() {
        document.querySelectorAll('[data-iassw-lang-widget].is-open').forEach(function (w) {
          if (w !== widget) {
            w.classList.remove('is-open');
            const p = w.querySelector('[data-lang-panel]');
            if (p) p.hidden = true;
            const b = w.querySelector('[data-lang-toggle]');
            if (b) b.setAttribute('aria-expanded', 'false');
          }
        });
        widget.classList.add('is-open');
        panel.hidden = false;
        toggleBtn.setAttribute('aria-expanded', 'true');
        if (searchInput) {
          searchInput.value = '';
          renderList(listEl, countEl, '', getActiveLang());
          setTimeout(function () { searchInput.focus(); }, 20);
        }
      }

      function closePanel() {
        widget.classList.remove('is-open');
        panel.hidden = true;
        toggleBtn.setAttribute('aria-expanded', 'false');
      }

      toggleBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        if (widget.classList.contains('is-open')) {
          closePanel();
        } else {
          openPanel();
        }
      });

      panel.addEventListener('click', function (e) {
        e.stopPropagation();
        const item = e.target.closest('.iassw-lang-item');
        if (item && item.dataset.code) {
          closePanel();
          applyLanguage(item.dataset.code);
        }
      });

      if (searchInput) {
        searchInput.addEventListener('input', function () {
          renderList(listEl, countEl, this.value, getActiveLang());
        });
      }

      if (resetBtn) {
        resetBtn.addEventListener('click', function () {
          closePanel();
          applyLanguage('en');
        });
      }
    });

    updateAllLabels(activeCode);

    document.addEventListener('click', function () {
      document.querySelectorAll('[data-iassw-lang-widget].is-open').forEach(function (w) {
        w.classList.remove('is-open');
        const p = w.querySelector('[data-lang-panel]');
        if (p) p.hidden = true;
        const b = w.querySelector('[data-lang-toggle]');
        if (b) b.setAttribute('aria-expanded', 'false');
      });
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        document.querySelectorAll('[data-iassw-lang-widget].is-open').forEach(function (w) {
          w.classList.remove('is-open');
          const p = w.querySelector('[data-lang-panel]');
          if (p) p.hidden = true;
          const b = w.querySelector('[data-lang-toggle]');
          if (b) b.setAttribute('aria-expanded', 'false');
        });
      }
    });
  }

  // Google Translate global callback
  window.iasswGoogleTranslateInit = function () {
    if (!window.google || !window.google.translate) return;
    new window.google.translate.TranslateElement({
      pageLanguage: 'en',
      autoDisplay: false
    }, 'iassw_google_translate_element');

    // Sync active language label after GT initializes
    setTimeout(function () {
      const active = getActiveLang();
      updateAllLabels(active);
      if (active !== 'en') {
        triggerGoogleTranslate(active);
      }
    }, 350);
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initWidgets);
  } else {
    initWidgets();
  }

  // Load Google Translate Element script asynchronously
  const gtScript = document.createElement('script');
  gtScript.src = 'https://translate.google.com/translate_a/element.js?cb=iasswGoogleTranslateInit';
  gtScript.async = true;
  document.head.appendChild(gtScript);
})();
</script>
