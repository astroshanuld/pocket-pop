<a href="{{ route('profile') }}" @if(request()->is('profile'))class="active" aria-current="page"@endif>{{ __('My profile') }}</a>
<a href="{{ route('password') }}" @if(request()->is('password'))class="active" aria-current="page"@endif>{{ __('Change password') }}</a>
<a href="{{ route('settings') }}" @if(request()->is('settings'))class="active" aria-current="page"@endif>{{ __('Settings') }}</a>
<a href="{{ route('guides') }}" @if(request()->is('guides'))class="active" aria-current="page"@endif>{{ __('Guides') }}</a>
<form method="post" action="{{ route('logout') }}">@csrf<button class="plain">{{ __('Sign out') }}</button></form>
