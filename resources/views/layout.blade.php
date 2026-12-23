<!doctype html>
<html lang="{{ str_replace('_','-',app()->getLocale()) }}"  data-theme="{{ auth()->user()?->theme ?? 'system' }}">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title','Overview') · {{ config('app.name') }}</title>
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
<link rel="stylesheet" href="{{ asset('assets/pop.css') }}?v=5">
<link rel="stylesheet" href="{{ asset('assets/appearance.css') }}">
<link rel="stylesheet" href="{{ asset('assets/navigation.css') }}?v=2">
<script src="{{ asset('assets/appearance.js') }}" defer></script>
<script src="{{ asset('assets/pop.js') }}?v=5" defer></script>
<script src="{{ asset('assets/navigation.js') }}" defer></script>
@if(request()->routeIs('guides'))
<link rel="stylesheet" href="{{ asset('assets/guides.css') }}">
<script src="{{ asset('assets/guides.js') }}" defer></script>
@endif
<style>
html:not([lang="{{ str_replace('_','-',app()->getLocale()) }}" ]) .tile strong{font-size:clamp(20px,2vw,30px)}
html:not([lang="{{ str_replace('_','-',app()->getLocale()) }}" ]) .account-panel small{letter-spacing:0}
html:not([lang="{{ str_replace('_','-',app()->getLocale()) }}" ]) .heading .row{flex-wrap:wrap}
html:not([lang="{{ str_replace('_','-',app()->getLocale()) }}" ]) .annual-scroll{overflow-x:auto}
html:not([lang="{{ str_replace('_','-',app()->getLocale()) }}" ]) .site-header nav a{padding-inline:8px}
html:not([lang="{{ str_replace('_','-',app()->getLocale()) }}" ]) .account summary b{max-width:85px}
@media(max-width:1100px){html:not([lang="{{ str_replace('_','-',app()->getLocale()) }}" ]) .site-header .account summary b{display:none}}
</style>
</head>
<body>
@php
    $ym=isset($month)?$month->format('Y-m'):now()->format('Y-m');
    $links=['dashboard'=>'Overview','journal'=>'Journal','bills'=>'Bills','reports'=>'Reports','plan'=>'Plan'];
    $avatar=asset('assets/bunny.png');
@endphp
<header class="site-header {{ auth()->check()?'signed-in':'' }}">
<div class="wrap bar">
<a class="logo" href="{{ route('dashboard',['month'=>$ym]) }}"><img src="{{ asset('favicon.svg') }}" alt="" width="36" height="36">{{ config('app.name') }}</a>
@auth
<nav aria-label="{{ __('Main') }}">
    @include('navigation-links')
</nav>
<details class="account">
    <summary aria-label="{{ __('Account menu') }}"><img class="bunny" src="{{ $avatar }}" alt="" width="42" height="42"><b>{{ auth()->user()->name }}</b> ▾</summary>
    <div class="account-panel">
        <strong>{{ auth()->user()->name }}</strong>
        <small>{{ auth()->user()->email }}</small>
        @include('account-links')
    </div>
</details>
<button type="button" id="drawer-open" class="plain" aria-label="{{ __('Open navigation and account menu') }}" aria-haspopup="dialog" aria-controls="mobile-menu" aria-expanded="false">
    <img class="bunny" src="{{ $avatar }}" alt="" width="48" height="48">
</button>
@endauth
</div>
</header>
@auth
<dialog id="mobile-menu" aria-label="{{ __('Navigation and account') }}">
    <div class="bar">
        <a class="logo" href="{{ route('dashboard',['month'=>$ym]) }}"><img src="{{ asset('favicon.svg') }}" alt="" width="32" height="32">{{ config('app.name') }}</a>
        <button type="button" class="plain" id="drawer-close" aria-label="{{ __('Close menu') }}" autofocus>×</button>
    </div>
    <div class="drawer-identity">
        <img class="bunny" src="{{ $avatar }}" alt="" width="68" height="68">
        <div><strong>{{ auth()->user()->name }}</strong><div>{{ auth()->user()->email }}</div></div>
    </div>
    <nav aria-label="{{ __('Main') }}">
        @include('navigation-links')
    </nav>
    <div class="drawer-account">
        @include('account-links')
    </div>
</dialog>
@endauth
<main class="wrap">
@if(session('ok'))<p class="toast" role="status">{{ session('ok') }}</p>@endif
@if($errors->any())<div class="error" role="alert">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
@yield('content')
</main>
<footer class="site-footer">{{ __('Copyright') }} ©{{ now()->year }}. Haztech. {{ rtrim(__('All rights reserved.'),'.') }}</footer>
</body></html>
