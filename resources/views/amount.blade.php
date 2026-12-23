<div class="amount-heading">
    <b>{{ __($label) }}</b>
    <button type="button" class="amount-toggle" data-show="{{ __('Show') }}" data-hide="{{ __('Hide') }}" aria-controls="amount-{{ $id }}"
            aria-expanded="false" aria-label="{{ __('Show') }} {{ __($label) }}" title="{{ __('Show') }} {{ __($label) }}">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" aria-hidden="true">
            <path d="M2 12 Q12 -3 22 12 Q12 27 2 12Z"/>
            <circle cx="12" cy="12" r="3"/>
            <path class="eye-slash" d="M3 3L21 21"/>
        </svg>
    </button>
</div>
<strong id="amount-{{ $id }}" data-amount="{{ $rm($amount) }}" aria-live="polite">RM ••••</strong>
