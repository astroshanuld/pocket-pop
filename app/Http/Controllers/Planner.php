<?php
namespace App\Http\Controllers;
use App\Services\Ledger;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Planner
{
    private const MONEY='required|numeric|decimal:0,2|min:0.01|max:9999999999';
    private function period(Request $r): CarbonImmutable
    {
        $r->validate(['month'=>'sometimes|required|date_format:Y-m|regex:/^[1-9][0-9]{3}-[0-9]{2}$/']);
        return CarbonImmutable::parse($r->input('month',now()->format('Y-m')).'-01');
    }

    public function index(Request $r,Ledger $ledger,string $page='dashboard')
    {
        $month=$this->period($r);
        return view('home', ['ym' => $month->format('Y-m')] + compact('page','month')+$ledger->month($r->user(),$month));
    }

    public function pdf(Request $r, Ledger $ledger)
    {
        $month = $this->period($r);
        return $this->download('reports.month',$month->format('Y-m'),compact('month')+$ledger->month($r->user(),$month));
    }

    private function annualData(Request $r, Ledger $ledger): array
    {
        $r->validate(['year'=>'sometimes|required|integer|between:1000,9998']);
        return $ledger->year($r->user(),(int)$r->input('year',now()->year));
    }

    public function year(Request $r, Ledger $ledger)
    {
        return view('reports.year',['page'=>'reports']+$this->annualData($r,$ledger));
    }

    public function yearPdf(Request $r, Ledger $ledger)
    {
        $data=$this->annualData($r,$ledger);
        return $this->download('reports.annual',(string)$data['year'],$data);
    }

    private function download(string $template, string $period, array $data)
    {
        $logo = 'data:image/svg+xml;base64,'.base64_encode(file_get_contents(public_path('favicon.svg')));
        $useCjk = app()->getLocale() === 'zh_CN';
        $html = view($template, compact('logo','useCjk') + $data)->render();
        if (!$useCjk && preg_match('/\p{Han}/u', strip_tags($html))) {
            $useCjk = true;
            $html = view($template, compact('logo','useCjk') + $data)->render();
        }
        $pdf = new \Dompdf\Dompdf(['fontDir'=>resource_path('fonts'),'fontCache'=>storage_path('framework/cache'),'isFontSubsettingEnabled'=>true,'isRemoteEnabled'=>false, 'isPhpEnabled'=>false, 'isJavascriptEnabled'=>false]);
        $pdf->setPaper('A4');
        $pdf->loadHtml($html, 'UTF-8');
        $pdf->render();
        $font = $pdf->getFontMetrics()->getFont($useCjk ? 'PlannerSC' : 'DejaVu Sans', 'normal');
        $pdf->getCanvas()->page_text(493, 802, __('Page {PAGE_NUM} of {PAGE_COUNT}'), $font, 8, [0.36,0.32,0.48]);
        return response($pdf->output(), 200, [
            'Content-Type'=>'application/pdf',
            'Content-Disposition'=>'attachment; filename="Finance-Planner-'.$period.'.pdf"',
            'Cache-Control'=>'private, no-store',
        ]);
    }

    public function form(Request $r,?string $id=null)
    {
        $month=$this->period($r);
        $entry=$id?$r->user()->transactions()->with('items.reimbursement')->findOrFail($id):null;
        if($entry) $month=CarbonImmutable::instance($entry->occurred_on)->startOfMonth();
        $merchants=$r->user()->transactions()->distinct()->orderBy('merchant')->pluck('merchant');
        return view('transactions.form', ['ym' => $month->format('Y-m')] + compact('entry','month','merchants'));
    }

    public function save(Request $r,?string $id=null)
    {
        $data=$r->validate([
            'occurred_on'=>'required|date_format:Y-m-d|after_or_equal:1000-01-01',
            'merchant'=>'required|string|max:160','type'=>'required|in:expense,income,refund,transfer',
            'currency'=>'required|in:MYR,IDR','notes'=>'nullable|string|max:2000',
            'items'=>'required|array|min:1|max:100','items.*.description'=>'required|string|max:200',
            'items.*.category'=>'required|string|max:60','items.*.amount'=>self::MONEY,
            'items.*.claim'=>'nullable|in:pending,received,rejected','items.*.received_on'=>'nullable|date_format:Y-m-d'
        ]);
        DB::transaction(function() use($r,$id,$data){
            $query=$r->user()->transactions();
            $entry=$id?$query->lockForUpdate()->findOrFail($id):$query->make();
            $items=$data['items'];
            unset($data['items']);
            $entry->fill($data)->save();
            $entry->items()->delete();
            foreach($items as $row){
                $item=$entry->items()->create(array_intersect_key($row,array_flip(['category','description','amount'])));
                if($entry->type==='expense' && !empty($row['claim'])){
                    $paid=$row['claim']==='received';
                    $item->reimbursement()->create(['status'=>$row['claim'],'expected_amount'=>$row['amount'],
                        'received_amount'=>$paid?$row['amount']:0,'received_on'=>$paid?($row['received_on']??today()->toDateString()):null]);
                }
            }
        });
        return redirect()->route('journal',['month'=>substr($data['occurred_on'],0,7)])->with('ok',__('Entry saved.'));
    }

    public function remove(Request $r,string $id)
    {
        $entry=$r->user()->transactions()->findOrFail($id);
        $entry->delete();
        return redirect()->route('journal',['month'=>$entry->occurred_on->format('Y-m')])->with('ok',__('Entry deleted.'));
    }

    public function plan(Request $r)
    {
        $month=$this->period($r);
        $data=$r->validate(['idr_per_myr'=>'required|numeric|decimal:0,4|min:1|max:99999999',
            'budget_myr'=>'nullable|numeric|decimal:0,2|min:0|max:9999999999',
            'planned_income_myr'=>'nullable|numeric|decimal:0,2|min:0|max:9999999999']);
        $r->user()->monthlyPlans()->updateOrCreate(['month'=>$month->toDateString()],$data);
        return redirect()->route('dashboard',['month'=>$month->format('Y-m')])->with('ok',__('Monthly plan saved.'));
    }

    public function bill(Request $r)
    {
        $month=$this->period($r);
        $data=$r->validate(['name'=>'required|string|max:160','currency'=>'required|in:MYR,IDR',
            'default_amount'=>self::MONEY,'due_day'=>'required|integer|between:1,31']);
        $r->user()->recurringBills()->create($data+['starts_on'=>$month->toDateString()]);
        return back()->with('ok',__('Recurring bill added.'));
    }

    public function settle(Request $r,string $id)
    {
        $data=$r->validate(['amount'=>self::MONEY,'status'=>'required|in:paid,unpaid,skipped','paid_on'=>'nullable|date_format:Y-m-d']);
        $bill=$r->user()->billOccurrences()->findOrFail($id);
        $data['paid_on']=$data['status']==='paid'?($data['paid_on']??today()->toDateString()):null;
        $bill->update($data);
        return back()->with('ok',__('Bill updated.'));
    }

    public function stop(Request $r,string $id)
    {
        $month=$this->period($r);
        DB::transaction(function() use($r,$id,$month){
            $bill=$r->user()->recurringBills()->lockForUpdate()->findOrFail($id);
            $bill->update(['ends_on'=>$month->toDateString()]);
            $bill->occurrences()->where('month','>',$month->toDateString())->where('status','unpaid')->delete();
        });
        return back()->with('ok',__('Future unpaid bills stopped.'));
    }
}



