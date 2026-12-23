<?php
namespace Tests\Feature;
use App\Models\User;
use Illuminate\Foundation\Testing\{TestCase,RefreshDatabase};
use App\Services\Ledger;

class PlannerTest extends TestCase
{
    use RefreshDatabase;

    private function member(string $name='jay'): User
    {
        return User::create(['name'=>$name,'email'=>$name.'@example.org','password'=>'example password']);
    }

    public function test_authentication_and_views(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/login?join=1')->assertOk();
        $this->actingAs($this->member());
        foreach(['/','/journal','/reports','/plan','/entry','/bills'] as $url) $this->get($url)->assertOk();
    }

    public function test_receipt_and_ownership(): void
    {
        $user=$this->member();
        $payload=['occurred_on'=>'2026-01-31','merchant'=>'Cafe','type'=>'expense','currency'=>'MYR',
            'items'=>[['description'=>'Tea','category'=>'Food','amount'=>'3.25'],
                      ['description'=>'Bun','category'=>'Food','amount'=>'6.00','claim'=>'pending']]];
        $this->actingAs($user)->post('/entry',$payload)->assertSessionHasNoErrors();
        $id=$user->transactions()->sole()->id;
        $this->get('/journal?month=2026-01')->assertSee('RM 9.25');
        $this->get('/entry/'.$id)->assertSee('Tea');
        $this->post('/logout');
        $this->actingAs($this->member('sam'))->delete('/entry/'.$id)->assertNotFound();
        $this->post('/entry/'.$id,$payload)->assertNotFound();
        $this->assertDatabaseCount('transaction_items',2);
    }

    public function test_receipt_budget_excludes_unpaid_and_paid_bills(): void
    {
        $user=$this->member();
        $this->actingAs($user)->post('/plan',['month'=>'2026-02','budget_myr'=>'2000','idr_per_myr'=>'4000'])->assertSessionHasNoErrors();
        $this->post('/entry',['occurred_on'=>'2026-02-03','merchant'=>'Market','type'=>'expense','currency'=>'MYR',
            'items'=>[['description'=>'Food','category'=>'Groceries','amount'=>'500']]])->assertSessionHasNoErrors();
        $this->post('/bills',['month'=>'2026-02','name'=>'Rent','currency'=>'MYR','default_amount'=>'500','due_day'=>5])->assertSessionHasNoErrors();
        $this->get('/?month=2026-02')->assertOk()->assertSee('Finance Planner')->assertDontSee('Pocket Pop')
            ->assertSee('RM 1,500.00')->assertSee('RM 500.00 spent on receipts out of RM 2,000.00')
            ->assertSee('max="2000.00" value="500.00"',false);
        $this->post('/bills/'.$user->billOccurrences()->sole()->id,['status'=>'paid','amount'=>'500'])->assertSessionHasNoErrors();
        foreach (['/','/reports'] as $path) {
            $this->get($path.'?month=2026-02')->assertOk()->assertSee('RM 1,500.00')->assertSee('RM 1,000.00');
        }
    }

    public function test_summary_amounts_start_hidden(): void
    {
        $this->actingAs($this->member());
        foreach (['/', '/reports'] as $path) {
            $response = $this->get($path)->assertOk();
            foreach (['net'=>'Net spending', 'income'=>'Income', 'due'=>'Bills still due'] as $id=>$label) {
                $response->assertSee('aria-controls="amount-'.$id.'"', false)
                    ->assertSee('aria-expanded="false" aria-label="Show '.$label.'"', false)
                    ->assertSee('id="amount-'.$id.'" data-amount="RM 0.00" aria-live="polite">RM ••••</strong>', false);
            }
        }
    }
    public function test_billing_and_conversion(): void
    {
        $this->assertSame('44.15',Ledger::myr('176590','IDR','4000'));
        $user=$this->member();
        $this->actingAs($user)->post('/bills',['month'=>'2026-02','name'=>'Subscription','currency'=>'IDR','default_amount'=>176590,'due_day'=>31])->assertSessionHasNoErrors();
        $this->get('/bills?month=2026-02')->assertSee('28 Feb');
        $this->get('/bills?month=2026-02')->assertOk();
        $bill=$user->billOccurrences()->sole();
        $this->post('/bills/'.$bill->id,['status'=>'paid','amount'=>176590])->assertSessionHasNoErrors();
        $this->get('/?month=2026-02')->assertSee('RM 44.15');
    }
}
