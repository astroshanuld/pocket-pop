<?php
namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\{TestCase,RefreshDatabase};
use Illuminate\Http\UploadedFile;

class ReceiptImportTest extends TestCase
{
    use RefreshDatabase;

    private function member(string $name='lee'): User
    {
        return User::create(['name'=>$name,'email'=>$name.'@example.org','password'=>'example password']);
    }

    private function preview(string $text)
    {
        return $this->from('/receipts/import')->post('/receipts/import', [
            'csv'=>UploadedFile::fake()->createWithContent('test.csv',$text),
        ]);
    }

    public function test_template_preview_confirm_and_repeat(): void
    {
        $this->get('/receipts/import')->assertRedirect('/login');
        $user=$this->member();
        $this->actingAs($user)->get('/receipts/import?month=2026-02')->assertOk()->assertSee('Download CSV template');
        $csv=file_get_contents(public_path('receipt-template.csv'));
        $preview=$this->preview("\xEF\xBB\xBF".$csv)->assertOk()->assertSee('2 to import')->assertSee('MYR 14.50')->assertSee('IDR 25,000.00');
        $this->assertDatabaseCount('transactions',0);
        $token=$preview->viewData('token');
        $this->post('/receipts/import/confirm',['token'=>$token])->assertRedirect('/journal?month=2026-02');
        $this->assertDatabaseCount('transactions',2);
        $this->assertDatabaseCount('transaction_items',3);
        $this->get('/journal?month=2026-02')->assertSee('Cafe, Central')->assertSee('RM 14.50');
        $this->post('/receipts/import/confirm',['token'=>$token])->assertSessionHasErrors('csv');
        $this->preview($csv)->assertOk()->assertSee('All receipts already exist');
        $this->assertDatabaseCount('transactions',2);
        $this->post('/logout');
        $this->actingAs($this->member('ann'));
        $this->preview($csv)->assertOk()->assertSee('2 to import');
    }

    public function test_invalid_rows_block_the_whole_batch(): void
    {
        $this->actingAs($this->member());
        $base="receipt_id,date,merchant,description,category,amount,currency\nA,2026-02-03,Shop,Tea,Food,3.50,MYR\n";
        foreach (['A,2026-02-04,Shop,Toast,Food,5,MYR','B,2026-02-30,Shop,Tea,Food,3,MYR',
            'B,2026-02-04,Shop,Tea,Food,-1,MYR','wrong,columns'] as $bad) {
            $this->preview($base.$bad)->assertSessionHasErrors('csv');
            $this->assertStringContainsString('Row 3',session('errors')->first('csv'));
        }
        $this->assertDatabaseCount('transactions',0);
    }

    public function test_preview_is_bound_to_its_owner(): void
    {
        $this->actingAs($this->member());
        $preview=$this->preview("date,merchant,description,category,amount,currency\n2026-03-04,Market,Milk,Food,7.20,myr")->assertOk();
        // Simulate a different authenticated session while retaining the pending preview.
        session()->forget('password_hash_web');
        $this->actingAs($this->member('emma'))->post('/receipts/import/confirm',['token'=>$preview->viewData('token')])->assertSessionHasErrors('csv');
        $this->assertDatabaseCount('transactions',0);
    }
}
