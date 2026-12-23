<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\{TestCase, RefreshDatabase};

class ReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_monthly_pdf_and_branding(): void
    {
        $this->withoutExceptionHandling();
        $user=User::create(['name'=>'Example','email'=>'test@example.org','password'=>'example password']);
        $this->actingAs($user);
        $user->monthlyPlans()->create(['month'=>'2026-02-01','budget_myr'=>2000,'planned_income_myr'=>4200,'idr_per_myr'=>4000]);
        foreach (['paid','unpaid','skipped'] as $i=>$status) {
            $user->recurringBills()->create(['name'=>['Rent','Music subscription','Gym'][$i],'due_day'=>5+$i,'currency'=>$i===1?'IDR':'MYR','starts_on'=>'2026-02-01','default_amount'=>[850,76590,49][$i]]);
        }
        $this->get('/reports?month=2026-02')->assertOk()->assertSee('Download PDF')->assertSee('favicon.svg')
            ->assertSee('Copyright ©'.now()->year.'. Haztech. All rights reserved');
        foreach($user->billOccurrences()->get() as $bill) {
            if ($bill->name==='Rent') $bill->update(['status'=>'paid','paid_on'=>'2026-02-04']);
            if ($bill->name==='Gym') $bill->update(['status'=>'skipped']);
        }
        foreach(['income','refund','transfer',...array_fill(0,16,'expense')] as $i=>$type) {
            $entry=$user->transactions()->create(['occurred_on'=>'2026-02-'.sprintf('%02d',$i+1),'type'=>$type,'currency'=>'MYR',
                'merchant'=>['Example employer','Bookshop','Savings','Corner Market','City Transport','Garden Café'][$i] ?? 'Market Street',
                'notes'=>$i===3?'Weekly shopping':null]);
            $item=$entry->items()->create(['description'=>['Monthly salary','Returned book','Savings deposit','Fresh fruit','Train ticket','Lunch'][$i] ?? 'Purchase '.($i+1),
                'category'=>['Salary','Books','Savings','Groceries','Transport','Food'][$i] ?? ['Food','Groceries','Household','Transport'][$i%4],
                'amount'=>[4100,15,500][$i] ?? $i*3.45]);
            if ($i===3) $entry->items()->create(['description'=>'Rice','category'=>'Groceries','amount'=>12.30]);
            if ($i===4) $item->reimbursement()->create(['status'=>'pending','expected_amount'=>$item->amount,'received_amount'=>0]);
        }
        $response=$this->get('/reports/pdf?month=2026-02')->assertOk()->assertDownload('Finance-Planner-2026-02.pdf')->assertHeader('Content-Type','application/pdf');
        $this->assertStringStartsWith('%PDF-', $response->getContent());
        if (getenv('REPORT_TEST')) file_put_contents(base_path('preview.pdf'), $response->getContent());
        $this->get('/reports/pdf?month=2026-03')->assertOk()->assertDownload('Finance-Planner-2026-03.pdf');
    }

    public function test_report_access_and_month_validation(): void
    {
        $this->get('/reports/pdf?month=2026-02')->assertRedirect('/login');
        $user=User::create(['name'=>'Sample','email'=>'sample@example.org','password'=>'example password']);
        $this->actingAs($user)->get('/reports/pdf?month=2026-13')->assertSessionHasErrors('month');
    }
}
