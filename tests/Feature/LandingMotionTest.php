<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class LandingMotionTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_hero_renders_all_seven_photos_before_javascript(): void
    {
        $page = $this->get(route('landing'))->assertOk()
            ->assertSee('fetchpriority="high"', false);

        foreach (range(1, 7) as $number) {
            $page->assertSee("images/bahan-leading-page/foto-{$number}.webp", false);
        }
    }

    public function test_primary_hero_action_remains_a_link_with_an_isolated_magnetic_target(): void
    {
        $this->get(route('landing'))->assertOk()
            ->assertSeeInOrder([
                '<a href="#mulai" data-hero-action',
                '<span data-magnetic-target class=',
                'Ajukan Sewa',
                '</span>',
                '</a>',
            ], false);
    }

    public function test_landing_renders_the_complete_process_and_reference_shares_before_javascript(): void
    {
        $page = $this->get(route('landing'))->assertOk()
            ->assertSeeInOrder(['Registrasi petani', 'Pengajuan sewa', 'Persetujuan Pengawas', 'Pelaksanaan panen', 'Pencatatan karung', 'Pembayaran & bagi hasil'])
            ->assertSeeInOrder(['Rp35.000', 'Pengawas', '2.000', 'Operator', '5.000', 'Pembantu Operator', '4.000', 'Kas Desa', '24.000'])
            ->assertDontSee('data-faq-panel="bagi-hasil" hidden', false);

        $this->assertSame(6, substr_count($page->getContent(), '<li data-step '));
        $this->assertSame(4, substr_count($page->getContent(), '<li data-share>'));
    }
}
