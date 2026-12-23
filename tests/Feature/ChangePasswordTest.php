<?php
namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\{TestCase,RefreshDatabase};
use Illuminate\Support\Facades\Hash;

class ChangePasswordTest extends TestCase
{
    use RefreshDatabase;

    private function member(): User
    {
        return User::create(['name'=>'Alex','email'=>'alex@example.org','password'=>'OldPass1!']);
    }

    private function values(string $new='NewPass2!'): array
    {
        return ['current_password'=>'OldPass1!', 'password'=>$new, 'password_confirmation'=>$new];
    }

    public function test_password_change_and_login(): void
    {
        $this->get('/password')->assertRedirect('/login');
        $this->post('/password',$this->values())->assertRedirect('/login');
        $user = $this->member();
        $view = $this->actingAs($user)->get('/password')->assertOk()->assertSee('Confirm new password');
        if (getenv('REPORT_TEST')) file_put_contents(base_path('password.html'),$view->getContent());
        $this->assertSame(2, substr_count($view->getContent(),'href="'.route('password').'"'));
        $this->post('/password',$this->values())->assertRedirect('/profile')->assertSessionHasNoErrors();
        $this->get('/profile')->assertOk()->assertSee('Password changed.');
        $this->assertAuthenticatedAs($user);
        $this->assertTrue(Hash::check('NewPass2!', $user->fresh()->password));
        $this->post('/logout');
        $this->post('/login',['email'=>$user->email,'password'=>'OldPass1!'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/login',['email'=>$user->email,'password'=>'NewPass2!'])->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_changes_do_not_replace_password(): void
    {
        $user = $this->member();
        $original = $user->password;
        $this->actingAs($user);
        $this->post('/password',['current_password'=>'incorrect']+$this->values())->assertSessionHasErrors('current_password');
        $this->post('/password',['password_confirmation'=>'wrong']+$this->values())->assertSessionHasErrors('password');
        foreach (['OldPass1!','Short1!','noUpper1','lowercase1!'] as $weak) {
            $this->post('/password',$this->values($weak))->assertSessionHasErrors('password');
        }
        $this->assertSame($original,$user->fresh()->password);
    }

    public function test_previously_tracked_session_is_rejected_after_password_changes_elsewhere(): void
    {
        $user=$this->member();
        $this->actingAs($user)->get('/profile')->assertOk();
        $user->update(['password'=>'NewPass2!']);
        $this->get('/profile')->assertRedirect('/login');
        $this->assertGuest();
    }
}
