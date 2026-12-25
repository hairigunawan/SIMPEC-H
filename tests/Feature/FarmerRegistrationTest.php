<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class FarmerRegistrationTest extends TestCase
{
    use LazilyRefreshDatabase;

    /**
     * @var array<int, string>
     */
    private array $sentCodes = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        config(['app.key' => 'base64:'.base64_encode(str_repeat('a', 32))]);
    }

    public function test_registration_page_lists_the_supported_villages(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Nama lengkap')
            ->assertSee('Tungkaran')
            ->assertSee('Panggung')
            ->assertSee('Kramat')
            ->assertSee('Panjaratan')
            ->assertSee('Alamat / dusun')
            ->assertSee('Latitude')
            ->assertSee('Longitude')
            ->assertSee('data-desa-select', false)
            ->assertSee('data-desa-coordinates', false)
            ->assertSee('-3.76595003', false)
            ->assertDontSee('site-navigation');
    }

    public function test_login_page_is_available_for_registered_farmers(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk ke SIMPEC-H')
            ->assertSee('Nomor WhatsApp')
            ->assertSee(route('register'), false)
            ->assertSee('Daftar petani')
            ->assertDontSee('site-navigation');
    }

    public function test_otp_page_does_not_show_site_navigation(): void
    {
        $this->configureFonnte();
        $this->startRegistrationChallenge();

        $this->get(route('register.otp'))
            ->assertOk()
            ->assertSee('Masukkan kode OTP')
            ->assertDontSee('site-navigation');
    }

    public function test_registered_farmer_can_login_with_whatsapp_number_and_password(): void
    {
        $farmer = User::factory()->create([
            'no_hp' => '6281234567890',
            'password' => Hash::make('petani123'),
            'peran' => 'petani',
            'aktif' => true,
        ]);

        $this->post(route('login.store'), [
            'no_hp' => '0812 3456 7890',
            'password' => 'petani123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($farmer);
    }

    public function test_creates_and_authenticates_a_farmer_after_valid_otp(): void
    {
        $this->configureFonnte();
        $otp = $this->startRegistrationChallenge();

        $this->post(route('register.verify'), ['otp' => $otp])
            ->assertRedirectToRoute('dashboard');

        $farmer = User::query()->where('nik', '1234567890123456')->firstOrFail();

        $this->assertDatabaseHas('pengguna', [
            'nama_lengkap' => 'Petani Tungkaran',
            'nik' => '1234567890123456',
            'no_hp' => '6281234567890',
            'desa' => 'Panggung',
            'peran' => 'petani',
            'aktif' => true,
        ]);
        $this->assertSame('-3.75518946', $farmer->lintang);
        $this->assertSame('114.76665578', $farmer->bujur);
        $this->assertNotNull($farmer->no_hp_terverifikasi_pada);
        $this->assertNotNull($farmer->persetujuan_otp_wa_pada);
        $this->assertTrue(Hash::check('petani123', $farmer->password));
        $this->assertAuthenticatedAs($farmer);

        Http::assertSent(fn (ClientRequest $request): bool => $request->url() === 'https://api.fonnte.com/send'
            && $request->hasHeader('Authorization', 'test-fonnte-token')
            && $request->data()['target'] === '6281234567890'
            && $request->data()['countryCode'] === '0'
            && str_contains($request->data()['message'], $otp)
        );
    }

    public function test_registration_persists_optional_address_after_otp(): void
    {
        $this->configureFonnte();
        $otp = $this->startRegistrationChallenge([
            'alamat' => 'Dusun Mawar RT 2',
        ]);

        $this->post(route('register.verify'), ['otp' => $otp])
            ->assertRedirectToRoute('dashboard');

        $farmer = User::query()->where('nik', '1234567890123456')->firstOrFail();

        $this->assertSame('Dusun Mawar RT 2', $farmer->alamat);
    }

    public function test_registration_stores_village_coordinates_instead_of_submitted_coordinates(): void
    {
        $this->configureFonnte();
        $otp = $this->startRegistrationChallenge([
            'desa' => 'Tungkaran',
            'lintang' => '-1.50000000',
            'bujur' => '100.50000000',
        ]);

        $this->post(route('register.verify'), ['otp' => $otp])
            ->assertRedirectToRoute('dashboard');

        $farmer = User::query()->where('nik', '1234567890123456')->firstOrFail();

        $this->assertSame('Tungkaran', $farmer->desa);
        $this->assertSame('-3.76595003', $farmer->lintang);
        $this->assertSame('114.69551150', $farmer->bujur);
    }

    public function test_registration_for_kramat_leaves_coordinates_empty(): void
    {
        $this->configureFonnte();
        $otp = $this->startRegistrationChallenge(['desa' => 'Kramat']);

        $this->post(route('register.verify'), ['otp' => $otp])
            ->assertRedirectToRoute('dashboard');

        $farmer = User::query()->where('nik', '1234567890123456')->firstOrFail();

        $this->assertSame('Kramat', $farmer->desa);
        $this->assertNull($farmer->lintang);
        $this->assertNull($farmer->bujur);
    }

    public function test_rejects_an_invalid_nik_before_sending_an_otp(): void
    {
        Http::preventStrayRequests();

        $this->post(route('register.store'), $this->registrationData(['nik' => '123456789012345']))
            ->assertSessionHasErrors(['nik']);

        $this->assertDatabaseCount('pengguna', 0);
    }

    public function test_registration_stops_when_fonnte_rejects_the_otp_request(): void
    {
        config(['services.fonnte.token' => 'test-fonnte-token']);
        Log::spy();
        Http::preventStrayRequests();
        Http::fake([
            'https://api.fonnte.com/send' => Http::response([
                'status' => false,
                'reason' => 'token invalid',
            ]),
        ]);

        $this->post(route('register.store'), $this->registrationData())
            ->assertSessionHasErrors(['no_hp']);

        $this->assertDatabaseCount('pengguna', 0);
        Log::shouldHaveReceived('error')
            ->once()
            ->with('Fonnte API could not send a farmer registration OTP.', [
                'exception' => \RuntimeException::class,
                'reason' => 'Fonnte API did not accept the OTP message: token invalid',
            ]);
    }

    public function test_registration_logs_the_reason_when_fonnte_returns_an_http_error(): void
    {
        config(['services.fonnte.token' => 'test-fonnte-token']);
        Log::spy();
        Http::preventStrayRequests();
        Http::fake([
            'https://api.fonnte.com/send' => Http::response([
                'reason' => 'token invalid',
            ], 401),
        ]);

        $this->post(route('register.store'), $this->registrationData())
            ->assertSessionHasErrors(['no_hp']);

        $this->assertDatabaseCount('pengguna', 0);
        Log::shouldHaveReceived('error')
            ->once()
            ->with('Fonnte API could not send a farmer registration OTP.', [
                'exception' => \RuntimeException::class,
                'reason' => 'Fonnte API returned HTTP 401: token invalid',
            ]);
    }

    public function test_rejects_a_duplicate_nik_before_sending_an_otp(): void
    {
        User::factory()->create(['nik' => '1234567890123456']);
        Http::preventStrayRequests();

        $this->post(route('register.store'), $this->registrationData())
            ->assertSessionHasErrors(['nik']);

        $this->assertDatabaseCount('pengguna', 1);
    }

    public function test_rejects_a_duplicate_whatsapp_number_before_sending_an_otp(): void
    {
        User::factory()->create(['no_hp' => '6281234567890']);
        Http::preventStrayRequests();

        $this->post(route('register.store'), $this->registrationData())
            ->assertSessionHasErrors(['no_hp']);

        $this->assertDatabaseCount('pengguna', 1);
    }

    public function test_rejects_a_password_without_letters(): void
    {
        $this->post(route('register.store'), $this->registrationData([
            'password' => '12345678',
            'password_confirmation' => '12345678',
        ]))->assertSessionHasErrors(['password']);
    }

    public function test_rejects_a_password_without_numbers(): void
    {
        $this->post(route('register.store'), $this->registrationData([
            'password' => 'petanipadi',
            'password_confirmation' => 'petanipadi',
        ]))->assertSessionHasErrors(['password']);
    }

    public function test_rejects_a_password_confirmation_that_does_not_match(): void
    {
        $this->post(route('register.store'), $this->registrationData([
            'password_confirmation' => 'different123',
        ]))->assertSessionHasErrors(['password']);
    }

    public function test_requires_whatsapp_otp_consent_before_sending_a_code(): void
    {
        Http::preventStrayRequests();

        $this->post(route('register.store'), $this->registrationData(['otp_consent' => '']))
            ->assertSessionHasErrors(['otp_consent']);

        $this->assertDatabaseCount('pengguna', 0);
    }

    public function test_limits_invalid_otp_attempts_and_allows_resend_after_sixty_seconds(): void
    {
        $this->configureFonnte();
        $firstOtp = $this->startRegistrationChallenge();

        foreach (range(1, 3) as $attempt) {
            $this->post(route('register.verify'), ['otp' => '000000'])
                ->assertSessionHasErrors(['otp']);
        }

        $this->post(route('register.verify'), ['otp' => $firstOtp])
            ->assertSessionHasErrors(['otp']);

        $this->travelTo(now()->addSeconds(59));
        $this->post(route('register.resend'))
            ->assertSessionHasErrors(['otp']);
        $this->assertCount(1, $this->sentCodes);

        $this->travelTo(now()->addSecond());
        $this->post(route('register.resend'))
            ->assertRedirectToRoute('register.otp');
        $newOtp = $this->sentCodes[1];

        $this->post(route('register.verify'), ['otp' => $firstOtp])
            ->assertSessionHasErrors(['otp']);
        $this->post(route('register.verify'), ['otp' => $newOtp])
            ->assertRedirectToRoute('dashboard');

        $this->assertDatabaseCount('pengguna', 1);
    }

    public function test_expired_otp_is_replaced_by_a_new_code(): void
    {
        $this->configureFonnte();
        $expiredOtp = $this->startRegistrationChallenge();

        $this->travelTo(now()->addMinutes(5)->addSecond());
        $this->post(route('register.verify'), ['otp' => $expiredOtp])
            ->assertSessionHasErrors(['otp']);

        $this->post(route('register.resend'))
            ->assertRedirectToRoute('register.otp');
        $newOtp = $this->sentCodes[1];

        $this->post(route('register.verify'), ['otp' => $newOtp])
            ->assertRedirectToRoute('dashboard');

        $this->assertDatabaseCount('pengguna', 1);
    }

    public function test_dashboard_redirects_guests_to_login(): void
    {
        $this->get(route('dashboard'))
            ->assertRedirectToRoute('login');
    }

    public function test_authenticated_farmer_can_log_out_from_dashboard(): void
    {
        $farmer = User::factory()->create([
            'peran' => 'petani',
            'aktif' => true,
        ]);

        $this->actingAs($farmer)
            ->get(route('dashboard.farmer'))
            ->assertOk()
            ->assertSee(route('logout'), false)
            ->assertSee('Keluar');

        $this->post(route('logout'))
            ->assertRedirectToRoute('landing');

        $this->assertGuest();
    }

    private function configureFonnte(): void
    {
        config(['services.fonnte.token' => 'test-fonnte-token']);

        Http::preventStrayRequests();
        Http::fake([
            'https://api.fonnte.com/send' => function (ClientRequest $request) {
                preg_match('/\b(\d{6})\b/', $request->data()['message'], $matches);
                $this->sentCodes[] = $matches[1];

                return Http::response([
                    'status' => true,
                    'id' => ['test-message-id'],
                ]);
            },
        ]);
    }

    /**
     * @param  array<string, string>  $overrides
     */
    private function startRegistrationChallenge(array $overrides = []): string
    {
        $this->post(route('register.store'), $this->registrationData($overrides))
            ->assertRedirectToRoute('register.otp');

        $this->assertDatabaseCount('pengguna', 0);
        $this->assertCount(1, $this->sentCodes);

        return $this->sentCodes[0];
    }

    /**
     * @param  array<string, string>  $overrides
     * @return array<string, string>
     */
    private function registrationData(array $overrides = []): array
    {
        return array_replace([
            'nama_lengkap' => 'Petani Tungkaran',
            'nik' => '1234567890123456',
            'no_hp' => '0812 3456 7890',
            'desa' => 'Panggung',
            'password' => 'petani123',
            'password_confirmation' => 'petani123',
            'otp_consent' => '1',
        ], $overrides);
    }
}
