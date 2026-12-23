<?php
namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\{TestCase,RefreshDatabase};

class AppearanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_account_chooses_a_theme_and_it_survives_login(): void
    {
        $this->get('/login')->assertSee('data-theme="system"',false);
        $this->get('/welcome/appearance')->assertRedirect('/login');
        $login=['email'=>'day@example.org','password'=>'Day!2026'];
        $this->post('/register',$login+['name'=>'Day','password_confirmation'=>$login['password']])
            ->assertRedirect('/welcome/appearance');
        $this->get('/welcome/appearance')->assertOk()->assertSee('Light')->assertSee('Dark')->assertSee('System');
        $this->post('/welcome/appearance',['theme'=>'dark'])->assertRedirect('/');
        $this->get('/')->assertSee('data-theme="dark"',false);
        $this->post('/logout');
        $this->post('/login',$login)->assertRedirect('/');
        $this->get('/settings')->assertSee('data-theme="dark"',false);
    }

    public function test_personal_settings_and_validation(): void
    {
        $user=User::create(['name'=>'Day','email'=>'day@example.org','password'=>'sample password']);
        $other=User::create(['name'=>'Sky','email'=>'sky@example.org','password'=>'sample password']);
        $this->actingAs($user)->get('/settings')->assertSee('data-theme="system"',false);
        foreach(['light','dark','system'] as $theme){
            $this->post('/settings',['theme'=>$theme,'default_currency'=>'IDR'])->assertSessionHasNoErrors();
            $this->get('/profile')->assertSee('data-theme="'.$theme.'"',false);
            $this->assertSame($theme,$user->fresh()->theme);
        }
        $this->post('/settings',['theme'=>'unknown','default_currency'=>'MYR'])->assertSessionHasErrors('theme');
        $this->post('/welcome/appearance',['theme'=>'unknown'])->assertSessionHasErrors('theme');
        $this->assertSame('IDR',$user->fresh()->default_currency);
        $this->assertSame('system',$other->fresh()->theme);
        $this->get('/settings')->assertOk();
        if(getenv('REPORT_TEST')){
            file_put_contents(base_path('settings.html'),$this->get('/settings')->getContent());
            file_put_contents(base_path('welcome.html'),$this->get('/welcome/appearance')->getContent());
        }
    }
}
