<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Reimbursement extends Model {
    protected $fillable=['expected_amount','received_amount','status','received_on','notes'];
    protected function casts(): array { return ['expected_amount'=>'decimal:2','received_amount'=>'decimal:2','received_on'=>'date']; }
    public function item() { return $this->belongsTo(TransactionItem::class,'transaction_item_id'); }
}
