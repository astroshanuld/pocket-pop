@extends('layout')
@section('title',__('Welcome'))
@section('content')
@php $register=config('app.allow_registration') && (request()->boolean('join') || old('name')); @endphp
<div class="welcome">
<section class="poster"><div class="mascot"><i class="sun"></i></div><h1>{{ __('Little spends,') }}<br>{{ __('big picture.') }}</h1><p>{{ __('Keep your receipts, monthly bills and plans together.') }}</p></section>
<form class="card stack" method="post" action="{{ route($register ? 'register' : 'login.submit') }}">@csrf
<h2>{{ $register?__('Create your space'):__('Welcome back!') }}</h2>
@if($register)<label>{{ __('Name') }}<input name="name" value="{{ old('name') }}" required autocomplete="name"></label>@endif
@if($register)
<label>{{ __('Username (optional)') }}<input name="username" autocomplete="username" value="{{ old('username') }}" minlength="3" maxlength="32" placeholder="{{ __('Letters, numbers, dots, _ or -') }}"></label>
@endif
<label>{{ $register?__('Email'):__('Email or username') }}<input type="{{ $register?'email':'text' }}" name="email" autocomplete="{{ $register?'email':'username' }}" value="{{ old('email') }}" required></label>
@if($register)
<label>{{ __('Password') }}<input name="password" type="password" autocomplete="new-password" minlength="8" aria-describedby="password-help" required></label>
<div id="password-help">{{ __('Use at least 8 characters, including an uppercase letter, a number and a special character such as !, @ or #.') }}</div>
<label>{{ __('Confirm password') }}<input name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required></label>
@else
<label>{{ __('Password') }}<input name="password" type="password" autocomplete="current-password" required></label>
@endif
<button>{{ $register?__('Create account'):__('Sign in') }} →</button>
@if(config('app.allow_registration'))<a href="{{ route('login',$register ? [] : ['join'=>1]) }}">{{ $register?__('Already registered? Sign in'):__('New here? Create an account') }}</a>@endif
</form></div>
@endsection
