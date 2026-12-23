<a href="/profile" @if(request()->is('profile'))class="active" aria-current="page"@endif>{{ __('My profile') }}</a>
<a href="/password" @if(request()->is('password'))class="active" aria-current="page"@endif>{{ __('Change password') }}</a>
<a href="/settings" @if(request()->is('settings'))class="active" aria-current="page"@endif>{{ __('Settings') }}</a>
<a href="/guides" @if(request()->is('guides'))class="active" aria-current="page"@endif>{{ __('Guides') }}</a>
<form method="post" action="/logout">@csrf<button class="plain">{{ __('Sign out') }}</button></form>
