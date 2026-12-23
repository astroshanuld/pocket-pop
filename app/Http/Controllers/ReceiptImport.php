<?php

namespace App\Http\Controllers;

use App\Services\ReceiptCsv;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ReceiptImport
{
    public function form(Request $request)
    {
        $request->validate(['month'=>'sometimes|date_format:Y-m']);
        $month = \Carbon\CarbonImmutable::parse($request->query('month',now()->format('Y-m')).'-01');
        return view('transactions.import', compact('month'));
    }

    public function preview(Request $request, ReceiptCsv $csv)
    {
        $request->session()->forget('receipt_import');
        $request->validate(['csv'=>'required|file|extensions:csv|max:1024']);
        $review = $csv->review($request->user(), $csv->parse($request->file('csv')));
        $token = Str::random(40);
        $request->session()->put('receipt_import', [
            'user'=>$request->user()->id, 'token'=>$token, 'expires'=>time()+900,
            'groups'=>$review['groups'], 'new'=>$review['new'],
        ]);
        return view('transactions.import', $review + compact('token'));
    }

    public function confirm(Request $request, ReceiptCsv $csv)
    {
        $batch = $request->session()->get('receipt_import');
        $user = $request->user();
        if (!$batch || $batch['user'] !== $user->id || $batch['expires'] < time()
            || !is_string($request->token) || !hash_equals($batch['token'],$request->token) || !$batch['new']) {
            return redirect()->route('receipts.import')->withErrors(['csv'=>__('This preview is unavailable. Upload your CSV again.')]);
        }
        $latest = DB::transaction(function () use ($user,$batch,$csv) {
            $user->newQuery()->lockForUpdate()->findOrFail($user->id);
            $review = $csv->review($user, $batch['groups']);
            if ($batch['new'] !== $review['new']) {
                throw ValidationException::withMessages(['csv'=>__('Your journal changed. Preview the CSV again.')])->redirectTo('/receipts/import');
            }
            $latest = '';
            foreach ($review['new'] as $index) {
                $group = $review['groups'][$index];
                $receipt = $user->transactions()->create($group['entry']);
                $receipt->items()->createMany($group['items']);
                $latest = max($latest, $group['entry']['occurred_on']);
            }
            return substr($latest,0,7);
        });
        $request->session()->forget('receipt_import');
        $count = count($batch['new']);
        $skipped = count($batch['groups']) - $count;
        return redirect()->route('journal',['month'=>$latest])->with('ok', __(__('Imported :count. Skipped :skipped existing. Showing :month.'), ['count'=>$count.' '.__(Str::plural('receipt',$count)), 'skipped'=>$skipped,'month'=>$latest]));
    }
}
