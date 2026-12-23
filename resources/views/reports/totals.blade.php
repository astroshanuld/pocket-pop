@php $columns=['income'=>'Income','expense'=>'Receipts','paid'=>'Paid bills','unpaid'=>'Unpaid','net'=>'Net spent','balance'=>'Balance']; @endphp
<table class="annual">
<thead><tr><th>{{ __('Month') }}</th>@foreach($columns as $label)<th class="right">{{ __($label) }}</th>@endforeach</tr></thead>
<tbody>
@foreach($months as $row)
<tr>
<td>@if($web)<a href="{{ route('reports',['month'=>$row['date']->format('Y-m')]) }}">{{ \App\Http\Middleware\Language::date($row['date'],'F') }}</a>@else{{ \App\Http\Middleware\Language::date($row['date'],'M') }}@endif</td>
@foreach($columns as $key=>$label)<td class="right">{{ number_format((float)$row[$key],2) }}</td>@endforeach
</tr>
@endforeach
</tbody>
<tfoot><tr><th>{{ __('Total') }}</th>@foreach($columns as $key=>$label)<th class="right">{{ number_format((float)$annual[$key],2) }}</th>@endforeach</tr></tfoot>
</table>
