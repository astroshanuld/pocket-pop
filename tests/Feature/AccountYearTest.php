<?php
namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\{TestCase,RefreshDatabase};

class AccountYearTest extends TestCase
{
    use RefreshDatabase;

    private function member($name='kim'): User
    {
        return User::create(['name'=>$name,'email'=>$name.'@example.org','password'=>'sample password']);
    }

    public function test_profile_and_sign_in(): void
    {
        $this->get('/profile')->assertRedirect('/login');
        $user=$this->member();
        $other=$this->member('other');
        $other->update(['username'=>'reserved']);
        $this->actingAs($user)->get('/profile')->assertOk()->assertSee('kim@example.org')->assertSee('Sign out');
        $values=['name'=>'Kay','email'=>'kay@example.org','username'=>'Kay.12'];
        $this->post('/profile',$values)->assertSessionHasErrors('current_password');
        $values['current_password']='sample password';
        $this->post('/profile',['username'=>'RESERVED']+$values)->assertSessionHasErrors('username');
        $this->post('/profile',['email'=>$other->email]+$values)->assertSessionHasErrors('email');
        $this->post('/profile',$values)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('users',['id'=>$user->id,'name'=>'Kay','username'=>'kay.12','email'=>'kay@example.org']);
        foreach (['KAY.12','kay@example.org'] as $login) {
            $this->post('/logout');
            $this->post('/login',['email'=>$login,'password'=>'sample password'])->assertRedirect('/');
            $this->assertAuthenticatedAs($user);
        }
    }

    public function test_currency_is_personal_and_preserves_existing_values(): void
    {
        $user=$this->member();
        $this->actingAs($user)->get('/settings')->assertOk();
        $this->post('/settings',['default_currency'=>'EUR'])->assertSessionHasErrors('default_currency');
        $this->post('/settings',['default_currency'=>'IDR'])->assertSessionHasNoErrors();
        $this->get('/entry')->assertOk()->assertSee('selected>IDR',false);
        $this->get('/bills')->assertOk()->assertSee('selected>IDR',false);
        $entry=$user->transactions()->create(['occurred_on'=>'2026-01-10','merchant'=>'Shop','type'=>'expense','currency'=>'MYR']);
        $this->get('/entry/'.$entry->id)->assertOk()->assertDontSee('selected>IDR',false);
        $this->post('/logout');
        $this->actingAs($this->member('other'))->get('/entry')->assertOk()->assertDontSee('selected>IDR',false);
    }

    public function test_annual_report_is_scoped_and_does_not_create_future_bills(): void
    {
        $this->get('/reports/year/pdf?year=2026')->assertRedirect('/login');
        $user=$this->member();
        $other=$this->member('other');
        $this->actingAs($user)->get('/reports/year?year=bad')->assertSessionHasErrors('year');
        foreach(range(1,12) as $i){
            $date=sprintf('2026-%02d-01',$i);
            $user->monthlyPlans()->create(['month'=>$date,'budget_myr'=>2000,'planned_income_myr'=>4200,'idr_per_myr'=>$i===1?4000:5000]);
            foreach(['income','expense'] as $type){
                $entry=$user->transactions()->create(['occurred_on'=>$date,'merchant'=>'Sample','type'=>$type,'currency'=>$type==='income'?'MYR':'IDR']);
                $entry->items()->create(['description'=>'Example','category'=>['Food','Groceries','Transport','Household'][$i%4],'amount'=>$type==='income'?4100:4000000]);
            }
        }
        foreach([[$other,'2026-01-01'],[$user,'2025-12-31']] as [$owner,$date]){
            $owner->transactions()->create(['occurred_on'=>$date,'merchant'=>'Other','type'=>'expense','currency'=>'MYR'])
                ->items()->create(['description'=>'Other','category'=>'Excluded purchase','amount'=>999]);
        }
        $user->recurringBills()->create(['name'=>'Rent','due_day'=>1,'currency'=>'MYR','starts_on'=>'2026-01-01','default_amount'=>850]);
        $this->get('/reports/year?year=2026')->assertOk()->assertSee('Download yearly PDF')->assertDontSee('Excluded purchase')
            ->assertViewHas('annual',fn($a)=>$a['expense']==='9800.00' && $a['income']==='49200.00' && $a['unpaid']==='10200.00');
        $pdf=$this->get('/reports/year/pdf?year=2026')->assertOk()->assertDownload('Finance-Planner-2026.pdf');
        $this->assertStringStartsWith('%PDF-', $pdf->getContent());
        if(getenv('REPORT_TEST')) file_put_contents(base_path('annual.pdf'),$pdf->getContent());
        $this->assertDatabaseCount('bill_occurrences',0);
    }
}
