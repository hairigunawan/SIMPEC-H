<?php

namespace Tests\Feature;

use App\Models\Rental;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SupervisorRentalCompletionTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_supervisor_completes_paid_active_rental_with_optional_proof(): void
    {
        Storage::fake('local');

        $rental = Rental::factory()->create([
            'status_pembayaran' => Rental::PAYMENT_PAID,
            'status' => Rental::STATUS_ACTIVE,
            'dibayar_pada' => now(),
        ]);
        $supervisor = $rental->supervisor;

        $this->actingAs($supervisor)
            ->from(route('supervisor.finance.index'))
            ->patch(route('supervisor.rentals.complete', $rental), [
                'bukti_foto' => UploadedFile::fake()->image('bukti-selesai.jpg'),
            ])
            ->assertRedirect(route('supervisor.finance.index'))
            ->assertSessionHasNoErrors();

        $rental->refresh();

        $this->assertSame(Rental::STATUS_COMPLETED, $rental->status);
        $this->assertNotNull($rental->selesai_pada);
        $this->assertNotNull($rental->bukti_foto);
        Storage::disk('local')->assertExists($rental->bukti_foto);

        $this->actingAs($supervisor)
            ->get(route('supervisor.rentals.proof', $rental))
            ->assertOk()
            ->assertHeader('content-type', 'image/jpeg');
    }

    public function test_supervisor_cannot_complete_unpaid_rental(): void
    {
        $rental = Rental::factory()->create([
            'status_pembayaran' => Rental::PAYMENT_UNPAID,
            'status' => Rental::STATUS_ACTIVE,
        ]);

        $this->actingAs($rental->supervisor)
            ->patch(route('supervisor.rentals.complete', $rental))
            ->assertStatus(409);

        $rental->refresh();

        $this->assertSame(Rental::STATUS_ACTIVE, $rental->status);
        $this->assertNull($rental->selesai_pada);
    }

    public function test_completed_rental_cannot_be_completed_again(): void
    {
        $rental = Rental::factory()->create([
            'status_pembayaran' => Rental::PAYMENT_PAID,
            'status' => Rental::STATUS_COMPLETED,
            'dibayar_pada' => now(),
            'selesai_pada' => now(),
        ]);

        $this->actingAs($rental->supervisor)
            ->patch(route('supervisor.rentals.complete', $rental))
            ->assertStatus(409);
    }

    public function test_other_supervisor_cannot_complete_or_view_rental_proof(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('rental-proofs/bukti.jpg', 'fake-image');

        $rental = Rental::factory()->create([
            'status_pembayaran' => Rental::PAYMENT_PAID,
            'status' => Rental::STATUS_COMPLETED,
            'dibayar_pada' => now(),
            'selesai_pada' => now(),
            'bukti_foto' => 'rental-proofs/bukti.jpg',
        ]);
        $otherSupervisor = User::factory()->create(['peran' => User::ROLE_SUPERVISOR]);

        $this->actingAs($otherSupervisor)
            ->patch(route('supervisor.rentals.complete', $rental))
            ->assertForbidden();

        $this->actingAs($otherSupervisor)
            ->get(route('supervisor.rentals.proof', $rental))
            ->assertForbidden();
    }

    public function test_admin_and_guest_cannot_complete_rental(): void
    {
        $rental = Rental::factory()->create([
            'status_pembayaran' => Rental::PAYMENT_PAID,
            'status' => Rental::STATUS_ACTIVE,
        ]);
        $admin = User::factory()->create(['peran' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->patch(route('supervisor.rentals.complete', $rental))
            ->assertForbidden();

        auth()->logout();

        $this->patch(route('supervisor.rentals.complete', $rental))
            ->assertRedirect(route('supervisor.login'));

        $this->assertSame(Rental::STATUS_ACTIVE, $rental->refresh()->status);
    }

    public function test_rental_proof_missing_returns_not_found(): void
    {
        Storage::fake('local');

        $rental = Rental::factory()->create([
            'status_pembayaran' => Rental::PAYMENT_PAID,
            'status' => Rental::STATUS_COMPLETED,
            'selesai_pada' => now(),
        ]);

        $this->actingAs($rental->supervisor)
            ->get(route('supervisor.rentals.proof', $rental))
            ->assertNotFound();
    }

    public function test_finance_page_offers_completion_and_proof_actions(): void
    {
        $supervisor = User::factory()->create(['peran' => User::ROLE_SUPERVISOR, 'aktif' => true]);
        Rental::factory()->create([
            'pengawas_id' => $supervisor->id,
            'status_pembayaran' => Rental::PAYMENT_PAID,
            'status' => Rental::STATUS_ACTIVE,
            'dibayar_pada' => now(),
        ]);
        Rental::factory()->create([
            'pengawas_id' => $supervisor->id,
            'status_pembayaran' => Rental::PAYMENT_PAID,
            'status' => Rental::STATUS_COMPLETED,
            'dibayar_pada' => now(),
            'selesai_pada' => now(),
            'bukti_foto' => 'rental-proofs/selesai.jpg',
        ]);

        $this->actingAs($supervisor)
            ->get(route('supervisor.finance.index'))
            ->assertOk()
            ->assertSee('Selesaikan Penyewaan')
            ->assertSee('Lihat Bukti');
    }
}
