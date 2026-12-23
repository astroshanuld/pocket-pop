<h2>{{ __('Languages') }}</h2>
@foreach(['ui_locale'=>'Interface language','report_locale'=>'PDF report language'] as $field=>$title)
<label>{{ __($title) }}
<select name="{{ $field }}" required>
@foreach(\App\Http\Middleware\Language::OPTIONS as $code=>$language)
<option value="{{ $code }}" @selected(old($field,auth()->user()->{$field} ?? 'en')===$code)>{{ $language }}</option>
@endforeach
</select>
</label>
@endforeach
<div>{{ __('Applies to monthly and yearly PDF downloads. Your entries stay as written.') }}</div>