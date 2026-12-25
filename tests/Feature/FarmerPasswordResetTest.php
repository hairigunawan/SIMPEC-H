<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class FarmerPasswordResetTest extends TestCase
{
    use LazilyRefreshDatabase;

    /**
     * @var array<int, string>
     */
    private array $sentMessages = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        config(['app.key' => 'base64:'.base64_encode(str_repeat('a', 32))]);
    }

    public function test_login_page_links_to_the_password_reset_request(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee(route('password.request'), false)
            ->assertSee('Lupa password?');
    }

    public function test_registered_farmer_can_reset_password_from_the_direct_otp_page(): void
    {
        $this->configureFonnte();
        $farmer = User::factory()->create([
            'no_hp' => '6281234567890',
            'password' => 'password-lama1',
            'aktif' => true,
        ]);

        $response = $this->post(route('password.send'), ['no_hp' => '0812 3456 7890']);

        $response->assertRedirect()
            ->assertSessionHas('status');

        $this->assertDatabaseHas('tantangan_reset_password', [
            'pengguna_id' => $farmer->id,
            'percobaan' => 0,
        ]);
        $this->assertCount(1, $this->sentMessages);

        preg_match('/Kode OTP Anda: (\d{6})/', $this->sentMessages[0], $otpMatches);
        preg_match('/Tautan ubah password .*: (https?:\/\/\S+)/', $this->sentMessages[0], $urlMatches);
        $otp = $otpMatches[1] ?? '';
        $resetUrl = $urlMatches[1] ?? '';

        $this->assertSame(6, strlen($otp));
        $this->assertNotSame('', $resetUrl);

        Http::assertSent(fn (ClientRequest $request): bool => $request->url() === 'https://api.fonnte.com/send'
            && $request->data()['target'] === $farmer->no_hp
            && str_contains($request->data()['message'], $otp)
            && str_contains($request->data()['message'], $resetUrl)
        );

        $redirectUrl = $response->headers->get('Location');
        $this->assertSame(parse_url($redirectUrl, PHP_URL_PATH), parse_url($resetUrl, PHP_URL_PATH));

        $this->get($redirectUrl)
            ->assertOk()
            ->assertSee('Ubah password')
            ->assertSee('Kode OTP')
            ->assertSee('Masukkan kode tersebut di bawah ini');

        $this->post($resetUrl, [
            'otp' => $otp,
            'password' => 'password-baru1',
            'password_confirmation' => 'password-baru1',
        ])->assertRedirectToRoute('login')
            ->assertSessionHas('status', 'Password berhasil diubah. Silakan masuk dengan password baru.');

        $this->assertDatabaseMissing('tantangan_reset_password', ['pengguna_id' => $farmer->id]);
        $this->assertTrue(Hash::check('password-baru1', $farmer->fresh()->password));
    }

    public function test_invalid_otp_is_limited_and_does_not_change_the_password(): void
    {
        $this->configureFonnte();
        $farmer = User::factory()->create([
            'no_hp' => '6281234567890',
            'password' => 'password-lama1',
        ]);
        $resetUrl = $this->requestResetLink('0812 3456 7890');

        foreach (range(1, 3) as $attempt) {
            $this->post($resetUrl, [
                'otp' => '000000',
                'password' => 'password-baru1',
                'password_confirmation' => 'password-baru1',
            ])->assertRedirect($resetUrl)
                ->assertSessionHasErrors(['otp']);
        }

        $this->assertDatabaseMissing('tantangan_reset_password', ['pengguna_id' => $farmer->id]);
        $this->assertTrue(Hash::check('password-lama1', $farmer->fresh()->password));
    }

    public function test_tampered_or_expired_reset_link_cannot_be_used(): void
    {
        $this->configureFonnte();
        $farmer = User::factory()->create([
            'no_hp' => '6281234567890',
        ]);
        $resetUrl = $this->requestResetLink('0812 3456 7890');
        $path = parse_url($resetUrl, PHP_URL_PATH);
        $tamperedPath = substr($path, 0, strrpos($path, '/') + 1).'invalid-token';
        $tamperedUrl = str_replace($path, $tamperedPath, $resetUrl);

        $this->get($tamperedUrl)->assertForbidden();

        $this->travelTo(now()->addMinutes(10)->addSecond());
        $this->get($resetUrl)
            ->assertOk()
            ->assertSee('Kode OTP');

        preg_match('/Kode OTP Anda: (\d{6})/', $this->sentMessages[0], $otpMatches);

        $this->post($resetUrl, [
            'otp' => $otpMatches[1] ?? '',
            'password' => 'password-baru1',
            'password_confirmation' => 'password-baru1',
        ])->assertRedirect($resetUrl)
            ->assertSessionHasErrors(['otp']);

        $this->assertDatabaseHas('tantangan_reset_password', ['pengguna_id' => $farmer->id]);
    }

    public function test_unknown_phone_receives_the_same_response_without_sending_a_message(): void
    {
        $this->configureFonnte();

        $response = $this->post(route('password.send'), ['no_hp' => '0812 0000 0000']);

        $response->assertRedirect()
            ->assertSessionHas('status');

        $this->get($response->headers->get('Location'))
            ->assertOk()
            ->assertSee('Kode OTP')
            ->assertSee('Masukkan kode tersebut di bawah ini');

        Http::assertNothingSent();
        $this->assertDatabaseCount('tantangan_reset_password', 0);
    }

    public function test_failed_whatsapp_delivery_does_not_leave_a_reset_challenge(): void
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
        $farmer = User::factory()->create([
            'no_hp' => '6281234567890',
        ]);

        $response = $this->post(route('password.send'), ['no_hp' => '0812 3456 7890']);

        $response->assertRedirect()
            ->assertSessionHas('status');

        $this->get($response->headers->get('Location'))
            ->assertOk()
            ->assertSee('Kode OTP');

        $this->assertDatabaseMissing('tantangan_reset_password', ['pengguna_id' => $farmer->id]);
        Log::shouldHaveReceived('error')
            ->once()
            ->with('Fonnte API could not send a farmer password reset link.', [
                'exception' => \RuntimeException::class,
                'reason' => 'Fonnte API did not accept the password reset message: token invalid',
            ]);
    }

    private function configureFonnte(): void
    {
        config(['services.fonnte.token' => 'test-fonnte-token']);

        Http::preventStrayRequests();
        Http::fake([
            'https://api.fonnte.com/send' => function (ClientRequest $request) {
                $this->sentMessages[] = $request->data()['message'];

                return Http::response(['status' => true, 'id' => ['test-message-id']]);
            },
        ]);
    }

    private function requestResetLink(string $phone): string
    {
        $response = $this->post(route('password.send'), ['no_hp' => $phone]);

        $response->assertRedirect();

        preg_match('/Tautan ubah password .*: (https?:\/\/\S+)/', $this->sentMessages[0], $matches);
        $this->assertSame(
            parse_url($response->headers->get('Location'), PHP_URL_PATH),
            parse_url($matches[1] ?? '', PHP_URL_PATH),
        );

        return $matches[1] ?? '';
    }
}
