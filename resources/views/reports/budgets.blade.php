<table class="annual">
<thead><tr><th>{{ __('Month') }}</th><th class="right">{{ __('Budget') }}</th><th class="right">{{ __('Receipts') }}</th><th class="right">{{ __('Remaining') }}</th><th class="right">{{ __('IDR per RM') }}</th></tr></thead>
<tbody>
@foreach($months as $row)
<tr>
<td>{{ \App\Http\Middleware\Language::date($row['date'],$web?'F':'M') }}</td>
<td class="right">{{ $row['budget']>0 ? number_format((float)$row['budget'],2) : __('Not set') }}</td>
<td class="right">{{ number_format((float)$row['expense'],2) }}</td>
<td class="right">{{ $row['budget']>0 ? number_format((float)bcsub($row['budget'],$row['expense'],2),2) : '—' }}</td>
<td class="right">{{ rtrim(rtrim(number_format((float)$row['rate'],4),'0'),'.') }}</td>
</tr>
@endforeach
</tbody></table>
