@extends('layout')
@section('title',__('My profile'))
@section('content')
@php $user=auth()->user(); @endphp
<div class="bar heading"><div class="row"><img class="bunny" src="{{ asset('assets/bunny.png') }}" alt="" width="76" height="76"><h1>{{ __('My profile') }}</h1></div><a href="{{ route('password') }}">{{ __('Change password') }} →</a></div>
<form class="card stack narrow" method="post" action="{{ route('profile.update') }}">
    @csrf
    <label>{{ __('Name') }}<input name="name" required maxlength="80" autocomplete="name" value="{{ old('name',$user->name) }}"></label>
    <label>{{ __('Username') }}<input name="username" autocomplete="username" minlength="3" maxlength="32" value="{{ old('username',$user->username) }}" placeholder="{{ __('Choose a username') }}"></label>
    <small>{{ __('Use 3–32 letters, numbers, dots, underscores or hyphens. Usernames are saved in lowercase. Leave blank to sign in by email only.') }}</small>
    <label>{{ __('Email') }}<input type="email" name="email" required maxlength="200" autocomplete="email" value="{{ old('email',$user->email) }}"></label>
    <label>{{ __('Current password') }}<input name="current_password" type="password" autocomplete="current-password"></label>
    <small>{{ __('Enter your password when changing your email or username.') }}</small>
    <button>{{ __('Save profile') }}</button>
</form>
@endsection
