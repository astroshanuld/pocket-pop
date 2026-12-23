<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ReceiptCsv
{
    private const REQUIRED = ['date', 'merchant', 'description', 'category', 'amount', 'currency'];

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['csv' => $message]);
    }

    public function parse(UploadedFile $file): array
    {
        $stream = fopen($file->getRealPath(), 'rb');
        try {
            if (fread($stream, 3) !== "\xEF\xBB\xBF") rewind($stream);
            $header = fgetcsv($stream, 0, ',', '"', '') ?: [];
            $header = array_map(fn($field) => strtolower(trim((string)$field)), $header);
            if (array_diff(self::REQUIRED, $header) || count(array_unique($header)) !== count($header)
                || array_diff($header, [...self::REQUIRED, 'receipt_id'])) {
                $this->fail(__('Use the template headers once each: date, merchant, description, category, amount, currency and optional receipt_id.'));
            }

            $groups = [];
            $record = 1;
            $count = 0;
            while (($fields = fgetcsv($stream, 0, ',', '"', '')) !== false) {
                ++$record;
                if ($fields === [null]) continue;
                if (++$count > 500) $this->fail(__('Upload at most 500 item rows per file.'));
                if (count($fields) !== count($header)) $this->fail(__('Row :row has the wrong number of columns. Check commas and quotes.', ['row'=>$record]));
                $row = array_combine($header, array_map('trim', $fields));
                if (!mb_check_encoding($row, 'UTF-8') || preg_match('/[\x00-\x08\x0B-\x1F]/', implode('', $row))) {
                    $this->fail(__('Row :row contains invalid text. Save the file as UTF-8 CSV.', ['row'=>$record]));
                }
                $row['currency'] = strtoupper($row['currency']);
                $validator = Validator::make($row, [
                    'receipt_id'=>'nullable|string|max:80',
                    'date'=>'required|date_format:Y-m-d|after_or_equal:1000-01-01',
                    'merchant'=>'required|string|max:160',
                    'description'=>'required|string|max:200',
                    'category'=>'required|string|max:60',
                    'amount'=>['required','regex:/^[0-9]{1,10}(\.[0-9]{1,2})?$/D','numeric','min:0.01','max:9999999999'],
                    'currency'=>'required|in:MYR,IDR',
                ], ['amount.regex'=>__('Use a positive amount with up to two decimals, such as 12.50.'),
                    'currency.in'=>__('Use MYR or IDR.'), 'date.date_format'=>__('Use YYYY-MM-DD for the date.')]);
                if ($validator->fails()) $this->fail(__('Row :row: ', ['row'=>$record]).$validator->errors()->first());
                $id = $row['receipt_id'] ?? '';
                $key = $id === '' ? "row:$record" : "id:$id";
                $meta = ['occurred_on'=>$row['date'], 'merchant'=>$row['merchant'], 'currency'=>$row['currency'], 'type'=>'expense'];
                $groups[$key] ??= ['id'=>$id,'entry'=>$meta,'items'=>[],'total'=>'0.00'];
                if ($groups[$key]['entry'] !== $meta) $this->fail(__('Row :row: use the same date, merchant and currency for one receipt ID.', ['row'=>$record]));
                if (count($groups[$key]['items']) >= 100) $this->fail(__('Row :row exceeds 100 items on one receipt.', ['row'=>$record]));
                $groups[$key]['items'][] = ['description'=>$row['description'],'category'=>$row['category'],'amount'=>bcadd($row['amount'],'0',2)];
                $groups[$key]['total'] = bcadd($groups[$key]['total'], $row['amount'], 2);
            }
            if (!$groups) $this->fail(__('Add at least one receipt below the header.'));
            return array_values($groups);
        } finally {
            fclose($stream);
        }
    }

    private function signature(string $date, string $merchant, string $currency, iterable $items): string
    {
        $lines = [];
        foreach ($items as $item) $lines[] = [$item['description'], $item['category'], $item['amount']];
        sort($lines, SORT_REGULAR);
        return serialize([$date, $merchant, $currency, $lines]);
    }

    // Match each existing receipt once so identical purchases in one file remain distinct.
    public function review(User $user, array $groups): array
    {
        $dates = array_unique(array_column(array_column($groups, 'entry'), 'occurred_on'));
        $existing = [];
        $query = $user->transactions()->where('type','expense')->whereIn(\Illuminate\Support\Facades\DB::raw('DATE(occurred_on)'),$dates)->with('items');
        foreach ($query->lazyById(100) as $receipt) {
            $key = $this->signature($receipt->occurred_on->toDateString(), $receipt->merchant, $receipt->currency, $receipt->items);
            $existing[$key] = ($existing[$key] ?? 0) + 1;
        }
        $totals = [];
        $new = [];
        foreach ($groups as $index=>$group) {
            $entry = $group['entry'];
            $currency = $entry['currency'];
            $key = $this->signature($entry['occurred_on'], $entry['merchant'], $currency, $group['items']);
            if (($existing[$key] ?? 0) > 0) {
                --$existing[$key];
                continue;
            }
            $new[] = $index;
            $totals[$currency] = bcadd($totals[$currency] ?? '0', $group['total'], 2);
        }
        return compact('groups','new','totals');
    }
}

