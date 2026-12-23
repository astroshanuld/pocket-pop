<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class TransactionItem extends Model {
    protected $fillable=['description','category','amount'];
    protected function casts(): array { return ['amount'=>'decimal:2']; }
    public function transaction() { return $this->belongsTo(Transaction::class); }
    public function reimbursement() { return $this->hasOne(Reimbursement::class); }
}
