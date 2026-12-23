<?php
namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\{TestCase, RefreshDatabase};

class NavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_signed_in_navigation_and_month_context(): void
    {
        $this->get('/login')->assertOk()->assertDontSee('id="drawer-open"',false);
        $user = User::create(['name'=>'Alex','email'=>'alex@example.org','password'=>'Example123!']);
        $this->actingAs($user);
        $response = $this->get('/reports?month=2026-05')->assertOk()
            ->assertSee('assets/bunny.png')->assertSee('id="mobile-menu"',false)
            ->assertSee('Open navigation and account menu');
        $drawer = explode('</dialog>',explode('<dialog',$response->getContent())[1])[0];
        foreach (['/journal?month=2026-05','/reports?month=2026-05','/bills?month=2026-05','/plan?month=2026-05','/profile','/settings','/logout'] as $path) {
            $this->assertStringContainsString($path,$drawer);
        }
        $this->assertStringContainsString('aria-current="page"', $drawer);
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }
}
