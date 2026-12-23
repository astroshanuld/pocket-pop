@foreach($links as $key=>$label)
<a @if(($page??'journal')===$key)class="active" aria-current="page"@endif href="/{{ $key==='dashboard'?'':$key }}?month={{ $ym }}">{{ __($label) }}</a>
@endforeach
