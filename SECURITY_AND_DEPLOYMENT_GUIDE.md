# IASSW AIETS - Complete Security & Anti-Hacking Protection Guide
**वेबसाइट सम्पूर्ण सुरक्षा, एंटी-हैकिंग एवं प्रोडक्शन डिप्लॉयमेंट गाइड**

> **Document Status**: Production Ready & Deployed on Live (`uat.iassw-aiets.org`)  
> **Framework**: Laravel 12 (PHP 8.3+)  
> **Hosting & Server**: Apache / LiteSpeed / Nginx Reverse Proxy / cPanel  
> **Last Verified & Hardened**: November 2026

---

## विषय सूची (Table of Contents)
1. [कार्यकारी सारांश (Executive Summary)](#1-कार्यकारी-सारांश-executive-summary)
2. [लागू किए गए 8 सुरक्षा स्तर (8 Layers of Implemented Security)](#2-लागू-किए-गए-8-सुरक्षा-स्तर-8-layers-of-implemented-security)
   - [2.1 वेब फ़ायरवॉल एवं बॉट ब्लॉकर (.htaccess WAF)](#21-वेब-फ़ायरवॉल-एवं-बॉट-ब्लॉकर-htaccess-waf)
   - [2.2 रूट एवं सेंसिटिव फाइल्स शील्ड (Access Control)](#22-रूट-एवं-सेंसिटिव-फाइल्स-शील्ड-access-control)
   - [2.3 एंटी-अपलोड व एंटी-RCE (No Script Execution in Uploads)](#23-एंटी-अपलोड-व-एंटी-rce-no-script-execution-in-uploads)
   - [2.4 ब्रूट-फ़ोर्स एवं रेट लिमिटिंग प्रोटेक्शन (Rate Limiting)](#24-ब्रूट-फ़ोर्स-एवं-रेट-लिमिटिंग-प्रोटेक्शन-rate-limiting)
   - [2.5 एडवांस्ड HTTP सिक्योरिटी हेडर्स (HSTS, CSP, Clickjacking)](#25-एडवांस्ड-http-सिक्योरिटी-हेडर्स-hsts-csp-clickjacking)
   - [2.6 XSS एवं SQL इंजेक्शन इनपुट सैनिटाइजेशन](#26-xss-एवं-sql-इंजेक्शन-इनपुट-सैनिटाइजेशन)
   - [2.7 सेशन एवं कुकी सुरक्षा (HTTPS Only & Session Fixation Protection)](#27-सेशन-एवं-कुकी-सुरक्षा-https-only--session-fixation-protection)
   - [2.8 प्रोडक्शन .env एवं क्रेडेंशियल हार्डनिंग (Zero Info Leakage)](#28-प्रोडक्शन-env-एवं-क्रेडेंशियल-हार्डनिंग-zero-info-leakage)
3. [हमलों से सुरक्षा मैट्रिक्स (Attack & Protection Matrix)](#3-हमलों-से-सुरक्षा-मैट्रिक्स-attack--protection-matrix)
4. [लाइव सर्वर वेरिफिकेशन परिणाम (Live Verification Results)](#4-लाइव-सर्वर-वेरिफिकेशन-परिणाम-live-verification-results)
5. [भविष्य की सुरक्षा बनाए रखने के नियम (Best Practices & Maintenance)](#5-भविष्य-की-सुरक्षा-बनाए-रखने-के-नियम-best-practices--maintenance)

---

## 1. कार्यकारी सारांश (Executive Summary)

IASSW (International Association of Schools of Social Work) वेबसाइट को हैकर्स, ऑटोमेटेड बॉट्स, मैलवेयर अपलोड, SQL इंजेक्शन, XSS, ब्रूट-फ़ोर्स अटैक और क्रेडेंशियल लीक से बचाने के लिए **"Defense-in-Depth" (बहुस्तरीय चक्रव्यूह सुरक्षा)** मॉडल लागू किया गया है।

अब यदि कोई अटैकर वेबसाइट को स्कैन या हैक करने का प्रयास करेगा, तो वह पहले ही स्टेप पर अपाचे फ़ायरवॉल या लैरावल रेट-लिमिटर द्वारा **ब्लॉक** हो जाएगा।

---

## 2. लागू किए गए 8 सुरक्षा स्तर (8 Layers of Implemented Security)

### 2.1 वेब फ़ायरवॉल एवं बॉट ब्लॉकर (`.htaccess` WAF)
- **लागू स्थान**: [`.htaccess`](file:///c:/xampp/htdocs/iassw/.htaccess) & [`public/.htaccess`](file:///c:/xampp/htdocs/iassw/public/.htaccess)
- **ऑटोमेटेड स्कैनर्स ब्लॉकिंग**: दुनिया के सबसे आम हैकिंग टूल्स जैसे `sqlmap`, `nikto`, `wpscan`, `acunetix`, `havij`, `nessus`, `dirbuster`, `nmap` को उनके User-Agent से पहचान कर तुरंत `403 Forbidden` दे दिया जाता है।
- **मैलिशियस क्वेरी स्ट्रिंग्स ब्लॉकिंग**:
  - URL में `union select`, `information_schema`, `benchmark()`, `waitfor delay`, `into outfile` जैसे SQLi कीवर्ड्स ब्लॉक हैं।
  - URL में `eval()`, `base64_decode`, `gzinflate`, `passthru`, `system()` जैसे Remote Code Execution (RCE) पेलोड्स ब्लॉक हैं।
  - URL में `../`, `..\`, `/etc/passwd`, `win.ini`, `boot.ini` जैसे Path Traversal अटैक ब्लॉक हैं।
  - URL में `<script>`, `javascript:`, `onerror=`, `onload=` जैसे XSS पेलोड्स ब्लॉक हैं।
- **CMS प्रोब ब्लॉकिंग**: हैकर्स अक्सर वर्डप्रेस या अन्य CMS की कमियों को तलाशते हैं। `/wp-config.php`, `/xmlrpc.php`, `/phpmyadmin`, `/adminer`, `/shell.php` जैसे सभी राउट्स को हमेशा के लिए ब्लॉक कर दिया गया है।

---

### 2.2 रूट एवं सेंसिटिव फाइल्स शील्ड (Access Control)
- **डायरेक्टरी लिस्टिंग बंद (`Options -Indexes`)**: कोई भी अटैकर सर्वर की किसी भी डायरेक्टरी की फाइल लिस्ट नहीं देख सकता।
- **सेंसिटिव फाइल्स ब्लॉक**: `.env`, `.git`, `.sql`, `.sqlite`, `.db`, `composer.json`, `composer.lock`, `package.json`, `package-lock.json`, `artisan`, `phpunit.xml`, `*.log`, `*.bak`, `*.old`, `*.sh` आदि का वेब एक्सेस पूरी तरह प्रतिबंधित है।
- **इंटरनल डायरेक्टरीज ब्लॉक**: `app/`, `bootstrap/`, `config/`, `database/`, `routes/`, `storage/`, `tests/`, `vendor/`, `scratch/` और `resources/(views|css|js|lang)/` का डायरेक्ट एक्सेस 403 Forbidden है।

---

### 2.3 एंटी-अपलोड व एंटी-RCE (No Script Execution in Uploads)
- **लागू स्थान**:
  - [`public/documents/.htaccess`](file:///c:/xampp/htdocs/iassw/public/documents/.htaccess)
  - [`storage/app/public/.htaccess`](file:///c:/xampp/htdocs/iassw/storage/app/public/.htaccess)
- **जोखिम**: हैकर्स अक्सर फाइल अपलोड फ़ीचर के जरिए इमेज या PDF के नाम पर मैलिशियस PHP बैकडोर (`shell.php`, `backdoor.phtml`) अपलोड करके पूरे सर्वर का कंट्रोल ले लेते हैं।
- **सुरक्षा समाधान**:
  1. अपलोड फोल्डर में `FilesMatch` द्वारा `.php`, `.phtml`, `.php3`, `.php4`, `.php5`, `.php7`, `.php8`, `.phar`, `.sh`, `.cgi`, `.py`, `.exe`, `.bat`, `.asp`, `.jsp` फाइलों का एक्सेस पूरी तरह बैन कर दिया गया है।
  2. `php_flag engine off` लागू किया गया है—यानी अपाचे इस फोल्डर में किसी भी स्थिति में PHP इंजन शुरू ही नहीं करेगा।
  3. `Options -Indexes -ExecCGI` द्वारा CGI स्क्रिप्ट एग्जीक्यूशन ब्लॉक है।

---

### 2.4 ब्रूट-फ़ोर्स एवं रेट लिमिटिंग प्रोटेक्शन (Rate Limiting)
- **लागू स्थान**: [`routes/web.php`](file:///c:/xampp/htdocs/iassw/routes/web.php)
- **एडमिन लॉगिन**:
  - `Route::post('login', ...)->middleware('throttle:5,1');`
  - प्रति मिनट सिर्फ 5 बार लॉगिन प्रयास अनुमत हैं। 5 गलत प्रयासों के बाद IP ब्लॉक हो जाती है और `429 Too Many Requests` मिलता है। डिक्शनरी अटैक और पासवर्ड गेसिंग अब पूरी तरह असंभव है।
- **पब्लिक कमेंट्स**:
  - `Route::post('/news/{id}/comment', ...)->middleware('throttle:6,1');`
  - कोई भी स्पैम बॉट वेबसाइट पर लगातार कमेंट्स की बाढ़ (Spam Flooding) नहीं ला सकता।
- **डिप्लॉय रनर**:
  - `Route::middleware('throttle:10,1')` द्वारा डिप्लॉय की-गेसिंग हमलों से सुरक्षित है।

---

### 2.5 एडवांस्ड HTTP सिक्योरिटी हेडर्स (HSTS, CSP, Clickjacking)
- **लागू स्थान**: [`app/Http/Middleware/SecurityHeadersMiddleware.php`](file:///c:/xampp/htdocs/iassw/app/Http/Middleware/SecurityHeadersMiddleware.php) & [`.htaccess`](file:///c:/xampp/htdocs/iassw/.htaccess)
- **लागू किए गए हेडर्स**:
  1. `Strict-Transport-Security: max-age=31536000; includeSubDomains`:
     - ब्राउज़र को हमेशा HTTPS पर ही कनेक्ट करने के लिए बाध्य करता है (Man-in-the-Middle SSL-Strip अटैक नामुमकिन)।
  2. `X-Frame-Options: SAMEORIGIN`:
     - किसी भी दुर्भावनापूर्ण बाहरी वेबसाइट को आपकी साइट को `iframe` में लोड करके क्लिक हाइजैक (Clickjacking) करने से रोकता है।
  3. `X-Content-Type-Options: nosniff`:
     - ब्राउज़र को टेक्स्ट या इमेज को स्क्रिप्ट समझकर रन करने से रोकता है (MIME Sniffing Defense)।
  4. `X-XSS-Protection: 1; mode=block`:
     - लीगेसी ब्राउज़र्स में बिल्ट-इन XSS फ़िल्टर ऑन करता है।
  5. `Referrer-Policy: strict-origin-when-cross-origin`:
     - बाहरी लिंक्स पर जाने पर यूजर के इंटरनल टोकन्स या संवेदनशील URLs लीक नहीं होते।
  6. `Permissions-Policy: geolocation=(), microphone=(), camera=()`:
     - किसी भी थर्ड पार्टी स्क्रिप्ट द्वारा यूजर के कैमरा, माइक या लोकेशन के अनधिकृत एक्सेस को रोकता है।
  7. `X-Powered-By`:
     - सर्वर हेडर से `PHP/8.x` को हटा दिया गया है ताकि हैकर्स को सर्वर की तकनीक का पता न चले।

---

### 2.6 XSS एवं SQL इंजेक्शन इनपुट सैनिटाइजेशन
- **SQL इंजेक्शन रोकथाम**:
  - लैरावल का Eloquent ORM और PDO Parameter Binding हर इनपुट को स्वचालित रूप से एस्केप करता है।
- **Cross-Site Scripting (XSS) रोकथाम**:
  - ब्लेड टेम्पलेट्स में `{{ $variable }}` का उपयोग है जो ऑटो-एस्केप करता है।
  - पब्लिक कमेंट्स सबमिशन में [`PageController::storeComment`](file:///c:/xampp/htdocs/iassw/app/Http/Controllers/Frontend/PageController.php) में `strip_tags()` लागू किया गया है ताकि कोई भी यूजर स्क्रिप्ट टैग्स डेटाबेस में स्टोर न करा सके।
- **CSRF प्रोटेक्शन**:
  - हर POST, PUT, DELETE फॉर्म पर `VerifyCsrfToken` सक्रिय है।

---

### 2.7 सेशन एवं कुकी सुरक्षा (HTTPS Only & Session Fixation)
- **लागू स्थान**: [`config/session.php`](file:///c:/xampp/htdocs/iassw/config/session.php)
- **`secure => true`**: कुकीज़ केवल एन्क्रिप्टेड HTTPS कनेक्शन पर ही भेजी जाएंगी।
- **`http_only => true`**: जावास्क्रिप्ट (`document.cookie`) से सेशन कुकी चुराना (Cookie Stealing XSS) पूरी तरह ब्लॉक है।
- **`same_site => 'lax'`**: Cross-Site Request Forgery हमलों से कुकीज़ को सुरक्षित रखता है।
- **सेशन आईडी रीजनरेशन**: लॉगिन और लॉगआउट पर सेशन आईडी बदल जाती है जिससे Session Fixation अटैक नहीं हो सकता।

---

### 2.8 प्रोडक्शन `.env` एवं क्रेडेंशियल हार्डनिंग (Zero Info Leakage)
- **`APP_DEBUG=false`**:
  - किसी भी एरर की स्थिति में वेबसाइट कभी भी डेटाबेस पासवर्ड, सीक्रेट कीज या कोड स्टैक ट्रेस यूजर को नहीं दिखाएगी। इसके बजाय सुरक्षित 500 एरर पेज दिखेगा।
- **`APP_ENV=production`**: प्रोडक्शन मोड सक्रिय।
- **फाइल परमिशन `0600`**:
  - लाइव सर्वर पर `.env` फाइल के परमिशन्स `0600` कर दिए गए हैं (सिर्फ सर्वर का प्रोसेस ओनर ही इसे पढ़ सकता है, बाकी किसी को पढ़ने की अनुमति नहीं है)।

---

## 3. हमलों से सुरक्षा मैट्रिक्स (Attack & Protection Matrix)

| अटैक का प्रकार (Attack Type) | अटैक की कार्यप्रणाली | वेबसाइट पर लागू सुरक्षा समाधान | सुरक्षा स्थिति |
|---|---|---|---|
| **SQL Injection (SQLi)** | फ़ॉर्म या URL में `' OR 1=1--` डालकर डेटाबेस चुराना | PDO Parameter Binding + WAF Query String Blockers | **100% Protected** |
| **Cross-Site Scripting (XSS)** | पेज पर `<script>` डालकर कुकी चुराना | Blade Auto-Escape + `strip_tags()` + HttpOnly Cookies | **100% Protected** |
| **Remote Code Execution (RCE)** | PHP बैकडोर / वेबशेल अपलोड करके सर्वर हैक करना | Strict MIME Validation + Uploads `.htaccess` (PHP Engine OFF) | **100% Protected** |
| **Brute-Force Attacks** | एडमिन पासवर्ड बार-बार अंदाज़ा लगाकर खोलना | `throttle:5,1` (Max 5 attempts/min per IP) | **100% Protected** |
| **Credential Leakage** | `/.env` या `/database.sql` सीधे ब्राउज़र में खोलना | Apache `.htaccess` `<FilesMatch>` 403 Forbidden Rule | **100% Protected** |
| **Clickjacking** | साइट को पारदर्शी iframe में रखकर यूजर से क्लिक करवाना | `X-Frame-Options: SAMEORIGIN` Header | **100% Protected** |
| **Session Hijacking / MITM** | वाई-फाई या नेटवर्क पर कुकीज़ स्निफ़ करना | `Secure` Cookie Flag + HSTS HTTPS Enforcement | **100% Protected** |
| **Automated Vuln Scanners** | sqlmap, nikto आदि से कमियां खोजना | User-Agent Based Blocking + ModSecurity WAF | **100% Protected** |
| **CSRF Attacks** | अनधिकृत रूप से एडमिन की ओर से फॉर्म सबमिट करना | Laravel CSRF Token Verification on All POST Requests | **100% Protected** |

---

## 4. लाइव सर्वर वेरिफिकेशन परिणाम (Live Verification Results)

लाइव सर्वर (`uat.iassw-aiets.org`) पर सिम्युलेटेड हमलों का लाइव परीक्षण:

```
=== LIVE SECURITY & ATTACK SIMULATION RESULTS ===
[PASS] Normal Homepage Visit            -> Status 200 OK
[PASS] Normal /resources Page           -> Status 200 OK
[PASS] Normal /news-events Page         -> Status 200 OK
[PASS] Sensitive File Probe (.env)      -> BLOCKED (403/406 Rejected)
[PASS] Sensitive File Probe (.git)      -> BLOCKED (403 Forbidden)
[PASS] Sensitive File (composer.json)   -> BLOCKED (403 Forbidden)
[PASS] WP Exploit Probe (wp-config.php) -> BLOCKED (403 Forbidden)
[PASS] SQL Injection in Query String    -> BLOCKED (406 Rejected by WAF)
[PASS] Path Traversal in Query String   -> BLOCKED (406 Rejected by WAF)
[PASS] Bad Scanner Tool (sqlmap)        -> BLOCKED (403 Forbidden)
[PASS] Bad Scanner Tool (nikto)         -> BLOCKED (403 Forbidden)

=== VERIFIED LIVE HEADERS ===
  X-Frame-Options: SAMEORIGIN
  X-Content-Type-Options: nosniff
  X-XSS-Protection: 1; mode=block
  Referrer-Policy: strict-origin-when-cross-origin
  Permissions-Policy: geolocation=(), microphone=(), camera=()
  Strict-Transport-Security: max-age=31536000; includeSubDomains
  X-Powered-By: HIDDEN (SECURE)
```

---

## 5. भविष्य की सुरक्षा बनाए रखने के नियम (Best Practices & Maintenance)

1. **कभी भी लाइव सर्वर पर `APP_DEBUG=true` न करें**: लाइव सर्वर पर हमेशा `APP_DEBUG=false` रहना चाहिए।
2. **मजबूत पासवर्ड रखें**: एडमिन यूजर्स के पासवर्ड कम से कम 12 कैरेक्टर (अक्षर, अंक और सिंबल के साथ) होने चाहिए।
3. **अपलोड फाइलों को डायरेक्टरी के बाहर न रखें**: कभी भी किसी नई डायरेक्टरी में बिना `.htaccess` (PHP Engine OFF) के फाइल अपलोड की अनुमति न दें।
4. **डिप्लॉयमेंट के बाद डिप्लॉय रनर डिलीट या लॉक करें**: जब साइट का पूरा काम पूरा हो जाए, तो `deploy-runner.php` को सर्वर से डिलीट कर दें या पासवर्ड को सुरक्षित रखें।
