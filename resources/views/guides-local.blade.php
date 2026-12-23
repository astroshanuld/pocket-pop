<div class="manual" id="guides">
<div class="guide-intro">
<div><small>Finance Planner</small><h1>{{ __('Guides') }}</h1><p>{{ __('Learn the basics, check a calculation or find a specific task.') }}</p></div>
<div class="guide-search" hidden>
<label for="guide-query">{{ __('Search the guides') }}</label>
<div><input id="guide-query" type="search" placeholder="{{ __('Try “receipt”, “CSV” or “password”') }}" autocomplete="off"><button class="plain" type="button" id="guide-reset">{{ __('Clear') }}</button></div>
</div></div>
<div class="guide-grid">
<aside class="card guide-toc" aria-label="{{ __('Guide contents') }}">
<b>{{ __('Contents') }}</b>
<a href="#start"><span>01</span>{{ __('manual.0.title') }}</a>
<a href="#plan"><span>02</span>{{ __('manual.1.title') }}</a>
<a href="#types"><span>03</span>{{ __('manual.2.title') }}</a>
<a href="#journal"><span>04</span>{{ __('manual.3.title') }}</a>
<a href="#claims"><span>05</span>{{ __('manual.4.title') }}</a>
<a href="#bills"><span>06</span>{{ __('manual.5.title') }}</a>
<a href="#csv"><span>07</span>{{ __('manual.6.title') }}</a>
<a href="#overview"><span>08</span>{{ __('manual.7.title') }}</a>
<a href="#reports"><span>09</span>{{ __('manual.8.title') }}</a>
<a href="#account"><span>10</span>{{ __('manual.9.title') }}</a>
<a href="#settings"><span>11</span>{{ __('manual.10.title') }}</a>
<a href="#help"><span>12</span>{{ __('manual.11.title') }}</a>
</aside>
<div class="guide-body">
<label class="guide-picker" hidden>{{ __('Jump to a chapter') }}<select id="guide-jump"><option value="">{{ __('Choose a chapter') }}</option>
<option value="start">1. {{ __('manual.0.title') }}</option>
<option value="plan">2. {{ __('manual.1.title') }}</option>
<option value="types">3. {{ __('manual.2.title') }}</option>
<option value="journal">4. {{ __('manual.3.title') }}</option>
<option value="claims">5. {{ __('manual.4.title') }}</option>
<option value="bills">6. {{ __('manual.5.title') }}</option>
<option value="csv">7. {{ __('manual.6.title') }}</option>
<option value="overview">8. {{ __('manual.7.title') }}</option>
<option value="reports">9. {{ __('manual.8.title') }}</option>
<option value="account">10. {{ __('manual.9.title') }}</option>
<option value="settings">11. {{ __('manual.10.title') }}</option>
<option value="help">12. {{ __('manual.11.title') }}</option>
</select></label>
<div id="guide-result" data-match="{{ __('Matching topics') }}" data-empty="{{ __('No matching topics. Try a shorter search or clear the search box.') }}" role="status" aria-live="polite"></div>
<section class="card chapter" tabindex="-1" id="start">
<small>01</small>
<h2>{{ __('manual.0.title') }}</h2>
@foreach(__('manual.0.topics') as $heading=>$body)
<article><h3>{{ $heading }}</h3><p>{{ $body }}</p></article>
@endforeach
<div class="bar guide-bottom"><a class="btn light" href="{{ route('dashboard') }}">{{ __('Open') }} →</a><a href="#guides">{{ __('Back to top') }} ↑</a></div>
</section>
<section class="card chapter" tabindex="-1" id="plan">
<small>02</small>
<h2>{{ __('manual.1.title') }}</h2>
@foreach(__('manual.1.topics') as $heading=>$body)
<article><h3>{{ $heading }}</h3><p>{{ $body }}</p></article>
@endforeach
<div class="bar guide-bottom"><a class="btn light" href="{{ route('plan') }}">{{ __('Open') }} →</a><a href="#guides">{{ __('Back to top') }} ↑</a></div>
</section>
<section class="card chapter" tabindex="-1" id="types">
<small>03</small>
<h2>{{ __('manual.2.title') }}</h2>
@foreach(__('manual.2.topics') as $heading=>$body)
<article><h3>{{ $heading }}</h3><p>{{ $body }}</p></article>
@endforeach
<div class="bar guide-bottom"><a class="btn light" href="{{ route('entry.form') }}">{{ __('Open') }} →</a><a href="#guides">{{ __('Back to top') }} ↑</a></div>
</section>
<section class="card chapter" tabindex="-1" id="journal">
<small>04</small>
<h2>{{ __('manual.3.title') }}</h2>
@foreach(__('manual.3.topics') as $heading=>$body)
<article><h3>{{ $heading }}</h3><p>{{ $body }}</p></article>
@endforeach
<div class="bar guide-bottom"><a class="btn light" href="{{ route('journal') }}">{{ __('Open') }} →</a><a href="#guides">{{ __('Back to top') }} ↑</a></div>
</section>
<section class="card chapter" tabindex="-1" id="claims">
<small>05</small>
<h2>{{ __('manual.4.title') }}</h2>
@foreach(__('manual.4.topics') as $heading=>$body)
<article><h3>{{ $heading }}</h3><p>{{ $body }}</p></article>
@endforeach
<div class="bar guide-bottom"><a class="btn light" href="{{ route('journal') }}">{{ __('Open') }} →</a><a href="#guides">{{ __('Back to top') }} ↑</a></div>
</section>
<section class="card chapter" tabindex="-1" id="bills">
<small>06</small>
<h2>{{ __('manual.5.title') }}</h2>
@foreach(__('manual.5.topics') as $heading=>$body)
<article><h3>{{ $heading }}</h3><p>{{ $body }}</p></article>
@endforeach
<div class="bar guide-bottom"><a class="btn light" href="{{ route('bills') }}">{{ __('Open') }} →</a><a href="#guides">{{ __('Back to top') }} ↑</a></div>
</section>
<section class="card chapter" tabindex="-1" id="csv">
<small>07</small>
<h2>{{ __('manual.6.title') }}</h2>
@foreach(__('manual.6.topics') as $heading=>$body)
<article><h3>{{ $heading }}</h3><p>{{ $body }}</p></article>
@endforeach
<a href="{{ asset('receipt-template.csv') }}" download>{{ __('Download the CSV template') }}</a><div class="guide-code" tabindex="0" aria-label="{{ __('CSV example') }}"><pre>receipt_id,date,merchant,description,category,amount,currency
R001,2026-02-03,"Cafe, Central",Coffee,Food,8.50,MYR
R001,2026-02-03,"Cafe, Central",Toast,Food,6.00,MYR
R002,2026-02-04,Warung,Nasi goreng,Food,25000,IDR</pre></div><div class="bar guide-bottom"><a class="btn light" href="{{ route('receipts.import') }}">{{ __('Open') }} →</a><a href="#guides">{{ __('Back to top') }} ↑</a></div>
</section>
<section class="card chapter" tabindex="-1" id="overview">
<small>08</small>
<h2>{{ __('manual.7.title') }}</h2>
@foreach(__('manual.7.topics') as $heading=>$body)
<article><h3>{{ $heading }}</h3><p>{{ $body }}</p></article>
@endforeach
<div class="bar guide-bottom"><a class="btn light" href="{{ route('dashboard') }}">{{ __('Open') }} →</a><a href="#guides">{{ __('Back to top') }} ↑</a></div>
</section>
<section class="card chapter" tabindex="-1" id="reports">
<small>09</small>
<h2>{{ __('manual.8.title') }}</h2>
@foreach(__('manual.8.topics') as $heading=>$body)
<article><h3>{{ $heading }}</h3><p>{{ $body }}</p></article>
@endforeach
<div class="bar guide-bottom"><a class="btn light" href="{{ route('reports') }}">{{ __('Open') }} →</a><a href="#guides">{{ __('Back to top') }} ↑</a></div>
</section>
<section class="card chapter" tabindex="-1" id="account">
<small>10</small>
<h2>{{ __('manual.9.title') }}</h2>
@foreach(__('manual.9.topics') as $heading=>$body)
<article><h3>{{ $heading }}</h3><p>{{ $body }}</p></article>
@endforeach
<div class="bar guide-bottom"><a class="btn light" href="{{ route('profile') }}">{{ __('Open') }} →</a><a href="#guides">{{ __('Back to top') }} ↑</a></div>
</section>
<section class="card chapter" tabindex="-1" id="settings">
<small>11</small>
<h2>{{ __('manual.10.title') }}</h2>
@foreach(__('manual.10.topics') as $heading=>$body)
<article><h3>{{ $heading }}</h3><p>{{ $body }}</p></article>
@endforeach
<div class="bar guide-bottom"><a class="btn light" href="{{ route('settings') }}">{{ __('Open') }} →</a><a href="#guides">{{ __('Back to top') }} ↑</a></div>
</section>
<section class="card chapter" tabindex="-1" id="help">
<small>12</small>
<h2>{{ __('manual.11.title') }}</h2>
@foreach(__('manual.11.topics') as $heading=>$body)
<article><h3>{{ $heading }}</h3><p>{{ $body }}</p></article>
@endforeach
<div class="bar guide-bottom"><a class="btn light" href="{{ route('journal') }}">{{ __('Open') }} →</a><a href="#guides">{{ __('Back to top') }} ↑</a></div>
</section>
</div></div></div>
