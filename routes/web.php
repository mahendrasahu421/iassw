<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BulkSchoolAndWireController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\CountryEconomicController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DiscountOfferController;
use App\Http\Controllers\Admin\EmailTemplateController;
use App\Http\Controllers\Admin\FormBuilderController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\GovernancePageController;
use App\Http\Controllers\Admin\HomePageController;
use App\Http\Controllers\Admin\LocationMasterController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\MembershipApplicationController;
use App\Http\Controllers\Admin\MembershipPlanController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\PaymentGatewayController;
use App\Http\Controllers\Admin\RolePermissionController;
use App\Http\Controllers\Admin\SecretariatPageController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\DeployRunnerController;
use App\Http\Controllers\Frontend\MembershipRegistrationController;
use App\Http\Controllers\Frontend\PageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home page
// http://127.0.0.1:8000/
Route::view('/', 'frontend.index')->name('home');

// Backend Routes (For admin) -> http://127.0.0.1:8000/admin (login: /admin/login)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
    Route::post('login', [AuthController::class, 'login'])->name('login.submit')->middleware('throttle:5,1');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

    Route::middleware(['auth', 'permission'])->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [DashboardController::class, 'index']);
        Route::get('/dashboard/analytics', [DashboardController::class, 'analytics'])->name('dashboard.analytics');

        // 1. Unified Posts Manager (manage_posts)
        Route::middleware('permission:manage_posts')->group(function () {
            Route::get('news/data', [NewsController::class, 'datatable'])->name('news.data');
            Route::get('news/export', [NewsController::class, 'export'])->name('news.export');
            Route::get('news/categories', [NewsController::class, 'categories'])->name('news.categories');
            Route::post('news/categories', [NewsController::class, 'storeCategory'])->name('news.categories.store');
            Route::put('news/categories/{id}', [NewsController::class, 'updateCategory'])->name('news.categories.update');
            Route::delete('news/categories/{id}', [NewsController::class, 'destroyCategory'])->name('news.categories.destroy');

            Route::get('news/tags/data', [NewsController::class, 'tagsDatatable'])->name('news.tags.data');
            Route::get('news/tags', [NewsController::class, 'tags'])->name('news.tags');
            Route::post('news/tags', [NewsController::class, 'storeTag'])->name('news.tags.store');
            Route::put('news/tags/{id}', [NewsController::class, 'updateTag'])->name('news.tags.update');
            Route::delete('news/tags/{id}', [NewsController::class, 'destroyTag'])->name('news.tags.destroy');

            Route::post('news/editor-upload', [NewsController::class, 'uploadEditorMedia'])->name('news.editor-upload');
            Route::post('news/{id}/toggle-status', [NewsController::class, 'toggleStatus'])->name('news.toggle-status');
            Route::resource('news', NewsController::class);

            // Photo Gallery & YouTube Channel Integration
            Route::get('gallery-categories', [GalleryController::class, 'categoriesIndex'])->name('gallery-categories.index');
            Route::post('gallery-categories', [GalleryController::class, 'storeCategory'])->name('gallery-categories.store');
            Route::put('gallery-categories/{id}', [GalleryController::class, 'updateCategory'])->name('gallery-categories.update');
            Route::delete('gallery-categories/{id}', [GalleryController::class, 'destroyCategory'])->name('gallery-categories.destroy');
            Route::post('gallery/youtube', [GalleryController::class, 'updateYouTube'])->name('gallery.youtube');
            Route::resource('gallery', GalleryController::class)->except(['show']);
        });

        // 2. Members & Dynamic Membership System (manage_members)
        Route::middleware('permission:manage_members')->group(function () {
            Route::get('members/data', [MemberController::class, 'datatable'])->name('members.data');
            Route::get('members/export', [MemberController::class, 'export'])->name('members.export');
            Route::get('members/bulk-import', [BulkSchoolAndWireController::class, 'bulkImportForm'])->name('members.bulk-import');
            Route::get('members/bulk-import/template', [BulkSchoolAndWireController::class, 'downloadBulkTemplate'])->name('members.bulk-import.template');
            Route::post('members/bulk-import', [BulkSchoolAndWireController::class, 'processBulkImport'])->name('members.bulk-import.store');
            Route::post('members/run-renewal-reminders', [BulkSchoolAndWireController::class, 'runRenewalReminders'])->name('members.run-renewal-reminders');
            Route::get('members/{id}/certificate', [BulkSchoolAndWireController::class, 'memberCertificate'])->name('members.certificate');
            Route::get('members/{id}/invoice-pdf', [BulkSchoolAndWireController::class, 'memberInvoicePdf'])->name('members.invoice-pdf');
            Route::resource('members', MemberController::class);

            // Bank / Wire Transfer Proof Verification
            Route::get('wire-proofs', [BulkSchoolAndWireController::class, 'wireProofsIndex'])->name('wire-proofs.index');
            Route::post('wire-proofs/{id}/approve', [BulkSchoolAndWireController::class, 'approveWireProof'])->name('wire-proofs.approve');
            Route::post('wire-proofs/{id}/reject', [BulkSchoolAndWireController::class, 'rejectWireProof'])->name('wire-proofs.reject');

            // Membership Plans & Pricing Matrix
            Route::get('membership-categories', [MembershipPlanController::class, 'categories'])->name('membership-categories.index');
            Route::post('membership-plans/subscription-tiers', [MembershipPlanController::class, 'storeArmPlan'])->name('membership-plans.arm.store');
            Route::put('membership-plans/subscription-tiers/{id}', [MembershipPlanController::class, 'updateArmPlan'])->name('membership-plans.arm.update');
            Route::delete('membership-plans/subscription-tiers/{id}', [MembershipPlanController::class, 'destroyArmPlan'])->name('membership-plans.arm.destroy');
            Route::get('membership-plans/pricing-matrix', [MembershipPlanController::class, 'pricingMatrix'])->name('membership-plans.pricing-matrix');
            Route::post('membership-plans/pricing-matrix', [MembershipPlanController::class, 'savePricingMatrix'])->name('membership-plans.pricing-matrix.save');
            Route::get('membership-plans/{plan}/country-overrides', [MembershipPlanController::class, 'countryOverrides'])->name('membership-plans.country-overrides');
            Route::post('membership-plans/{plan}/country-overrides', [MembershipPlanController::class, 'storeCountryOverride'])->name('membership-plans.country-overrides.store');
            Route::delete('membership-plans/{plan}/country-overrides/{override}', [MembershipPlanController::class, 'deleteCountryOverride'])->name('membership-plans.country-overrides.delete');
            Route::resource('membership-plans', MembershipPlanController::class);

            // Countries, States & Cities Masters + Economic Categories (GDP)
            Route::get('countries', [CountryEconomicController::class, 'index'])->name('countries.index');
            Route::get('countries/data', [CountryEconomicController::class, 'datatable'])->name('countries.data');
            Route::post('countries', [LocationMasterController::class, 'storeCountry'])->name('countries.store');
            Route::put('countries/{country}', [LocationMasterController::class, 'updateCountry'])->name('countries.update');
            Route::delete('countries/{country}', [LocationMasterController::class, 'destroyCountry'])->name('countries.destroy');
            Route::post('countries/{id}/category', [CountryEconomicController::class, 'updateCategory'])->name('countries.update-category');
            Route::post('countries/{id}/reset-override', [CountryEconomicController::class, 'resetOverride'])->name('countries.reset-override');
            Route::post('countries/sync-worldbank', [CountryEconomicController::class, 'syncWorldBank'])->name('countries.sync-worldbank');
            Route::get('economic-categories', [CountryEconomicController::class, 'categories'])->name('economic-categories.index');
            Route::put('economic-categories/{id}', [CountryEconomicController::class, 'updateCategoryDetails'])->name('economic-categories.update');

            // States Master
            Route::get('states', [LocationMasterController::class, 'statesIndex'])->name('states.index');
            Route::get('states/data', [LocationMasterController::class, 'statesDatatable'])->name('states.data');
            Route::post('states', [LocationMasterController::class, 'storeState'])->name('states.store');
            Route::put('states/{state}', [LocationMasterController::class, 'updateState'])->name('states.update');
            Route::delete('states/{state}', [LocationMasterController::class, 'destroyState'])->name('states.destroy');

            // Cities Master
            Route::get('cities', [LocationMasterController::class, 'citiesIndex'])->name('cities.index');
            Route::get('cities/data', [LocationMasterController::class, 'citiesDatatable'])->name('cities.data');
            Route::post('cities', [LocationMasterController::class, 'storeCity'])->name('cities.store');
            Route::put('cities/{city}', [LocationMasterController::class, 'updateCity'])->name('cities.update');
            Route::delete('cities/{city}', [LocationMasterController::class, 'destroyCity'])->name('cities.destroy');

            // Drag-and-Drop Form Builder
            Route::get('forms', [FormBuilderController::class, 'index'])->name('forms.index');
            Route::post('forms', [FormBuilderController::class, 'store'])->name('forms.store');
            Route::get('forms/{form}/builder/{version?}', [FormBuilderController::class, 'builder'])->name('forms.builder');
            Route::post('forms/{form}/version/{version}/layout', [FormBuilderController::class, 'saveLayout'])->name('forms.save-layout');
            Route::post('forms/{form}/version/{version}/publish', [FormBuilderController::class, 'publish'])->name('forms.publish');
            Route::post('forms/{form}/duplicate', [FormBuilderController::class, 'duplicate'])->name('forms.duplicate');
            Route::post('forms/{form}/assign-plans', [FormBuilderController::class, 'assignPlans'])->name('forms.assign-plans');
            Route::put('forms/{form}', [FormBuilderController::class, 'update'])->name('forms.update');
            Route::delete('forms/{form}', [FormBuilderController::class, 'destroy'])->name('forms.destroy');

            // Membership Applications Management
            Route::get('applications', [MembershipApplicationController::class, 'index'])->name('applications.index');
            Route::get('applications/data', [MembershipApplicationController::class, 'datatable'])->name('applications.data');
            Route::get('applications/export', [MembershipApplicationController::class, 'export'])->name('applications.export');
            Route::get('applications/{id}', [MembershipApplicationController::class, 'show'])->name('applications.show');
            Route::get('applications/{id}/payments/{paymentId}/receipt', [MembershipApplicationController::class, 'downloadTransferReceipt'])->name('applications.transfer-receipt');
            Route::post('applications/{id}/approve', [MembershipApplicationController::class, 'approve'])->name('applications.approve');
            Route::post('applications/{id}/reject', [MembershipApplicationController::class, 'reject'])->name('applications.reject');
            Route::post('applications/{id}/request-info', [MembershipApplicationController::class, 'requestInfo'])->name('applications.request-info');
            Route::post('applications/{id}/record-payment', [MembershipApplicationController::class, 'recordPayment'])->name('applications.record-payment');

            // Payment Gateways
            Route::get('payment-gateways', [PaymentGatewayController::class, 'index'])->name('payment-gateways.index');
            Route::put('payment-gateways/{id}', [PaymentGatewayController::class, 'update'])->name('payment-gateways.update');

            // Discounts, Coupons & Offers Master
            Route::get('discounts', [DiscountOfferController::class, 'index'])->name('discounts.index');
            Route::post('discounts', [DiscountOfferController::class, 'store'])->name('discounts.store');
            Route::put('discounts/{id}', [DiscountOfferController::class, 'update'])->name('discounts.update');
            Route::post('discounts/{id}/toggle', [DiscountOfferController::class, 'toggle'])->name('discounts.toggle');
            Route::delete('discounts/{id}', [DiscountOfferController::class, 'destroy'])->name('discounts.destroy');
        });

        // 2B. Email Management (manage_emails) — Dynamic Categories, Templates & Certificate Previews
        Route::middleware('permission:manage_emails')->group(function () {
            Route::get('email-categories', [EmailTemplateController::class, 'categoriesIndex'])->name('email-categories.index');
            Route::post('email-categories', [EmailTemplateController::class, 'storeCategory'])->name('email-categories.store');
            Route::put('email-categories/{emailCategory}', [EmailTemplateController::class, 'updateCategory'])->name('email-categories.update');
            Route::post('email-categories/{emailCategory}/toggle', [EmailTemplateController::class, 'toggleCategory'])->name('email-categories.toggle');
            Route::delete('email-categories/{emailCategory}', [EmailTemplateController::class, 'destroyCategory'])->name('email-categories.destroy');

            Route::get('email-templates', [EmailTemplateController::class, 'index'])->name('email-templates.index');
            Route::get('email-templates/preview-certificate', [EmailTemplateController::class, 'previewCertificate'])->name('email-templates.preview-certificate');
            Route::get('email-templates/create', [EmailTemplateController::class, 'create'])->name('email-templates.create');
            Route::post('email-templates', [EmailTemplateController::class, 'store'])->name('email-templates.store');
            Route::get('email-templates/{emailTemplate}/edit', [EmailTemplateController::class, 'edit'])->name('email-templates.edit');
            Route::put('email-templates/{emailTemplate}', [EmailTemplateController::class, 'update'])->name('email-templates.update');
            Route::post('email-templates/{emailTemplate}/toggle', [EmailTemplateController::class, 'toggle'])->name('email-templates.toggle');
            Route::post('email-templates/{emailTemplate}/duplicate', [EmailTemplateController::class, 'duplicate'])->name('email-templates.duplicate');
            Route::get('email-templates/{emailTemplate}/preview', [EmailTemplateController::class, 'preview'])->name('email-templates.preview');
            Route::get('email-templates/{emailTemplate}/preview-pdf', [EmailTemplateController::class, 'previewInvoicePdf'])->name('email-templates.preview-pdf');
            Route::post('email-templates/{emailTemplate}/send-test', [EmailTemplateController::class, 'sendTest'])->name('email-templates.send-test');
            Route::delete('email-templates/{emailTemplate}', [EmailTemplateController::class, 'destroy'])->name('email-templates.destroy');
        });

        // 3. CMS Content Management (manage_cms)
        Route::middleware('permission:manage_cms')->group(function () {
            // Dynamic Home Page Manager (Hero Multiple Images/Video Slides & Sections)
            Route::get('home-page', [HomePageController::class, 'index'])->name('home-page.index');
            Route::post('home-page/slides', [HomePageController::class, 'storeSlide'])->name('home-page.slides.store');
            Route::put('home-page/slides/{id}', [HomePageController::class, 'updateSlide'])->name('home-page.slides.update');
            Route::post('home-page/slides/{id}/toggle', [HomePageController::class, 'toggleSlide'])->name('home-page.slides.toggle');
            Route::delete('home-page/slides/{id}', [HomePageController::class, 'destroySlide'])->name('home-page.slides.destroy');
            Route::post('home-page/sections', [HomePageController::class, 'updateSections'])->name('home-page.sections.update');

            // Dynamic Governance Page Manager (/about/governance)
            Route::get('governance-page', [GovernancePageController::class, 'index'])->name('governance-page.index');
            Route::post('governance-page/settings', [GovernancePageController::class, 'updateSettings'])->name('governance-page.settings.update');
            Route::post('governance-page/{section}/save', [GovernancePageController::class, 'saveItem'])->name('governance-page.items.save');
            Route::post('governance-page/{section}/{id}/toggle', [GovernancePageController::class, 'toggleItem'])->name('governance-page.items.toggle');
            Route::delete('governance-page/{section}/{id}', [GovernancePageController::class, 'deleteItem'])->name('governance-page.items.destroy');

            // Dynamic Secretariat Page Manager (/about/secretariat)
            Route::get('secretariat-page', [SecretariatPageController::class, 'index'])->name('secretariat-page.index');
            Route::post('secretariat-page/settings', [SecretariatPageController::class, 'updateSettings'])->name('secretariat-page.settings.update');
            Route::post('secretariat-page/enquiries/{id}/status', [SecretariatPageController::class, 'updateEnquiryStatus'])->name('secretariat-page.enquiries.status');
            Route::delete('secretariat-page/enquiries/{id}', [SecretariatPageController::class, 'deleteEnquiry'])->name('secretariat-page.enquiries.destroy');
            Route::post('secretariat-page/{section}/save', [SecretariatPageController::class, 'saveItem'])->name('secretariat-page.items.save');
            Route::post('secretariat-page/{section}/{id}/toggle', [SecretariatPageController::class, 'toggleItem'])->name('secretariat-page.items.toggle');
            Route::delete('secretariat-page/{section}/{id}', [SecretariatPageController::class, 'deleteItem'])->name('secretariat-page.items.destroy');

            // Podcast Categories Master
            Route::get('podcast-categories', [ContentController::class, 'podcastCategoriesIndex'])->name('podcast-categories.index');
            Route::post('podcast-categories', [ContentController::class, 'storePodcastCategory'])->name('podcast-categories.store');
            Route::put('podcast-categories/{id}', [ContentController::class, 'updatePodcastCategory'])->name('podcast-categories.update');
            Route::delete('podcast-categories/{id}', [ContentController::class, 'destroyPodcastCategory'])->name('podcast-categories.destroy');

            // SIG Overview & Visibility Settings
            Route::post('content/sig/settings', [ContentController::class, 'saveSigSettings'])->name('sig.settings.save');

            // Why Join Page Settings (Hero, Intro, Closing Callout, Term Cycle, Secretariat Support)
            Route::post('content/benefit/settings', [ContentController::class, 'saveWhyJoinSettings'])->name('benefit.settings.save');

            Route::get('content/{type}/data', [ContentController::class, 'datatable'])->name('content.data');
            Route::get('content/{type}', [ContentController::class, 'index'])->name('content.index');
            Route::get('content/{type}/create', [ContentController::class, 'create'])->name('content.create');
            Route::post('content/{type}', [ContentController::class, 'store'])->name('content.store');
            Route::get('content/{type}/{content}/edit', [ContentController::class, 'edit'])->name('content.edit');
            Route::put('content/{type}/{content}', [ContentController::class, 'update'])->name('content.update');
            Route::delete('content/{type}/{content}', [ContentController::class, 'destroy'])->name('content.destroy');
        });

        // 4. Navigation Menus & Dynamic Pages Manager (manage_menus)
        Route::middleware('permission:manage_menus')->group(function () {
            Route::get('menus/data', [MenuController::class, 'datatable'])->name('menus.data');
            Route::resource('menus', MenuController::class)->except(['show']);
            Route::post('menus/{menu}/toggle', [MenuController::class, 'toggleStatus'])->name('menus.toggle');
        });

        // 5. Users & Staff Management (manage_users)
        Route::middleware('permission:manage_users')->group(function () {
            Route::get('users/data', [UserController::class, 'datatable'])->name('users.data');
            Route::get('users', [UserController::class, 'index'])->name('users.index');
            Route::post('users', [UserController::class, 'store'])->name('users.store');
            Route::patch('users/{user}/role', [UserController::class, 'updateRole'])->name('users.updateRole');
            Route::patch('users/{user}/permissions', [UserController::class, 'updatePermissions'])->name('users.updatePermissions');
            Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        });

        // 6. Roles & Permissions Master Management (manage_roles / Super Admin)
        Route::middleware('permission:manage_roles')->group(function () {
            Route::get('roles-permissions/data', [RolePermissionController::class, 'datatable'])->name('roles.data');
            Route::get('roles-permissions', [RolePermissionController::class, 'index'])->name('roles.index');
            Route::get('roles-permissions/create', [RolePermissionController::class, 'create'])->name('roles.create');
            Route::post('roles-permissions', [RolePermissionController::class, 'store'])->name('roles.store');
            Route::get('roles-permissions/{user}/edit', [RolePermissionController::class, 'edit'])->name('roles.edit');
            Route::patch('roles-permissions/{user}', [RolePermissionController::class, 'update'])->name('roles.update');
            Route::post('roles-permissions/{user}/reset', [RolePermissionController::class, 'reset'])->name('roles.reset');
        });

        // 7. Setting Master & Database Backup Control (manage_settings)
        Route::middleware('permission:manage_settings')->group(function () {
            Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
            Route::post('settings', [SettingController::class, 'update'])->name('settings.update');
            Route::post('settings/backup', [SettingController::class, 'createBackup'])->name('settings.backup.create');
            Route::get('settings/backup/{filename}/download', [SettingController::class, 'downloadBackup'])->name('settings.backup.download');
            Route::delete('settings/backup/{filename}', [SettingController::class, 'deleteBackup'])->name('settings.backup.delete');
        });

        // 8. Deploy & Maintenance Runner (deploy_runner)
        Route::middleware('permission:deploy_runner')->group(function () {
            Route::get('deploy-runner', [DeployRunnerController::class, 'index'])->name('deploy.runner');
        });
    });
});

// Web-based Deployment Runner (accessible via secret key or admin session for server without terminal)
Route::middleware('throttle:10,1')->group(function () {
    Route::get('/deploy-runner', [DeployRunnerController::class, 'index'])->name('deploy.runner');
    Route::post('/deploy-runner/auth', [DeployRunnerController::class, 'authenticate'])->name('deploy.runner.auth');
    Route::post('/deploy-runner/execute', [DeployRunnerController::class, 'execute'])->name('deploy.runner.execute');
    Route::post('/deploy-runner/lock', [DeployRunnerController::class, 'lock'])->name('deploy.runner.lock');
});

// Explicit top-level frontend routes with named route helpers
Route::get('/about', [PageController::class, 'showAbout'])->name('about');
Route::get('/about/who-we-are', [PageController::class, 'showWhoWeAre'])->name('about.who-we-are');
Route::get('/about/history', [PageController::class, 'showHistory'])->name('about.history');
Route::get('/about/our-history', fn() => redirect()->route('about.history'));
Route::get('/about/presidents', [PageController::class, 'showPresidents'])->name('about.presidents');
Route::get('/about/governance', [PageController::class, 'showGovernance'])->name('about.governance');
Route::get('/about/secretariat', [PageController::class, 'showSecretariat'])->name('about.secretariat');
Route::post('/about/secretariat/contact', [SecretariatPageController::class, 'submitEnquiry'])->name('about.secretariat.contact')->middleware('throttle:5,1');
Route::get('/about/committees', [PageController::class, 'showCommittees'])->name('about.committees');
Route::get('/about/committees/{slug}', [PageController::class, 'showCommitteeSingle'])->name('about.committees.show');
Route::get('/about/research-statement', [PageController::class, 'showResearchStatement'])->name('about.research-statement');
Route::get('/iassw-statement-on-social-work-research', fn() => redirect()->route('about.research-statement', [], 301));
Route::get('/social-work-research-statement', fn() => redirect()->route('about.research-statement', [], 301));
Route::get('/about/special-interest-groups', [PageController::class, 'showAboutSigs'])->name('about.sigs');
Route::get('/about/representation', [PageController::class, 'showRepresentation'])->name('about.representation');
Route::get('/about/statements', [PageController::class, 'showStatements'])->name('about.statements');
// Member Portal Login Routes (Dedicated for IASSW Members, distinct from Admin/Staff)
Route::get('/member/login', [PageController::class, 'showMemberLogin'])->name('member.login');
Route::get('/members/login', fn() => redirect()->route('member.login'));
Route::post('/member/login', [PageController::class, 'handleMemberLogin'])->name('member.login.submit')->middleware('throttle:5,1');
Route::post('/member/logout', [AuthController::class, 'logout'])->name('member.logout')->middleware('auth');

// Membership Routes (Categories, World Bank Tiers, Application & Portal)
Route::get('/members', [PageController::class, 'showMembership'])->name('members');
Route::get('/members/categories', [PageController::class, 'showMembershipCategories'])->name('members.categories');
Route::get('/pricing', fn() => redirect()->route('members.categories'));
Route::get('/membership/categories', fn() => redirect()->route('members.categories'));
Route::get('/members/why-join', [PageController::class, 'showWhyJoin'])->name('members.why-join');
Route::get('/why-join', fn() => redirect()->route('members.why-join'));
Route::get('/members/recognition', [PageController::class, 'showMembershipRecognition'])->name('members.recognition');
Route::get('/members/awards', fn() => redirect()->route('members.recognition'));
Route::get('/members/awards-grants', fn() => redirect()->route('members.recognition'));
Route::get('/awards', [PageController::class, 'showMembershipRecognition'])->name('awards');
Route::get('/members/faq', [PageController::class, 'showMembershipFaq'])->name('members.faq');

// Dynamic GDP-Based Country Pricing & Form Application Flow
Route::get('/members/join', [MembershipRegistrationController::class, 'index'])->name('members.join');
Route::get('/members/join/confirmation', [PageController::class, 'showMembershipConfirmation'])->name('members.join.confirmation');
Route::get('/members/join/{planSlug}/apply', [MembershipRegistrationController::class, 'applyPlan'])->name('members.join.apply');
Route::get('/members/join/{planSlug}', [MembershipRegistrationController::class, 'showPlan'])->name('members.join.plan');
Route::get('/membership/apply', [MembershipRegistrationController::class, 'index'])->name('membership.apply');
Route::get('/membership/join', [MembershipRegistrationController::class, 'index'])->name('membership.join');
Route::get('/members/renew', fn() => redirect()->route('members.join', ['action' => 'renew']));
Route::get('/join', fn() => redirect()->route('members.join'));
Route::get('/renew', fn() => redirect()->route('members.join', ['action' => 'renew']));

// Dynamic APIs
Route::match(['get', 'post'], '/api/membership/country-data', [MembershipRegistrationController::class, 'getCountryData'])->name('api.membership.country-data');
Route::get('/api/membership/plan-form/{planId}', [MembershipRegistrationController::class, 'getPlanForm'])->name('api.membership.plan-form');
Route::get('/api/locations/countries', [LocationMasterController::class, 'apiCountries'])->name('api.locations.countries');
Route::get('/api/locations/states', [LocationMasterController::class, 'apiStates'])->name('api.locations.states');
Route::get('/api/locations/cities', [LocationMasterController::class, 'apiCities'])->name('api.locations.cities');
Route::post('/membership/apply', [MembershipRegistrationController::class, 'submitApplication'])->name('membership.apply.submit')->middleware('throttle:10,1');

// Checkout & Payments
Route::get('/membership/checkout/{app_no}', [MembershipRegistrationController::class, 'reviewCheckout'])->name('membership.checkout.review');
Route::post('/membership/checkout/{app_no}/apply-discount', [MembershipRegistrationController::class, 'applyDiscount'])->name('membership.checkout.apply-discount')->middleware('throttle:10,1');
Route::post('/membership/checkout/{app_no}/remove-discount', [MembershipRegistrationController::class, 'removeDiscount'])->name('membership.checkout.remove-discount')->middleware('throttle:10,1');
Route::post('/membership/checkout/{app_no}/initiate', [MembershipRegistrationController::class, 'initiatePayment'])->name('membership.checkout.initiate')->middleware('throttle:10,1');
Route::get('/membership/checkout/{app_no}/success', [MembershipRegistrationController::class, 'checkoutSuccess'])->name('membership.checkout.success');
Route::get('/membership/checkout/{app_no}/invoice-pdf', [MembershipRegistrationController::class, 'downloadCheckoutInvoicePdf'])->name('membership.checkout.invoice-pdf');
Route::get('/membership/checkout/{app_no}/cancel', [MembershipRegistrationController::class, 'checkoutCancel'])->name('membership.checkout.cancel');
Route::post('/membership/webhook/{gateway}', [MembershipRegistrationController::class, 'webhook'])->name('membership.webhook');

// Member Portal & Legacy Compatibility
Route::get('/members/portal', [MembershipRegistrationController::class, 'memberPortal'])->name('members.portal');
Route::post('/members/portal/wire-proof', [MembershipRegistrationController::class, 'submitWireProof'])->name('members.portal.wire-proof')->middleware('auth');
Route::post('/members/portal/profile', [MembershipRegistrationController::class, 'updateProfile'])->name('members.portal.profile')->middleware('auth');
Route::post('/members/portal/password', [MembershipRegistrationController::class, 'changePassword'])->name('members.portal.password')->middleware('auth');
Route::get('/members/portal/certificate', [MembershipRegistrationController::class, 'downloadCertificate'])->name('members.portal.certificate')->middleware('auth');
Route::get('/members/portal/next-year-invoice', [MembershipRegistrationController::class, 'nextYearInvoice'])->name('members.portal.next-year-invoice')->middleware('auth');
Route::get('/members/portal/invoice/{invoiceId}', [MembershipRegistrationController::class, 'downloadInvoicePdf'])->name('members.portal.invoice-pdf')->whereNumber('invoiceId')->middleware('auth');
Route::get('/wire-proofs/{id}', [MembershipRegistrationController::class, 'viewWireProof'])->name('wire-proofs.view')->whereNumber('id')->middleware('auth');
Route::get('/member/dashboard', [MembershipRegistrationController::class, 'memberPortal'])->name('member.dashboard');
Route::post('/members/join', [MembershipRegistrationController::class, 'submitApplication'])->name('members.join.submit');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/regions', [PageController::class, 'show'])->name('regions');
Route::get('/regions/overview', [PageController::class, 'showRegionsOverview'])->name('regions.overview');
foreach (array_keys(config('regions')) as $regionSlug) {
    Route::get('/regions/'.$regionSlug, [PageController::class, 'show'])
        ->defaults('slug', 'regions/'.$regionSlug)->name('regions.'.$regionSlug);
}
Route::get('/news-events', [PageController::class, 'show'])->name('news-events');
Route::get('/news-events/all', [PageController::class, 'showAllNews'])->name('news.all');
Route::get('/news-events/view-all', [PageController::class, 'showAllNews']);
Route::get('/research-projects', [PageController::class, 'show'])->name('research-projects');
Route::get('/research-projects/{directory}/{project?}', [PageController::class, 'showProjectDirectory'])
    ->whereIn('directory', ['funded-projects', 'current-projects', 'other-projects'])
    ->name('research-projects.directory');
Route::get('/sigs', [PageController::class, 'showSigs'])->name('sigs');
Route::get('/sigs/overview', [PageController::class, 'showSigs'])->name('sigs.overview');
Route::get('/sigs/{slug}', [PageController::class, 'showSigSingle'])->name('sigs.show');
Route::get('/resources', [PageController::class, 'show'])->name('resources');
Route::get('/resources/search', [PageController::class, 'showResourcesSearch'])->name('resources.search');
Route::get('/resources/browse', [PageController::class, 'showResourcesBrowse'])->name('resources.browse');
Route::get('/resources/curated', [PageController::class, 'showResourcesBrowse'])->name('resources.curated');
Route::get('/resources/contribute', [PageController::class, 'showContributeResource'])->name('resources.contribute');
Route::post('/resources/contribute', [PageController::class, 'submitContributeResource'])->name('resources.contribute.submit')->middleware('throttle:5,1');
Route::get('/resources/category/{category}', [PageController::class, 'showResourceCategory'])->name('resources.category');
Route::get('/resources/{id}/download', function (\Illuminate\Http\Request $request, $id) {
    $wpPost = is_numeric($id)
        ? \App\Models\WpPost::where('ID', (int) $id)->first()
        : \App\Models\WpPost::where('post_name', $id)->first();
    $resolvedId = $wpPost ? (int) $wpPost->ID : (is_numeric($id) ? (int) $id : 0);
    $contentRow = $resolvedId ? \App\Models\Content::find($resolvedId) : null;
    $isMembersOnly = ($wpPost && $wpPost->is_members_only) || ($contentRow && (($contentRow->data['access_level'] ?? '') === 'members' || !empty($contentRow->data['is_members_only'])));
    $canDownload = auth()->check() && (auth()->user()->isMember() || auth()->user()->canAccessAdminPanel());
    if ($isMembersOnly && !$canDownload) {
        return redirect()->route('member.login', ['redirect' => '/resources/' . ($wpPost->post_name ?? $id)])
            ->with('error', '🔒 Member Login Required: Please log in with an active IASSW Member account to download this resource.');
    }
    if ($resolvedId <= 0) {
        abort(404, 'Resource not found.');
    }
    return app(PageController::class)->downloadResource($request, $resolvedId);
})->name('resources.download');
Route::get('/resources/{slug}', [PageController::class, 'showResourceSingle'])->name('resources.show');

Route::get('/iassw-power-us-jointr-webinars-2023', fn() => redirect()->route('resources.category', 'joint-webinars'));
Route::get('/iassw-power-us-joint-webinars-2023', fn() => redirect()->route('resources.category', 'joint-webinars'));
Route::get('/webinars-on-un-days', fn() => redirect()->route('resources.category', 'un-days'));
Route::get('/other-resources', fn() => redirect()->route('resources.category', 'other-resources'));
Route::get('/research-scholarship', [PageController::class, 'show']);
Route::get('/podcasts', [PageController::class, 'show'])->name('podcasts');
Route::get('/partnerships', [PageController::class, 'show'])->name('partnerships');
Route::get('/contact', [PageController::class, 'show'])->name('contact');
Route::post('/contact', [SecretariatPageController::class, 'submitContactEnquiry'])->name('contact.submit')->middleware('throttle:5,1');
Route::get('/e-learning', [PageController::class, 'show'])->name('e-learning');
Route::get('/board-members', fn() => redirect()->to(route('about.governance') . '#board-members'))->name('board-members');

Route::get('/rss', [PageController::class, 'rssFeed'])->name('rss');
Route::get('/news/{slug}', [PageController::class, 'showNews'])->name('news.show');
Route::post('/news/{slug}/comment', [PageController::class, 'storeComment'])->name('news.comment.store')->middleware('throttle:6,1');

// Dynamic catch-all route for all subpages and future custom pages
Route::get('/{slug}', [PageController::class, 'show'])->where('slug', '.*');
