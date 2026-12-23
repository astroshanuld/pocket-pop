@extends('layout')
@section('title',__('Journal entry'))
@section('content')
@php
$rows=old('items',$entry?->items->map(fn($item)=>[
'description'=>$item->description,'category'=>$item->category,'amount'=>$item->amount,
'claim'=>$item->reimbursement?->status,'received_on'=>$item->reimbursement?->received_on?->format('Y-m-d')
])->all()??[[]]);
@endphp
<div class="bar heading"><h1>{{ $entry?__('Edit entry'):__('New entry') }}</h1><a href="{{ route('journal',['month'=>$ym]) }}">{{ __('Cancel') }}</a></div>
<form method="post" action="{{ route('entry.save',$entry ? ['id'=>$entry->id] : []) }}" class="card stack" id="editor" data-other="{{ __('Other') }}">@csrf
<div class="fields">
<label>{{ __('Date') }}<input type="date" name="occurred_on" required value="{{ old('occurred_on',$entry?->occurred_on->format('Y-m-d')??($month->isCurrentMonth()?today():$month)->format('Y-m-d')) }}"></label>
<label>{{ __('Place or source') }}<input name="merchant" required maxlength="160" list="places" placeholder="{{ __('Corner café') }}" value="{{ old('merchant',$entry?->merchant) }}"></label>
<datalist id="places">@foreach($merchants as $place)<option value="{{ $place }}"></option>@endforeach</datalist>
<label>{{ __('Type') }}<select name="type">@foreach(['expense','income','refund','transfer'] as $type)<option value="{{ $type }}" @selected(old('type',$entry?->type)===$type)>{{ __(ucfirst($type)) }}</option>@endforeach</select></label>
<label>{{ __('Currency') }}<select name="currency"><option>MYR</option><option @selected(old('currency',$entry?->currency ?? auth()->user()->default_currency)==='IDR')>IDR</option></select></label>
</div>
<h2>{{ __('Items') }}</h2>
<datalist id="groups">@foreach(['Food','Transport','Groceries','Home','Shopping','Entertainment','Health','Salary','Other'] as $group)<option value="{{ __($group) }}"></option>@endforeach</datalist>
<div id="items">
@foreach($rows as $i=>$row)
<div class="fields item">
<label>{{ __('Description') }}<input required name="items[{{ $i }}][description]" value="{{ $row['description']??'' }}" maxlength="200"></label>
<label>{{ __('Category') }}<input required list="groups" maxlength="60" name="items[{{ $i }}][category]" value="{{ $row['category']??__('Other') }}"></label>
<label>{{ __('Amount') }}<input class="price" required type="number" min=".01" max="9999999999" step=".01" name="items[{{ $i }}][amount]" value="{{ $row['amount']??'' }}"></label>
<label class="claim">{{ __('Reimbursement') }}<select name="items[{{ $i }}][claim]"><option value="">{{ __('None') }}</option>@foreach(['pending','received','rejected'] as $s)<option @selected(($row['claim']??'')===$s) value="{{ $s }}">{{ __(ucfirst($s)) }}</option>@endforeach</select></label>
<label class="received">{{ __('Received on') }}<input type="date" name="items[{{ $i }}][received_on]" value="{{ $row['received_on']??'' }}"></label>
<button type="button" class="plain remove">{{ __('Remove') }}</button>
</div>
@endforeach
</div>
<div class="bar"><button type="button" class="light" id="add">＋ {{ __('Add item') }}</button><strong id="total" aria-live="polite"></strong></div>
<label>{{ __('Notes') }}<textarea name="notes" maxlength="2000">{{ old('notes',$entry?->notes) }}</textarea></label>
<button>{{ __('Save entry') }} →</button>
</form>
@if($entry)<form action="{{ route('entry.remove',['id'=>$entry->id]) }}" method="post" data-question="{{ __('Delete this entry and all its items?') }}" onsubmit="return confirm(this.dataset.question)">@csrf @method('DELETE')<button class="plain">{{ __('Delete entry') }}</button></form>@endif
@endsection
