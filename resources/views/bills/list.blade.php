<div class="split">
<section class="card"><h2>{{ __('Scheduled bills') }}</h2>
<p>{{ $money('MYR',$native['MYR']) }} + {{ $money('IDR',$native['IDR']) }} · {{ $rm(bcadd($sum['paid'],$sum['unpaid'],2)) }} {{ __('total') }}</p>
@forelse($bills as $b)
<details class="line"><summary>{{ $b->name }} · {{ $money($b->currency,$b->amount) }} · {{ $b->due_on->format('j M') }} · {{ __(ucfirst($b->status)) }}</summary>
<form class="stack" method="post" action="{{ route('bills.settle',['id'=>$b->id]) }}">@csrf
<label>{{ __('This month\'s amount') }} ({{ $b->currency }})<input type="number" name="amount" required step=".01" min=".01" value="{{ $b->amount }}"></label>
<label>{{ __('Status') }}<select name="status">@foreach(['unpaid','paid','skipped'] as $s)<option @selected($b->status===$s) value="{{ $s }}">{{ __(ucfirst($s)) }}</option>@endforeach</select></label>
<label>{{ __('Payment date (defaults to today if paid)') }}<input type="date" name="paid_on" value="{{ $b->paid_on?->format('Y-m-d') }}"></label>
<button>{{ __('Update bill') }}</button></form>
@if($templates->contains('id',$b->recurring_bill_id))
<form method="post" action="{{ route('bills.stop',['id'=>$b->recurring_bill_id]) }}" data-question="{{ __('Stop this series after the selected month? Future unpaid entries will be removed.') }}" onsubmit="return confirm(this.dataset.question)">@csrf<input type="hidden" name="month" value="{{ $ym }}"><button class="plain">{{ __('Stop after this month') }}</button></form>
@endif
</details>
@empty<p>{{ __('No recurring bills scheduled.') }}</p>@endforelse
<p>{{ __('Paid bills count automatically. Avoid entering the same payment in the journal.') }}</p>
</section>
<form class="card stack" method="post" action="{{ route('bills.store') }}">@csrf
<h2>{{ __('New monthly bill') }}</h2><input type="hidden" name="month" value="{{ $ym }}">
<label>{{ __('Bill name') }}<input required name="name" value="{{ old('name') }}" placeholder="{{ __('Electricity') }}"></label>
<label>{{ __('Currency') }}<select name="currency"><option>MYR</option><option @selected(old('currency',auth()->user()->default_currency)==='IDR')>IDR</option></select></label>
<label>{{ __('Usual amount') }}<input type="number" step=".01" min=".01" name="default_amount" required value="{{ old('default_amount') }}"></label>
<label>{{ __('Due day (1–31)') }}<input type="number" min="1" max="31" name="due_day" required value="{{ old('due_day',1) }}"></label>
<button>{{ __('Start in') }} {{ \App\Http\Middleware\Language::date($month,'F Y') }}</button></form></div>
