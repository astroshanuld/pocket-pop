<?php
namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\{TestCase,RefreshDatabase};

class LanguageTest extends TestCase
{
    use RefreshDatabase;

    public function test_languages_are_independent(): void
    {
        $user=User::create(['name'=>'Alex','email'=>'alex@example.org','password'=>'Example123!']);
        $this->actingAs($user)->get('/settings')->assertOk()->assertSee('Interface language')->assertSee('PDF report language');
        $this->assertSame('en',$user->fresh()->report_locale);
        $this->post('/settings',['default_currency'=>'MYR','ui_locale'=>'fr','report_locale'=>'xx'])->assertSessionHasErrors(['ui_locale','report_locale']);
        $entry=$user->transactions()->create(['merchant'=>'Cafe Central','type'=>'expense','currency'=>'MYR','occurred_on'=>'2026-02-03']);
        $entry->items()->create(['description'=>'Coffee','category'=>'Food','amount'=>'8.50']);
        foreach(['id'=>'Pengaturan','ms'=>'Tetapan','zh_CN'=>'设置','en'=>'Settings'] as $lang=>$label){
            $pdfLang=['id'=>'zh_CN','ms'=>'id','zh_CN'=>'ms','en'=>'en'][$lang];
            $this->post('/settings',['default_currency'=>'IDR','ui_locale'=>$lang,'report_locale'=>$pdfLang])->assertSessionHasNoErrors();
            $this->assertSame($pdfLang,$user->fresh()->report_locale);
            foreach(['/settings','/','/bills','/plan','/profile','/entry','/journal','/reports','/reports/year','/receipts/import','/password','/guides'] as $path){
                $page=$this->get($path)->assertOk()->assertSee($label);
                $this->assertSame($lang,app()->getLocale());
                if(getenv('LANG_SAMPLE')) file_put_contents(base_path($lang.'-'.str_replace('/','_',$path).'.html'),$page->getContent());
            }
            foreach(['month'=>'/reports/pdf?month=2026-02','year'=>'/reports/year/pdf?year=2026'] as $type=>$url){
                $pdf=$this->get($url)->assertOk()->assertHeader('Content-Type','application/pdf');
                $this->assertSame($pdfLang,app()->getLocale());
                if(getenv('LANG_SAMPLE')) file_put_contents(base_path($pdfLang.'-'.$type.'.pdf'),$pdf->getContent());
            }
        }
    }
}