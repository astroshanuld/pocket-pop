@extends('layout')
@section('title',__('Choose your appearance'))
@section('content')
<form class="card stack theme-welcome" method="post" action="{{ route('appearance.update') }}">
    @csrf
    <div class="row"><i class="sun" aria-hidden="true"></i><small>{{ __('Welcome to Finance Planner') }}</small></div>
    <h1>{{ __('How would you like your planner to look?') }}</h1>
    @include('theme-options')
    <button>{{ __('Continue to overview') }} →</button>
    <div>{{ __('You can change this anytime in') }} <b>{{ __('Settings') }}</b>.</div>
</form>
@endsection
