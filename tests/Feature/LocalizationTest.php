<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_switch_language_to_swahili(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->get(route('locale.switch', 'sw'));

        $response->assertRedirect();
        $response->assertSessionHas('locale', 'sw');
    }

    public function test_user_can_switch_language_to_english(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->get(route('locale.switch', 'en'));

        $response->assertRedirect();
        $response->assertSessionHas('locale', 'en');
    }

    public function test_swahili_translations_render_correctly(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($user)
            ->withSession(['locale' => 'sw'])
            ->get(route('dashboard'));

        $response->assertStatus(200);
        $this->assertEquals('sw', app()->getLocale());
        $response->assertSee('Dashibodi');
        $response->assertSee('Michango');
        $response->assertSee('Mikopo');
    }

    public function test_login_page_renders_swahili(): void
    {
        $response = $this->withSession(['locale' => 'sw'])
            ->get(route('login'));

        $response->assertStatus(200);
        $response->assertSee('Karibu tena');
        $response->assertSee('Ingia');
        $response->assertSee('Barua Pepe');
    }

    public function test_loans_index_renders_swahili(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($user)
            ->withSession(['locale' => 'sw'])
            ->get(route('loans.index'));

        $response->assertStatus(200);
        $response->assertSee('Mikopo');
        $response->assertSee('Omba Mkopo');
    }
}
