<?php

namespace Tests\Feature;

use App\Models\Rental;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminReportControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_report_lists_only_paid_rentals_for_selected_harvest_year(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $paidFarmer = User::factory()->create([
            'role' => User::ROLE_FARMER,
            'nama_lengkap' => 'Panen Lunas',
        ]);
        $unpaidFarmer = User::factory()->create([
            'role' => User::ROLE_FARMER,
            'nama_lengkap' => 'Panen Belum Lunas',
        ]);
        $paidRental = Rental::factory()->create([
            'farmer_id' => $paidFarmer->id,
            'harvest_date' => '2026-02-01',
            'payment_status' => Rental::PAYMENT_PAID,
            'paid_by' => User::factory()->state(['role' => User::ROLE_SUPERVISOR]),
            'paid_at' => '2026-02-02 10:00:00',
        ]);
        Rental::factory()->create([
            'farmer_id' => $unpaidFarmer->id,
            'harvest_date' => '2026-02-03',
            'payment_status' => Rental::PAYMENT_UNPAID,
            'paid_by' => null,
            'paid_at' => null,
        ]);
        Rental::factory()->create([
            'harvest_date' => '2025-02-01',
            'payment_status' => Rental::PAYMENT_PAID,
            'paid_at' => '2025-02-02 10:00:00',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.reports.index', ['year' => 2026]))
            ->assertOk()
            ->assertSee('Panen Lunas')
            ->assertDontSee('Panen Belum Lunas')
            ->assertSee('Rp '.number_format($paidRental->total_amount, 0, ',', '.'));
    }

    public function test_csv_export_contains_paid_rental_details_and_excludes_unpaid_rentals(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $paidFarmer = User::factory()->create([
            'role' => User::ROLE_FARMER,
            'nama_lengkap' => '=2+2',
        ]);
        $unpaidFarmer = User::factory()->create([
            'role' => User::ROLE_FARMER,
            'nama_lengkap' => 'CSV Belum Lunas',
        ]);
        Rental::factory()->create([
            'farmer_id' => $paidFarmer->id,
            'harvest_date' => '2026-02-01',
            'payment_status' => Rental::PAYMENT_PAID,
            'paid_by' => User::factory()->state(['role' => User::ROLE_SUPERVISOR]),
            'paid_at' => '2026-02-02 10:00:00',
        ]);
        Rental::factory()->create([
            'farmer_id' => $unpaidFarmer->id,
            'harvest_date' => '2026-02-03',
            'payment_status' => Rental::PAYMENT_UNPAID,
            'paid_by' => null,
            'paid_at' => null,
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.reports.export', ['year' => 2026]));

        $response->assertDownload('laporan-panen-2026.csv');

        $this->assertStringContainsString("'=2+2", $response->streamedContent());
        $this->assertStringNotContainsString('CSV Belum Lunas', $response->streamedContent());
    }

    public function test_report_search_filters_rows_and_hides_nik_on_screen(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $matchingFarmer = User::factory()->create([
            'role' => User::ROLE_FARMER,
            'nama_lengkap' => 'Cari Laporan Petani',
        ]);
        $otherFarmer = User::factory()->create([
            'role' => User::ROLE_FARMER,
            'nama_lengkap' => 'Laporan Petani Lain',
        ]);

        Rental::factory()->create([
            'farmer_id' => $matchingFarmer->id,
            'harvest_date' => '2026-02-01',
            'payment_status' => Rental::PAYMENT_PAID,
            'bag_count' => 7,
            'paid_by' => User::factory()->state(['role' => User::ROLE_SUPERVISOR]),
            'paid_at' => '2026-02-02 10:00:00',
        ]);
        Rental::factory()->create([
            'farmer_id' => $otherFarmer->id,
            'harvest_date' => '2026-02-03',
            'payment_status' => Rental::PAYMENT_PAID,
            'paid_by' => User::factory()->state(['role' => User::ROLE_SUPERVISOR]),
            'paid_at' => '2026-02-04 10:00:00',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.reports.index', ['year' => 2026, 'search' => 'Cari Laporan']));

        $response
            ->assertOk()
            ->assertSee('Cari Laporan Petani')
            ->assertDontSee('Laporan Petani Lain')
            ->assertViewHas('summary', fn ($summary): bool => (int) $summary->rental_count === 1
                && (int) $summary->total_bags === 7);

        $this->assertStringNotContainsString('NIK:', $response->getContent());
    }

    public function test_csv_export_respects_search_filter(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $matchingFarmer = User::factory()->create([
            'role' => User::ROLE_FARMER,
            'nama_lengkap' => 'Ekspor Cari Petani',
        ]);
        $otherFarmer = User::factory()->create([
            'role' => User::ROLE_FARMER,
            'nama_lengkap' => 'Ekspor Petani Lain',
        ]);

        Rental::factory()->create([
            'farmer_id' => $matchingFarmer->id,
            'harvest_date' => '2026-02-01',
            'payment_status' => Rental::PAYMENT_PAID,
            'paid_by' => User::factory()->state(['role' => User::ROLE_SUPERVISOR]),
            'paid_at' => '2026-02-02 10:00:00',
        ]);
        Rental::factory()->create([
            'farmer_id' => $otherFarmer->id,
            'harvest_date' => '2026-02-03',
            'payment_status' => Rental::PAYMENT_PAID,
            'paid_by' => User::factory()->state(['role' => User::ROLE_SUPERVISOR]),
            'paid_at' => '2026-02-04 10:00:00',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.reports.export', ['year' => 2026, 'search' => 'Ekspor Cari']));

        $response->assertDownload('laporan-panen-2026.csv');

        $this->assertStringContainsString('Ekspor Cari Petani', $response->streamedContent());
        $this->assertStringNotContainsString('Ekspor Petani Lain', $response->streamedContent());
    }
}
