@extends('layout')
@section('title',__('Change password'))
@section('content')
<div class="bar heading">
    <h1>{{ __('Change password') }}</h1>
    <a href="{{ route('profile') }}">{{ __('My profile') }} →</a>
</div>
<form class="card stack narrow" method="post" action="{{ route('password.update') }}">
    @csrf
    <label>{{ __('Current password') }}
        <input type="password" name="current_password" autocomplete="current-password" required>
    </label>
    <label>{{ __('New password') }}
        <input type="password" name="password" autocomplete="new-password" minlength="8" aria-describedby="new-password-help" required>
    </label>
    <div id="new-password-help">{{ __('Use at least 8 characters, including an uppercase letter, a number and a special character such as !, @ or #.') }}</div>
    <label>{{ __('Confirm new password') }}
        <input type="password" name="password_confirmation" autocomplete="new-password" minlength="8" required>
    </label>
    <div class="row">
        <button>{{ __('Change password') }}</button>
        <a class="btn light" href="{{ route('profile') }}">{{ __('Cancel') }}</a>
    </div>
</form>
@endsection
