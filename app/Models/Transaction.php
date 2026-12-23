<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Transaction extends Model {
    protected $fillable=['occurred_on','merchant','type','currency','notes'];
    protected function casts(): array { return ['occurred_on'=>'date']; }
    public function user() { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(TransactionItem::class); }
}
