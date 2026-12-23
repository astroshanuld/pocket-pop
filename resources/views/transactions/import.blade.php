@extends('layout')
@section('title',__('Import receipts'))
@section('content')
<div class="bar heading">
    <h1>{{ __('Import receipts') }}</h1>
    <a href="{{ route('journal',['month'=>isset($month) ? $month->format('Y-m') : substr($groups[0]['entry']['occurred_on'],0,7)]) }}">{{ __('Back to journal') }}</a>
</div>
@isset($groups)
<section class="card stack">
    <div class="bar"><h2>{{ __('Review receipts') }}</h2><a href="{{ route('receipts.import') }}">{{ __('Choose another file') }}</a></div>
    <div class="row">
        <b>{{ count($new) }} {{ __('to import') }}</b> · {{ count($groups)-count($new) }} {{ __('already in your journal') }}
        @foreach($totals as $currency=>$total)
            <b class="toast">{{ $currency }} {{ number_format((float)$total,2) }}</b>
        @endforeach
    </div>
    <div>{{ __('Expand a receipt to check its items. Matching dates, merchants, currencies and item details count as existing receipts. Only new expenses are included in the totals.') }}</div>
    <div style="max-height:48vh;overflow:auto" tabindex="0" aria-label="{{ __('Receipt preview') }}">
        @foreach($groups as $index=>$group)
        <details class="line">
            <summary style="cursor:pointer">
                <b>{{ in_array($index,$new,true) ? __('Import') : __('Skip') }}</b> · {{ $group['entry']['occurred_on'] }} · {{ $group['entry']['merchant'] }}
                @if($group['id'] !== '') ({{ $group['id'] }}) @endif
                · {{ count($group['items']) }} {{ __(Illuminate\Support\Str::plural('item',count($group['items']))) }}
                · <b>{{ $group['entry']['currency'] }} {{ number_format((float)$group['total'],2) }}</b>
            </summary>
            @foreach($group['items'] as $item)
                <div class="bar line"><div>{{ $item['description'] }} · {{ $item['category'] }}</div><b>{{ $item['amount'] }}</b></div>
            @endforeach
        </details>
        @endforeach
    </div>
    @if($new)
    <form class="row" method="post" action="{{ route('receipts.confirm') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <button>{{ __('Import') }} {{ count($new) }} {{ __(Illuminate\Support\Str::plural('receipt',count($new))) }}</button>
        <small>{{ __('Nothing has been saved yet. Confirm within 15 minutes.') }}</small>
    </form>
    @else
    <p>{{ __('All receipts already exist. Nothing to import.') }}</p>
    @endif
</section>
@else
<div class="split">
    <form class="card stack" action="{{ route('receipts.preview') }}" method="post" enctype="multipart/form-data">
        @csrf
        <h2>{{ __('Choose a CSV file') }}</h2>
        <div>{{ __('Import receipts as journal expenses. You can review every receipt before saving.') }}</div>
        <label>{{ __('Receipt file') }}<input type="file" name="csv" required accept=".csv,text/csv" style="max-width:100%"></label>
        <small>{{ __('UTF-8, comma-separated · Up to 1 MB and 500 item rows') }}</small>
        <button>{{ __('Preview receipts') }}</button>
    </form>
    <section class="card stack">
        <h2>{{ __('Prepare your receipts') }}</h2>
        <a class="btn light" href="{{ asset('receipt-template.csv') }}" download>{{ __('Download CSV template') }}</a>
        <div>{{ __('Replace the sample rows. Use one row per item and enter its full price without currency symbols or thousands separators.') }}</div>
        <div>{{ __('Use dates like') }} <b>2026-02-03</b> {{ __('and currency') }} <b>MYR</b> {{ __('or') }} <b>IDR</b>.</div>
        <div>{{ __('Repeat a receipt ID for items bought together, up to 100 per receipt. Use different IDs for separate purchases. A blank ID makes that row a separate receipt.') }}</div>
    </section>
</div>
@endisset
@endsection
