@extends('layout')
@section('title',__('Yearly report'))
@section('content')
@php
$rm=fn($value)=>'RM '.number_format((float)$value,2);
$monthly=$year.'-'.now()->format('m');
@endphp
<div class="bar heading">
    <div><small>{{ __('January – December') }} {{ $year }}</small><h1>{{ __('Yearly report') }}</h1></div>
    <div class="row">
        <div class="picker">
            @if($year>1000)<a href="{{ route('reports.year',['year'=>$year-1]) }}" aria-label="{{ __('Previous year') }}">‹</a>@endif
            <form class="row" action="{{ route('reports.year') }}">
                <input aria-label="{{ __('Report year') }}" name="year" type="number" min="1000" max="9998" required value="{{ $year }}" style="width:74px">
                <button class="plain">{{ __('Go') }}</button>
            </form>
            @if($year<9998)<a href="{{ route('reports.year',['year'=>$year+1]) }}" aria-label="{{ __('Next year') }}">›</a>@endif
        </div>
        <a class="btn light" href="{{ route('reports',['month'=>$monthly]) }}">{{ __('Monthly report') }}</a>
        <a class="btn" href="{{ route('reports.year.pdf',['year'=>$year]) }}" title="{{ __('Includes all amounts') }}">↓ {{ __('Download yearly PDF') }}</a>
    </div>
</div>
<section class="tiles">
<div class="tile hero">@include('amount',['label'=>'Net spending','id'=>'net','amount'=>$annual['net']])<span>{{ __('Includes paid bills and credits') }}</span><i class="sun"></i></div>
<div class="tile mint">@include('amount',['label'=>'Income','id'=>'income','amount'=>$annual['income']])<span>{{ __('Recorded in') }} {{ $year }}</span></div>
<div class="tile peach">@include('amount',['label'=>'Unpaid bills','id'=>'due','amount'=>$annual['unpaid']])<span>{{ __('Includes future bills in') }} {{ $year }}</span></div>
</section>
<section class="card">
    <h2>{{ __('Month by month') }}</h2>
    <p>{{ __('Select a month to see its full report. All amounts use MYR at each month’s conversion rate.') }}</p>
    <div class="annual-scroll" tabindex="0" aria-label="{{ __('Monthly totals') }}">
        @include('reports.totals',['web'=>true])
    </div>
    <p>{{ __('Net spending includes receipts and paid bills, less refunds and received reimbursements. Balance is recorded income less net spending.') }}</p>
</section>
<div class="split" style="margin-top:20px">
<section class="card"><h2>{{ __('Receipt spending by category') }}</h2>
@forelse($categories as $name=>$value)
<div class="bar line"><b>{{ $name }}</b>{{ $rm($value) }}</div>
<progress aria-label="{{ $name }}" max="{{ max(0.01,$annual['expense']) }}" value="{{ $value }}"></progress>
@empty<p>{{ __('No receipt expenses this year.') }}</p>@endforelse
</section>
<section class="card"><h2>{{ __('Yearly breakdown') }}</h2>
@foreach($labels as $key=>$label)
<div class="bar line">{{ __($label) }}<b>{{ $rm($annual[$key]) }}</b></div>
@endforeach
<p>{{ __('Projected spending adds unpaid bills to net spending. Only receipts count toward monthly budgets.') }}</p>
</section></div>
<section class="card">
<h2>{{ __('Receipt budget by month') }}</h2>
<p>{{ __('Negative amounts in the remaining column show how far spending exceeded the budget.') }}</p>
<div class="annual-scroll" tabindex="0" aria-label="{{ __('Monthly budgets') }}">
@include('reports.budgets',['web'=>true])
</div>
</section>
@endsection
