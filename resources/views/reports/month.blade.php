@include('reports.paper',['period'=>\App\Http\Middleware\Language::date($month,'F Y')])
@php
    $fmt = fn($n)=>number_format((float)$n,2);
    $rm = fn($n)=>'RM '.$fmt($n);
    $convert = fn($n,$c)=>\App\Services\Ledger::myr($n,$c,$rate);
    $remaining = bcsub($plan->budget_myr ?? '0',$sum['expense'],2);
    $balance = bcsub($sum['income'],$net,2);
@endphp
<h1>{{ __('Monthly financial report') }}</h1>
<p>{{ app()->getLocale()==='zh_CN' ? $month->format('Y年n月1日').'–'.$month->endOfMonth()->format('j日') : $month->format('j').'–'.\App\Http\Middleware\Language::date($month->endOfMonth(),'j F Y') }} &nbsp; • &nbsp; {{ $entries->count() }} {{ $entries->count() === 1 ? __('journal entry') : __('journal entries') }}</p>
<table class="metrics"><tr>
<td class="net">{{ __('Net spending') }}<b>{{ $rm($net) }}</b></td>
<td>{{ __('Income') }}<b>{{ $rm($sum['income']) }}</b></td>
<td class="due">{{ __('Bills still due') }}<b>{{ $rm($sum['unpaid']) }}</b></td>
</tr></table>
<div class="note">
<b>{{ $balance < 0 ? __('Spending exceeded recorded income by') : __('Income left after spending') }} {{ $rm(ltrim($balance,'-')) }}.</b>
{{ __('Including unpaid bills, spending would be') }} {{ $rm($forecast) }}.
</div>
<h2>{{ __('How spending adds up') }}</h2>
<table>
@foreach(['expense'=>'Receipt expenses','paid'=>'Plus paid bills','refund'=>'Less refunds','claimed'=>'Less reimbursements received'] as $key=>$label)
<tr><td>{{ __($label) }}</td><td class="right">{{ $rm($sum[$key]) }}</td></tr>
@endforeach
<tr><th>{{ __('Net spending') }}</th><th class="right">{{ $rm($net) }}</th></tr>
</table>
<p>{{ __('Transfers (:transfer) do not count as spending. Pending claims (:pending) reduce spending only when received.', ['transfer'=>$rm($sum['transfer']),'pending'=>$rm($sum['pending'])]) }}</p>
<h2>{{ __('Monthly plan') }}</h2>
<table>
<tr><td>{{ __('Receipt budget') }}</td><td class="right">{{ $plan->budget_myr > 0 ? $rm($plan->budget_myr) : __('Not set') }}</td></tr>
@if($plan->budget_myr > 0)
<tr><td>{{ $remaining < 0 ? __('Over budget') : __('Remaining for receipts') }}</td><td class="right"><b>{{ $rm(ltrim($remaining,'-')) }}</b></td></tr>
@endif
<tr><td>{{ __('Expected income') }}</td><td class="right">{{ $plan->planned_income_myr === null ? __('Not set') : $rm($plan->planned_income_myr) }}</td></tr>
@if($plan->planned_income_myr !== null)
<tr><td>{{ __('Expected income less projected spending') }}</td><td class="right">{{ $rm(bcsub($plan->planned_income_myr,$forecast,2)) }}</td></tr>
@endif
</table>
<p>{{ __('Only receipt expenses use the budget. The monthly conversion rate is RM 1 = Rp') }} {{ rtrim(rtrim(number_format((float)$rate,4), '0'),'.') }}. {{ __('Each converted item is rounded to the nearest sen.') }}</p>
<h2>{{ __('Receipt spending by category') }}</h2>
@if(count($categories))
<table><thead><tr><th style="width:37%">{{ __('Category') }}</th><th style="width:26%">{{ __('Share of receipts') }}</th><th class="right" style="width:11%">%</th><th class="right">{{ __('Amount') }}</th></tr></thead><tbody>
@foreach($categories as $name=>$value)
@php $share=$sum['expense']>0 ? 100*$value/$sum['expense'] : 0; @endphp
<tr><td>{{ $name }}</td><td><div class="track"><div class="fill" style="width:{{ $share }}%"></div></div></td><td class="right">{{ number_format($share,1) }}%</td><td class="right">{{ $rm($value) }}</td></tr>
@endforeach
</tbody></table>
@else<p>{{ __('No receipt expenses recorded.') }}</p>@endif
<h2>{{ __('Monthly bills') }}</h2>
@if($bills->count())
<table><thead><tr><th style="width:13%">{{ __('Due') }}</th><th style="width:29%">{{ __('Bill') }}</th><th style="width:18%">{{ __('Status') }}</th><th class="right" style="width:21%">{{ __('Original') }}</th><th class="right">MYR</th></tr></thead><tbody>
@foreach($bills as $bill)
<tr><td>{{ \App\Http\Middleware\Language::date($bill->due_on,'j M') }}</td><td>{{ $bill->name }}</td><td>{{ __(ucfirst($bill->status)) }}@if($bill->paid_on && $bill->status==='paid')<br><small>{{ \App\Http\Middleware\Language::date($bill->paid_on,'j M Y') }}</small>@endif</td><td class="right">{{ $bill->currency }} {{ $fmt($bill->amount) }}</td><td class="right">{{ $fmt($convert($bill->amount,$bill->currency)) }}</td></tr>
@endforeach
</tbody></table>
<p>{{ __('Bills appear in their scheduled month. Skipped bills are excluded from all totals.') }}</p>
@else<p>{{ __('No bills scheduled for this month.') }}</p>@endif
<h2>{{ __('Itemized journal') }}</h2>
@if($entries->count())
<table class="journal"><thead><tr><th style="width:15%">{{ __('Date / type') }}</th><th style="width:22%">{{ __('Merchant') }}</th><th style="width:28%">{{ __('Item / category') }}</th><th class="right" style="width:19%">{{ __('Original') }}</th><th class="right">MYR</th></tr></thead><tbody>
@foreach($entries->sortBy('occurred_on') as $entry)
@foreach($entry->items as $item)
<tr>
<td>{{ \App\Http\Middleware\Language::date($entry->occurred_on,'j M') }}<br><small>{{ __(ucfirst($entry->type)) }}</small></td>
<td><b>{{ $entry->merchant }}</b><br><small>#{{ $entry->id }}</small></td>
<td>{{ $item->description }}<br><small>{{ $item->category }}</small>
@if($item->reimbursement)
<br><b>{{ __('Claim') }} {{ __(ucfirst($item->reimbursement->status)) }}</b>
@if($item->reimbursement->received_on)<br>{{ \App\Http\Middleware\Language::date($item->reimbursement->received_on,'j M Y') }}@endif
@endif
</td>
<td class="right">{{ $entry->currency }} {{ $fmt($item->amount) }}</td><td class="right">{{ $fmt($convert($item->amount,$entry->currency)) }}</td>
</tr>
@endforeach
@if($entry->items->count()>1)
<tr><td colspan="3"><b>{{ __('Entry') }} #{{ $entry->id }} {{ __('total') }}</b></td><td class="right"><b>{{ $entry->currency }} {{ $fmt($totals[$entry->id]) }}</b></td><td class="right">{{ $fmt($entry->items->reduce(fn($total,$line)=>bcadd($total,$convert($line->amount,$entry->currency),2),'0')) }}</td></tr>
@endif
@foreach(mb_str_split((string)$entry->notes,400) as $note)
<tr><td colspan="5" class="small">#{{ $entry->id }} · {{ $note }}</td></tr>
@endforeach
@endforeach
</tbody></table>
@else<p>{{ __('No journal entries recorded for this month.') }}</p>@endif
</body></html>



