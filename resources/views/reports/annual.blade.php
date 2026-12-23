@include('reports.paper',['period'=>$year])
@php $rm=fn($n)=>'RM '.number_format((float)$n,2); @endphp
<h1>{{ __('Yearly financial report') }}</h1>
<p>{{ __('January – December') }} {{ $year }} &nbsp; • &nbsp; {{ __('All figures in MYR') }}</p>
<table class="metrics"><tr>
<td class="net">{{ __('Net spending') }}<b>{{ $rm($annual['net']) }}</b></td>
<td>{{ __('Recorded income') }}<b>{{ $rm($annual['income']) }}</b></td>
<td class="due">{{ __('Unpaid bills') }}<b>{{ $rm($annual['unpaid']) }}</b></td>
</tr></table>
<div class="note"><b>{{ __('Income less net spending') }} &nbsp; {{ $rm($annual['balance']) }}</b><br>
{{ __('Projected spending including all unpaid bills scheduled for :year is :amount.', ['year'=>$year,'amount'=>$rm($annual['forecast'])]) }}</div>
<h2>{{ __('Month by month') }}</h2>
@include('reports.totals',['web'=>false])
<p>{{ __('Net spending includes receipts and paid bills less refunds and received reimbursements. Balance is income less net spending. Each month uses its own exchange rate.') }}</p>
<style>.compact td,.compact th{padding:2pt 4pt;font-size:8pt}</style>
<div class="compact" style="page-break-before:always">
<h1>{{ __('Plans and spending') }}</h1>
<h2>{{ __('Yearly breakdown') }}</h2>
<table>
@foreach($labels as $key=>$label)
<tr><td>{{ __($label) }}</td><td class="right">{{ $rm($annual[$key]) }}</td></tr>
@endforeach
</table>
<h2>{{ __('Receipt budget by month') }}</h2>
<p>{{ __('Only receipts count toward the budget. A negative remainder means spending exceeded that month\'s target.') }}</p>
@include('reports.budgets',['web'=>false])
<h2>{{ __('Receipt spending by category') }}</h2>
@if($categories)
<table><thead><tr><th>{{ __('Category') }}</th><th>{{ __('Share of receipts') }}</th><th class="right">{{ __('Percentage') }}</th><th class="right">{{ __('Amount') }}</th></tr></thead><tbody>
@foreach($categories as $category=>$amount)
@php $pct=$annual['expense']>0 ? 100*$amount/$annual['expense'] : 0; @endphp
<tr><td>{{ $category }}</td><td><div class="track"><div class="fill" style="width:{{ $pct }}%"></div></div></td><td class="right">{{ number_format($pct,1) }}%</td><td class="right">{{ $rm($amount) }}</td></tr>
@endforeach
</tbody></table>
@else<p>{{ __('No receipt expenses recorded.') }}</p>@endif
</div></body></html>

