<fieldset class="theme-field">
    <legend>{{ __('Appearance') }}</legend>
    <div class="theme-options">
        @foreach(['light'=>'Light','dark'=>'Dark','system'=>'System'] as $key=>$label)
        <label class="theme-choice">
            <input type="radio" name="theme" value="{{ $key }}" required
                @checked(old('theme',auth()->user()->theme ?? 'system')===$key)>
            <span class="theme-sample sample-{{ $key }}" aria-hidden="true"><i></i></span>
            <span>{{ __($label) }}</span>
        </label>
        @endforeach
    </div>
    <div class="theme-hint">{{ __('Select a mode to preview it. System follows your device when it switches between light and dark.') }}</div>
</fieldset>
