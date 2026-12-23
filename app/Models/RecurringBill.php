<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class RecurringBill extends Model {
    protected $fillable=['name','currency','default_amount','due_day','starts_on','ends_on','active'];
    protected function casts(): array { return ['default_amount'=>'decimal:2','starts_on'=>'date','ends_on'=>'date','active'=>'boolean']; }
    public function occurrences() { return $this->hasMany(BillOccurrence::class); }
}
