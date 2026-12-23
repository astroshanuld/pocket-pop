<?php
namespace App\Services;
use App\Models\User;
use Carbon\CarbonImmutable;

class Ledger
{
    // Keep currency amounts as decimal strings until presentation.
    public static function myr(string $amount,string $currency,string $rate): string
    {
        return $currency==='MYR' ? $amount : bcdiv(bcadd(bcdiv($amount,$rate,8),'0.005',8),'1',2);
    }

    public function year(User $user, int $year): array
    {
        $months = $annual = $categories = [];
        foreach (range(1,12) as $number) {
            $month = CarbonImmutable::create($year,$number,1,0);
            $data = $this->month($user,$month,false);
            $row = $data['sum'] + [
                'net'=>$data['net'], 'forecast'=>$data['forecast'],
                'balance'=>bcsub($data['sum']['income'],$data['net'],2),
                'budget'=>$data['plan']->budget_myr ?? '0',
                'expected'=>$data['plan']->planned_income_myr ?? '0',
            ];
            foreach ($row as $key=>$amount) {
                $annual[$key] = bcadd($annual[$key] ?? '0',$amount,2);
            }
            foreach ($data['categories'] as $category=>$amount) {
                $categories[$category] = bcadd($categories[$category] ?? '0',$amount,2);
            }
            $months[] = $row + ['date'=>$month,'rate'=>$data['rate']];
        }
        arsort($categories,SORT_NUMERIC);
        $labels = ['budget'=>'Monthly receipt budgets combined','expected'=>'Expected income','refund'=>'Refunds',
            'claimed'=>'Reimbursements received','pending'=>'Pending claims','transfer'=>'Transfers (excluded)',
            'forecast'=>'Projected spending'];
        return compact('months','annual','categories','year','labels');
    }

    public function month(User $user, CarbonImmutable $month, bool $saveBills=true): array
    {
        $date=$month->toDateString();
        $plan=$user->monthlyPlans()->firstOrNew(['month'=>$date],['idr_per_myr'=>'4000']);
        $rate=$plan->idr_per_myr;
        $templates=$user->recurringBills()->where('active',true)->whereDate('starts_on','<=',$date)
            ->where(fn($q)=>$q->whereNull('ends_on')->orWhereDate('ends_on','>=',$date))->get();
        $bills=$user->billOccurrences()->where('month',$date)->get();
        $known=$bills->keyBy('recurring_bill_id');
        foreach($templates as $template){
            if ($known->has($template->id)) continue;
            $key=['month'=>$date,'recurring_bill_id'=>$template->id];
            $values=[
                'due_on'=>$month->day(min($template->due_day,$month->daysInMonth)),
                'currency'=>$template->currency,'name'=>$template->name,'amount'=>$template->default_amount,
                'status'=>'unpaid',
            ];
            $bills->push($saveBills ? $user->billOccurrences()->firstOrCreate($key,$values)
                : $user->billOccurrences()->make($key+$values));
        }
        $bills=$bills->sortBy('due_on')->values();
        $entries=$user->transactions()->with('items.reimbursement')->where('occurred_on','>=',$date)->where('occurred_on','<',$month->addMonth()->toDateString())
            ->orderByDesc('occurred_on')->orderByDesc('id')->get();
        $sum=array_fill_keys(['expense','income','transfer','refund','paid','unpaid','claimed','pending'],'0.00');
        $daily=$categories=$totals=[];
        $native=['MYR'=>'0.00','IDR'=>'0.00'];
        foreach($entries as $entry){
            $day=$entry->occurred_on->format('d');
            $total='0.00';
            foreach($entry->items as $item){
                $total=bcadd($total,$item->amount,2);
                $value=self::myr($item->amount,$entry->currency,$rate);
                $sum[$entry->type]=bcadd($sum[$entry->type],$value,2);
                if($entry->type==='expense'){
                    $daily[$day]=bcadd($daily[$day]??'0',$value,2);
                    $categories[$item->category]=bcadd($categories[$item->category]??'0',$value,2);
                    if($claim=$item->reimbursement){
                        $key=$claim->status==='received'?'claimed':'pending';
                        if($claim->status!=='rejected') $sum[$key]=bcadd($sum[$key],$value,2);
                    }
                }
            }
            $totals[$entry->id]=$total;
        }
        foreach($bills as $b){
            if($b->status==='skipped') continue;
            $native[$b->currency]=bcadd($native[$b->currency],$b->amount,2);
            $sum[$b->status]=bcadd($sum[$b->status],self::myr($b->amount,$b->currency,$rate),2);
        }
        $net=bcsub(bcsub(bcadd($sum['expense'],$sum['paid'],2),$sum['refund'],2),$sum['claimed'],2);
        $forecast=bcadd($net,$sum['unpaid'],2);
        arsort($categories,SORT_NUMERIC);
        return compact('plan','rate','bills','entries','sum','daily','categories','totals','native','net','forecast','templates');
    }
}

