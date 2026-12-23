@extends('layout')
@php
$titles=['dashboard'=>'Overview','journal'=>'Journal','reports'=>'Spending report','bills'=>'Monthly bills','plan'=>'Monthly plan'];
@endphp
@section('title',__($titles[$page]))
@section('content')
@php
$rm=fn($v)=>'RM '.number_format((float)$v,2);
$money=fn($cur,$v)=>($cur==='MYR'?'RM ':'Rp ').number_format((float)$v,2);
@endphp
<div class="bar heading">
<div><small>{{ \App\Http\Middleware\Language::date($month,'F Y') }}</small><h1>{{ __($titles[$page]) }}</h1></div>
<div class="row">
<div class="picker"><a aria-label="{{ __('Previous month') }}" href="{{ route($page,['month'=>$month->subMonth()->format('Y-m')]) }}">‹</a>
<form action="{{ route($page) }}"><input type="month" name="month" aria-label="{{ __('Month') }}" value="{{ $ym }}" onchange="this.form.submit()"></form>
<a aria-label="{{ __('Next month') }}" href="{{ route($page,['month'=>$month->addMonth()->format('Y-m')]) }}">›</a></div>
@if($page==='reports')
<a class="btn light" href="{{ route('reports.year',['year'=>$month->year]) }}">{{ __('Yearly report') }}</a>
<a class="btn light" href="{{ route('reports.pdf',['month'=>$ym]) }}" title="{{ __('Download all amounts, including hidden values') }}">↓ {{ __('Download PDF') }}</a>
@endif
@if(in_array($page,['dashboard','journal']))
<a class="btn light" href="{{ route('receipts.import',['month'=>$ym]) }}">{{ __('Import CSV') }}</a>
@endif
<a class="btn" href="{{ route('entry.form',['month'=>$ym]) }}">＋ {{ __('Add entry') }}</a>
</div></div>
@if($page==='dashboard' || $page==='reports')
<section class="tiles">
<div class="tile hero">@include('amount',['label'=>'Net spending','id'=>'net','amount'=>$net])<span>{{ __('Includes paid bills and credits') }}</span><i class="sun"></i></div>
<div class="tile mint">@include('amount',['label'=>'Income','id'=>'income','amount'=>$sum['income']])<span>{{ __('Recorded this month') }}</span></div>
<div class="tile peach">@include('amount',['label'=>'Bills still due','id'=>'due','amount'=>$sum['unpaid']])<a href="{{ route('bills',['month'=>$ym]) }}">{{ __('Review bills') }} →</a></div>
</section>
<div class="split">
<section class="card"><div class="bar"><h2>{{ __('Daily expenses') }}</h2><b>{{ $rm($sum['expense']) }}</b></div>
@if(count($daily))
<div class="chart">
@for($i=1;$i<=$month->daysInMonth;$i++)
@php $v=$daily[sprintf('%02d',$i)]??0; @endphp
<div><span title="{{ $i }} · {{ $rm($v) }}" style="height:{{ max(1,round(100*$v/max($daily))) }}%;opacity:{{ $v?1:0.12 }}"></span><em>{{ $i%5===0||$i===1?$i:'' }}</em></div>
@endfor
</div>
@else
<div class="empty"><i class="sun"></i><p>{{ __('Add an expense to see your daily totals.') }}</p></div>
@endif
</section>
<section class="card"><div class="bar"><h2>{{ __('Budget') }}</h2><a href="{{ route('plan',['month'=>$ym]) }}">{{ __('Edit plan') }}</a></div>
@if($plan->budget_myr>0)
@php $remaining=bcsub($plan->budget_myr,$sum['expense'],2); @endphp
<h3>{{ $rm(ltrim($remaining,'-')) }}</h3>{{ $remaining < 0 ? __('over budget') : __('left for receipts') }}
<progress aria-label="{{ __('Receipt spending') }}" max="{{ $plan->budget_myr }}" value="{{ min($plan->budget_myr,$sum['expense']) }}"></progress>
<p>{{ $rm($sum['expense']) }} {{ __('spent on receipts out of') }} {{ $rm($plan->budget_myr) }}. {{ __('Monthly bills are excluded.') }}</p>
@else
<p>{{ __('Set a monthly budget for receipts. Monthly bills are excluded.') }}</p><a class="btn light" href="{{ route('plan',['month'=>$ym]) }}">{{ __('Set my target') }}</a>
@endif
</section></div>
@endif
@if($page==='dashboard'||$page==='journal')
<section class="card">
<div class="bar"><h2>{{ $page==='journal'?__('All entries'):__('Recent entries') }}</h2>
@if($page==='dashboard')<a href="{{ route('journal',['month'=>$ym]) }}">{{ __('See all') }} →</a>@else<input id="filter" type="search" placeholder="{{ __('Find a place or item') }}" aria-label="{{ __('Filter entries') }}">@endif</div>
@forelse(($page==='journal'?$entries:$entries->take(5))->groupBy(fn($e)=>$e->occurred_on->format('d')) as $day=>$group)
<div class="day"><div class="bar date">{{ \App\Http\Middleware\Language::date($group->first()->occurred_on,'D, j M') }} <span>{{ __('Day expenses') }} {{ $rm($daily[$day]??0) }}</span></div>
@foreach($group as $e)
<a class="receipt" href="{{ route('entry.form',['id'=>$e->id]) }}"><i class="badge {{ $e->type }}">{{ ['expense'=>'↗','income'=>'↙','refund'=>'↶','transfer'=>'⇄'][$e->type] }}</i>
<div><b>{{ $e->merchant }}</b>
@foreach($e->items as $item)
<span>{{ $item->description }} · {{ $item->category }} · {{ $money($e->currency,$item->amount) }} {{ $item->reimbursement?' · '.__('Claim').' '.__(ucfirst($item->reimbursement->status)):'' }}</span>
@endforeach
@if($e->notes)<span>{{ $e->notes }}</span>@endif</div>
<div class="amount"><b>{{ $money($e->currency,$totals[$e->id]) }}</b><span>{{ __(ucfirst($e->type)) }}</span></div></a>
@endforeach</div>
@empty
<p>{{ __('No entries for') }} {{ \App\Http\Middleware\Language::date($month,'F') }} {{ __('yet. Use “Add entry” to record your first receipt.') }}</p>
@endforelse
<p id="none" hidden>{{ __('No matching entries.') }}</p></section>
@elseif($page==='bills')
@include('bills.list')
@elseif($page==='plan')
<form class="card stack narrow" method="post" action="{{ route('plan.save') }}">@csrf<input type="hidden" name="month" value="{{ $ym }}">
<label>{{ __('Monthly receipt budget (MYR)') }}<input name="budget_myr" type="number" min="0" step=".01" value="{{ old('budget_myr',$plan->budget_myr) }}"></label>
<label>{{ __('Expected income (MYR)') }}<input name="planned_income_myr" type="number" min="0" step=".01" value="{{ old('planned_income_myr',$plan->planned_income_myr) }}"></label>
<label>{{ __('Rupiah per RM 1') }}<input name="idr_per_myr" type="number" step=".0001" min="1" required value="{{ old('idr_per_myr',$rate) }}"></label>
<p>{{ __('Changing the rate recalculates this month’s MYR totals. Original amounts stay in their own currencies.') }}</p><button>{{ __('Save plan') }}</button></form>
@else
<div class="split"><section class="card"><h2>{{ __('Expenses by category') }}</h2>
@forelse($categories as $name=>$value)
<div class="bar line"><b>{{ $name }}</b>{{ $rm($value) }}</div><progress max="{{ $sum['expense'] }}" value="{{ $value }}"></progress>
@empty<p>{{ __('No expenses yet.') }}</p>@endforelse</section>
<section class="card"><h2>{{ __('Monthly breakdown') }}</h2>
@foreach(['expense'=>'Daily expenses','paid'=>'Paid bills','refund'=>'Refunds','claimed'=>'Reimbursed','pending'=>'Pending claims','transfer'=>'Transfers (excluded)'] as $key=>$label)
<div class="bar line">{{ __($label) }}<b>{{ $rm($sum[$key]) }}</b></div>
@endforeach
<div class="bar line">{{ __('Income less net spending') }}<b>{{ $rm(bcsub($sum['income'],$net,2)) }}</b></div>
@if($plan->planned_income_myr!==null)<div class="bar line">{{ __('Planned income less projected spending') }}<b>{{ $rm(bcsub($plan->planned_income_myr,$forecast,2)) }}</b></div>@endif
</section></div>
@endif
<footer>{{ __('Monthly conversion') }} · RM 1 = Rp {{ (float)$rate }} · <a href="{{ route('plan',['month'=>$ym]) }}">{{ __('Change rate') }}</a></footer>
@endsection


