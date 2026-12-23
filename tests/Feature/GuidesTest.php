<?php
namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\{TestCase,RefreshDatabase};

class GuidesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guides_require_sign_in_and_are_available_from_both_menus(): void
    {
        $this->get('/guides')->assertRedirect('/login');
        $user=User::create(['name'=>'Alex','email'=>'alex@example.org','password'=>'Example123!']);
        $this->actingAs($user);
        $settings=$this->get('/settings')->assertOk()->assertDontSee('assets/guides.js');
        $this->assertSame(2,substr_count($settings->getContent(),'href="'.route('guides').'"'));
        $page=$this->get('/guides')->assertOk()->assertSee('Search the guides')
            ->assertSee('Download the CSV template')->assertSee('Reimbursements')
            ->assertSee('Troubleshooting')->assertSee('assets/guides.js');
        $html=$page->getContent();
        $this->assertSame(12,substr_count($html,'class="card chapter"'));
        preg_match_all('/href="#([^"]+)"/',$html,$matches);
        foreach(array_unique($matches[1]) as $anchor){
            $this->assertSame(1,substr_count($html,'id="'.$anchor.'"'));
        }
        $this->assertDatabaseCount('transactions',0);
        if(getenv('GUIDE_PREVIEW')) file_put_contents(base_path('guides.html'),$html);
    }
}