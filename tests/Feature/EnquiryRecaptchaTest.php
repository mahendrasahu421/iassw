<?php

namespace Tests\Feature;

use App\Models\Setting;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class EnquiryRecaptchaTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        Setting::set('recaptcha_site_key', 'test-site-key');
        Setting::set('recaptcha_secret_key', 'test-secret');
        Setting::set('recaptcha_enabled', '1', 'system', 'boolean');
        Mail::fake();
    }

    protected function tearDown(): void
    {
        Setting::clearCache();
        parent::tearDown();
    }

    public static function verificationResults(): array
    {
        return [
            'at threshold' => [['success' => true, 'action' => 'contact', 'score' => 0.5], true],
            'below threshold' => [['success' => true, 'action' => 'contact', 'score' => 0.49], false],
            'other form' => [['success' => true, 'action' => 'secretariat', 'score' => 1], false],
            'missing score' => [['success' => true, 'action' => 'contact'], false],
            'invalid token' => [['success' => false], false],
        ];
    }

    #[DataProvider('verificationResults')]
    public function test_contact_submission_checks_google_verdict(array $verdict, bool $accepted): void
    {
        Http::fake(['https://www.google.com/recaptcha/api/siteverify' => Http::response($verdict)]);
        $email = 'recaptcha-test@example.test';
        $response = $this->post('/contact', [
            'name' => 'Test Visitor',
            'email' => $email,
            'message' => 'An enquiry',
            'g-recaptcha-response' => 'test-token',
        ]);

        Http::assertSentCount(1);
        if ($accepted) {
            $response->assertSessionHas('contact_ok');
            $this->assertDatabaseHas('secretariat_enquiries', ['email' => $email]);
        } else {
            $response->assertSessionHasErrors('g-recaptcha-response');
            $this->assertDatabaseMissing('secretariat_enquiries', ['email' => $email]);
        }
    }

    public function test_enquiry_forms_render_their_own_actions(): void
    {
        foreach (['/contact' => 'contact', '/about/secretariat' => 'secretariat'] as $path => $action) {
            $this->get($path)->assertOk()
                ->assertSee('api.js?render=test-site-key')
                ->assertSee('data-recaptcha-action="'.$action.'"', false)
                ->assertDontSee('test-secret');
        }
    }
}
