<?php

namespace Tests\Feature;

use App\Mail\EnquiryReceived;
use App\Support\CallTimes;
use App\Support\FormGuard;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class EnquiryTest extends TestCase
{
    /**
     * Send a form the way the website does, a few seconds after opening the page.
     *
     * @param  array<string, mixed>  $data
     */
    private function submit(array $data): TestResponse
    {
        $token = FormGuard::token();
        $this->travel(5)->seconds();

        return $this->post('/enquiries', $data + ['form_token' => $token], ['Accept' => 'application/json']);
    }

    /** @return array<string, array{array<string, mixed>}> */
    public static function forms(): array
    {
        $person = ['name' => "Pat O'Neil", 'email' => 'pat@example.com'];

        return [
            'newsletter' => [['form_name' => 'Newsletter', 'email' => 'pat@example.com']],
            'contact' => [$person + ['form_name' => 'Contact', 'topic' => 'CRM & ERP', 'message' => 'Hello', 'privacy_agree' => 'on']],
            'booking' => [$person + [
                'form_name' => 'Strategy Call Booking', 'booking_date' => '2030-01-07', 'booking_time' => '10:00 AM',
                'company' => 'Acme', 'website' => 'https://acme.test', 'industry' => 'Retail', 'team_size' => '1-10',
                'goals' => ['Cybersecurity', 'CRM & ERP'], 'biggest_task' => 'Invoices',
            ]],
            'integration' => [$person + ['form_name' => 'Integration Request', 'tool_name' => 'Stripe', 'message' => 'Hi', 'privacy_agree' => '1']],
        ];
    }

    /** @param array<string, mixed> $data */
    #[DataProvider('forms')]
    public function test_each_form_is_emailed_to_the_team(array $data): void
    {
        Mail::fake();
        config(['contact.to' => ['team@example.com', 'second@example.com']]);

        $this->submit($data)->assertOk()->assertJson(['success' => true]);

        Mail::assertSent(EnquiryReceived::class, fn (EnquiryReceived $mail) => $mail->hasTo('team@example.com')
            && $mail->hasTo('second@example.com')
            && $mail->hasReplyTo('pat@example.com')
            && $mail->hasSubject('SaveHours: '.$data['form_name']));
    }

    public function test_email_lists_the_submitted_values_unescaped(): void
    {
        $mail = new EnquiryReceived('Contact', self::forms()['booking'][0]);

        $mail->assertSeeInHtml('Monday 7 January 2030');
        $mail->assertSeeInHtml('New contact message');
        $mail->assertSeeInText("Name: Pat O'Neil");
        $mail->assertSeeInText('Goals: Cybersecurity, CRM & ERP');
        $mail->assertSeeInText('Website: https://acme.test');
    }

    public function test_email_shows_html_as_plain_text(): void
    {
        $mail = new EnquiryReceived('Contact', ['name' => 'Pat', 'email' => 'pat@example.com', 'message' => "<b>Hi</b>\nLine two"]);

        $mail->assertSeeInHtml('&lt;b&gt;Hi&lt;/b&gt;<br />', false);
        $mail->assertDontSeeInHtml('<b>Hi</b>', false);
    }

    public function test_visitors_get_a_fitting_confirmation(): void
    {
        Mail::fake();

        $this->submit(self::forms()['contact'][0])->assertJson(['title' => 'Message sent', 'message' => 'Thank you for contacting SaveHours. We usually reply within 30 minutes.']);
        $this->submit(self::forms()['booking'][0])->assertJson(['title' => 'Call request received']);
        $this->submit(self::forms()['newsletter'][0])->assertJson(['title' => 'You are subscribed']);
    }

    public function test_invalid_submissions_are_rejected(): void
    {
        Mail::fake();

        $this->submit(['form_name' => 'Newsletter', 'email' => 'nope'])
            ->assertUnprocessable()->assertJson(['message' => 'Please enter a valid email address.']);
        $this->submit(['form_name' => 'Contact', 'email' => 'pat@example.com'])
            ->assertJsonValidationErrors(['name', 'topic', 'message', 'privacy_agree']);
        $this->submit(['form_name' => 'Unknown', 'email' => 'pat@example.com'])
            ->assertJsonValidationErrors('form_name');
        $this->submit(['form_name' => ['x'], 'email' => 'pat@example.com'])
            ->assertJsonValidationErrors('form_name');

        Mail::assertNothingSent();
    }

    public function test_spam_is_silently_dropped(): void
    {
        Mail::fake();

        $this->submit(['form_name' => 'Newsletter', 'email' => 'bot@example.com', 'fax_number' => '1'])
            ->assertOk()->assertJson(['success' => true]);

        Mail::assertNothingSent();
    }

    public function test_mail_failure_is_reported_to_the_visitor(): void
    {
        Mail::shouldReceive('to')->andThrow(new RuntimeException('SMTP down'));

        $this->submit(['form_name' => 'Newsletter', 'email' => 'pat@example.com'])
            ->assertStatus(500)->assertJson(['success' => false]);
    }

    public function test_job_application_emails_the_cv(): void
    {
        Mail::fake();

        foreach (['Project Manager', 'Software Engineer'] as $role) {
            $this->submit($this->application($role, UploadedFile::fake()->createWithContent('my cv.pdf', '%PDF-1.4 test')))
                ->assertOk();

            Mail::assertSent(EnquiryReceived::class, fn (EnquiryReceived $mail) => $mail->hasSubject("SaveHours: Job Application: {$role}")
                && $mail->attachments()[0]->as === 'my cv.pdf'
                && ! array_key_exists('cv', $mail->details));
        }
    }

    public function test_job_application_rejects_missing_or_unsafe_cvs(): void
    {
        Mail::fake();

        foreach ([null, UploadedFile::fake()->createWithContent('cv.php', '<?php'), UploadedFile::fake()->create('cv.pdf', 6000, 'application/pdf')] as $cv) {
            $this->submit($this->application('Project Manager', $cv))
                ->assertUnprocessable()
                ->assertJson(['message' => 'Please attach your CV as a PDF or Word file, up to 5 MB.']);
        }

        Mail::assertNothingSent();
    }

    public function test_calls_can_be_booked_from_9am_with_the_last_ending_at_6pm(): void
    {
        $times = CallTimes::all();

        $this->assertCount(18, $times);
        $this->assertSame(['9:00 AM', '9:30 AM'], array_slice($times, 0, 2));
        $this->assertSame('5:30 PM', end($times));

        Mail::fake();
        $this->submit(['booking_time' => '5:30 PM'] + self::forms()['booking'][0])->assertOk();
        $this->submit(['booking_time' => '6:00 PM'] + self::forms()['booking'][0])->assertJsonValidationErrors('booking_time');
    }

    public function test_forms_need_a_genuine_recent_token(): void
    {
        Mail::fake();
        $data = self::forms()['newsletter'][0];
        $token = FormGuard::token();

        $this->postJson('/enquiries', $data)->assertJsonValidationErrors('form_token');
        $this->postJson('/enquiries', $data + ['form_token' => 'made-up'])->assertJsonValidationErrors('form_token');
        $this->postJson('/enquiries', $data + ['form_token' => $token])->assertJsonValidationErrors('form_token');
        $this->travel(25)->hours();
        $this->postJson('/enquiries', $data + ['form_token' => $token])->assertJsonValidationErrors('form_token');

        Mail::assertNothingSent();
    }

    public function test_link_spam_is_refused(): void
    {
        Mail::fake();
        $contact = self::forms()['contact'][0];

        $this->submit(['name' => 'Win at https://spam.test'] + $contact)->assertJsonValidationErrors('name');
        $this->submit(['name' => "Pat\nBcc: x@y.z"] + $contact)->assertJsonValidationErrors('name');
        $this->submit(['message' => '<a href="x">buy</a>'] + $contact)->assertJsonValidationErrors('message');
        $this->submit(['message' => str_repeat('https://spam.test ', 4)] + $contact)->assertJsonValidationErrors('message');
        $this->submit(['message' => 'Our site is https://acme.test'] + $contact)->assertOk();
    }

    public function test_repeated_submissions_are_limited(): void
    {
        Mail::fake();
        foreach (range(1, 5) as $_) {
            $this->submit(self::forms()['newsletter'][0])->assertOk();
        }

        $this->submit(self::forms()['newsletter'][0])->assertTooManyRequests()
            ->assertJson(['success' => false, 'message' => 'Too many attempts. Please wait a few minutes and try again.']);
    }

    public function test_turnstile_is_checked_when_configured(): void
    {
        Mail::fake();
        config(['services.turnstile' => ['site_key' => 'site', 'secret_key' => 'secret']]);
        Http::fake(['challenges.cloudflare.com/*' => fn ($request) => Http::response(['success' => $request['response'] === 'good'])]);
        $data = self::forms()['newsletter'][0];

        $this->submit($data)->assertJsonValidationErrors('turnstile');
        $this->submit($data + ['cf-turnstile-response' => 'bad'])->assertJsonValidationErrors('turnstile');
        $this->submit($data + ['cf-turnstile-response' => 'good'])->assertOk();
        $this->get('/contact-us')->assertSee('data-sitekey="site"', false)->assertSee('turnstile/v0/api.js', false);
    }

    public function test_product_pages_can_send_their_forms_from_their_own_domains(): void
    {
        Mail::fake();
        $data = [
            'form_name' => 'Product: AI Voice Agents', 'name' => 'Pat', 'email' => 'pat@example.com',
            'interest' => 'Booking appointments', 'privacy_agree' => 'on',
        ];
        $headers = ['Accept' => 'application/json', 'Origin' => 'https://voice.savehours.co.uk'];

        $data['form_token'] = $this->get('/form-token', $headers)->assertOk()
            ->assertHeader('Access-Control-Allow-Origin', $headers['Origin'])->json('token');
        $this->travel(5)->seconds();

        $this->post('/product-enquiries', $data, $headers)->assertOk()->assertJson(['title' => 'You are on the list'])
            ->assertHeader('Access-Control-Allow-Origin', $headers['Origin']);
        Mail::assertSent(EnquiryReceived::class, fn (EnquiryReceived $mail) => $mail->hasSubject('SaveHours: Product: AI Voice Agents'));

        foreach (['https://evil.test', 'https://savehours.co.uk.evil.test', 'http://localhost:9000', 'null', ''] as $origin) {
            $this->travel(1)->minutes();
            $this->post('/product-enquiries', $data, ['Origin' => $origin] + $headers)->assertForbidden();
        }
    }

    /** @return array<string, mixed> */
    private function application(string $role, ?UploadedFile $cv): array
    {
        return array_filter([
            'form_name' => "Job Application: {$role}", 'name' => 'Pat', 'email' => 'pat@example.com',
            'message' => 'Hi', 'privacy_agree' => 'on', 'cv' => $cv,
        ]);
    }
}
