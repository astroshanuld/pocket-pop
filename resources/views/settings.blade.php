@extends('layout')
@section('title',__('Settings'))
@section('content')
<div class="bar heading"><h1>{{ __('Settings') }}</h1><a href="{{ route('profile') }}">{{ __('My profile') }} →</a></div>
<form class="card stack narrow" method="post" action="{{ route('settings.update') }}">
    @csrf
    @include('languages')
    @include('theme-options')
    <h2>{{ __('Default currency') }}</h2>
    <label>{{ __('Currency for new entries and bills') }}
        <select name="default_currency">
            @foreach(['MYR'=>'MYR · Malaysian ringgit','IDR'=>'IDR · Indonesian rupiah'] as $code=>$name)
            <option value="{{ $code }}" @selected(auth()->user()->default_currency===$code)>{{ __($name) }}</option>
            @endforeach
        </select>
    </label>
    <div>{{ __('You can still choose a different currency for each entry. Existing records and CSV imports keep their original currency. Budgets and reports use MYR.') }}</div>
    <button>{{ __('Save settings') }}</button>
</form>
@endsection
