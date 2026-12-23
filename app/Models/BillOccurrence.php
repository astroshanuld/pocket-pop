<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class BillOccurrence extends Model {
    protected $dateFormat="Y-m-d H:i:s";
    protected $fillable=['recurring_bill_id','month','due_on','name','currency','amount','status','paid_on'];
    protected function casts(): array { return ['due_on'=>'date','amount'=>'decimal:2','paid_on'=>'date']; }
    public function recurringBill() { return $this->belongsTo(RecurringBill::class); }
}
