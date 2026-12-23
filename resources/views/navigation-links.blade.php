@foreach($links as $key=>$label)
<a @if(($page??'journal')===$key)class="active" aria-current="page"@endif href="{{ route($key,['month'=>$ym]) }}">{{ __($label) }}</a>
@endforeach
