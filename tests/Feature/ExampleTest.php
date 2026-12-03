<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_is_the_first_page_and_has_no_back_to_beranda_link(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('Pemilih (NIK)')
            ->assertSee('Admin (Email)')
            ->assertSee('Masuk dengan NIK')
            ->assertSee('name="login_mode" value="pemilih"', false)
            ->assertDontSee('Kembali ke Beranda')
            ->assertDontSee(route('beranda'));
    }

    public function test_guest_cannot_access_beranda_without_logging_in(): void
    {
        $this->get(route('beranda'))
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_beranda_with_pie_chart_and_auto_carousel_without_next_button(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($user, 'web')->get(route('beranda'));

        $response->assertStatus(200)
            ->assertSee('Dashboard')
            ->assertSee('Tentang Calon')
            ->assertSee('Pilih Calon')
            ->assertSee('id="dashboard"', false)
            ->assertSee('id="tentang-calon"', false)
            ->assertSee('id="pilih-calon"', false)
            ->assertSee('id="votes-pie-chart"', false)
            ->assertSee('Perolehan Suara Calon Lurah')
            ->assertDontSee('carousel-next-btn')
            ->assertDontSee('carousel-prev-btn')
            ->assertDontSee('Tidak Memilih')
            ->assertDontSee('Abstain');
    }
}
